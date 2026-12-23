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

class migration_v_3_0_1_test extends \phpbb_database_test_case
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

	/** @var \rxu\postsmerging\migrations\v_3_0_1 */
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
		$this->migration = new \rxu\postsmerging\migrations\v_3_0_1(
			new \phpbb\config\config([]),
			$this->db,
			$this->db_tools,
			$phpbb_root_path,
			$phpEx,
			$table_prefix,
			[]
		);
	}

	protected function tearDown(): void
	{
		global $phpbb_container;

		$phpbb_container = $this->previous_container;

		if ($this->db_tools && $this->db_tools->sql_column_exists($this->table_prefix . 'posts', 'post_created'))
		{
			$this->db_tools->sql_column_remove($this->table_prefix . 'posts', 'post_created');
		}

		parent::tearDown();
	}

	public function test_copy_legacy_config_text()
	{
		$old_name = 'posts_merging_separator_text';
		$new_name = 'postsmerging_separator_text';

		$this->delete_config_text([$old_name, $new_name]);
		$this->db->sql_multi_insert(CONFIG_TEXT_TABLE, [
			['config_name' => $old_name, 'config_value' => 'Legacy separator'],
			['config_name' => $new_name, 'config_value' => '{L_MERGE_SEPARATOR}'],
		]);

		$this->migration->copy_legacy_config_text();

		$this->assertSame('Legacy separator', $this->get_config_text($new_name));

		// Without a legacy row the new value must stay untouched.
		$this->delete_config_text([$old_name]);
		$this->assertTrue($this->migration->copy_legacy_config_text());
		$this->assertSame('Legacy separator', $this->get_config_text($new_name));
	}

	public function test_copy_legacy_post_created_is_batched_and_idempotent()
	{
		$posts_table = $this->table_prefix . 'posts';
		if (!$this->db_tools->sql_column_exists($posts_table, 'post_created'))
		{
			$this->db_tools->sql_column_add($posts_table, 'post_created', ['TIMESTAMP', 0]);
		}

		$this->db->sql_query('DELETE FROM ' . $posts_table);
		$this->db->sql_query('DELETE FROM ' . $this->table_prefix . 'postsmerging');

		$post_ids = [];
		foreach ([111, 222, 333, 0] as $post_created)
		{
			$this->db->sql_query('INSERT INTO ' . $posts_table . ' ' . $this->db->sql_build_array('INSERT', [
				'post_text'		=> 'Post ' . $post_created,
				'post_created'	=> $post_created,
			]));
			$post_ids[] = (int) $this->db->sql_last_inserted_id();
		}

		$this->assertSame(['last_post_id' => $post_ids[1]], $this->migration->copy_legacy_post_created(2));
		$this->assertSame(['last_post_id' => $post_ids[2]], $this->migration->copy_legacy_post_created(2, ['last_post_id' => $post_ids[1]]));

		$rows = $this->get_merging_rows();
		$this->assertCount(3, $rows);
		$this->assertSame(111, (int) $rows[$post_ids[0]]['post_created']);
		$this->assertSame(222, (int) $rows[$post_ids[1]]['post_created']);
		$this->assertSame(333, (int) $rows[$post_ids[2]]['post_created']);
		$this->assertArrayNotHasKey($post_ids[3], $rows);

		// Re-running from scratch skips already copied posts.
		$this->assertSame(['last_post_id' => $post_ids[2]], $this->migration->copy_legacy_post_created(10));
		$this->assertCount(3, $this->get_merging_rows());
	}

	public function test_copy_legacy_acl_updates_and_inserts_assignments()
	{
		$old_option = 'u_postsmerging';
		$new_option = 'u_posts_merging';
		$this->delete_acl_options_by_name([$old_option, $new_option]);

		$this->db->sql_query('INSERT INTO ' . ACL_OPTIONS_TABLE . ' ' . $this->db->sql_build_array('INSERT', [
			'auth_option'	=> $old_option,
			'is_global'		=> 1,
			'is_local'		=> 1,
		]));
		$old_id = (int) $this->db->sql_last_inserted_id();

		$this->db->sql_query('INSERT INTO ' . ACL_OPTIONS_TABLE . ' ' . $this->db->sql_build_array('INSERT', [
			'auth_option'	=> $new_option,
			'is_global'		=> 1,
			'is_local'		=> 1,
		]));
		$new_id = (int) $this->db->sql_last_inserted_id();

		$this->db->sql_multi_insert(ACL_ROLES_DATA_TABLE, [
			['role_id' => 1, 'auth_option_id' => $old_id, 'auth_setting' => 1],
			['role_id' => 2, 'auth_option_id' => $old_id, 'auth_setting' => 0],
			['role_id' => 1, 'auth_option_id' => $new_id, 'auth_setting' => 0],
			['role_id' => 3, 'auth_option_id' => $new_id, 'auth_setting' => 1],
		]);
		$this->db->sql_multi_insert(ACL_GROUPS_TABLE, [
			['group_id' => 1, 'forum_id' => 2, 'auth_option_id' => $old_id, 'auth_setting' => 1],
			['group_id' => 2, 'forum_id' => 0, 'auth_option_id' => $old_id, 'auth_setting' => 1],
			['group_id' => 1, 'forum_id' => 2, 'auth_option_id' => $new_id, 'auth_setting' => 0],
		]);
		$this->db->sql_multi_insert(ACL_USERS_TABLE, [
			['user_id' => 2, 'forum_id' => 0, 'auth_option_id' => $old_id, 'auth_setting' => 1],
			['user_id' => 3, 'forum_id' => 0, 'auth_option_id' => $new_id, 'auth_setting' => 1],
		]);

		$this->migration->copy_legacy_acl();

		$roles = $this->get_acl_settings(ACL_ROLES_DATA_TABLE, 'role_id', $new_id);
		$this->assertSame(1, $roles[1]);
		$this->assertSame(0, $roles[2]);
		// Role 3 had no row in 2.x, so its default row must not survive.
		$this->assertArrayNotHasKey(3, $roles);

		$groups = $this->get_acl_settings(ACL_GROUPS_TABLE, 'group_id', $new_id, 'forum_id');
		$this->assertSame(1, $groups['1:2']);
		$this->assertSame(1, $groups['2:0']);

		$users = $this->get_acl_settings(ACL_USERS_TABLE, 'user_id', $new_id, 'forum_id');
		$this->assertSame(1, $users['2:0']);
		$this->assertSame(1, $users['3:0']);
	}

	public function test_copy_legacy_acl_keeps_role_defaults_without_legacy_permissions()
	{
		$new_options = ['u_posts_merging', 'u_posts_merging_ignore'];
		$this->delete_acl_options_by_name(['u_postsmerging', 'u_postsmerging_ignore', 'u_posts_merging', 'u_posts_merging_ignore']);

		$new_ids = [];
		foreach ($new_options as $option)
		{
			$this->db->sql_query('INSERT INTO ' . ACL_OPTIONS_TABLE . ' ' . $this->db->sql_build_array('INSERT', [
				'auth_option'	=> $option,
				'is_global'		=> 1,
				'is_local'		=> 1,
			]));
			$new_ids[] = (int) $this->db->sql_last_inserted_id();
		}

		$this->db->sql_multi_insert(ACL_ROLES_DATA_TABLE, [
			['role_id' => 1, 'auth_option_id' => $new_ids[0], 'auth_setting' => 1],
			['role_id' => 2, 'auth_option_id' => $new_ids[0], 'auth_setting' => 1],
			['role_id' => 1, 'auth_option_id' => $new_ids[1], 'auth_setting' => 1],
		]);

		$this->migration->copy_legacy_acl();

		$this->assertSame([1 => 1, 2 => 1], $this->get_acl_settings(ACL_ROLES_DATA_TABLE, 'role_id', $new_ids[0]));
		$this->assertSame([1 => 1], $this->get_acl_settings(ACL_ROLES_DATA_TABLE, 'role_id', $new_ids[1]));
	}

	public function test_update_data_guards_role_permission_sets()
	{
		$guarded = [];
		foreach ($this->migration->update_data() as $step)
		{
			if ($step[0] === 'permission.permission_set')
			{
				$this->fail('permission.permission_set must be guarded by permission.role_exists');
			}

			if ($step[0] !== 'if')
			{
				continue;
			}

			$condition = $step[1][0];
			$action = $step[1][1];
			$this->assertSame('permission.role_exists', $condition[0]);
			$this->assertSame('permission.permission_set', $action[0]);
			$guarded[$condition[1][0] . ':' . $action[1][1]] = true;
		}

		$this->assertSame([
			'ROLE_USER_FULL:u_posts_merging'			=> true,
			'ROLE_USER_STANDARD:u_posts_merging'		=> true,
			'ROLE_USER_FULL:u_posts_merging_ignore'		=> true,
			'ROLE_USER_STANDARD:u_posts_merging_ignore'	=> true,
		], $guarded);
	}

	protected function get_config_text($name)
	{
		$sql = 'SELECT config_value
			FROM ' . CONFIG_TEXT_TABLE . "
			WHERE config_name = '" . $this->db->sql_escape($name) . "'";
		$result = $this->db->sql_query($sql);
		$value = $this->db->sql_fetchfield('config_value');
		$this->db->sql_freeresult($result);

		return $value;
	}

	protected function delete_config_text(array $names)
	{
		$sql = 'DELETE FROM ' . CONFIG_TEXT_TABLE . '
			WHERE ' . $this->db->sql_in_set('config_name', $names);
		$this->db->sql_query($sql);
	}

	protected function get_merging_rows()
	{
		$sql = 'SELECT post_id, post_created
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

	protected function get_acl_settings($table, $id_column, $option_id, $second_column = null)
	{
		$sql = 'SELECT ' . $id_column . ', ' . ($second_column ? $second_column . ', ' : '') . 'auth_setting
			FROM ' . $table . '
			WHERE auth_option_id = ' . (int) $option_id . '
			ORDER BY ' . $id_column . ($second_column ? ', ' . $second_column : '') . ' ASC';
		$result = $this->db->sql_query($sql);
		$rows = [];
		while ($row = $this->db->sql_fetchrow($result))
		{
			$key = (string) $row[$id_column];
			if ($second_column)
			{
				$key .= ':' . $row[$second_column];
			}
			$rows[$key] = (int) $row['auth_setting'];
		}
		$this->db->sql_freeresult($result);

		return $rows;
	}

	protected function delete_acl_options_by_name(array $names)
	{
		$sql = 'SELECT auth_option_id
			FROM ' . ACL_OPTIONS_TABLE . '
			WHERE ' . $this->db->sql_in_set('auth_option', $names);
		$result = $this->db->sql_query($sql);
		$option_ids = [];
		while ($row = $this->db->sql_fetchrow($result))
		{
			$option_ids[] = (int) $row['auth_option_id'];
		}
		$this->db->sql_freeresult($result);

		if (!count($option_ids))
		{
			return;
		}

		$tables = [ACL_ROLES_DATA_TABLE, ACL_GROUPS_TABLE, ACL_USERS_TABLE];
		foreach ($tables as $table)
		{
			$sql = 'DELETE FROM ' . $table . '
				WHERE ' . $this->db->sql_in_set('auth_option_id', $option_ids);
			$this->db->sql_query($sql);
		}

		$sql = 'DELETE FROM ' . ACL_OPTIONS_TABLE . '
			WHERE ' . $this->db->sql_in_set('auth_option_id', $option_ids);
		$this->db->sql_query($sql);
	}
}
