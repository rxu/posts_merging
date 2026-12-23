<?php
/**
 *
 * Posts Merging extension for the phpBB Forum Software package.
 *
 * @copyright (c) 2026, rxu, https://www.phpbbguru.net
 * @license GNU General Public License, version 2 (GPL-2.0)
 *
 */

namespace rxu\postsmerging\event;

/**
* Event listener
*/
use Symfony\Component\EventDispatcher\EventSubscriberInterface;

class listener implements EventSubscriberInterface
{
	/** @var \phpbb\auth\auth */
	protected $auth;

	/** @var \phpbb\config\config */
	protected $config;

	/** @var \phpbb\event\dispatcher_interface */
	protected $phpbb_dispatcher;

	/** @var \phpbb\notification\manager */
	protected $notification_manager;

	/** @var \phpbb\language\language */
	protected $language;

	/** @var \phpbb\request\request_interface */
	protected $request;

	/** @var \phpbb\template\template */
	protected $template;

	/** @var \phpbb\user */
	protected $user;

	/** @var \phpbb\db\driver\driver_interface */
	protected $db;

	/** @var \rxu\postsmerging\core\helper */
	protected $helper;

	/** @var \rxu\postsmerging\core\separator */
	protected $separator;

	/** @var array */
	protected $merge_data = [];

	/** @var string tables.postsmerging */
	protected $postsmerging_table;

	/** @var \phpbb\request\type_cast_helper_interface type_cast_helper */
	protected $type_cast_helper;

	/** @var int postsmerging_interval in seconds */
	protected $merge_interval;

	/**
	 * Constructor
	 *
	 * @param \phpbb\auth\auth                          $auth                  Auth object
	 * @param \phpbb\config\config                      $config                Config object
	 * @param \phpbb\event\dispatcher_interface         $phpbb_dispatcher      Event dispatcher object
	 * @param \phpbb\notification\manager               $notification_manager  Notification manager object
	 * @param \phpbb\language\language                  $language              Language object
	 * @param \phpbb\request\request_interface          $request               Request object
	 * @param \phpbb\template\template                  $template              Template object
	 * @param \phpbb\user                               $user                  User object
	 * @param \rxu\postsmerging\core\helper             $helper                The extension helper object
	 * @param \rxu\postsmerging\core\separator          $separator             The separator object
	 * @param \phpbb\db\driver\driver_interface         $db                    DBAL object
	 * @param string                                    $postsmerging_table    tables.postsmerging
	 * @param \phpbb\request\type_cast_helper_interface $type_cast_helper      The type cast helper object
	 */
	public function __construct(
		\phpbb\auth\auth $auth,
		\phpbb\config\config $config,
		\phpbb\event\dispatcher_interface $phpbb_dispatcher,
		\phpbb\notification\manager $notification_manager,
		\phpbb\language\language $language,
		\phpbb\request\request_interface $request,
		\phpbb\template\template $template,
		\phpbb\user $user,
		\rxu\postsmerging\core\helper $helper,
		\rxu\postsmerging\core\separator $separator,
		\phpbb\db\driver\driver_interface $db,
		$postsmerging_table,
		?\phpbb\request\type_cast_helper_interface $type_cast_helper = null
	)
	{
		$this->auth = $auth;
		$this->config = $config;
		$this->phpbb_dispatcher = $phpbb_dispatcher;
		$this->notification_manager = $notification_manager;
		$this->language = $language;
		$this->request = $request;
		$this->template = $template;
		$this->user = $user;
		$this->helper = $helper;
		$this->separator = $separator;
		$this->db = $db;
		$this->postsmerging_table = $postsmerging_table;

		if ($type_cast_helper)
		{
			$this->type_cast_helper = $type_cast_helper;
		}
		else
		{
			$this->type_cast_helper = new \phpbb\request\type_cast_helper();
		}

		$this->merge_interval = intval($this->config['postsmerging_interval']) * 3600;
	}

