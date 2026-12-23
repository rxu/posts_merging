<?php
/**
 *
 * Posts Merging extension for the phpBB Forum Software package.
 *
 * @copyright (c) 2026, rxu, https://www.phpbbguru.net
 * @license GNU General Public License, version 2 (GPL-2.0)
 *
 */

namespace rxu\postsmerging\migrations;

/**
 * Migrate legacy 2.x data and settings to the 3.0 identifiers.
 *
 * The legacy posts.post_created column is intentionally left in place.
 * The old extension's purge (or a later manual cleanup) is responsible
 * for dropping it, after the data has been copied here.
 */
class v_3_0_1 extends \phpbb\db\migration\migration
{
	public static function depends_on()
	{
		return ['\rxu\postsmerging\migrations\v_3_0_0'];
	}

	public function update_data()
	{
		$interval = isset($this->config['merge_interval']) ? $this->config['merge_interval'] : 3;
		$excluded_forums = isset($this->config['merge_no_forums']) ? $this->config['merge_no_forums'] : 0;
		$excluded_topics = isset($this->config['merge_no_topics']) ? $this->config['merge_no_topics'] : 0;

		return [
			// Add new configs, preserving the old values when present.
			['config.add', ['postsmerging_interval', $interval]],
			['config.add', ['postsmerging_excluded_forums', $excluded_forums]],
			['config.add', ['postsmerging_excluded_topics', $excluded_topics]],
			['config_text.add', ['postsmerging_separator_text', '{L_MERGE_SEPARATOR}']],

			// Copy the legacy separator text.
			['custom', [[$this, 'copy_legacy_config_text']]],

			// Add new permissions.
			['permission.add', ['u_posts_merging', true]],
			['permission.add', ['u_posts_merging_ignore', true]],
			['if', [
				['permission.role_exists', ['ROLE_USER_FULL']],
				['permission.permission_set', ['ROLE_USER_FULL', 'u_posts_merging']],
			]],
			['if', [
				['permission.role_exists', ['ROLE_USER_STANDARD']],
				['permission.permission_set', ['ROLE_USER_STANDARD', 'u_posts_merging']],
			]],
			['if', [
				['permission.role_exists', ['ROLE_USER_FULL']],
				['permission.permission_set', ['ROLE_USER_FULL', 'u_posts_merging_ignore']],
			]],
			['if', [
				['permission.role_exists', ['ROLE_USER_STANDARD']],
				['permission.permission_set', ['ROLE_USER_STANDARD', 'u_posts_merging_ignore']],
			]],

			// Copy legacy ACL assignments and post data.
			['custom', [[$this, 'copy_legacy_acl']]],
			['custom', [[$this, 'copy_legacy_post_created'], [500]]],

			// Add the ACP module last, so an interrupted copy can be re-run
			// without hitting a "module already exists" error.
			['module.add', ['acp', 'ACP_CAT_DOT_MODS', 'ACP_POSTS_MERGING_SETTINGS']],
			['module.add', ['acp', 'ACP_POSTS_MERGING_SETTINGS', [
					'module_basename'	=> '\rxu\postsmerging\acp\posts_merging_module',
					'module_langname'	=> 'ACP_POSTS_MERGING_SETTINGS',
					'module_mode'		=> 'config_posts_merging',
					'module_auth'		=> 'ext_rxu/postsmerging && acl_a_board',
			]]],
		];
	}

	/**
	 * Copy the legacy separator text to the new config_text name.
	 *
	 * The config_text.add step above guarantees that the new row exists.
	 *
	 * @return bool
	 */
	public function copy_legacy_config_text()
	{
		$old_name = 'posts_merging_separator_text';
		$new_name = 'postsmerging_separator_text';

		$sql = 'SELECT config_value
			FROM ' . CONFIG_TEXT_TABLE . "
			WHERE config_name = '" . $this->db->sql_escape($old_name) . "'";
		$result = $this->db->sql_query_limit($sql, 1);
		$row = $this->db->sql_fetchrow($result);
		$this->db->sql_freeresult($result);

		if ($row === false)
		{
			return true;
		}

		$sql = 'UPDATE ' . CONFIG_TEXT_TABLE . "
			SET config_value = '" . $this->db->sql_escape($row['config_value']) . "'
			WHERE config_name = '" . $this->db->sql_escape($new_name) . "'";
		$this->db->sql_query($sql);

		return true;
	}

