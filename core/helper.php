<?php
/**
 *
 * Posts Merging extension for the phpBB Forum Software package.
 *
 * @copyright (c) 2026, rxu, https://www.phpbbguru.net
 * @license GNU General Public License, version 2 (GPL-2.0)
 *
 */

namespace rxu\postsmerging\core;

class helper
{
	/** @var \phpbb\db\driver\driver_interface */
	protected $db;

	/** @var \phpbb\auth\auth */
	protected $auth;

	/** @var string phpbb_root_path */
	protected $phpbb_root_path;

	/** @var string phpEx */
	protected $php_ext;

	/** @var string tables.postsmerging */
	protected $postsmerging_table;

	/** @var array */
	protected $excluded_forums = [];

	/** @var array */
	protected $excluded_topics = [];

	/**
	 * Constructor
	 *
	 * @param \phpbb\config\db_text             $config_text        Config text object
	 * @param \phpbb\db\driver\driver_interface $db                 DBAL object
	 * @param \phpbb\auth\auth                  $auth               Auth object
	 * @param string                            $phpbb_root_path    phpbb_root_path
	 * @param string                            $php_ext            phpEx
	 * @param string                            $postsmerging_table tables.postsmerging
	 */
	public function __construct(
		\phpbb\config\db_text $config_text,
		\phpbb\db\driver\driver_interface $db,
		\phpbb\auth\auth $auth,
		$phpbb_root_path,
		$php_ext,
		$postsmerging_table
	)
	{
		$this->db = $db;
		$this->auth = $auth;
		$this->phpbb_root_path = $phpbb_root_path;
		$this->php_ext = $php_ext;
		$this->postsmerging_table = $postsmerging_table;
		$this->excluded_forums = array_filter(array_map('intval', explode(',', (string) $config_text->get('postsmerging_excluded_forums'))));
		$this->excluded_topics = array_filter(array_map('intval', explode(',', (string) $config_text->get('postsmerging_excluded_topics'))));
	}

	/**
	 * Get forum/topic ids where posts merging is disabled
	 *
	 * @param array	$data	Array with forum & topic ids
	 *
	 * @return bool
	 */
	public function excluded_from_merge($data)
	{
		return (in_array((int) $data['forum_id'], $this->excluded_forums, true)
			|| in_array((int) $data['topic_id'], $this->excluded_topics, true));
	}

	/**
	 * Check whether the post shall be put to moderaton queue
	 *
	 * @param array	$data	Post data array
	 *
	 * @return bool
	 */
	public function post_needs_approval($data)
	{
		return ((!$this->auth->acl_get('f_noapprove', (int) $data['forum_id'])
			&& empty($data['force_approved_state'])) || (isset($data['force_approved_state'])
			&& !$data['force_approved_state']));
	}

	/**
	 * Get topic last post data
	 *
	 * @param array	$data	Post data array
	 *
	 * @return array $last_post_data Array with the last topic post data
	 */
	public function get_last_post_data($data)
	{
		$forum_id = (int) $data['forum_id'];
		$topic_id = (int) $data['topic_id'];
		$sql_array = [
			'SELECT' => 'f.enable_indexing, f.forum_id, p.bbcode_bitfield, p.bbcode_uid, pm.post_created,
				p.poster_id, p.post_edit_locked, p.post_id, p.post_subject, p.post_text,
				p.post_time, p.post_visibility, p.icon_id,
				t.topic_attachment, t.topic_first_post_id, t.topic_last_post_id, t.topic_id,
				t.topic_last_post_time, t.topic_posts_approved, t.topic_posts_unapproved,
				t.topic_posts_softdeleted, t.topic_status, t.topic_time_limit, t.topic_title,
				t.topic_type, t.topic_visibility',
			'FROM' => [FORUMS_TABLE => 'f', POSTS_TABLE => 'p', TOPICS_TABLE => 't'],
			'LEFT_JOIN'	=> [
				[
					'FROM'	=> [$this->postsmerging_table => 'pm'],
					'ON'	=> 'p.post_id = pm.post_id',
				],
			],
			'WHERE' => "p.post_id = t.topic_last_post_id
				AND t.topic_posts_unapproved = 0
				AND t.topic_id = $topic_id
				AND (f.forum_id = t.forum_id
					OR f.forum_id = $forum_id)",
		];

		$sql = $this->db->sql_build_query('SELECT', $sql_array);
		$result = $this->db->sql_query_limit($sql, 1);
		$last_post_data = $this->db->sql_fetchrow($result);
		$this->db->sql_freeresult($result);

		return $last_post_data;
	}

