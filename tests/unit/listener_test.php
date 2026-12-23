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

class listener_test extends \phpbb_test_case
{
	/** @var \phpbb\auth\auth|\PHPUnit\Framework\MockObject\MockObject */
	protected $auth;

	/** @var \phpbb\config\config */
	protected $config;

	/** @var \phpbb\event\dispatcher_interface|\PHPUnit\Framework\MockObject\MockObject */
	protected $phpbb_dispatcher;

	/** @var \phpbb\notification\manager|\PHPUnit\Framework\MockObject\MockObject */
	protected $notification_manager;

	/** @var \phpbb\language\language|\PHPUnit\Framework\MockObject\MockObject */
	protected $language;

	/** @var \phpbb\request\request_interface|\PHPUnit\Framework\MockObject\MockObject */
	protected $request;

	/** @var \phpbb\template\template|\PHPUnit\Framework\MockObject\MockObject */
	protected $template;

	/** @var \phpbb\user|\PHPUnit\Framework\MockObject\MockObject */
	protected $user;

	/** @var \rxu\postsmerging\core\helper|\PHPUnit\Framework\MockObject\MockObject */
	protected $helper;

	/** @var \rxu\postsmerging\core\separator|\PHPUnit\Framework\MockObject\MockObject */
	protected $separator;

	/** @var \phpbb\db\driver\driver_interface|\PHPUnit\Framework\MockObject\MockObject */
	protected $db;

	/** @var \phpbb\request\type_cast_helper_interface|\PHPUnit\Framework\MockObject\MockObject */
	protected $type_cast_helper;

	/** @var \rxu\postsmerging\event\listener */
	protected $listener;

	protected function setUp(): void
	{
		parent::setUp();

		$this->auth = $this->createMock(\phpbb\auth\auth::class);
		$this->config = new \phpbb\config\config([
			'postsmerging_interval'			=> 3,
			'postsmerging_excluded_forums'	=> '',
			'postsmerging_excluded_topics'	=> '',
		]);
		$this->phpbb_dispatcher = $this->createMock(\phpbb\event\dispatcher_interface::class);
		$this->notification_manager = $this->createMock(\phpbb\notification\manager::class);
		$this->language = $this->createMock(\phpbb\language\language::class);
		$this->request = $this->createMock(\phpbb\request\request_interface::class);
		$this->template = $this->createMock(\phpbb\template\template::class);
		$this->user = $this->createMock(\phpbb\user::class);
		$this->user->data = [
			'user_id'		=> 2,
			'username'		=> 'admin',
			'user_colour'	=> 'AA0000',
			'is_registered'	=> true,
		];
		$this->helper = $this->createMock(\rxu\postsmerging\core\helper::class);
		$this->separator = $this->createMock(\rxu\postsmerging\core\separator::class);
		$this->db = $this->createMock(\phpbb\db\driver\driver_interface::class);
		$this->db->method('sql_escape')
			->willReturnArgument(0);
		$this->type_cast_helper = $this->createMock(\phpbb\request\type_cast_helper_interface::class);

		$this->listener = new \rxu\postsmerging\event\listener(
			$this->auth,
			$this->config,
			$this->phpbb_dispatcher,
			$this->notification_manager,
			$this->language,
			$this->request,
			$this->template,
			$this->user,
			$this->helper,
			$this->separator,
			$this->db,
			'phpbb_postsmerging',
			$this->type_cast_helper
		);
	}