	/**
	 * Copy legacy permission assignments to the new permissions.
	 *
	 * @return bool
	 */
	public function copy_legacy_acl()
	{
		$permission_map = [
			'u_postsmerging'		=> 'u_posts_merging',
			'u_postsmerging_ignore'	=> 'u_posts_merging_ignore',
		];

		foreach ($permission_map as $old_permission => $new_permission)
		{
			$old_id = $this->get_auth_option_id($old_permission);
			$new_id = $this->get_auth_option_id($new_permission);

			if (!$old_id)
			{
				continue;
			}

			// The 2.x settings replace the defaults set above: a role without a row had "No"
			$this->db->sql_query('DELETE FROM ' . ACL_ROLES_DATA_TABLE . ' WHERE auth_option_id = ' . (int) $new_id);
			$this->copy_acl_roles($old_id, $new_id);
			$this->copy_acl_groups($old_id, $new_id);
			$this->copy_acl_users($old_id, $new_id);
		}

		$this->clear_acl_cache();

		return true;
	}

	/**
	 * Copy legacy post_created values to the new table in batches.
	 *
	 * @param int        $batch_size Number of rows to process per step
	 * @param array|bool $state      Migration state from the previous step
	 *
	 * @return array|bool
	 */
	public function copy_legacy_post_created($batch_size, $state = null)
	{
		$posts_table = $this->table_prefix . 'posts';
		$table = $this->table_prefix . 'postsmerging';

		// Fresh 3.3 installations do not have the legacy column.
		if (!$this->db_tools->sql_column_exists($posts_table, 'post_created'))
		{
			return true;
		}

		$batch_size = (int) $batch_size;
		$last_id = (is_array($state) && isset($state['last_post_id'])) ? (int) $state['last_post_id'] : 0;

		$sql = 'SELECT post_id, post_created
			FROM ' . $posts_table . '
			WHERE post_created > 0
				AND post_id > ' . $last_id . '
			ORDER BY post_id ASC';
		$result = $this->db->sql_query_limit($sql, $batch_size);

		$rows = [];
		while ($row = $this->db->sql_fetchrow($result))
		{
			$rows[(int) $row['post_id']] = [
				'post_id'		=> (int) $row['post_id'],
				'post_created'	=> (int) $row['post_created'],
			];
		}
		$this->db->sql_freeresult($result);

		if (!count($rows))
		{
			return true;
		}

		$last_id = max(array_keys($rows));

		// Make the step idempotent in case it is re-run after an interruption.
		$sql = 'SELECT post_id
			FROM ' . $table . '
			WHERE ' . $this->db->sql_in_set('post_id', array_keys($rows));
		$result = $this->db->sql_query($sql);
		while ($row = $this->db->sql_fetchrow($result))
		{
			unset($rows[(int) $row['post_id']]);
		}
		$this->db->sql_freeresult($result);

		if (count($rows))
		{
			$this->db->sql_multi_insert($table, array_values($rows));
		}

		return ['last_post_id' => $last_id];
	}

	/**
	 * Get the ACL option ID for a permission name.
	 *
	 * @param string $auth_option Permission name
	 *
	 * @return int
	 */
	protected function get_auth_option_id($auth_option)
	{
		$sql = 'SELECT auth_option_id
			FROM ' . ACL_OPTIONS_TABLE . "
			WHERE auth_option = '" . $this->db->sql_escape($auth_option) . "'";
		$result = $this->db->sql_query_limit($sql, 1);
		$auth_option_id = (int) $this->db->sql_fetchfield('auth_option_id');
		$this->db->sql_freeresult($result);

		return $auth_option_id;
	}