	public static function getSubscribedEvents()
	{
		return [
			'core.acp_manage_forums_move_content_sql_before'	=> 'add_postsmerging_table',
			'core.delete_post_after'					=> 'delete_merged_post_data',
			'core.delete_posts_after'					=> 'delete_merged_post_data',
			'core.delete_forum_content_before_query'	=> 'add_postsmerging_table',
			'core.display_forums_modify_forum_rows'		=> 'modify_forum_rows_post_created',
			'core.display_forums_modify_sql'			=> 'modify_sql',
			'core.display_forums_modify_template_vars'	=> 'modify_topic_last_post_time',
			'core.modify_submit_post_data'				=> ['posts_merging', -5],
			'core.move_posts_after'						=> 'sync_moved_posts',
			'core.move_topics_before_query'				=> 'add_postsmerging_table',
			'core.permissions'							=> 'add_permission',
			'core.posting_modify_template_vars'			=> 'get_posts_merging_option',
			'core.submit_post_end'						=> 'submit_merge_end',
			'core.submit_post_modify_sql_data'			=> 'modify_merge_sql_data',
			'core.viewforum_get_topic_data'				=> 'modify_sql',
			'core.viewforum_modify_topicrow'			=> 'modify_topic_last_post_time',
			'core.viewtopic_get_post_data'				=> 'modify_sql',
			'core.viewtopic_modify_post_row'			=> 'modify_viewtopic_postrow',
			'core.viewtopic_modify_page_title'			=> 'get_posts_merging_option',
			'core.viewtopic_post_rowset_data'			=> 'modify_viewtopic_rowset',
		];
	}