	public function test_get_subscribed_events()
	{
		$events = \rxu\postsmerging\event\listener::getSubscribedEvents();

		$this->assertSame(['posts_merging', -5], $events['core.modify_submit_post_data']);
		$this->assertSame('modify_sql', $events['core.viewtopic_get_post_data']);
		$this->assertSame('modify_sql', $events['core.viewforum_get_topic_data']);
		$this->assertSame('modify_sql', $events['core.display_forums_modify_sql']);
		$this->assertSame('modify_forum_rows_post_created', $events['core.display_forums_modify_forum_rows']);
		$this->assertSame('modify_topic_last_post_time', $events['core.viewforum_modify_topicrow']);
		$this->assertSame('modify_topic_last_post_time', $events['core.display_forums_modify_template_vars']);
		$this->assertSame('modify_viewtopic_rowset', $events['core.viewtopic_post_rowset_data']);
		$this->assertSame('modify_viewtopic_postrow', $events['core.viewtopic_modify_post_row']);
		$this->assertSame('get_posts_merging_option', $events['core.posting_modify_template_vars']);
		$this->assertSame('get_posts_merging_option', $events['core.viewtopic_modify_page_title']);
		$this->assertSame('submit_merge_end', $events['core.submit_post_end']);
		$this->assertSame('add_permission', $events['core.permissions']);
		$this->assertSame('delete_merged_post_data', $events['core.delete_post_after']);
		$this->assertSame('delete_merged_post_data', $events['core.delete_posts_after']);
		$this->assertSame('add_postsmerging_table', $events['core.delete_forum_content_before_query']);
		$this->assertSame('add_postsmerging_table', $events['core.move_topics_before_query']);
		$this->assertSame('add_postsmerging_table', $events['core.acp_manage_forums_move_content_sql_before']);
		$this->assertSame('sync_moved_posts', $events['core.move_posts_after']);
	}

	public function test_add_permission()
	{
		$event = new \phpbb\event\data(['permissions' => []]);
		$this->listener->add_permission($event);

		$this->assertSame([
			'u_posts_merging'			=> ['lang' => 'ACL_U_POSTS_MERGING', 'cat' => 'post'],
			'u_posts_merging_ignore'	=> ['lang' => 'ACL_U_POSTS_MERGING_IGNORE', 'cat' => 'post'],
		], $event['permissions']);
	}

	public function modify_sql_data()
	{
		return [
			['core.viewtopic_get_post_data', 'sql_ary', 'p.post_id'],
			['core.display_forums_modify_sql', 'sql_ary', 'f.forum_last_post_id'],
			['core.viewforum_get_topic_data', 'sql_array', 't.topic_last_post_id'],
		];
	}

	/**
	 * @dataProvider modify_sql_data
	 */
	public function test_modify_sql($event_name, $sql_ary_name, $field)
	{
		$event = new \phpbb\event\data([
			$sql_ary_name => [
				'SELECT'	=> 'SELECT p.*',
				'LEFT_JOIN'	=> [],
			],
		]);

		$this->listener->modify_sql($event, $event_name);

		$sql = $event[$sql_ary_name];
		$this->assertSame('SELECT p.*, pm.post_created', $sql['SELECT']);
		$this->assertCount(1, $sql['LEFT_JOIN']);
		$this->assertSame(['phpbb_postsmerging' => 'pm'], $sql['LEFT_JOIN'][0]['FROM']);
		$this->assertSame("$field = pm.post_id", $sql['LEFT_JOIN'][0]['ON']);
	}

	public function modify_topic_last_post_time_data()
	{
		return [
			['core.viewforum_modify_topicrow', 'topic', 'topic_last_post_id', 'topic_last_post_time'],
			['core.display_forums_modify_template_vars', 'forum', 'forum_last_post_id', 'forum_last_post_time'],
		];
	}

	/**
	 * @dataProvider modify_topic_last_post_time_data
	 */
	public function test_modify_topic_last_post_time_uses_post_created($event_name, $data_flag, $last_post_id_key, $last_post_time_key)
	{
		$post_created = 1234567890;
		$last_post_time = 1234567000;
		$event = new \phpbb\event\data([
			'row' => [
				$last_post_id_key	=> 5,
				$last_post_time_key	=> $last_post_time,
				'post_created'		=> $post_created,
			],
			$data_flag . '_row' => [],
		]);

		$this->user->expects($this->once())
			->method('format_date')
			->with($post_created)
			->willReturn('formatted date');

		$this->listener->modify_topic_last_post_time($event, $event_name);

		$data_row = $event[$data_flag . '_row'];
		$this->assertSame('formatted date', $data_row['LAST_POST_TIME']);
		$this->assertSame(gmdate(DATE_RFC3339, $post_created), $data_row['LAST_POST_TIME_RFC3339']);
	}