	/**
	 * Decode post text
	 *
	 * @param array	$data	Post data array
	 *
	 * @return string $text Decoded post text
	 */
	public function prepare_text_for_merge($data)
	{
		// Create message parser instance
		if (!class_exists('parse_message'))
		{
			include($this->phpbb_root_path . 'includes/message_parser.' . $this->php_ext);
		}
		$message_parser = new \parse_message();

		$text = (isset($data['post_text'])) ? $data['post_text'] : $data['message'];
		$message_parser->message = $text;

		// Decode message text properly
		$message_parser->decode_message($data['bbcode_uid']);
		$text = html_entity_decode($message_parser->message, ENT_COMPAT, 'UTF-8');

		return $text;
	}

	/**
	 * Parse post text for storage.
	 *
	 * This mirrors the regular posting flow and keeps the BBCode UID.
	 * generate_text_for_storage() discards the UID because phpBB 3.3 stores
	 * text as s9e XML and does not fill the legacy BBCode bitfield, while
	 * core only strips formatting from search result snippets when the post
	 * has a BBCode UID.
	 *
	 * @param string	$text				Post text in BBCode form
	 * @param string	$bbcode_uid			BBCode UID
	 * @param string	$bbcode_bitfield	BBCode bitfield
	 * @param bool		$allow_bbcode		Whether BBCode is allowed
	 * @param bool		$allow_urls			Whether URLs are allowed
	 * @param bool		$allow_smilies		Whether smilies are allowed
	 * @param bool		$allow_img			Whether the img BBCode is allowed
	 * @param bool		$allow_flash		Whether the flash BBCode is allowed
	 * @param bool		$allow_url_bbcode	Whether the url BBCode is allowed
	 *
	 * @return array Warning messages
	 */
	public function prepare_text_for_storage(&$text, &$bbcode_uid, &$bbcode_bitfield, $allow_bbcode, $allow_urls, $allow_smilies, $allow_img = true, $allow_flash = true, $allow_url_bbcode = true)
	{
		if (!class_exists('parse_message'))
		{
			include($this->phpbb_root_path . 'includes/message_parser.' . $this->php_ext);
		}

		$message_parser = new \parse_message($text);
		$message_parser->parse($allow_bbcode, $allow_urls, $allow_smilies, $allow_img, $allow_flash, true, $allow_url_bbcode);

		$text = $message_parser->message;
		$bbcode_uid = $message_parser->bbcode_uid;
		$bbcode_bitfield = $message_parser->bbcode_bitfield;

		return $message_parser->warn_msg;
	}

	/**
	 * Get time interval
	 *
	 * @param int	$old_time	Unix timestamp
	 * @param int	$new_time	Unix timestamp
	 *
	 * @return \DateInterval $interval Dateinterval object
	 */
	public function get_time_interval($old_time, $new_time)
	{
		$datetime_new = date_create('@' . $old_time);
		$datetime_old = date_create('@' . $new_time);
		$interval = date_diff($datetime_new, $datetime_old);

		return $interval;
	}

	/**
	 * Get Post attachments count
	 *
	 * @param int	$post_id	The post ID
	 *
	 * @return int $num_attachments Post attachments count
	 */
	public function count_post_attachments($post_id)
	{
		$sql = 'SELECT COUNT(*) as num_attachments
			FROM ' . ATTACHMENTS_TABLE . '
			WHERE post_msg_id = ' . (int) $post_id . '
				AND in_message = 0
			GROUP BY post_msg_id';
		$result = $this->db->sql_query($sql);
		$num_attachments = (int) $this->db->sql_fetchfield('num_attachments');
		$this->db->sql_freeresult($result);

		return ($num_attachments) ?: 0;
	}

	/**
	 * Store the original creation time of a merged post.
	 *
	 * @param int	$post_id		The post ID
	 * @param int	$post_created	Original post creation time
	 * @param int	$topic_id		The post topic ID
	 * @param int	$forum_id		The post forum ID
	 *
	 * @return void
	 */
	public function store_original_post_time($post_id, $post_created, $topic_id, $forum_id)
	{
		$sql = 'INSERT INTO ' . $this->postsmerging_table . ' ' . $this->db->sql_build_array('INSERT', [
			'post_id'		=> (int) $post_id,
			'post_created'	=> (int) $post_created,
			'topic_id'		=> (int) $topic_id,
			'forum_id'		=> (int) $forum_id,
		]);
		$this->db->sql_query($sql);
	}

	/**
	 * Delete stored original creation times for posts.
	 *
	 * @param array	$post_ids	Post IDs
	 *
	 * @return void
	 */
	public function delete_merged_post_times(array $post_ids)
	{
		$post_ids = array_filter(array_map('intval', $post_ids));

		if (!count($post_ids))
		{
			return;
		}

		$sql = 'DELETE FROM ' . $this->postsmerging_table . '
			WHERE ' . $this->db->sql_in_set('post_id', $post_ids);
		$this->db->sql_query($sql);
	}
}