	/**
	 * Merge posts main procedure
	 *
	 * @param \phpbb\event\data	$event	Event object
	 */
	public function posts_merging($event)
	{
		$mode = $event['mode'];
		$subject = $event['subject'];
		$topic_type = $event['topic_type'];
		$data = $event['data'];

		$current_time = time();

		// Preliminary checks if the post-based post merging option was checked,
		// and user has permission for merging or ignoring merging
		$do_not_merge_with_previous = $this->request->is_set_post('posts_merging_option')
			&& $this->auth->acl_get('u_posts_merging') && $this->auth->acl_get('u_posts_merging_ignore');

		if ($this->auth->acl_get('u_posts_merging') && !$do_not_merge_with_previous && !$this->helper->post_needs_approval($data)
			&& in_array($mode, ['reply', 'quote']) && $this->merge_interval
			&& !$this->helper->excluded_from_merge($data)
		)
		{
			$merge_post_data = $this->helper->get_last_post_data($data);

			// Do not merge if there's no last post data, the poster is not current user, user is not registered,or
			// the post is locked, has not yet been approved or allowed merge period has left
			if (!$merge_post_data || ($merge_post_data['poster_id'] != $this->user->data['user_id']) || $merge_post_data['post_edit_locked'] ||
				(int) $merge_post_data['post_visibility'] == ITEM_UNAPPROVED ||
				(($current_time - (int) $merge_post_data['topic_last_post_time']) > $this->merge_interval) ||
				!$this->user->data['is_registered']
			)
			{
				return;
			}

			// Also, don't let user to violate attachments limit by posts merging
			// In this case, also don't merge posts and return
			// Exceptions are administrators and forum moderators
			$num_old_attachments = $this->helper->count_post_attachments((int) $merge_post_data['post_id']);
			$num_new_attachments = !empty($data['attachment_data']) ? count($data['attachment_data']) : 0;
			$total_attachments_count = $num_old_attachments + $num_new_attachments;
			if (($total_attachments_count > $this->config['max_attachments']) && !$this->auth->acl_get('a_')
				&& !$this->auth->acl_get('m_', (int) $data['forum_id'])
			)
			{
				return;
			}

			$data['post_id'] = (int) $merge_post_data['post_id'];
			$merge_post_data['post_attachment'] = ($total_attachments_count) ? 1 : 0;

			// Decode old message and addon
			$merge_post_data['post_text'] = $this->helper->prepare_text_for_merge($merge_post_data);
			$data['message'] = $this->helper->prepare_text_for_merge($data);

			// Handle inline attachments BBCode in old message
			if ($num_new_attachments)
			{
				$merge_post_data['post_text'] = preg_replace_callback(
					'#\[attachment=([0-9]+)\](.*?)\[\/attachment\]#',
					function ($match) use ($num_new_attachments)
					{
						return '[attachment=' . ($match[1] + $num_new_attachments) . ']' . $match[2] . '[/attachment]';
					},
					$merge_post_data['post_text']
				);
			}

			// Prepare message separator
			$this->language->add_lang('posts_merging', 'rxu/postsmerging');

			$lang_iso = $this->separator->get_effective_language($this->language);
			$interval = $this->helper->get_time_interval($current_time, $merge_post_data['post_time']);

			// Separator templates are stored HTML-escaped, while the merged
			// message is escaped once below. Decode the template here so the
			// stored post contains a single layer of escaping.
			$separator = $this->separator->render(
				htmlspecialchars_decode($this->separator->get_template($lang_iso), ENT_COMPAT),
				$interval,
				$this->language,
				$lang_iso
			);

			// Merge subject
			if (!empty($subject) && $subject != $merge_post_data['post_subject'] && $merge_post_data['post_id'] != $merge_post_data['topic_first_post_id'])
			{
				$merge_subject = html_entity_decode($subject, ENT_COMPAT, 'UTF-8');
				$separator .= $this->language->lang('MERGE_SUBJECT', $merge_subject);
			}

			// When BBCode is disabled the separator tags must not be shown as text
			if (!$data['enable_bbcode'])
			{
				$separator = preg_replace('#\[/?[a-z*]+(?:=[^\]]*)?\]#i', '', $separator);
			}

			// Do not glue merged messages together when no separator is used
			if ($separator === '')
			{
				$separator = "\n";
			}

			// Merge posts
			$merge_post_data['post_text'] = $merge_post_data['post_text'] . $separator . $data['message'];

			// Make sure the message is safe
			$this->type_cast_helper->recursive_set_var($merge_post_data['post_text'], '', true);

			// Prepare post for submit.
			// The merged message is stored as one post, so use the display
			// options submitted with the new post for the whole message.
			$warn_msg = $this->helper->prepare_text_for_storage(
				$merge_post_data['post_text'],
				$merge_post_data['bbcode_uid'],
				$merge_post_data['bbcode_bitfield'],
				$data['enable_bbcode'],
				$this->config['allow_post_links'] && $data['enable_urls'],
				$data['enable_smilies'],
				$data['enable_bbcode'] && $this->auth->acl_get('f_img', (int) $data['forum_id']),
				$data['enable_bbcode'] && $this->auth->acl_get('f_flash', (int) $data['forum_id']) && $this->config['allow_post_flash'],
				(bool) $this->config['allow_post_links']
			);

			// If $warn_msg is not empty, the merged message does not conform some restrictions
			// In this case we simply don't merge and return back to the function submit_post()
			if (!empty($warn_msg))
			{
				return;
			}

			// Prepare data for the core edit path. The target post is edited
			// through submit_post('edit'), so core handles attachments, search,
			// read tracking, drafts, topic watch and submit_post_end.
			$data['post_id'] = (int) $merge_post_data['post_id'];
			$data['poster_id'] = (int) $merge_post_data['poster_id'];
			$data['topic_id'] = (int) $merge_post_data['topic_id'];
			$data['forum_id'] = (int) $merge_post_data['forum_id'];
			$data['topic_title'] = $merge_post_data['topic_title'];
			$data['topic_first_post_id'] = (int) $merge_post_data['topic_first_post_id'];
			$data['topic_last_post_id'] = (int) $merge_post_data['topic_last_post_id'];
			$data['topic_posts_approved'] = (int) $merge_post_data['topic_posts_approved'];
			$data['topic_posts_unapproved'] = (int) $merge_post_data['topic_posts_unapproved'];
			$data['topic_posts_softdeleted'] = (int) $merge_post_data['topic_posts_softdeleted'];
			$data['topic_visibility'] = (int) $merge_post_data['topic_visibility'];
			$data['post_visibility'] = (int) $merge_post_data['post_visibility'];
			$data['topic_type'] = (int) $merge_post_data['topic_type'];
			$data['topic_time_limit'] = (int) $merge_post_data['topic_time_limit'];
			$data['topic_status'] = (int) $merge_post_data['topic_status'];
			$data['icon_id'] = (int) $merge_post_data['icon_id'];
			$data['post_edit_locked'] = (int) $merge_post_data['post_edit_locked'];
			$data['enable_indexing'] = (bool) $merge_post_data['enable_indexing'];
			$data['post_subject'] = $merge_post_data['post_subject'];
			$data['message'] = $merge_post_data['post_text'];
			$data['message_md5'] = md5($merge_post_data['post_text']);
			$data['bbcode_uid'] = $merge_post_data['bbcode_uid'];
			$data['bbcode_bitfield'] = $merge_post_data['bbcode_bitfield'];
			$data['post_time'] = $current_time;
			$data['post_edit_reason'] = '';
			$data['post_edit_user'] = 0;
			$data['topic_attachment'] = (int) $merge_post_data['topic_attachment'];
			$data['post_attachment'] = ($total_attachments_count) ? 1 : 0;

			// Turn the reply into an edit of the previous post and let core
			// finish the submission. Do not redirect from this event.
			$event['mode'] = 'edit';
			$event['subject'] = $merge_post_data['post_subject'];
			$event['topic_type'] = (int) $merge_post_data['topic_type'];
			$event['data'] = $data;

			$this->merge_data = [
				'active'				=> true,
				'post_id'				=> (int) $merge_post_data['post_id'],
				'original_post_time'	=> (int) $merge_post_data['post_time'],
				'has_original_time'		=> !empty($merge_post_data['post_created']),
				'post_attachment'		=> ($total_attachments_count) ? 1 : 0,
				'topic_attachment'		=> (int) $merge_post_data['topic_attachment'],
				'current_time'			=> $current_time,
				'subject'				=> $merge_post_data['post_subject'],
				'poster_id'				=> (int) $merge_post_data['poster_id'],
				'topic_id'				=> (int) $merge_post_data['topic_id'],
				'forum_id'				=> (int) $merge_post_data['forum_id'],
				'original_mode'			=> $mode,
				'original_subject'		=> $subject,
				'original_topic_type'	=> $topic_type,
			];
		}
	}