	/**
	 * @dataProvider modify_topic_last_post_time_data
	 */
	public function test_modify_topic_last_post_time_falls_back_to_last_post_time($event_name, $data_flag, $last_post_id_key, $last_post_time_key)
	{
		$last_post_time = 1234567000;
		$event = new \phpbb\event\data([
			'row' => [
				$last_post_id_key	=> 5,
				$last_post_time_key	=> $last_post_time,
			],
			$data_flag . '_row' => [],
		]);

		$this->user->expects($this->once())
			->method('format_date')
			->with($last_post_time)
			->willReturn('formatted date');

		$this->listener->modify_topic_last_post_time($event, $event_name);

		$data_row = $event[$data_flag . '_row'];
		$this->assertSame('formatted date', $data_row['LAST_POST_TIME']);
		$this->assertSame(gmdate(DATE_RFC3339, $last_post_time), $data_row['LAST_POST_TIME_RFC3339']);
	}

	/**
	 * @dataProvider modify_topic_last_post_time_data
	 */
	public function test_modify_topic_last_post_time_without_last_post($event_name, $data_flag, $last_post_id_key)
	{
		$event = new \phpbb\event\data([
			'row' => [
				$last_post_id_key	=> 0,
			],
			$data_flag . '_row' => [],
		]);

		$this->user->expects($this->never())
			->method('format_date');

		$this->listener->modify_topic_last_post_time($event, $event_name);

		$this->assertSame([], $event[$data_flag . '_row']);
	}

	public function test_modify_forum_rows_post_created_transfers_time()
	{
		$event = new \phpbb\event\data([
			'forum_rows'	=> [
				2 => ['forum_last_post_id' => 10, 'post_created' => 1000],
			],
			'parent_id'		=> 2,
			'row'			=> ['forum_last_post_id' => 10, 'post_created' => 2000],
		]);

		$this->listener->modify_forum_rows_post_created($event);

		$this->assertSame(2000, $event['forum_rows'][2]['post_created']);
	}

	public function test_modify_forum_rows_post_created_keeps_other_last_post()
	{
		$event = new \phpbb\event\data([
			'forum_rows'	=> [
				2 => ['forum_last_post_id' => 10, 'post_created' => 1000],
			],
			'parent_id'		=> 2,
			'row'			=> ['forum_last_post_id' => 11, 'post_created' => 2000],
		]);

		$this->listener->modify_forum_rows_post_created($event);

		$this->assertSame(1000, $event['forum_rows'][2]['post_created']);
	}

	public function modify_viewtopic_rowset_data()
	{
		return [
			[['post_created' => '1234567890'], 1234567890],
			[['post_created' => null], 0],
			[[], 0],
		];
	}

	/**
	 * @dataProvider modify_viewtopic_rowset_data
	 */
	public function test_modify_viewtopic_rowset($row, $expected)
	{
		$event = new \phpbb\event\data([
			'row'			=> $row,
			'rowset_data'	=> ['post_id' => 5],
		]);

		$this->listener->modify_viewtopic_rowset($event);

		$this->assertSame(['post_id' => 5, 'post_created' => $expected], $event['rowset_data']);
	}

	public function modify_viewtopic_postrow_data()
	{
		return [
			[['post_created' => '1234567890', 'post_time' => 1234567000], '', 1234567890, false],
			[['post_created' => '1234567890', 'post_time' => 1234567000], 'print', 1234567890, true],
			[['post_time' => 1234567000], '', 1234567000, false],
		];
	}

	/**
	 * @dataProvider modify_viewtopic_postrow_data
	 */
	public function test_modify_viewtopic_postrow($row, $view, $expected_time, $print)
	{
		$event = new \phpbb\event\data([
			'row'		=> $row,
			'post_row'	=> [],
		]);

		$this->request->expects($this->once())
			->method('variable')
			->with('view', '')
			->willReturn($view);

		$this->user->expects($this->once())
			->method('format_date')
			->with($expected_time, false, $print)
			->willReturn('formatted date');

		$this->listener->modify_viewtopic_postrow($event);

		$post_row = $event['post_row'];
		$this->assertSame('formatted date', $post_row['POST_DATE']);
		$this->assertSame(gmdate(DATE_RFC3339, $expected_time), $post_row['POST_DATE_RFC3339']);
	}

