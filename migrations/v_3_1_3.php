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
 * Store the topic and forum of merged posts and move the excluded forums
 * list to config_text.
 *
 * The stored topic and forum IDs let core clean the extension table when a
 * forum is deleted and keep it in sync when topics or posts are moved. They
 * are filled from the posts table for existing rows, which also removes
 * rows whose posts no longer exist.
 */
class v_3_1_3 extends \phpbb\db\migration\migration
{
	const CONFIG_KEY = 'postsmerging_excluded_forums';

	public static function depends_on()
	{
		return ['\rxu\postsmerging\migrations\v_3_1_2'];
	}

	public function update_schema()
	{
		return [
			'add_columns' => [
				$this->table_prefix . 'postsmerging' => [
					'topic_id'	=> ['UINT', 0],
					'forum_id'	=> ['UINT', 0],
				],
			],
			'add_index' => [
				$this->table_prefix . 'postsmerging' => [
					'topic_id'	=> ['topic_id'],
					'forum_id'	=> ['forum_id'],
				],
			],
		];
	}

	public function revert_schema()
	{
		return [
			'drop_keys' => [
				$this->table_prefix . 'postsmerging' => ['topic_id', 'forum_id'],
			],
			'drop_columns' => [
				$this->table_prefix . 'postsmerging' => ['topic_id', 'forum_id'],
			],
		];
	}

	public function update_data()
	{
		$value = isset($this->config[self::CONFIG_KEY]) ? (string) $this->config[self::CONFIG_KEY] : '';

		// The default value added by v_3_0_1 is 0, which means "no forums".
		if ($value === '0')
		{
			$value = '';
		}

		return [
			['config_text.add', [self::CONFIG_KEY, $value]],
			['config.remove', [self::CONFIG_KEY]],
			['custom', [[$this, 'fill_post_forum'], [500]]],
		];
	}

	/**
	 * Fill the stored topic and forum IDs from the posts table.
	 *
	 * Rows whose posts no longer exist are removed, so historical orphan
	 * rows are cleaned up as well. The step is batched and can be re-run.
	 *
	 * @param int        $batch_size Number of rows to process per step
	 * @param array|bool $state      Migration state from the previous step
	 *
	 * @return array|bool
	 */
	public function fill_post_forum($batch_size, $state = null)
	{
		$batch_size = (int) $batch_size;
		$last_id = (is_array($state) && isset($state['last_post_id'])) ? (int) $state['last_post_id'] : 0;

		$table = $this->table_prefix . 'postsmerging';
		$posts_table = $this->table_prefix . 'posts';

		$sql = 'SELECT post_id FROM ' . $table . '
			WHERE post_id > ' . $last_id . '
			ORDER BY post_id ASC';
		$result = $this->db->sql_query_limit($sql, $batch_size);
		$post_ids = [];

		while ($row = $this->db->sql_fetchrow($result))
		{
			$post_ids[] = (int) $row['post_id'];
		}
		$this->db->sql_freeresult($result);

		if (!count($post_ids))
		{
			return true;
		}

		$last_id = max($post_ids);

		// Fill the IDs from the posts table; 0 marks a post that is gone.
		$sql = 'UPDATE ' . $table . '
			SET topic_id = COALESCE((SELECT p.topic_id FROM ' . $posts_table . ' p WHERE p.post_id = ' . $table . '.post_id), 0),
				forum_id = COALESCE((SELECT p.forum_id FROM ' . $posts_table . ' p WHERE p.post_id = ' . $table . '.post_id), 0)
			WHERE ' . $this->db->sql_in_set('post_id', $post_ids);
		$this->db->sql_query($sql);

		// Remove rows whose posts no longer exist.
		$sql = 'DELETE FROM ' . $table . '
			WHERE ' . $this->db->sql_in_set('post_id', $post_ids) . '
				AND topic_id = 0';
		$this->db->sql_query($sql);

		return ['last_post_id' => $last_id];
	}
}