	/**
	 * Add merge-specific updates to the SQL data built by core.
	 *
	 * @param \phpbb\event\data	$event	Event object
	 */
	public function modify_merge_sql_data($event)
	{
		if (empty($this->merge_data['active']))
		{
			return;
		}

		$sql_data = $event['sql_data'];
		$post_mode = $event['post_mode'];
		$current_time = (int) $this->merge_data['current_time'];
		$post_id = (int) $this->merge_data['post_id'];
		$poster_id = (int) $this->merge_data['poster_id'];
		$subject = $this->merge_data['subject'];
		$topic_attachment = ($this->merge_data['post_attachment'] || $this->merge_data['topic_attachment']) ? 1 : 0;

		$sql_data[POSTS_TABLE]['sql']['post_time'] = $current_time;
		$sql_data[POSTS_TABLE]['sql']['post_attachment'] = (int) $this->merge_data['post_attachment'];

		// Merging is not an edit by the user, so keep the post edit
		// metadata and edit counter unchanged.
		unset(
			$sql_data[POSTS_TABLE]['sql']['post_edit_time'],
			$sql_data[POSTS_TABLE]['sql']['post_edit_reason'],
			$sql_data[POSTS_TABLE]['sql']['post_edit_user']
		);

		if (isset($sql_data[POSTS_TABLE]['stat']))
		{
			$sql_data[POSTS_TABLE]['stat'] = array_values(array_diff(
				$sql_data[POSTS_TABLE]['stat'],
				['post_edit_count = post_edit_count + 1']
			));
		}

		$sql_data[TOPICS_TABLE]['stat'][] = 'topic_last_post_time = ' . $current_time;
		$sql_data[TOPICS_TABLE]['stat'][] = 'topic_attachment = ' . $topic_attachment;
		$sql_data[TOPICS_TABLE]['stat'][] = 'topic_bumped = 0';
		$sql_data[TOPICS_TABLE]['stat'][] = 'topic_bumper = 0';

		// The topic view time is updated by core for edit_topic/edit_first_post.
		if (!in_array($post_mode, ['edit_topic', 'edit_first_post'], true))
		{
			$sql_data[TOPICS_TABLE]['stat'][] = 'topic_last_view_time = ' . $current_time;
		}

		$sql_data[FORUMS_TABLE]['stat'][] = 'forum_last_post_id = ' . $post_id;
		$sql_data[FORUMS_TABLE]['stat'][] = 'forum_last_post_time = ' . $current_time;
		$sql_data[FORUMS_TABLE]['stat'][] = "forum_last_post_subject = '" . $this->db->sql_escape($subject) . "'";
		$sql_data[FORUMS_TABLE]['stat'][] = 'forum_last_poster_id = ' . $poster_id;
		$sql_data[FORUMS_TABLE]['stat'][] = "forum_last_poster_name = '" . $this->db->sql_escape($this->user->data['username']) . "'";
		$sql_data[FORUMS_TABLE]['stat'][] = "forum_last_poster_colour = '" . $this->db->sql_escape($this->user->data['user_colour']) . "'";

		$sql_data[USERS_TABLE]['stat'][] = 'user_lastpost_time = ' . $current_time;

		// When the target post is the first post of the topic, core builds
		// topic title/type/poster/poll data from the edit form. A merge must
		// not change the existing topic metadata, so drop those fields.
		if (in_array($post_mode, ['edit_topic', 'edit_first_post'], true))
		{
			unset(
				$sql_data[TOPICS_TABLE]['sql']['topic_title'],
				$sql_data[TOPICS_TABLE]['sql']['topic_first_poster_name'],
				$sql_data[TOPICS_TABLE]['sql']['topic_type'],
				$sql_data[TOPICS_TABLE]['sql']['topic_time_limit'],
				$sql_data[TOPICS_TABLE]['sql']['poll_title'],
				$sql_data[TOPICS_TABLE]['sql']['poll_start'],
				$sql_data[TOPICS_TABLE]['sql']['poll_max_options'],
				$sql_data[TOPICS_TABLE]['sql']['poll_length'],
				$sql_data[TOPICS_TABLE]['sql']['poll_vote_change']
			);
		}

		if (!$this->merge_data['has_original_time'])
		{
			$this->helper->store_original_post_time(
				$post_id,
				(int) $this->merge_data['original_post_time'],
				(int) $this->merge_data['topic_id'],
				(int) $this->merge_data['forum_id']
			);
		}

		$event['sql_data'] = $sql_data;
	}