	protected function get_reply_event($mode = 'reply')
	{
		return new \phpbb\event\data([
			'forum_id'		=> 2,
			'topic_id'		=> 3,
			'mode'			=> $mode,
			'post_data'		=> [
				'topic_last_post_time'	=> time() - 60,
				'topic_last_poster_id'	=> 2,
			],
		]);
	}

	protected function set_merging_option_auth($allowed = true)
	{
		$this->auth->method('acl_get')
			->willReturnCallback(function ($option) use ($allowed) {
				return in_array($option, ['u_posts_merging', 'u_posts_merging_ignore', 'f_noapprove']) ? $allowed : false;
			});
	}

	public function parser_permissions_data()
	{
		return [
			[true, true, true, true, true, true],
			[true, true, false, true, true, true],
			[true, false, true, true, true, true],
			[true, true, true, false, true, true],
			[true, true, true, true, false, true],
			[true, true, true, true, true, false],
			[false, true, true, true, true, true],
		];
	}

	/**
	 * @dataProvider parser_permissions_data
	 */
	public function test_posts_merging_passes_parser_permissions($allow_bbcode, $enable_urls, $allow_post_links, $can_img, $can_flash, $allow_post_flash)
	{
		$this->config['allow_post_links'] = $allow_post_links;
		$this->config['allow_post_flash'] = $allow_post_flash;
		$this->config['max_attachments'] = 5;

		$this->request->method('is_set_post')->willReturn(false);
		$this->auth->method('acl_get')
			->willReturnCallback(function ($option) use ($can_img, $can_flash) {
				switch ($option)
				{
					case 'u_posts_merging':
						return true;
					case 'f_img':
						return $can_img;
					case 'f_flash':
						return $can_flash;
					default:
						return false;
				}
			});
		$this->helper->method('post_needs_approval')->willReturn(false);
		$this->helper->method('excluded_from_merge')->willReturn(false);
		$this->helper->method('get_last_post_data')->willReturn([
			'post_id'				=> 10,
			'poster_id'				=> 2,
			'post_edit_locked'		=> 0,
			'post_visibility'		=> ITEM_APPROVED,
			'topic_last_post_time'	=> time() - 60,
			'post_time'				=> time() - 120,
			'post_text'				=> 'Old post',
			'post_subject'			=> 'Subject',
			'topic_first_post_id'	=> 10,
			'bbcode_uid'			=> '',
			'bbcode_bitfield'		=> '',
			'topic_id'				=> 3,
			'forum_id'				=> 2,
			'topic_title'			=> 'Subject',
		]);
		$this->helper->method('count_post_attachments')->willReturn(0);
		$this->helper->method('prepare_text_for_merge')->willReturn('Decoded text');
		$this->helper->method('get_time_interval')->willReturn(new \DateInterval('PT1M'));
		$this->separator->method('get_effective_language')->willReturn('en');
		$this->separator->method('get_template')->willReturn('Separator');
		$this->separator->method('render')->willReturn(' | ');

		$captured = [];
		$this->helper->expects($this->once())
			->method('prepare_text_for_storage')
			->willReturnCallback(function (&$text, &$bbcode_uid, &$bbcode_bitfield, $allow_bbcode_arg, $allow_urls, $allow_smilies, $allow_img, $allow_flash, $allow_url_bbcode) use (&$captured) {
				$captured = [$allow_bbcode_arg, $allow_urls, $allow_smilies, $allow_img, $allow_flash, $allow_url_bbcode];

				return ['Warning message'];
			});

		$event = new \phpbb\event\data([
			'mode'		=> 'reply',
			'subject'	=> 'Subject',
			'topic_type'	=> 0,
			'data'		=> [
				'forum_id'			=> 2,
				'topic_id'			=> 3,
				'enable_bbcode'		=> $allow_bbcode,
				'enable_urls'		=> $enable_urls,
				'enable_smilies'	=> true,
				'post_subject'		=> 'Subject',
			],
		]);

		$this->listener->posts_merging($event);

		$this->assertSame($allow_bbcode, $captured[0]);
		$this->assertSame($allow_post_links && $enable_urls, $captured[1]);
		$this->assertTrue($captured[2]);
		$this->assertSame($allow_bbcode && $can_img, $captured[3]);
		$this->assertSame($allow_bbcode && $can_flash && $allow_post_flash, $captured[4]);
		$this->assertSame($allow_post_links, $captured[5]);
		$this->assertSame('reply', $event['mode']);
	}