	/**
	 * Copy ACL role assignments.
	 *
	 * @param int $old_id Old ACL option ID
	 * @param int $new_id New ACL option ID
	 *
	 * @return void
	 */
	protected function copy_acl_roles($old_id, $new_id)
	{
		$old_rows = [];
		$sql = 'SELECT role_id, auth_setting
			FROM ' . ACL_ROLES_DATA_TABLE . '
			WHERE auth_option_id = ' . (int) $old_id;
		$result = $this->db->sql_query($sql);
		while ($row = $this->db->sql_fetchrow($result))
		{
			$old_rows[(int) $row['role_id']] = (int) $row['auth_setting'];
		}
		$this->db->sql_freeresult($result);

		if (!count($old_rows))
		{
			return;
		}

		$new_rows = [];
		$sql = 'SELECT role_id, auth_setting
			FROM ' . ACL_ROLES_DATA_TABLE . '
			WHERE auth_option_id = ' . (int) $new_id;
		$result = $this->db->sql_query($sql);
		while ($row = $this->db->sql_fetchrow($result))
		{
			$new_rows[(int) $row['role_id']] = (int) $row['auth_setting'];
		}
		$this->db->sql_freeresult($result);

		$insert_rows = [];
		foreach ($old_rows as $role_id => $auth_setting)
		{
			if (isset($new_rows[$role_id]))
			{
				if ($new_rows[$role_id] !== $auth_setting)
				{
					$sql = 'UPDATE ' . ACL_ROLES_DATA_TABLE . '
						SET auth_setting = ' . (int) $auth_setting . '
						WHERE role_id = ' . (int) $role_id . '
							AND auth_option_id = ' . (int) $new_id;
					$this->db->sql_query($sql);
				}
			}
			else
			{
				$insert_rows[] = [
					'role_id'			=> (int) $role_id,
					'auth_option_id'	=> (int) $new_id,
					'auth_setting'		=> (int) $auth_setting,
				];
			}
		}

		$this->insert_acl_rows(ACL_ROLES_DATA_TABLE, $insert_rows);
	}

	/**
	 * Copy ACL group assignments.
	 *
	 * @param int $old_id Old ACL option ID
	 * @param int $new_id New ACL option ID
	 *
	 * @return void
	 */
	protected function copy_acl_groups($old_id, $new_id)
	{
		$old_rows = [];
		$sql = 'SELECT group_id, forum_id, auth_setting
			FROM ' . ACL_GROUPS_TABLE . '
			WHERE auth_option_id = ' . (int) $old_id;
		$result = $this->db->sql_query($sql);
		while ($row = $this->db->sql_fetchrow($result))
		{
			$old_rows[(int) $row['group_id'] . ':' . (int) $row['forum_id']] = [
				'group_id'		=> (int) $row['group_id'],
				'forum_id'		=> (int) $row['forum_id'],
				'auth_setting'	=> (int) $row['auth_setting'],
			];
		}
		$this->db->sql_freeresult($result);

		if (!count($old_rows))
		{
			return;
		}

		$new_rows = [];
		$sql = 'SELECT group_id, forum_id, auth_setting
			FROM ' . ACL_GROUPS_TABLE . '
			WHERE auth_option_id = ' . (int) $new_id;
		$result = $this->db->sql_query($sql);
		while ($row = $this->db->sql_fetchrow($result))
		{
			$new_rows[(int) $row['group_id'] . ':' . (int) $row['forum_id']] = (int) $row['auth_setting'];
		}
		$this->db->sql_freeresult($result);

		$insert_rows = [];
		foreach ($old_rows as $key => $row)
		{
			if (isset($new_rows[$key]))
			{
				if ($new_rows[$key] !== $row['auth_setting'])
				{
					$sql = 'UPDATE ' . ACL_GROUPS_TABLE . '
						SET auth_setting = ' . (int) $row['auth_setting'] . '
						WHERE group_id = ' . (int) $row['group_id'] . '
							AND forum_id = ' . (int) $row['forum_id'] . '
							AND auth_option_id = ' . (int) $new_id;
					$this->db->sql_query($sql);
				}
			}
			else
			{
				$insert_rows[] = [
					'group_id'			=> (int) $row['group_id'],
					'forum_id'			=> (int) $row['forum_id'],
					'auth_option_id'	=> (int) $new_id,
					'auth_setting'		=> (int) $row['auth_setting'],
				];
			}
		}

		$this->insert_acl_rows(ACL_GROUPS_TABLE, $insert_rows);
	}