	/**
	 * Finish a merged post submission.
	 *
	 * Core has already processed the post as an edit. A merged reply should
	 * still notify subscribers and register the "posted" read state like a
	 * normal reply, so restore those parts of the reply flow here.
	 *
	 * @param \phpbb\event\data	$event	Event object
	 */
	public function submit_merge_end($event)
	{
		if (empty($this->merge_data['active']))
		{
			return;
		}

		$data = $event['data'];
		$post_visibility = (int) $event['post_visibility'];

		if ($post_visibility == ITEM_APPROVED)
		{
			$mode = $this->merge_data['original_mode'];
			$poster_id = (int) $data['poster_id'];
			$username = ($event['username'] !== '' || !$this->user->data['is_registered']) ? $event['username'] : $this->user->data['username'];

			$notification_data = array_merge($data, [
				'topic_title'	=> (isset($data['topic_title'])) ? $data['topic_title'] : $event['subject'],
				'post_username'	=> $username,
				'poster_id'		=> $poster_id,
				'post_text'		=> $data['message'],
				'post_time'		=> (int) $data['post_time'],
				'post_subject'	=> $event['subject'],
			]);

			$data_ary = $data;

			/**
			 * This event allows you to modify the notification data upon submission
			 *
			 * @event rxu.postsmerging.modify_submit_notification_data
			 * @var	array	notification_data	The notification data to be inserted in to the database
			 * @var	array	data_ary			The data array with a lot of the post submission data
			 * @var string	mode				The posting mode
			 * @var int		poster_id			Poster id
			 * @since 3.0.0
			 */
			$vars = [
				'notification_data',
				'data_ary',
				'mode',
				'poster_id',
			];
			extract($this->phpbb_dispatcher->trigger_event('rxu.postsmerging.modify_submit_notification_data', compact($vars)));

			$data = $data_ary;

			$this->notification_manager->add_notifications([
				'notification.type.quote',
				'notification.type.bookmark',
				'notification.type.post',
				'notification.type.forum',
			], $notification_data);
		}

		// Core skips markread('post') for edit mode.
		markread('post', (int) $data['forum_id'], (int) $data['topic_id'], (int) $data['post_time']);

		$mode = $this->merge_data['original_mode'];
		$subject = $this->merge_data['original_subject'];
		$username = $event['username'];
		$topic_type = $this->merge_data['original_topic_type'];
		$poll = $event['poll'];
		$update_message = $event['update_message'];
		$update_search_index = $event['update_search_index'];
		$url = $event['url'];

		/**
		 * Modify the data for post submitting
		 *
		 * @event rxu.postsmerging.posts_merging_end
		 * @var	string	mode				Variable containing posting mode value
		 * @var	string	subject				Variable containing post subject value
		 * @var	string	username			Variable containing post author name
		 * @var	int		topic_type			Variable containing topic type value
		 * @var	array	poll				Array with the poll data for the post
		 * @var	array	data				Array with the data for the post
		 * @var	int		post_visibility		Variable containing post visibility
		 * @var	bool	update_message		Flag indicating if the post will be updated
		 * @var	bool	update_search_index	Flag indicating if the search index will be updated
		 * @var	string	url					The "Return to topic" URL
		 * @since 2.0.0
		 * @changed 2.1.1					Add post_visibility variable
		 */
		$vars = [
			'mode',
			'subject',
			'username',
			'topic_type',
			'poll',
			'data',
			'post_visibility',
			'update_message',
			'update_search_index',
			'url',
		];
		extract($this->phpbb_dispatcher->trigger_event('rxu.postsmerging.posts_merging_end', compact($vars)));

		$event['url'] = $url;

		$this->merge_data = [];
	}

