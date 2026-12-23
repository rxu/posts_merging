<?php
/**
 *
 * Posts Merging extension for the phpBB Forum Software package.
 *
 * @copyright (c) 2026, rxu, https://www.phpbbguru.net
 * @license GNU General Public License, version 2 (GPL-2.0)
 *
 */

namespace rxu\postsmerging\tests\functional;

/**
 * @group functional
 */
class posts_merging_test extends \phpbb_functional_test_case
{
	static protected function setup_extensions()
	{
		return ['rxu/postsmerging'];
	}

	protected function setUp(): void
	{
		parent::setUp();

		$this->reset_extension_config();
		$this->login();
	}

	protected function tearDown(): void
	{
		$this->reset_extension_config();

		parent::tearDown();
	}

	protected function reset_extension_config()
	{
		$this->set_extension_config('postsmerging_interval', '3', false);
		$this->set_extension_config_text('postsmerging_excluded_forums', '', false);
		$this->set_extension_config_text('postsmerging_excluded_topics', '', false);
		$this->set_extension_config_text('postsmerging_separators', '{}', false);
		$this->purge_cache();
	}

	protected function set_extension_config($name, $value, $purge = true)
	{
		$db = self::get_db();
		$sql = 'UPDATE ' . CONFIG_TABLE . "
			SET config_value = '" . $db->sql_escape((string) $value) . "'
			WHERE config_name = '" . $db->sql_escape($name) . "'";
		$db->sql_query($sql);

		if ($purge)
		{
			$this->purge_cache();
		}
	}

	protected function set_extension_config_text($name, $value, $purge = true)
	{
		$db = self::get_db();
		$sql = 'UPDATE ' . CONFIG_TEXT_TABLE . "
			SET config_value = '" . $db->sql_escape((string) $value) . "'
			WHERE config_name = '" . $db->sql_escape($name) . "'";
		$db->sql_query($sql);

		if ($purge)
		{
			$this->purge_cache();
		}
	}

	protected function get_post($post_id)
	{
		$db = self::get_db();
		$sql = 'SELECT * FROM ' . POSTS_TABLE . '
			WHERE post_id = ' . (int) $post_id;
		$result = $db->sql_query($sql);
		$row = $db->sql_fetchrow($result);
		$db->sql_freeresult($result);

		return $row;
	}

	protected function get_topic_posts($topic_id)
	{
		$db = self::get_db();
		$sql = 'SELECT * FROM ' . POSTS_TABLE . '
			WHERE topic_id = ' . (int) $topic_id . '
			ORDER BY post_id ASC';
		$result = $db->sql_query($sql);
		$rows = $db->sql_fetchrowset($result);
		$db->sql_freeresult($result);

		return $rows;
	}

	protected function get_topic($topic_id)
	{
		$db = self::get_db();
		$sql = 'SELECT * FROM ' . TOPICS_TABLE . '
			WHERE topic_id = ' . (int) $topic_id;
		$result = $db->sql_query($sql);
		$row = $db->sql_fetchrow($result);
		$db->sql_freeresult($result);

		return $row;
	}

	protected function get_merging_row($post_id)
	{
		$db = self::get_db();
		$sql = 'SELECT * FROM ' . self::$config['table_prefix'] . 'postsmerging
			WHERE post_id = ' . (int) $post_id;
		$result = $db->sql_query($sql);
		$row = $db->sql_fetchrow($result);
		$db->sql_freeresult($result);

		return $row;
	}

	protected function reply_to_topic($topic_id, $message, $subject = null, array $additional_form_data = [])
	{
		$crawler = self::request('GET', "posting.php?mode=reply&f=2&t={$topic_id}&sid={$this->sid}");
		$form = $crawler->selectButton('Submit')->form();

		$form_data = array_merge([
			'message'	=> $message,
		], $additional_form_data);

		if (!is_null($subject))
		{
			$form_data['subject'] = $subject;
		}

		$form->setValues($form_data);

		return self::submit($form);
	}

	protected function delete_post_via_form($post_id, $permanently = false)
	{
		$this->add_lang('posting');

		$crawler = self::request('GET', "posting.php?mode=delete&f=2&p={$post_id}&sid={$this->sid}");
		$form = $crawler->selectButton('Yes')->form();

		if ($permanently)
		{
			$form['delete_permanent']->tick();
		}

		return self::submit($form);
	}