	/**
	 * Copy ACL user assignments.
	 *
	 * @param int $old_id Old ACL option ID
	 * @param int $new_id New ACL option ID
	 *
	 * @return void
	 */
	protected function copy_acl_users($old_id, $new_id)
	{
		$old_rows = [];
		$sql = 'SELECT user_id, forum_id, auth_setting
			FROM ' . ACL_USERS_TABLE . '
			WHERE auth_option_id = ' . (int) $old_id;
		$result = $this->db->sql_query($sql);
		while ($row = $this->db->sql_fetchrow($result))
		{
			$old_rows[(int) $row['user_id'] . ':' . (int) $row['forum_id']] = [
				'user_id'		=> (int) $row['user_id'],
				'forum_id'		=> (int) $row['forum_id'],
				'auth_setting'	=> (int) $row['auth_setting'],
			];
		}
		$this->db->sql_freeresult($result);

		if (!count($old_rows))
		{
			return;
		}

		$new_rows = [];
		$sql = 'SELECT user_id, forum_id, auth_setting
			FROM ' . ACL_USERS_TABLE . '
			WHERE auth_option_id = ' . (int) $new_id;
		$result = $this->db->sql_query($sql);
		while ($row = $this->db->sql_fetchrow($result))
		{
			$new_rows[(int) $row['user_id'] . ':' . (int) $row['forum_id']] = (int) $row['auth_setting'];
		}
		$this->db->sql_freeresult($result);

		$insert_rows = [];
		foreach ($old_rows as $key => $row)
		{
			if (isset($new_rows[$key]))
			{
				if ($new_rows[$key] !== $row['auth_setting'])
				{
					$sql = 'UPDATE ' . ACL_USERS_TABLE . '
						SET auth_setting = ' . (int) $row['auth_setting'] . '
						WHERE user_id = ' . (int) $row['user_id'] . '
							AND forum_id = ' . (int) $row['forum_id'] . '
							AND auth_option_id = ' . (int) $new_id;
					$this->db->sql_query($sql);
				}
			}
			else
			{
				$insert_rows[] = [
					'user_id'			=> (int) $row['user_id'],
					'forum_id'			=> (int) $row['forum_id'],
					'auth_option_id'	=> (int) $new_id,
					'auth_setting'		=> (int) $row['auth_setting'],
				];
			}
		}

		$this->insert_acl_rows(ACL_USERS_TABLE, $insert_rows);
	}

	/**
	 * Insert ACL rows in chunks.
	 *
	 * @param string $table ACL table name
	 * @param array  $rows  Rows to insert
	 *
	 * @return void
	 */
	protected function insert_acl_rows($table, array $rows)
	{
		foreach (array_chunk($rows, 500) as $chunk)
		{
			$this->db->sql_multi_insert($table, $chunk);
		}
	}

	/**
	 * Clear the ACL cache after copying assignments.
	 *
	 * @return void
	 */
	protected function clear_acl_cache()
	{
		global $phpbb_container;

		if (isset($phpbb_container) && $phpbb_container->has('auth'))
		{
			$phpbb_container->get('auth')->acl_clear_prefetch();
		}
	}
}