	/**
	 * Delete the stored original creation time for deleted posts.
	 *
	 * @param \phpbb\event\data	$event	Event object
	 */
	public function delete_merged_post_data($event)
	{
		// A soft-deleted post can be restored, so keep its original time.
		if (!empty($event['is_soft']))
		{
			return;
		}

		$post_ids = isset($event['post_ids']) ? (array) $event['post_ids'] : [(int) $event['post_id']];
		$this->helper->delete_merged_post_times($post_ids);
	}

	/**
	 * Add the extension table to the core list of tables to update.
	 *
	 * Used when forum content is moved or deleted, and when topics are moved.
	 *
	 * @param \phpbb\event\data	$event	Event object
	 */
	public function add_postsmerging_table($event)
	{
		$table_ary = $event['table_ary'];
		$table_ary[] = $this->postsmerging_table;
		$event['table_ary'] = $table_ary;
	}

	/**
	 * Update the stored topic and forum IDs after posts are moved.
	 *
	 * @param \phpbb\event\data	$event	Event object
	 */
	public function sync_moved_posts($event)
	{
		$post_ids = array_filter(array_map('intval', (array) $event['post_ids']));

		if (!count($post_ids))
		{
			return;
		}

		$sql = 'UPDATE ' . $this->postsmerging_table . '
			SET forum_id = ' . (int) $event['forum_row']['forum_id'] . ',
				topic_id = ' . (int) $event['topic_id'] . '
			WHERE ' . $this->db->sql_in_set('post_id', $post_ids);
		$this->db->sql_query($sql);
	}

	/**
	 * Use the original creation time of a subforum last post for its parent forum.
	 *
	 * @param \phpbb\event\data	$event	Event object
	 */
	public function modify_forum_rows_post_created($event)
	{
		$forum_rows = $event['forum_rows'];
		$parent_id = $event['parent_id'];
		$row = $event['row'];

		if (isset($forum_rows[$parent_id]['forum_last_post_id'])
			&& $forum_rows[$parent_id]['forum_last_post_id'] == $row['forum_last_post_id'])
		{
			$forum_rows[$parent_id]['post_created'] = $row['post_created'];
			$event['forum_rows'] = $forum_rows;
		}
	}

	/**
	 * Set posts creation time to display
	 *
	 * @param \phpbb\event\data	$event		Event object
	 * @param string			$eventname	Name of the event
	 */
	public function modify_topic_last_post_time($event, $eventname)
	{
		$data_flag = ($eventname == 'core.display_forums_modify_template_vars') ? 'forum' : 'topic';
		$data_row = $event[$data_flag . '_row'];
		$row = $event['row'];

		if ($row[$data_flag . '_last_post_id'])
		{
			$post_time = (isset($row['post_created']) && (int) $row['post_created'] > 0) ? (int) $row['post_created'] : (int) $row[$data_flag . '_last_post_time'];

			$data_row['LAST_POST_TIME'] = $this->user->format_date($post_time);
			$data_row['LAST_POST_TIME_RFC3339'] = gmdate(DATE_RFC3339, $post_time);
		}

		$event[$data_flag . '_row'] = $data_row;
	}