	protected function get_posts_merging_event(&$posted_text, $enable_bbcode, $subject, $separator_render = "[size=85][color=green]Added after:[/color][/size]\n")
	{
		$this->config['allow_post_links'] = true;
		$this->config['allow_post_flash'] = true;
		$this->config['max_attachments'] = 5;

		$this->request->method('is_set_post')->willReturn(false);
		$this->auth->method('acl_get')->willReturnCallback(function ($option) {
			return in_array($option, ['u_posts_merging', 'f_img', 'f_flash'], true);
		});
		$this->helper->method('post_needs_approval')->willReturn(false);
		$this->helper->method('excluded_from_merge')->willReturn(false);
		$this->helper->method('get_last_post_data')->willReturn([
			'post_id'				=> 10,
			'poster_id'				=> 2,
			'post_edit_locked'		=> 0,
			'post_visibility'		=> ITEM_APPROVED,
			'topic_last_post_time'	=> time() - 60,
			'post_time'				=> time() - 120,
			'post_text'				=> 'Old post',
			'post_subject'			=> 'Old subject',
			'topic_first_post_id'	=> 1,
			'topic_last_post_id'	=> 10,
			'topic_posts_approved'	=> 1,
			'topic_posts_unapproved'	=> 0,
			'topic_posts_softdeleted'	=> 0,
			'topic_visibility'		=> ITEM_APPROVED,
			'topic_type'			=> 0,
			'topic_time_limit'		=> 0,
			'topic_status'			=> 0,
			'icon_id'				=> 0,
			'enable_indexing'		=> 1,
			'post_created'			=> 0,
			'bbcode_uid'			=> '',
			'bbcode_bitfield'		=> '',
			'topic_id'				=> 3,
			'forum_id'				=> 2,
			'topic_title'			=> 'Old subject',
			'topic_attachment'		=> 0,
			'post_attachment'		=> 0,
		]);
		$this->helper->method('count_post_attachments')->willReturn(0);
		$this->helper->method('prepare_text_for_merge')->willReturnCallback(function ($data) {
			return isset($data['message']) ? $data['message'] : $data['post_text'];
		});
		$this->helper->method('get_time_interval')->willReturn(new \DateInterval('PT1M'));
		$this->separator->method('get_effective_language')->willReturn('en');
		$this->separator->method('get_template')->willReturn('[size=85][color=green]Added after {TIME}[/color][/size]');
		$this->separator->method('render')->willReturn($separator_render);
		$this->language->method('lang')->willReturnCallback(function ($lang_key, ...$args) {
			return '[size=85][color=green]' . implode('', $args) . "[/color][/size]\n";
		});
		$this->helper->expects($this->once())
			->method('prepare_text_for_storage')
			->willReturnCallback(function (&$text) use (&$posted_text) {
				$posted_text = $text;

				return [];
			});

		return new \phpbb\event\data([
			'mode'			=> 'reply',
			'subject'		=> $subject,
			'topic_type'	=> 0,
			'data'			=> [
				'forum_id'		=> 2,
				'topic_id'		=> 3,
				'enable_bbcode'	=> $enable_bbcode,
				'enable_urls'	=> true,
				'enable_smilies'	=> true,
				'post_subject'	=> 'Old subject',
				'message'		=> 'New post',
			],
		]);
	}

	public function test_posts_merging_removes_separator_bbcode_when_bbcode_disabled()
	{
		$posted_text = '';
		$event = $this->get_posts_merging_event($posted_text, false, 'Other subject');

		$this->listener->posts_merging($event);

		$this->assertSame('edit', $event['mode']);
		$this->assertStringContainsString('Added after:', $posted_text);
		$this->assertStringContainsString('Other subject', $posted_text);
		$this->assertStringContainsString('New post', $posted_text);
		$this->assertStringNotContainsString('[size=85]', $posted_text);
		$this->assertStringNotContainsString('[color=green]', $posted_text);
		$this->assertStringNotContainsString('[/color]', $posted_text);
	}

