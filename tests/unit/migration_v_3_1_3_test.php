<?php
/**
 *
 * Posts Merging extension for the phpBB Forum Software package.
 *
 * @copyright (c) 2026, rxu, https://www.phpbbguru.net
 * @license GNU General Public License, version 2 (GPL-2.0)
 *
 */

namespace rxu\postsmerging\tests\unit;

class migration_v_3_1_3_test extends \phpbb_database_test_case
{
	const CONFIG_KEY = 'postsmerging_excluded_forums';

	static protected function setup_extensions()
	{
		return ['rxu/postsmerging'];
	}

	public function getDataSet()
	{
		return new \PHPUnit\DbUnit\DataSet\DefaultDataSet([]);
	}

	/** @var \phpbb\db\driver\driver_interface */
	protected $db;

	/** @var \phpbb\config\db */
	protected $config;

	/** @var \phpbb\config\db_text */
	protected $config_text;

	/** @var \rxu\postsmerging\migrations\v_3_1_3 */
	protected $migration;

	/** @var string */
	protected $table_prefix;

	protected function setUp(): void
	{
		global $table_prefix, $phpbb_root_path, $phpEx;

		parent::setUp();

		$this->table_prefix = $table_prefix;
		$this->db = $this->new_dbal();
		$db_tools = (new \phpbb\db\tools\factory())->get($this->db);
		$this->config = new \phpbb\config\db($this->db, new \phpbb\cache\driver\dummy(), CONFIG_TABLE);
		$this->config_text = new \phpbb\config\db_text($this->db, CONFIG_TEXT_TABLE);
		$this->migration = new \rxu\postsmerging\migrations\v_3_1_3(
			$this->config,
			$this->db,
			$db_tools,
			$phpbb_root_path,
			$phpEx,
			$table_prefix
		);

		$this->delete_keys();
	}

	protected function tearDown(): void
	{
		$this->delete_keys();

		parent::tearDown();
	}

	public function test_update_data_adds_config_text_and_removes_config()
	{
		$this->config->set(self::CONFIG_KEY, '10,11');

		$steps = $this->migration->update_data();
		$this->assertSame('config_text.add', $steps[0][0]);
		$this->assertSame('config.remove', $steps[1][0]);
		$this->assertSame('custom', $steps[2][0]);

		$this->apply_update_data();

		$this->assertSame('10,11', $this->config_text->get(self::CONFIG_KEY));
		$this->assertNull($this->get_config(self::CONFIG_KEY));
	}

	public function test_update_data_normalizes_default_zero()
	{
		$this->config->set(self::CONFIG_KEY, '0');

		$this->apply_update_data();

		$this->assertSame('', $this->config_text->get(self::CONFIG_KEY));
		$this->assertNull($this->get_config(self::CONFIG_KEY));
	}

	public function test_update_data_does_not_overwrite_existing_config_text()
	{
		$this->config->set(self::CONFIG_KEY, '10,11');
		$this->config_text->set(self::CONFIG_KEY, '20,21');

		$this->apply_update_data();

		$this->assertSame('20,21', $this->config_text->get(self::CONFIG_KEY));
		$this->assertNull($this->get_config(self::CONFIG_KEY));
	}

	public function test_fill_post_forum_backfills_and_removes_orphans()
	{
		$posts_table = $this->table_prefix . 'posts';
		$table = $this->table_prefix . 'postsmerging';

		$this->db->sql_query('DELETE FROM ' . $posts_table);
		$this->db->sql_query('DELETE FROM ' . $table);

		$post_ids = [];
		foreach ([[5, 7], [6, 8], [7, 9]] as $row)
		{
			$this->db->sql_query('INSERT INTO ' . $posts_table . ' ' . $this->db->sql_build_array('INSERT', [
				'post_text'	=> 'Post',
				'topic_id'	=> $row[0],
				'forum_id'	=> $row[1],
			]));
			$post_ids[] = (int) $this->db->sql_last_inserted_id();
		}

		$orphan_id = end($post_ids) + 1000;

		$this->db->sql_multi_insert($table, [
			['post_id' => $post_ids[0], 'post_created' => 111],
			['post_id' => $post_ids[1], 'post_created' => 222],
			['post_id' => $post_ids[2], 'post_created' => 333],
			['post_id' => $orphan_id, 'post_created' => 444],
		]);

		$this->run_fill_post_forum();

		$rows = $this->get_merging_rows();
		$this->assertCount(3, $rows);
		$this->assertSame(5, (int) $rows[$post_ids[0]]['topic_id']);
		$this->assertSame(7, (int) $rows[$post_ids[0]]['forum_id']);
		$this->assertSame(6, (int) $rows[$post_ids[1]]['topic_id']);
		$this->assertSame(8, (int) $rows[$post_ids[1]]['forum_id']);
		$this->assertSame(7, (int) $rows[$post_ids[2]]['topic_id']);
		$this->assertSame(9, (int) $rows[$post_ids[2]]['forum_id']);
		$this->assertArrayNotHasKey($orphan_id, $rows);

		// Re-running the whole step keeps the same result.
		$this->run_fill_post_forum();

		$rows = $this->get_merging_rows();
		$this->assertCount(3, $rows);
		$this->assertSame(5, (int) $rows[$post_ids[0]]['topic_id']);
		$this->assertSame(7, (int) $rows[$post_ids[0]]['forum_id']);
		$this->assertSame(6, (int) $rows[$post_ids[1]]['topic_id']);
		$this->assertSame(8, (int) $rows[$post_ids[1]]['forum_id']);
		$this->assertSame(7, (int) $rows[$post_ids[2]]['topic_id']);
		$this->assertSame(9, (int) $rows[$post_ids[2]]['forum_id']);
		$this->assertArrayNotHasKey($orphan_id, $rows);
	}

	protected function run_fill_post_forum()
	{
		$state = null;
		$steps = 0;
		do
		{
			$state = $this->migration->fill_post_forum(2, $state);
		}
		while (is_array($state) && ++$steps < 10);
	}

	protected function apply_update_data()
	{
		$config_tool = new \phpbb\db\migration\tool\config($this->config);
		$config_text_tool = new \phpbb\db\migration\tool\config_text($this->config_text);

		foreach ($this->migration->update_data() as $step)
		{
			if ($step[0] === 'custom')
			{
				continue;
			}

			list($class, $method) = explode('.', $step[0], 2);
			$tool = ($class === 'config') ? $config_tool : $config_text_tool;

			call_user_func_array([$tool, $method], $step[1]);
		}
	}

	protected function delete_keys()
	{
		$this->config->delete(self::CONFIG_KEY);
		$this->config_text->delete(self::CONFIG_KEY);
	}

	protected function get_config($name)
	{
		$sql = 'SELECT config_value
			FROM ' . CONFIG_TABLE . "
			WHERE config_name = '" . $this->db->sql_escape($name) . "'";
		$result = $this->db->sql_query_limit($sql, 1);
		$value = $this->db->sql_fetchfield('config_value');
		$this->db->sql_freeresult($result);

		return ($value === false) ? null : (string) $value;
	}

	protected function get_merging_rows()
	{
		$sql = 'SELECT post_id, post_created, topic_id, forum_id
			FROM ' . $this->table_prefix . 'postsmerging
			ORDER BY post_id ASC';
		$result = $this->db->sql_query($sql);
		$rows = [];
		while ($row = $this->db->sql_fetchrow($result))
		{
			$rows[(int) $row['post_id']] = $row;
		}
		$this->db->sql_freeresult($result);

		return $rows;
	}
}
