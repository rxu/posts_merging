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

class migration_v_3_1_1_test extends \phpbb_database_test_case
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

	/** @var \rxu\postsmerging\migrations\v_3_1_1 */
	protected $migration;

	/** @var string */
	protected $table_prefix;

	/** @var mixed */
	protected $previous_container;

	protected function setUp(): void
	{
		global $table_prefix, $phpbb_root_path, $phpEx, $phpbb_container;

		parent::setUp();

		$this->previous_container = $phpbb_container;
		$phpbb_container = null;
		$this->table_prefix = $table_prefix;
		$this->db = $this->new_dbal();
		$this->db_tools = (new \phpbb\db\tools\factory())->get($this->db);
		$this->migration = new \rxu\postsmerging\migrations\v_3_1_1(
			new \phpbb\config\config(['default_lang' => 'en']),
			$this->db,
			$this->db_tools,
			$phpbb_root_path,
			$phpEx,
			$table_prefix
		);

		$this->delete_test_module();
	}

	protected function tearDown(): void
	{
		global $phpbb_container;

		$this->delete_test_module();
		$phpbb_container = $this->previous_container;

		parent::tearDown();
	}

	public function test_rename_and_restore_settings_mode()
	{
		$module_id = $this->insert_test_module('ACP_POSTS_MERGING_SETTINGS');

		$this->migration->rename_settings_mode();
		$this->assertSame('SETTINGS', $this->get_module_langname($module_id));

		// Re-running the update must not change anything.
		$this->migration->rename_settings_mode();
		$this->assertSame('SETTINGS', $this->get_module_langname($module_id));

		$this->migration->restore_settings_mode_name();
		$this->assertSame('ACP_POSTS_MERGING_SETTINGS', $this->get_module_langname($module_id));
	}

	protected function insert_test_module($langname)
	{
		$sql = 'INSERT INTO ' . MODULES_TABLE . ' ' . $this->db->sql_build_array('INSERT', [
			'module_class'		=> 'acp',
			'module_basename'	=> '\rxu\postsmerging\acp\posts_merging_module',
			'module_langname'	=> $langname,
			'module_mode'		=> 'config_posts_merging',
			'module_auth'		=> '',
			'parent_id'			=> 0,
			'left_id'			=> 0,
			'right_id'			=> 0,
			'module_enabled'	=> 1,
			'module_display'	=> 1,
		]);
		$this->db->sql_query($sql);

		return (int) $this->db->sql_last_inserted_id();
	}

	protected function get_module_langname($module_id)
	{
		$sql = 'SELECT module_langname
			FROM ' . MODULES_TABLE . '
			WHERE module_id = ' . (int) $module_id;
		$result = $this->db->sql_query_limit($sql, 1);
		$langname = $this->db->sql_fetchfield('module_langname');
		$this->db->sql_freeresult($result);

		return $langname;
	}

	protected function delete_test_module()
	{
		$sql = 'DELETE FROM ' . MODULES_TABLE . "
			WHERE module_class = 'acp'
				AND module_basename = '" . $this->db->sql_escape('\rxu\postsmerging\acp\posts_merging_module') . "'
				AND module_mode = 'config_posts_merging'";
		$this->db->sql_query($sql);
	}
}
