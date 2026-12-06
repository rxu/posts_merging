<?php
/**
 *
 * Posts Merging extension for the phpBB Forum Software package.
 *
 * @copyright (c) 2020, rxu, https://www.phpbbguru.net
 * @license GNU General Public License, version 2 (GPL-2.0)
 *
 */

namespace rxu\postsmerging\tests\unit;

class migration_v_3_1_2_test extends \phpbb_database_test_case
{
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

	/** @var \phpbb\db\tools\tools_interface */
	protected $db_tools;

	/** @var \phpbb\config\db */
	protected $config;

	/** @var \phpbb\config\db_text */
	protected $config_text;

	/** @var \rxu\postsmerging\migrations\v_3_1_2 */
	protected $migration;

	/** @var string */
	protected $table_prefix;

	protected function setUp(): void
	{
		global $table_prefix, $phpbb_root_path, $phpEx;

		parent::setUp();

		$this->table_prefix = $table_prefix;
		$this->db = $this->new_dbal();
		$this->db_tools = (new \phpbb\db\tools\factory())->get($this->db);
		$this->config = new \phpbb\config\db($this->db, new \phpbb\cache\driver\dummy(), CONFIG_TABLE);
		$this->config_text = new \phpbb\config\db_text($this->db, CONFIG_TEXT_TABLE);
		$this->migration = new \rxu\postsmerging\migrations\v_3_1_2(
			$this->config,
			$this->db,
			$this->db_tools,
			$phpbb_root_path,
			$phpEx,
			$table_prefix
		);

		$container = $this->createMock(\Symfony\Component\DependencyInjection\ContainerInterface::class);
		$container->method('get')
			->with('config_text')
			->willReturn($this->config_text);
		$this->migration->setContainer($container);

		$this->delete_keys();
	}

	protected function tearDown(): void
	{
		$this->delete_keys();

		parent::tearDown();
	}

	public function test_move_topics_to_config_text()
	{
		$this->config->set('postsmerging_excluded_topics', '10,11');

		$this->assertTrue($this->migration->move_topics_to_config_text());
		$this->assertSame('10,11', $this->config_text->get('postsmerging_excluded_topics'));
		$this->assertNull($this->get_config('postsmerging_excluded_topics'));
	}

	public function test_move_normalizes_default_zero()
	{
		$this->config->set('postsmerging_excluded_topics', '0');

		$this->assertTrue($this->migration->move_topics_to_config_text());
		$this->assertSame('', $this->config_text->get('postsmerging_excluded_topics'));
		$this->assertNull($this->get_config('postsmerging_excluded_topics'));
	}

	public function test_move_does_not_overwrite_existing_config_text()
	{
		$this->config->set('postsmerging_excluded_topics', '10,11');
		$this->config_text->set('postsmerging_excluded_topics', '20,21');

		$this->assertTrue($this->migration->move_topics_to_config_text());
		$this->assertSame('20,21', $this->config_text->get('postsmerging_excluded_topics'));
		$this->assertNull($this->get_config('postsmerging_excluded_topics'));
	}

	public function test_restore_topics_to_config()
	{
		$this->config_text->set('postsmerging_excluded_topics', '10,11');

		$this->assertTrue($this->migration->restore_topics_to_config());
		$this->assertSame('10,11', $this->get_config('postsmerging_excluded_topics'));
		$this->assertNull($this->config_text->get('postsmerging_excluded_topics'));

		// Restoring twice must not fail or create an empty config row.
		$this->assertTrue($this->migration->restore_topics_to_config());
		$this->assertSame('10,11', $this->get_config('postsmerging_excluded_topics'));
	}

	protected function delete_keys()
	{
		$this->config->delete('postsmerging_excluded_topics');
		$this->config_text->delete('postsmerging_excluded_topics');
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
}