	public function test_posts_merging_decodes_html_entities_in_subject()
	{
		$posted_text = '';
		$event = $this->get_posts_merging_event($posted_text, true, 'Party &amp; &#127881;');

		$this->listener->posts_merging($event);

		$this->assertSame('edit', $event['mode']);
		$this->assertStringContainsString("Party & \u{1F389}", $posted_text);
		$this->assertStringNotContainsString('&#127881;', $posted_text);
		$this->assertStringContainsString('[size=85][color=green]', $posted_text);
	}

	public function test_posts_merging_uses_line_break_when_separator_is_empty()
	{
		$posted_text = '';
		$event = $this->get_posts_merging_event($posted_text, true, 'Old subject', '');

		$this->listener->posts_merging($event);

		$this->assertSame('edit', $event['mode']);
		$this->assertSame("Old post\nNew post", $posted_text);
	}

	public function test_get_posts_merging_option()
	{
		$this->set_merging_option_auth();
		$this->helper->expects($this->once())
			->method('excluded_from_merge')
			->with(['forum_id' => 2, 'topic_id' => 3])
			->willReturn(false);
		$this->request->expects($this->once())
			->method('is_set_post')
			->with('posts_merging_option')
			->willReturn(false);
		$this->language->expects($this->once())
			->method('add_lang')
			->with('posts_merging', 'rxu/postsmerging');
		$this->template->expects($this->once())
			->method('assign_vars')
			->with([
				'POSTS_MERGING_OPTION'				=> true,
				'S_POSTS_MERGING_OPTION_CHECKED'	=> '',
			]);

		$this->listener->get_posts_merging_option($this->get_reply_event());
	}

	public function get_posts_merging_option_disabled_data()
	{
		return [
			['post', true, 2, false],
			['reply', false, 2, false],
			['reply', true, 3, false],
			['reply', true, 2, true],
		];
	}

	/**
	 * @dataProvider get_posts_merging_option_disabled_data
	 */
	public function test_get_posts_merging_option_disabled($mode, $registered, $last_poster_id, $excluded)
	{
		$this->set_merging_option_auth();
		$this->user->data['is_registered'] = $registered;
		$this->helper->method('excluded_from_merge')->willReturn($excluded);
		$this->request->method('is_set_post')->willReturn(false);
		$this->template->expects($this->never())
			->method('assign_vars');

		$event = $this->get_reply_event($mode);
		$post_data = $event['post_data'];
		$post_data['topic_last_poster_id'] = $last_poster_id;
		// Keep only a recently active topic so the time check never disables the option.
		$post_data['topic_last_post_time'] = time() - 60;
		$event['post_data'] = $post_data;

		$this->listener->get_posts_merging_option($event);
	}

	public function test_get_posts_merging_option_too_old()
	{
		$this->set_merging_option_auth();
		$this->request->method('is_set_post')->willReturn(false);
		$this->helper->method('excluded_from_merge')->willReturn(false);
		$this->template->expects($this->never())
			->method('assign_vars');

		$event = $this->get_reply_event();
		$post_data = $event['post_data'];
		$post_data['topic_last_post_time'] = time() - 3 * 3600 - 1;
		$event['post_data'] = $post_data;

		$this->listener->get_posts_merging_option($event);
	}

	protected function set_merge_data(array $merge_data)
	{
		$property = new \ReflectionProperty(\rxu\postsmerging\event\listener::class, 'merge_data');
		$property->setAccessible(true);
		$property->setValue($this->listener, $merge_data);
	}

	protected function get_sql_data()
	{
		return [
			POSTS_TABLE		=> ['sql' => ['post_time' => 0, 'post_attachment' => 0]],
			TOPICS_TABLE	=> [
				'sql'	=> [
					'topic_title'				=> 'Topic title',
					'topic_first_poster_name'	=> 'admin',
					'topic_type'				=> 0,
					'topic_time_limit'			=> 0,
					'poll_title'				=> '',
					'poll_start'				=> 0,
					'poll_max_options'			=> 1,
					'poll_length'				=> 0,
					'poll_vote_change'			=> 0,
				],
				'stat'	=> [],
			],
			FORUMS_TABLE	=> ['stat' => []],
			USERS_TABLE		=> ['stat' => []],
		];
	}