	/**
	 * Modify sql queries to select post creation time
	 *
	 * @param \phpbb\event\data	$event		Event object
	 * @param string			$eventname	Name of the event
	 */
	public function modify_sql($event, $eventname)
	{
		$field = $sql_ary_name = '';
		switch ($eventname)
		{
			case 'core.viewtopic_get_post_data':
			case 'core.display_forums_modify_sql':
				$sql_ary_name = 'sql_ary';
				$field = ($eventname == 'core.viewtopic_get_post_data') ? 'p.post_id' : 'f.forum_last_post_id';
			break;

			case 'core.viewforum_get_topic_data':
				$sql_ary_name = 'sql_array';
				$field = 't.topic_last_post_id';
			break;
		}

		$sql = $event[$sql_ary_name];
		$sql['SELECT'] .= ', pm.post_created';
		$sql['LEFT_JOIN'] = array_merge($sql['LEFT_JOIN'], [
				[
					'FROM'	=> [$this->postsmerging_table => 'pm'],
					'ON'	=> "$field = pm.post_id",
				],
		]);
		$event[$sql_ary_name] = $sql;
	}

	/**
	 * Inject posts creation time data to the topic rowset
	 *
	 * @param \phpbb\event\data	$event	Event object
	 */
	public function modify_viewtopic_rowset($event)
	{
		$row = $event['row'];
		$rowset = $event['rowset_data'];
		$rowset = array_merge($rowset, ['post_created'	=> (isset($row['post_created']) && !is_null($row['post_created'])) ? (int) $row['post_created'] : 0]);
		$event['rowset_data'] = $rowset;
	}

	/**
	 * Inject posts creation time data to postrow to display
	 *
	 * @param \phpbb\event\data	$event	Event object
	 */
	public function modify_viewtopic_postrow($event)
	{
		$view = $this->request->variable('view', '');
		$row = $event['row'];
		$post_row = $event['post_row'];
		$post_time = (!empty($row['post_created'])) ? (int) $row['post_created'] : (int) $row['post_time'];
		$post_row['POST_DATE'] = $this->user->format_date($post_time, false, ($view == 'print') ? true : false);
		$post_row['POST_DATE_RFC3339'] = gmdate(DATE_RFC3339, $post_time);
		$event['post_row'] = $post_row;
	}

	/**
	 * Check the option to ignore posts merging in reply form
	 *
	 * @param \phpbb\event\data	$event	Event object
	 */
	public function get_posts_merging_option($event)
	{
		$post_data = (isset($event['post_data'])) ? $event['post_data'] : $event['topic_data'];
		$forum_id = (int) $event['forum_id'];
		$topic_id = (isset($event['topic_id'])) ? (int) $event['topic_id'] : (int) $post_data['topic_id'];
		$mode = (isset($event['mode'])) ? $event['mode'] : false;

		if ($this->auth->acl_get('u_posts_merging') && $this->auth->acl_get('u_posts_merging_ignore')
			&& $this->merge_interval && $this->user->data['is_registered'] && (!$mode || in_array($mode, ['reply', 'quote']))
			&& (time() - (int) $post_data['topic_last_post_time']) < $this->merge_interval
			&& !$this->helper->excluded_from_merge(['forum_id' => $forum_id, 'topic_id' => $topic_id])
			&& $post_data['topic_last_poster_id'] == $this->user->data['user_id']
			&& $this->auth->acl_get('f_noapprove', $forum_id)
		)
		{
			$this->language->add_lang('posts_merging', 'rxu/postsmerging');
			$this->template->assign_vars([
				'POSTS_MERGING_OPTION'				=> true,
				'S_POSTS_MERGING_OPTION_CHECKED'	=> $this->request->is_set_post('posts_merging_option') ? ' checked="checked"' : '',
			]);
		}
	}

	/**
	 * Add permissions regarding posts merging
	 *
	 * @param \phpbb\event\data	$event	Event object
	 */
	public function add_permission($event)
	{
		$permissions = $event['permissions'];
		$permissions['u_posts_merging'] = ['lang' => 'ACL_U_POSTS_MERGING', 'cat' => 'post'];
		$permissions['u_posts_merging_ignore'] = ['lang' => 'ACL_U_POSTS_MERGING_IGNORE', 'cat' => 'post'];
		$event['permissions'] = $permissions;
	}
}