	public function test_merging_posts()
	{
		$topic = $this->create_topic(2, 'Test merging topic', 'This is the first test topic posted by the testing framework.');
		$original_post = $this->get_post($topic['post_id']);

		// Move the original post back in time so the merged post time must change.
		$original_time = (int) $original_post['post_time'] - 120;
		$db = self::get_db();
		$db->sql_query('UPDATE ' . POSTS_TABLE . "
			SET post_time = $original_time
			WHERE post_id = " . (int) $topic['post_id']);
		$db->sql_query('UPDATE ' . TOPICS_TABLE . "
			SET topic_last_post_time = $original_time
			WHERE topic_id = " . (int) $topic['topic_id']);
		$original_post['post_time'] = $original_time;

		$crawler = $this->reply_to_topic($topic['topic_id'], 'This is a post which SHOULD BE merged with the previous one.');
		$this->assertStringContainsString('Added after', $crawler->filter('html')->text());

		$posts = $this->get_topic_posts($topic['topic_id']);
		$this->assertCount(1, $posts);

		$post = $posts[0];
		$this->assertSame((int) $topic['post_id'], (int) $post['post_id']);
		$this->assertStringContainsString('This is the first test topic', $post['post_text']);
		$this->assertStringContainsString('SHOULD BE merged', $post['post_text']);
		$this->assertStringContainsString('Added after', $post['post_text']);
		$this->assertGreaterThan((int) $original_post['post_time'], (int) $post['post_time']);

		// The original post time is preserved in the extension table.
		$merging_row = $this->get_merging_row($topic['post_id']);
		$this->assertNotEmpty($merging_row);
		$this->assertSame((int) $original_post['post_time'], (int) $merging_row['post_created']);
		$this->assertSame((int) $topic['topic_id'], (int) $merging_row['topic_id']);
		$this->assertSame(2, (int) $merging_row['forum_id']);

		// Editing through submit_post() must refresh the topic and forum data.
		$topic_row = $this->get_topic($topic['topic_id']);
		$this->assertSame((int) $post['post_time'], (int) $topic_row['topic_last_post_time']);

		// Read tracking is restored for the merged reply.
		$db = self::get_db();
		$sql = 'SELECT user_lastpost_time
			FROM ' . USERS_TABLE . "
			WHERE username = 'admin'";
		$result = $db->sql_query($sql);
		$this->assertSame((int) $post['post_time'], (int) $db->sql_fetchfield('user_lastpost_time'));
		$db->sql_freeresult($result);

		$sql = 'SELECT COUNT(*) AS num_rows
			FROM ' . TOPICS_POSTED_TABLE . '
			WHERE user_id = (SELECT user_id FROM ' . USERS_TABLE . " WHERE username = 'admin')
				AND topic_id = " . (int) $topic['topic_id'];
		$result = $db->sql_query($sql);
		$this->assertSame(1, (int) $db->sql_fetchfield('num_rows'));
		$db->sql_freeresult($result);

		// The post date is displayed using the original post time.
		$crawler = self::request('GET', "viewtopic.php?f=2&t={$topic['topic_id']}&sid={$this->sid}");
		$this->assertStringContainsString('SHOULD BE merged', $crawler->filter('html')->text());
		$this->assertSame(
			gmdate(DATE_RFC3339, (int) $original_post['post_time']),
			$crawler->filter('p.author time')->first()->attr('datetime')
		);

		// The forum and topic lists use the original post time as well.
		$crawler = self::request('GET', "viewforum.php?f=2&sid={$this->sid}");
		$last_post_times = $crawler->filter('time')->each(function ($node) {
			return $node->attr('datetime');
		});
		$this->assertContains(gmdate(DATE_RFC3339, (int) $original_post['post_time']), $last_post_times);
	}

	public function test_merged_post_search_snippet_is_clean()
	{
		$keyword = 'mergesnippetkeyword';

		$topic = $this->create_topic(2, 'Test searching merged posts', 'This is the first post.');
		$this->reply_to_topic($topic['topic_id'], 'This merged reply contains [b]' . $keyword . '[/b] and must be searchable.');

		$posts = $this->get_topic_posts($topic['topic_id']);
		$this->assertCount(1, $posts);
		$this->assertNotSame('', $posts[0]['bbcode_uid']);

		$crawler = self::request('GET', "search.php?keywords={$keyword}&sr=posts&ch=60&sid={$this->sid}");
		$content = $crawler->filter('.postbody .content')->text();

		$this->assertStringContainsString($keyword, $content);
		$this->assertStringNotContainsString('[b]', $content);
		$this->assertStringNotContainsString('<r>', $content);
	}

	public function test_merge_keeps_links_as_text_when_post_links_are_disabled()
	{
		$topic = $this->create_topic(2, 'Test disabled post links', 'This is the first test topic posted by the testing framework.');

		$this->set_extension_config('allow_post_links', '0');
		try
		{
			$this->reply_to_topic($topic['topic_id'], 'Open http://example.com/a for details.');
		}
		finally
		{
			$this->set_extension_config('allow_post_links', '1');
		}

		$posts = $this->get_topic_posts($topic['topic_id']);
		$this->assertCount(1, $posts);
		$this->assertStringContainsString('Open http://example.com/a for details.', $posts[0]['post_text']);

		$crawler = self::request('GET', "viewtopic.php?f=2&t={$topic['topic_id']}&sid={$this->sid}");
		$content = $crawler->filter('.postbody .content')->last();
		$this->assertStringContainsString('http://example.com/a', $content->text());
		$this->assertCount(0, $content->filter('a[href="http://example.com/a"]'));
	}

	public function test_merge_is_cancelled_when_image_bbcode_is_not_allowed()
	{
		$topic = $this->create_topic(2, 'Test disabled image BBCode', 'Look [img]http://example.com/a.png[/img] here.');

		$db = self::get_db();
		$sql = 'SELECT rd.role_id, rd.auth_option_id, rd.auth_setting
			FROM ' . ACL_ROLES_DATA_TABLE . ' rd, ' . ACL_ROLES_TABLE . ' r, ' . ACL_OPTIONS_TABLE . ' o
			WHERE rd.role_id = r.role_id
				AND rd.auth_option_id = o.auth_option_id
				AND r.role_name = \'ROLE_FORUM_FULL\'
				AND o.auth_option = \'f_img\'';
		$result = $db->sql_query_limit($sql, 1);
		$role_row = $db->sql_fetchrow($result);
		$db->sql_freeresult($result);
		$this->assertNotEmpty($role_row);

		$db->sql_query('UPDATE ' . ACL_ROLES_DATA_TABLE . '
			SET auth_setting = 0
			WHERE role_id = ' . (int) $role_row['role_id'] . '
				AND auth_option_id = ' . (int) $role_row['auth_option_id']);
		$db->sql_query('UPDATE ' . USERS_TABLE . " SET user_permissions = '' WHERE username = 'admin'");
		$this->purge_cache();

		try
		{
			$this->reply_to_topic($topic['topic_id'], 'This reply must not be merged without the image permission.');
		}
		finally
		{
			$db->sql_query('UPDATE ' . ACL_ROLES_DATA_TABLE . '
				SET auth_setting = ' . (int) $role_row['auth_setting'] . '
				WHERE role_id = ' . (int) $role_row['role_id'] . '
					AND auth_option_id = ' . (int) $role_row['auth_option_id']);
			$db->sql_query('UPDATE ' . USERS_TABLE . " SET user_permissions = '' WHERE username = 'admin'");
			$this->purge_cache();
		}

		$posts = $this->get_topic_posts($topic['topic_id']);
		$this->assertCount(2, $posts);
		$this->assertSame((int) $topic['post_id'], (int) $posts[0]['post_id']);
		$this->assertStringContainsString('This reply must not be merged without the image permission.', $posts[1]['post_text']);
		$this->assertStringNotContainsString('Added after', $posts[1]['post_text']);
	}

	public function test_merge_without_bbcode_does_not_show_separator_tags()
	{
		$topic = $this->create_topic(2, 'Test merging without BBCode', 'This is the first post.');

		$this->reply_to_topic($topic['topic_id'], 'This is a merged reply without BBCode.', null, [
			'disable_bbcode' => true,
		]);

		$posts = $this->get_topic_posts($topic['topic_id']);
		$this->assertCount(1, $posts);
		$this->assertStringContainsString('Added after', $posts[0]['post_text']);
		$this->assertStringNotContainsString('[size=85]', $posts[0]['post_text']);
		$this->assertStringNotContainsString('[color=green]', $posts[0]['post_text']);

		$crawler = self::request('GET', "viewtopic.php?f=2&t={$topic['topic_id']}&sid={$this->sid}");
		$content = $crawler->filter('.postbody .content')->text();
		$this->assertStringContainsString('Added after', $content);
		$this->assertStringNotContainsString('[size=85]', $content);
	}

	public function test_merge_decodes_html_entity_in_subject()
	{
		$topic = $this->create_topic(2, 'Test merging emoji subject', 'This is the first post.');
		$this->create_post(2, $topic['topic_id'], 'Re: Test merging emoji subject', 'This is the second post and must not be merged.', [
			'posts_merging_option' => true,
		]);

		$this->reply_to_topic($topic['topic_id'], 'This is a merged reply with an emoji subject.', "Party \u{1F389}");

		$posts = $this->get_topic_posts($topic['topic_id']);
		$this->assertCount(2, $posts);
		$this->assertStringContainsString('Party <EMOJI seq="1f389"', $posts[1]['post_text']);
		$this->assertStringNotContainsString('&amp;#127881;', $posts[1]['post_text']);

		$crawler = self::request('GET', "viewtopic.php?f=2&t={$topic['topic_id']}&sid={$this->sid}");
		$content = $crawler->filter('.postbody .content')->last();
		$this->assertStringContainsString('alt="' . "\u{1F389}" . '"', $content->html());
		$this->assertStringNotContainsString('&amp;#127881;', $content->html());
	}

	public function test_custom_separator_is_used()
	{
		$this->set_extension_config_text('postsmerging_separators', json_encode([
			'en' => 'Custom merged separator {TIME}',
		]));

		$topic = $this->create_topic(2, 'Test custom separator', 'This is the first test topic posted by the testing framework.');

		$this->reply_to_topic($topic['topic_id'], 'This is a post which must use the custom separator.');

		$posts = $this->get_topic_posts($topic['topic_id']);
		$this->assertCount(1, $posts);
		$this->assertStringContainsString('Custom merged separator', $posts[0]['post_text']);
	}

	public function test_empty_separator_keeps_line_break()
	{
		$this->set_extension_config_text('postsmerging_separators', json_encode([
			'en' => null,
		]));

		$topic = $this->create_topic(2, 'Test empty separator', 'Three.');
		$this->reply_to_topic($topic['topic_id'], 'Four.');

		$posts = $this->get_topic_posts($topic['topic_id']);
		$this->assertCount(1, $posts);
		$this->assertStringContainsString('Three.<br/>', $posts[0]['post_text']);
		$this->assertStringContainsString('Four.', $posts[0]['post_text']);
		$this->assertStringNotContainsString('Three.Four.', $posts[0]['post_text']);
	}

	public function test_custom_separator_and_subject_are_not_double_escaped()
	{
		// The ACP stores the separator HTML-escaped, like phpBB stores request data.
		$this->set_extension_config_text('postsmerging_separators', json_encode([
			'en' => 'Merged &amp; &quot;quoted&quot; &lt;tag&gt; {TIME}',
		]));

		$topic = $this->create_topic(2, 'Test escaping', 'This is the first post.');
		$this->create_post(2, $topic['topic_id'], 'Re: Test escaping', 'This is the second post and must not be merged.', [
			'posts_merging_option' => true,
		]);

		$this->reply_to_topic($topic['topic_id'], 'This is the third post and must be merged.', 'Reply Q&A & "quoted" <tag>');

		$posts = $this->get_topic_posts($topic['topic_id']);
		$this->assertCount(2, $posts);

		$crawler = self::request('GET', "viewtopic.php?f=2&t={$topic['topic_id']}&sid={$this->sid}");
		$content = $crawler->filter('.postbody .content')->last()->text();

		$this->assertStringContainsString('Merged & "quoted" <tag>', $content);
		$this->assertStringContainsString('Reply Q&A & "quoted" <tag>', $content);
		$this->assertStringNotContainsString('&amp;', $content);
		$this->assertStringNotContainsString('&quot;', $content);
		$this->assertStringNotContainsString('&lt;', $content);
	}

	public function test_ignore_merging_posts()
	{
		$topic = $this->create_topic(2, 'Test ignoring merging', 'This is the first test topic posted by the testing framework.');

		// Test the ignore option checkbox is present.
		$crawler = self::request('GET', "posting.php?mode=reply&f=2&t={$topic['topic_id']}&sid={$this->sid}");
		$this->assertStringContainsString('Do not merge with previous post', $crawler->filter('html')->text());

		// Test option to ignore merging posts.
		$crawler = $this->reply_to_topic($topic['topic_id'], 'This is a post which SHOULD NOT BE merged with the previous one.', null, [
			'posts_merging_option' => true,
		]);
		$this->assertStringContainsString('SHOULD NOT BE merged', $crawler->filter('html')->text());
		$this->assertStringNotContainsString('Added after', $crawler->filter('html')->text());

		$posts = $this->get_topic_posts($topic['topic_id']);
		$this->assertCount(2, $posts);
		$this->assertStringNotContainsString('Added after', $posts[1]['post_text']);
		$this->assertStringContainsString('SHOULD NOT BE merged', $posts[1]['post_text']);
		$this->assertEmpty($this->get_merging_row($posts[0]['post_id']));
	}

	public function test_merging_into_last_post()
	{
		$topic = $this->create_topic(2, 'Test merging into last post', 'This is the first post.');
		$second_post = $this->create_post(2, $topic['topic_id'], 'Re: Test merging into last post', 'This is the second post and must not be merged.', [
			'posts_merging_option' => true,
		]);

		$crawler = $this->reply_to_topic($topic['topic_id'], 'This is the third post and SHOULD BE merged into the second one.');
		$this->assertStringContainsString('Added after', $crawler->filter('html')->text());

		$posts = $this->get_topic_posts($topic['topic_id']);
		$this->assertCount(2, $posts);
		$this->assertSame((int) $second_post['post_id'], (int) $posts[1]['post_id']);
		$this->assertStringContainsString('This is the second post', $posts[1]['post_text']);
		$this->assertStringContainsString('SHOULD BE merged into the second one', $posts[1]['post_text']);

		$merging_row = $this->get_merging_row($second_post['post_id']);
		$this->assertNotEmpty($merging_row);
	}

	public function test_topic_metadata_is_preserved_when_merging_into_first_post()
	{
		$topic = $this->create_topic(2, 'Original topic title', 'This is the first post.');

		$this->reply_to_topic($topic['topic_id'], 'This is a merged reply with another subject.', 'Another reply subject');

		$posts = $this->get_topic_posts($topic['topic_id']);
		$this->assertCount(1, $posts);

		$topic_row = $this->get_topic($topic['topic_id']);
		$this->assertSame('Original topic title', $topic_row['topic_title']);
		$this->assertSame((int) $topic['post_id'], (int) $topic_row['topic_first_post_id']);
		$this->assertSame('Original topic title', $posts[0]['post_subject']);
	}

	public function test_excluded_forum()
	{
		$this->set_extension_config_text('postsmerging_excluded_forums', '2');

		$topic = $this->create_topic(2, 'Test excluded forum', 'This is the first post.');
		$this->reply_to_topic($topic['topic_id'], 'This reply must not be merged.');

		$posts = $this->get_topic_posts($topic['topic_id']);
		$this->assertCount(2, $posts);
		$this->assertStringNotContainsString('Added after', $posts[1]['post_text']);
	}

	public function test_excluded_topic()
	{
		$topic = $this->create_topic(2, 'Test excluded topic', 'This is the first post.');
		$this->set_extension_config_text('postsmerging_excluded_topics', (string) $topic['topic_id']);

		$this->reply_to_topic($topic['topic_id'], 'This reply must not be merged.');

		$posts = $this->get_topic_posts($topic['topic_id']);
		$this->assertCount(2, $posts);
		$this->assertStringNotContainsString('Added after', $posts[1]['post_text']);
	}

	public function test_merge_interval_zero_disables_merging()
	{
		$this->set_extension_config('postsmerging_interval', '0');

		$topic = $this->create_topic(2, 'Test disabled merging', 'This is the first post.');

		$crawler = self::request('GET', "posting.php?mode=reply&f=2&t={$topic['topic_id']}&sid={$this->sid}");
		$this->assertStringNotContainsString('Do not merge with previous post', $crawler->filter('html')->text());

		$this->reply_to_topic($topic['topic_id'], 'This reply must not be merged.');

		$posts = $this->get_topic_posts($topic['topic_id']);
		$this->assertCount(2, $posts);
		$this->assertStringNotContainsString('Added after', $posts[1]['post_text']);
	}

	public function test_merge_interval_expired()
	{
		$topic = $this->create_topic(2, 'Test expired merge interval', 'This is the first post.');

		$old_time = time() - 3 * 3600 - 120;
		$db = self::get_db();
		$db->sql_query('UPDATE ' . POSTS_TABLE . "
			SET post_time = $old_time
			WHERE post_id = " . (int) $topic['post_id']);
		$db->sql_query('UPDATE ' . TOPICS_TABLE . "
			SET topic_last_post_time = $old_time
			WHERE topic_id = " . (int) $topic['topic_id']);

		$this->reply_to_topic($topic['topic_id'], 'This reply must not be merged because the interval has expired.');

		$posts = $this->get_topic_posts($topic['topic_id']);
		$this->assertCount(2, $posts);
		$this->assertStringNotContainsString('Added after', $posts[1]['post_text']);
	}

	public function test_different_author_is_not_merged()
	{
		$topic = $this->create_topic(2, 'Test different author', 'This is the first post.');

		$this->create_user('other_merge_author');
		$this->logout();
		$this->login('other_merge_author');

		$this->reply_to_topic($topic['topic_id'], 'This reply is by another author and must not be merged.');

		$posts = $this->get_topic_posts($topic['topic_id']);
		$this->assertCount(2, $posts);
		$this->assertStringNotContainsString('Added after', $posts[1]['post_text']);
	}

	public function test_merge_creates_forum_notification()
	{
		$watcher_username = 'merge_watcher';
		$watcher_id = $this->create_user($watcher_username);

		$db = self::get_db();
		$sql = 'INSERT INTO ' . FORUMS_WATCH_TABLE . ' ' . $db->sql_build_array('INSERT', [
			'forum_id'		=> 2,
			'user_id'		=> (int) $watcher_id,
			'notify_status'	=> NOTIFY_YES,
		]);
		$db->sql_query($sql);

		$topic = $this->create_topic(2, 'Test merge notifications', 'This is the first post.');
		$this->reply_to_topic($topic['topic_id'], 'This reply must be merged and must notify forum watchers.');

		$sql = 'SELECT n.notification_id
			FROM ' . NOTIFICATIONS_TABLE . ' n, ' . NOTIFICATION_TYPES_TABLE . " nt
			WHERE n.notification_type_id = nt.notification_type_id
				AND nt.notification_type_name = 'notification.type.forum'
				AND n.user_id = " . (int) $watcher_id . '
				AND n.item_parent_id = ' . (int) $topic['topic_id'];
		$result = $db->sql_query($sql);
		$notifications = $db->sql_fetchrowset($result);
		$db->sql_freeresult($result);

		$this->assertCount(1, $notifications);
	}

	public function test_merged_post_data_is_kept_on_soft_delete()
	{
		$topic = $this->create_topic(2, 'Test soft delete of merged post', 'This is the first post.');
		$second_post = $this->create_post(2, $topic['topic_id'], 'Re: Test soft delete of merged post', 'This is the second post and must not be merged.', [
			'posts_merging_option' => true,
		]);

		$this->reply_to_topic($topic['topic_id'], 'This is the third post and must be merged.');

		$this->assertNotEmpty($this->get_merging_row($second_post['post_id']));

		$this->delete_post_via_form($second_post['post_id']);

		$post = $this->get_post($second_post['post_id']);
		$this->assertSame(ITEM_DELETED, (int) $post['post_visibility']);
		$this->assertNotEmpty($this->get_merging_row($second_post['post_id']));
	}

	public function test_merged_post_data_is_deleted_with_hard_deleted_post()
	{
		$topic = $this->create_topic(2, 'Test hard delete of merged post', 'This is the first post.');
		$second_post = $this->create_post(2, $topic['topic_id'], 'Re: Test hard delete of merged post', 'This is the second post and must not be merged.', [
			'posts_merging_option' => true,
		]);

		$this->reply_to_topic($topic['topic_id'], 'This is the third post and must be merged.');

		$this->assertNotEmpty($this->get_merging_row($second_post['post_id']));

		$this->delete_post_via_form($second_post['post_id'], true);

		$this->assertEmpty($this->get_post($second_post['post_id']));
		$this->assertEmpty($this->get_merging_row($second_post['post_id']));
	}
}