	protected function get_merge_data($has_original_time = true)
	{
		return [
			'active'			=> true,
			'post_id'			=> 10,
			'original_post_time'	=> 1000,
			'has_original_time'	=> $has_original_time,
			'post_attachment'	=> 1,
			'topic_attachment'	=> 0,
			'current_time'		=> 2000,
			'subject'			=> 'Topic title',
			'poster_id'			=> 2,
			'topic_id'			=> 3,
			'forum_id'			=> 2,
		];
	}

	public function test_modify_merge_sql_data_inactive()
	{
		$event = new \phpbb\event\data(['sql_data' => ['foo' => 'bar'], 'post_mode' => 'edit']);
		$this->listener->modify_merge_sql_data($event);

		$this->assertSame(['foo' => 'bar'], $event['sql_data']);
	}

	public function test_modify_merge_sql_data_edit_last_post()
	{
		$this->set_merge_data($this->get_merge_data());
		$event = new \phpbb\event\data([
			'sql_data'	=> $this->get_sql_data(),
			'post_mode'	=> 'edit_last_post',
		]);

		$this->helper->expects($this->never())
			->method('store_original_post_time');

		$this->listener->modify_merge_sql_data($event);

		$sql_data = $event['sql_data'];
		$this->assertSame(2000, $sql_data[POSTS_TABLE]['sql']['post_time']);
		$this->assertSame(1, $sql_data[POSTS_TABLE]['sql']['post_attachment']);
		$this->assertContains('topic_last_post_time = 2000', $sql_data[TOPICS_TABLE]['stat']);
		$this->assertContains('topic_attachment = 1', $sql_data[TOPICS_TABLE]['stat']);
		$this->assertContains('topic_bumped = 0', $sql_data[TOPICS_TABLE]['stat']);
		$this->assertContains('topic_bumper = 0', $sql_data[TOPICS_TABLE]['stat']);
		$this->assertContains('topic_last_view_time = 2000', $sql_data[TOPICS_TABLE]['stat']);
		$this->assertContains('forum_last_post_id = 10', $sql_data[FORUMS_TABLE]['stat']);
		$this->assertContains('forum_last_post_time = 2000', $sql_data[FORUMS_TABLE]['stat']);
		$this->assertContains("forum_last_post_subject = 'Topic title'", $sql_data[FORUMS_TABLE]['stat']);
		$this->assertContains('forum_last_poster_id = 2', $sql_data[FORUMS_TABLE]['stat']);
		$this->assertContains("forum_last_poster_name = 'admin'", $sql_data[FORUMS_TABLE]['stat']);
		$this->assertContains("forum_last_poster_colour = 'AA0000'", $sql_data[FORUMS_TABLE]['stat']);
		$this->assertContains('user_lastpost_time = 2000', $sql_data[USERS_TABLE]['stat']);
		$this->assertArrayHasKey('topic_title', $sql_data[TOPICS_TABLE]['sql']);
	}

	public function test_modify_merge_sql_data_keeps_post_edit_metadata()
	{
		$this->set_merge_data($this->get_merge_data());
		$sql_data = $this->get_sql_data();
		$sql_data[POSTS_TABLE]['sql']['post_edit_time'] = 1900;
		$sql_data[POSTS_TABLE]['sql']['post_edit_reason'] = 'Reason';
		$sql_data[POSTS_TABLE]['sql']['post_edit_user'] = 5;
		$sql_data[POSTS_TABLE]['stat'] = ['post_edit_count = post_edit_count + 1'];
		$event = new \phpbb\event\data([
			'sql_data'	=> $sql_data,
			'post_mode'	=> 'edit_first_post',
		]);

		$this->helper->expects($this->never())
			->method('store_original_post_time');

		$this->listener->modify_merge_sql_data($event);

		$sql_data = $event['sql_data'];
		$this->assertArrayNotHasKey('post_edit_time', $sql_data[POSTS_TABLE]['sql']);
		$this->assertArrayNotHasKey('post_edit_reason', $sql_data[POSTS_TABLE]['sql']);
		$this->assertArrayNotHasKey('post_edit_user', $sql_data[POSTS_TABLE]['sql']);
		$this->assertSame([], $sql_data[POSTS_TABLE]['stat']);
	}

	public function test_modify_merge_sql_data_edit_first_post()
	{
		$this->set_merge_data($this->get_merge_data(false));
		$event = new \phpbb\event\data([
			'sql_data'	=> $this->get_sql_data(),
			'post_mode'	=> 'edit_first_post',
		]);

		$this->helper->expects($this->once())
			->method('store_original_post_time')
			->with(10, 1000, 3, 2);

		$this->listener->modify_merge_sql_data($event);

		$sql_data = $event['sql_data'];
		$this->assertNotContains('topic_last_view_time = 2000', $sql_data[TOPICS_TABLE]['stat']);
		$this->assertArrayNotHasKey('topic_title', $sql_data[TOPICS_TABLE]['sql']);
		$this->assertArrayNotHasKey('topic_first_poster_name', $sql_data[TOPICS_TABLE]['sql']);
		$this->assertArrayNotHasKey('topic_type', $sql_data[TOPICS_TABLE]['sql']);
		$this->assertArrayNotHasKey('topic_time_limit', $sql_data[TOPICS_TABLE]['sql']);
		$this->assertArrayNotHasKey('poll_title', $sql_data[TOPICS_TABLE]['sql']);
		$this->assertArrayNotHasKey('poll_start', $sql_data[TOPICS_TABLE]['sql']);
		$this->assertArrayNotHasKey('poll_max_options', $sql_data[TOPICS_TABLE]['sql']);
		$this->assertArrayNotHasKey('poll_length', $sql_data[TOPICS_TABLE]['sql']);
		$this->assertArrayNotHasKey('poll_vote_change', $sql_data[TOPICS_TABLE]['sql']);
	}

	public function test_submit_merge_end_inactive()
	{
		$event = new \phpbb\event\data([
			'data'			=> [],
			'post_visibility'	=> ITEM_APPROVED,
		]);

		$this->notification_manager->expects($this->never())
			->method('add_notifications');

		$this->listener->submit_merge_end($event);
	}

	public function test_delete_merged_post_data_keeps_soft_deleted_post()
	{
		$event = new \phpbb\event\data([
			'post_id'	=> 10,
			'is_soft'	=> true,
		]);

		$this->helper->expects($this->never())
			->method('delete_merged_post_times');

		$this->listener->delete_merged_post_data($event);
	}

	public function test_delete_merged_post_data_removes_hard_deleted_post()
	{
		$event = new \phpbb\event\data([
			'post_id'	=> 10,
			'is_soft'	=> false,
		]);

		$this->helper->expects($this->once())
			->method('delete_merged_post_times')
			->with([10]);

		$this->listener->delete_merged_post_data($event);
	}

	public function test_delete_merged_post_data_removes_multiple_posts()
	{
		$event = new \phpbb\event\data([
			'post_ids'	=> [10, 11],
		]);

		$this->helper->expects($this->once())
			->method('delete_merged_post_times')
			->with([10, 11]);

		$this->listener->delete_merged_post_data($event);
	}

	public function test_add_postsmerging_table()
	{
		$event = new \phpbb\event\data([
			'table_ary'	=> ['phpbb_posts', 'phpbb_topics'],
		]);

		$this->listener->add_postsmerging_table($event);

		$this->assertSame(['phpbb_posts', 'phpbb_topics', 'phpbb_postsmerging'], $event['table_ary']);
	}

	public function test_sync_moved_posts()
	{
		$event = new \phpbb\event\data([
			'post_ids'	=> [10, 11],
			'topic_id'	=> 5,
			'forum_row'	=> ['forum_id' => 7],
		]);

		$this->db->expects($this->once())
			->method('sql_in_set')
			->with('post_id', [10, 11])
			->willReturn('post_id IN (10, 11)');
		$this->db->expects($this->once())
			->method('sql_query')
			->with($this->logicalAnd(
				$this->stringContains('UPDATE phpbb_postsmerging'),
				$this->stringContains('SET forum_id = 7'),
				$this->stringContains('topic_id = 5'),
				$this->stringContains('post_id IN (10, 11)')
			));

		$this->listener->sync_moved_posts($event);
	}

	public function test_sync_moved_posts_skips_empty_list()
	{
		$event = new \phpbb\event\data([
			'post_ids'	=> [],
		]);

		$this->db->expects($this->never())
			->method('sql_query');

		$this->listener->sync_moved_posts($event);
	}
}
