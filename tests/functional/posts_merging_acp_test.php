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
class posts_merging_acp_test extends \phpbb_functional_test_case
{
	static protected function setup_extensions()
	{
		return ['rxu/postsmerging'];
	}

	protected function tearDown(): void
	{
		$this->reset_extension_config();

		parent::tearDown();
	}

	protected function reset_extension_config()
	{
		$db = self::get_db();
		$db->sql_query('UPDATE ' . CONFIG_TABLE . " SET config_value = '3' WHERE config_name = 'postsmerging_interval'");
		$db->sql_query('UPDATE ' . CONFIG_TEXT_TABLE . " SET config_value = '' WHERE config_name = 'postsmerging_excluded_forums'");
		$db->sql_query('UPDATE ' . CONFIG_TEXT_TABLE . " SET config_value = '' WHERE config_name = 'postsmerging_excluded_topics'");
		$db->sql_query('UPDATE ' . CONFIG_TEXT_TABLE . " SET config_value = '{}' WHERE config_name = 'postsmerging_separators'");
		$this->purge_cache();
	}

	protected function get_separator_map()
	{
		$db = self::get_db();
		$sql = 'SELECT config_value
			FROM ' . CONFIG_TEXT_TABLE . "
			WHERE config_name = 'postsmerging_separators'";
		$result = $db->sql_query($sql);
		$value = $db->sql_fetchfield('config_value');
		$db->sql_freeresult($result);

		$map = json_decode((string) $value, true);

		return is_array($map) ? $map : [];
	}

	protected function get_config_text_value($name)
	{
		$db = self::get_db();
		$sql = 'SELECT config_value
			FROM ' . CONFIG_TEXT_TABLE . "
			WHERE config_name = '" . $db->sql_escape($name) . "'";
		$result = $db->sql_query_limit($sql, 1);
		$value = $db->sql_fetchfield('config_value');
		$db->sql_freeresult($result);

		return ($value === false) ? null : (string) $value;
	}

	public function test_acp_module()
	{
		$this->login();
		$this->admin_login();

		$this->add_lang_ext('rxu/postsmerging', 'info_acp_posts_merging');

		$crawler = self::request('GET', "adm/index.php?sid={$this->sid}&i=-rxu-postsmerging-acp-posts_merging_module&mode=config_posts_merging");
		$this->assertContainsLang('SETTINGS', $crawler->filter('div[class="main"] > h1')->text());
		$this->assertContainsLang('ACP_POSTS_MERGING_EXPLAIN', $crawler->filter('div[class="main"] > p')->text());

		$db = self::get_db();
		$sql = 'SELECT module_langname
			FROM ' . MODULES_TABLE . "
			WHERE module_mode = 'config_posts_merging'";
		$result = $db->sql_query_limit($sql, 1);
		$this->assertSame('SETTINGS', $db->sql_fetchfield('module_langname'));
		$db->sql_freeresult($result);

		$form = $crawler->selectButton('Submit')->form();
		$crawler = self::submit($form);
		$this->assertContainsLang('CONFIG_UPDATED', $crawler->filter('div[class="successbox"] > p')->text());
	}

	public function test_excluded_topics_widget()
	{
		$this->login();
		$this->admin_login();

		$crawler = self::request('GET', "adm/index.php?sid={$this->sid}&i=-rxu-postsmerging-acp-posts_merging_module&mode=config_posts_merging");

		$this->assertCount(1, $crawler->filter('.postsmerging-topics'));
		$this->assertCount(1, $crawler->filter('.postsmerging-topics-list'));
		$this->assertCount(1, $crawler->filter('textarea[name="config[postsmerging_excluded_topics]"]'));
		$this->assertCount(1, $crawler->filter('.postsmerging-topics-search'));
		$this->assertCount(1, $crawler->filter('.postsmerging-topic-input'));
		$this->assertCount(1, $crawler->filter('.postsmerging-topic-clear-input'));
		$this->assertCount(1, $crawler->filter('.postsmerging-topic-suggestions'));
		$this->assertCount(1, $crawler->filter('.postsmerging-topics-header'));
		$this->assertCount(1, $crawler->filter('.postsmerging-topics-clear'));
		$this->assertCount(1, $crawler->filter('.postsmerging-topics-count'));
		$this->assertCount(1, $crawler->filter('.postsmerging-topics-empty'));
		$this->assertCount(1, $crawler->filter('#postsmerging_clear_confirm.phpbb_alert'));
		$this->assertCount(1, $crawler->filter('.postsmerging-clear-confirm'));
		$this->assertCount(1, $crawler->filter('.postsmerging-clear-cancel'));
		$this->assertCount(0, $crawler->filter('.postsmerging-topic-checkbox'));
		$this->assertCount(1, $crawler->filter('script[src*="acp_posts_merging_topics.js"]'));
	}

	public function test_excluded_topics_list()
	{
		$this->login();
		$this->admin_login();

		$db = self::get_db();
		$db->sql_query('UPDATE ' . CONFIG_TEXT_TABLE . " SET config_value = '1' WHERE config_name = 'postsmerging_excluded_topics'");
		$this->purge_cache();

		$crawler = self::request('GET', "adm/index.php?sid={$this->sid}&i=-rxu-postsmerging-acp-posts_merging_module&mode=config_posts_merging");

		$this->assertCount(1, $crawler->filter('.postsmerging-topic-row'));
		$this->assertCount(1, $crawler->filter('.postsmerging-topic-remove'));
		$this->assertSame('#1', $crawler->filter('.postsmerging-topic-id')->text());
		$this->assertSame('Your first forum', $crawler->filter('.postsmerging-topic-forum')->attr('title'));
		$this->assertSame('1', $crawler->filter('textarea[name="config[postsmerging_excluded_topics]"]')->text());
	}

	public function test_special_characters_are_not_double_escaped()
	{
		$this->login();
		$this->admin_login();

		$db = self::get_db();
		$sql = 'SELECT t.topic_title, t.forum_id, f.forum_name
			FROM ' . TOPICS_TABLE . ' t
			LEFT JOIN ' . FORUMS_TABLE . ' f ON f.forum_id = t.forum_id
			WHERE t.topic_id = 1';
		$result = $db->sql_query_limit($sql, 1);
		$original = $db->sql_fetchrow($result);
		$db->sql_freeresult($result);

		$original_title = (string) $original['topic_title'];
		$original_forum_name = (string) $original['forum_name'];
		$forum_id = (int) $original['forum_id'];

		// phpBB stores request strings HTML-escaped, so this is how a topic
		// titled 'Q&A "test" <script>alert(1)</script>' is kept in the DB.
		$stored_title = 'Q&amp;A &quot;test&quot; &lt;script&gt;alert(1)&lt;/script&gt;';
		$display_title = 'Q&A "test" <script>alert(1)</script>';
		$stored_forum = 'A&amp;B &quot;quoted&quot; &lt;script&gt;forum&lt;/script&gt;';
		$display_forum = 'A&B "quoted" <script>forum</script>';

		try
		{
			$db->sql_query('UPDATE ' . TOPICS_TABLE . "
				SET topic_title = '" . $db->sql_escape($stored_title) . "'
				WHERE topic_id = 1");
			$db->sql_query('UPDATE ' . FORUMS_TABLE . "
				SET forum_name = '" . $db->sql_escape($stored_forum) . "'
				WHERE forum_id = " . $forum_id);
			$db->sql_query('UPDATE ' . CONFIG_TEXT_TABLE . "
				SET config_value = '1'
				WHERE config_name = 'postsmerging_excluded_topics'");
			$this->purge_cache();

			$crawler = self::request('GET', "adm/index.php?sid={$this->sid}&i=-rxu-postsmerging-acp-posts_merging_module&mode=config_posts_merging");

			$title = $crawler->filter('.postsmerging-topic-title');
			$this->assertSame($display_title, $title->text());
			$this->assertStringContainsString('&lt;script&gt;', $title->html());
			$this->assertStringNotContainsString('<script>', $title->html());

			$forum = $crawler->filter('.postsmerging-topic-forum');
			$this->assertSame($display_forum, $forum->text());
			$this->assertSame($display_forum, $forum->attr('title'));

			$option = $crawler->filter('#postsmerging_excluded_forums option[value="' . $forum_id . '"]');
			$this->assertCount(1, $option);
			$this->assertSame($display_forum, $option->attr('title'));
			$this->assertStringEndsWith($display_forum, $option->text());
			$this->assertStringContainsString('&lt;script&gt;', $option->html());
			$this->assertStringNotContainsString('<script>', $option->html());

			$query = urlencode('Q&A');
			self::request('GET', "adm/index.php?sid={$this->sid}&i=-rxu-postsmerging-acp-posts_merging_module&mode=config_posts_merging&action=topic_search&q={$query}", [], false);
			$data = json_decode(self::$client->getResponse()->getContent(), true);

			$this->assertTrue($data['success']);
			$found = null;
			foreach ($data['topics'] as $topic)
			{
				if ($topic['topic_id'] === 1)
				{
					$found = $topic;
					break;
				}
			}

			$this->assertNotNull($found);
			$this->assertSame($display_title, $found['topic_title']);
			$this->assertSame($display_forum, $found['forum_name']);
		}
		finally
		{
			$db->sql_query('UPDATE ' . TOPICS_TABLE . "
				SET topic_title = '" . $db->sql_escape($original_title) . "'
				WHERE topic_id = 1");
			$db->sql_query('UPDATE ' . FORUMS_TABLE . "
				SET forum_name = '" . $db->sql_escape($original_forum_name) . "'
				WHERE forum_id = " . $forum_id);
			$this->purge_cache();
		}
	}

	public function test_topic_emoji_is_decoded_in_acp()
	{
		$this->login();
		$this->admin_login();

		$db = self::get_db();
		$sql = 'SELECT topic_title
			FROM ' . TOPICS_TABLE . '
			WHERE topic_id = 1';
		$result = $db->sql_query_limit($sql, 1);
		$original_title = (string) $db->sql_fetchfield('topic_title');
		$db->sql_freeresult($result);

		$stored_title = 'Party &#127881;';
		$display_title = "Party \u{1F389}";

		try
		{
			$db->sql_query('UPDATE ' . TOPICS_TABLE . "
				SET topic_title = '" . $db->sql_escape($stored_title) . "'
				WHERE topic_id = 1");
			$db->sql_query('UPDATE ' . CONFIG_TEXT_TABLE . "
				SET config_value = '1'
				WHERE config_name = 'postsmerging_excluded_topics'");
			$this->purge_cache();

			$crawler = self::request('GET', "adm/index.php?sid={$this->sid}&i=-rxu-postsmerging-acp-posts_merging_module&mode=config_posts_merging");
			$title = $crawler->filter('.postsmerging-topic-title');
			$this->assertCount(1, $title);
			$this->assertSame($display_title, $title->text());
			$this->assertStringNotContainsString('&#127881;', $title->text());

			$query = urlencode('Party');
			self::request('GET', "adm/index.php?sid={$this->sid}&i=-rxu-postsmerging-acp-posts_merging_module&mode=config_posts_merging&action=topic_search&q={$query}", [], false);
			$data = json_decode(self::$client->getResponse()->getContent(), true);

			$this->assertTrue($data['success']);
			$found = null;
			foreach ($data['topics'] as $topic)
			{
				if ($topic['topic_id'] === 1)
				{
					$found = $topic;
					break;
				}
			}

			$this->assertNotNull($found);
			$this->assertSame($display_title, $found['topic_title']);

			$query = urlencode("\u{1F389}");
			self::request('GET', "adm/index.php?sid={$this->sid}&i=-rxu-postsmerging-acp-posts_merging_module&mode=config_posts_merging&action=topic_search&q={$query}", [], false);
			$data = json_decode(self::$client->getResponse()->getContent(), true);

			$this->assertTrue($data['success']);
			$found = null;
			foreach ($data['topics'] as $topic)
			{
				if ($topic['topic_id'] === 1)
				{
					$found = $topic;
					break;
				}
			}

			$this->assertNotNull($found);
			$this->assertSame($display_title, $found['topic_title']);
		}
		finally
		{
			$db->sql_query('UPDATE ' . TOPICS_TABLE . "
				SET topic_title = '" . $db->sql_escape($original_title) . "'
				WHERE topic_id = 1");
			$this->purge_cache();
		}
	}

	public function test_password_protected_forum_is_hidden_from_non_founder_admin()
	{
		$username = 'merging_admin';
		$user_id = $this->create_user($username);
		$this->add_user_group('ADMINISTRATORS', [$username]);

		$db = self::get_db();
		$sql = 'SELECT forum_password
			FROM ' . FORUMS_TABLE . '
			WHERE forum_id = 2';
		$result = $db->sql_query_limit($sql, 1);
		$original_password = (string) $db->sql_fetchfield('forum_password');
		$db->sql_freeresult($result);

		$sql = 'SELECT t.topic_title, f.forum_name
			FROM ' . TOPICS_TABLE . ' t
			LEFT JOIN ' . FORUMS_TABLE . ' f ON f.forum_id = t.forum_id
			WHERE t.topic_id = 1';
		$result = $db->sql_query_limit($sql, 1);
		$row = $db->sql_fetchrow($result);
		$db->sql_freeresult($result);
		$topic_title = html_entity_decode((string) $row['topic_title'], ENT_COMPAT, 'UTF-8');
		$forum_name = html_entity_decode((string) $row['forum_name'], ENT_COMPAT, 'UTF-8');

		try
		{
			$db->sql_query('UPDATE ' . FORUMS_TABLE . "
				SET forum_password = '" . $db->sql_escape($this->get_passwords_manager()->hash('secret')) . "'
				WHERE forum_id = 2");
			$db->sql_query('DELETE FROM ' . FORUMS_ACCESS_TABLE . ' WHERE forum_id = 2');
			$db->sql_query('UPDATE ' . CONFIG_TEXT_TABLE . "
				SET config_value = '1'
				WHERE config_name = 'postsmerging_excluded_topics'");
			$this->purge_cache();

			$this->login($username);
			$this->admin_login($username);

			self::request('GET', "adm/index.php?sid={$this->sid}&i=-rxu-postsmerging-acp-posts_merging_module&mode=config_posts_merging&action=topic_search&q=1", [], false);
			$data = json_decode(self::$client->getResponse()->getContent(), true);
			$this->assertTrue($data['success']);
			$this->assertSame([], $data['topics']);

			$crawler = self::request('GET', "adm/index.php?sid={$this->sid}&i=-rxu-postsmerging-acp-posts_merging_module&mode=config_posts_merging");
			$this->assertCount(0, $crawler->filter('#postsmerging_excluded_forums option[value="2"]'));
			$this->assertCount(0, $crawler->filter('.postsmerging-topic-row'));

			$db->sql_query('INSERT INTO ' . FORUMS_ACCESS_TABLE . ' ' . $db->sql_build_array('INSERT', [
				'forum_id'		=> 2,
				'user_id'		=> $user_id,
				'session_id'	=> (string) $this->sid,
			]));

			self::request('GET', "adm/index.php?sid={$this->sid}&i=-rxu-postsmerging-acp-posts_merging_module&mode=config_posts_merging&action=topic_search&q=1", [], false);
			$data = json_decode(self::$client->getResponse()->getContent(), true);
			$this->assertTrue($data['success']);
			$found = null;
			foreach ($data['topics'] as $topic)
			{
				if ($topic['topic_id'] === 1)
				{
					$found = $topic;
					break;
				}
			}
			$this->assertNotNull($found);
			$this->assertSame($topic_title, $found['topic_title']);
			$this->assertSame($forum_name, $found['forum_name']);

			$crawler = self::request('GET', "adm/index.php?sid={$this->sid}&i=-rxu-postsmerging-acp-posts_merging_module&mode=config_posts_merging");
			$this->assertCount(1, $crawler->filter('#postsmerging_excluded_forums option[value="2"]'));
			$this->assertCount(1, $crawler->filter('.postsmerging-topic-row'));
			$this->assertSame($topic_title, $crawler->filter('.postsmerging-topic-title')->text());
			$this->assertSame($forum_name, $crawler->filter('.postsmerging-topic-forum')->attr('title'));
		}
		finally
		{
			$db->sql_query('DELETE FROM ' . FORUMS_ACCESS_TABLE . ' WHERE forum_id = 2');
			$db->sql_query('UPDATE ' . FORUMS_TABLE . "
				SET forum_password = '" . $db->sql_escape($original_password) . "'
				WHERE forum_id = 2");
			$this->purge_cache();
		}
	}

	public function test_excluded_forums_truncate_long_names()
	{
		$this->login();
		$this->admin_login();

		$db = self::get_db();
		$sql = 'SELECT forum_name
			FROM ' . FORUMS_TABLE . '
			WHERE forum_id = 2';
		$result = $db->sql_query_limit($sql, 1);
		$original_name = (string) $db->sql_fetchfield('forum_name');
		$db->sql_freeresult($result);

		$long_name = 'A very long forum name that should be truncated in the excluded forums list';

		try
		{
			$sql = 'UPDATE ' . FORUMS_TABLE . "
				SET forum_name = '" . $db->sql_escape($long_name) . "'
				WHERE forum_id = 2";
			$db->sql_query($sql);
			$this->purge_cache();

			$crawler = self::request('GET', "adm/index.php?sid={$this->sid}&i=-rxu-postsmerging-acp-posts_merging_module&mode=config_posts_merging");
			$option = $crawler->filter('#postsmerging_excluded_forums option[value="2"]');

			$this->assertSame($long_name, $option->attr('title'));
			$this->assertStringEndsWith('…', $option->text());
		}
		finally
		{
			$sql = 'UPDATE ' . FORUMS_TABLE . "
				SET forum_name = '" . $db->sql_escape($original_name) . "'
				WHERE forum_id = 2";
			$db->sql_query($sql);
			$this->purge_cache();
		}
	}

	public function test_topic_search_endpoint()
	{
		$this->login();
		$this->admin_login();

		self::request('GET', "adm/index.php?sid={$this->sid}&i=-rxu-postsmerging-acp-posts_merging_module&mode=config_posts_merging&action=topic_search&q=1", [], false);
		$data = json_decode(self::$client->getResponse()->getContent(), true);

		$this->assertTrue($data['success']);
		$this->assertSame(1, $data['topics'][0]['topic_id']);

		$db = self::get_db();
		$sql = 'SELECT topic_title
			FROM ' . TOPICS_TABLE . '
			WHERE topic_id = 1';
		$result = $db->sql_query_limit($sql, 1);
		$title = (string) $db->sql_fetchfield('topic_title');
		$db->sql_freeresult($result);

		$query = urlencode(substr($title, 0, 8));
		self::request('GET', "adm/index.php?sid={$this->sid}&i=-rxu-postsmerging-acp-posts_merging_module&mode=config_posts_merging&action=topic_search&q={$query}", [], false);
		$data = json_decode(self::$client->getResponse()->getContent(), true);

		$this->assertTrue($data['success']);
		$this->assertNotEmpty($data['topics']);
		$this->assertContains(1, array_column($data['topics'], 'topic_id'));

		self::request('GET', "adm/index.php?sid={$this->sid}&i=-rxu-postsmerging-acp-posts_merging_module&mode=config_posts_merging&action=topic_search&q=zzzzzznotopic", [], false);
		$data = json_decode(self::$client->getResponse()->getContent(), true);

		$this->assertTrue($data['success']);
		$this->assertSame([], $data['topics']);
	}

	public function test_topic_search_is_case_insensitive()
	{
		$this->login();
		$this->admin_login();

		$db = self::get_db();
		$sql = 'SELECT topic_title
			FROM ' . TOPICS_TABLE . '
			WHERE topic_id = 1';
		$result = $db->sql_query_limit($sql, 1);
		$original_title = (string) $db->sql_fetchfield('topic_title');
		$db->sql_freeresult($result);

		$test_title = 'CaseInsensitiveSearchTopic';

		try
		{
			$db->sql_query('UPDATE ' . TOPICS_TABLE . "
				SET topic_title = '" . $db->sql_escape($test_title) . "'
				WHERE topic_id = 1");
			$this->purge_cache();

			$query = urlencode(utf8_strtolower($test_title));
			self::request('GET', "adm/index.php?sid={$this->sid}&i=-rxu-postsmerging-acp-posts_merging_module&mode=config_posts_merging&action=topic_search&q={$query}", [], false);
			$data = json_decode(self::$client->getResponse()->getContent(), true);

			$this->assertTrue($data['success']);
			$this->assertContains(1, array_column($data['topics'], 'topic_id'));
		}
		finally
		{
			$db->sql_query('UPDATE ' . TOPICS_TABLE . "
				SET topic_title = '" . $db->sql_escape($original_title) . "'
				WHERE topic_id = 1");
			$this->purge_cache();
		}
	}

	public function test_topic_search_matches_non_ascii_title_with_exact_case()
	{
		$this->login();
		$this->admin_login();

		$db = self::get_db();
		$sql = 'SELECT topic_title
			FROM ' . TOPICS_TABLE . '
			WHERE topic_id = 1';
		$result = $db->sql_query_limit($sql, 1);
		$original_title = (string) $db->sql_fetchfield('topic_title');
		$db->sql_freeresult($result);

		$test_title = "\u{041F}\u{0440}\u{0438}\u{0432}\u{0435}\u{0442} Topic";

		try
		{
			$db->sql_query('UPDATE ' . TOPICS_TABLE . "
				SET topic_title = '" . $db->sql_escape($test_title) . "'
				WHERE topic_id = 1");
			$this->purge_cache();

			$query = urlencode("\u{041F}\u{0440}\u{0438}\u{0432}\u{0435}\u{0442}");
			self::request('GET', "adm/index.php?sid={$this->sid}&i=-rxu-postsmerging-acp-posts_merging_module&mode=config_posts_merging&action=topic_search&q={$query}", [], false);
			$data = json_decode(self::$client->getResponse()->getContent(), true);

			$this->assertTrue($data['success']);
			$this->assertContains(1, array_column($data['topics'], 'topic_id'));
		}
		finally
		{
			$db->sql_query('UPDATE ' . TOPICS_TABLE . "
				SET topic_title = '" . $db->sql_escape($original_title) . "'
				WHERE topic_id = 1");
			$this->purge_cache();
		}
	}

	public function test_separator_module()
	{
		$this->login();
		$this->admin_login();

		$this->add_lang_ext('rxu/postsmerging', 'info_acp_posts_merging');
		$this->add_lang_ext('rxu/postsmerging', 'info_acp_posts_merging_separator');

		$crawler = self::request('GET', "adm/index.php?sid={$this->sid}&i=-rxu-postsmerging-acp-posts_merging_module&mode=separator");
		$this->assertContainsLang('ACP_POSTS_MERGING_SEPARATOR', $crawler->filter('div[class="main"] > h1')->text());
		$this->assertContainsLang('ACP_POSTS_MERGING_SEPARATOR_EXPLAIN', $crawler->filter('div[class="main"] > p')->text());
		$this->assertContainsLang('MERGE_SEPARATOR_DEFAULT_LANGUAGE', $crawler->filter('div[class="main"]')->text());
		$this->assertContainsLang('MERGE_SEPARATOR_LANGUAGES', $crawler->filter('#merge-separator-languages > legend')->text());

		$explain = $crawler->filter('#merge-separator-explain')->text();
		$this->assertStringContainsString('{TIME}', $explain);
		$this->assertStringContainsString('{L_...}', $explain);
		$this->assertCount(1, $crawler->filter('#postsmerging_color_toggle'));
		$this->assertCount(1, $crawler->filter('#postsmerging_color_popover[hidden]'));
		$this->assertCount(1, $crawler->filter('#postsmerging_color_palette'));
		$this->assertCount(1, $crawler->filter('input[type="color"]'));
		$this->assertCount(1, $crawler->filter('script[src*="acp_posts_merging_separator.js"]'));
		$this->assertStringNotContainsString('[size=85]', $crawler->filter('div[class="main"]')->text());
		$this->assertContainsLang('MERGE_SEPARATOR_CUSTOM', $crawler->filter('div[class="main"]')->text());
		$this->assertContainsLang('MERGE_SEPARATOR_CUSTOM', $crawler->filter('#merge-separator-custom > legend')->text());
		$this->assertCount(1, $crawler->filter('tr.merge-separator-selected'));
		$this->assertCount(0, $crawler->filter('table.table1 tr.row2'));

		// The effective separator is previewed immediately, before saving.
		$this->assertCount(1, $crawler->filter('#merge-separator-preview'));
		$this->assertStringContainsString('Added after', $crawler->filter('#merge-separator-preview p')->text());

		// Preview must use the same formatter as the posting path and
		// must not keep leading/trailing empty lines of the template.
		$form = $crawler->selectButton('Preview')->form();
		$form->setValues([
			'separator_mode'				=> 'custom',
			'postsmerging_separator_text'	=> "\n\nMerged after the time: {TIME}\n",
		]);
		$crawler = self::submit($form);
		$this->assertContainsLang('ACP_POSTS_MERGING_SEPARATOR_PREVIEW', $crawler->filter('#merge-separator-preview legend')->text());
		$this->assertStringContainsString('Merged after the time: 3 hours 17 minutes 56 seconds', $crawler->filter('#merge-separator-preview p')->text());
		$this->assertStringStartsWith('Merged after the time:', $crawler->filter('#merge-separator-preview p')->html());

		// Save the custom separator.
		$form = $crawler->selectButton('Submit')->form();
		$form->setValues([
			'separator_mode'				=> 'custom',
			'postsmerging_separator_text'	=> 'Merged after the time: {TIME}',
		]);
		$crawler = self::submit($form);
		$this->assertContainsLang('CONFIG_UPDATED', $crawler->filter('div[class="successbox"] > p')->text());

		$map = $this->get_separator_map();
		$this->assertSame('Merged after the time: {TIME}', $map['en']);

		$crawler = self::request('GET', "adm/index.php?sid={$this->sid}&i=-rxu-postsmerging-acp-posts_merging_module&mode=separator");
		$this->assertStringContainsString('Merged after the time: {TIME}', $crawler->filter('textarea')->text());

		// Switch the default language back to the built-in translation.
		$form = $crawler->selectButton('Submit')->form();
		$form->setValues([
			'separator_mode'	=> 'builtin',
		]);
		$crawler = self::submit($form);
		$this->assertContainsLang('CONFIG_UPDATED', $crawler->filter('div[class="successbox"] > p')->text());

		$map = $this->get_separator_map();
		$this->assertSame('{L_MERGE_SEPARATOR}', $map['en']);

		$crawler = self::request('GET', "adm/index.php?sid={$this->sid}&i=-rxu-postsmerging-acp-posts_merging_module&mode=separator");
		$this->assertStringContainsString('{L_MERGE_SEPARATOR}', $crawler->filter('textarea')->text());

		// Explicitly disable the separator.
		$form = $crawler->selectButton('Submit')->form();
		$form->setValues([
			'separator_mode'	=> 'none',
		]);
		$crawler = self::submit($form);
		$this->assertContainsLang('CONFIG_UPDATED', $crawler->filter('div[class="successbox"] > p')->text());

		$map = $this->get_separator_map();
		$this->assertArrayHasKey('en', $map);
		$this->assertNull($map['en']);

		$crawler = self::request('GET', "adm/index.php?sid={$this->sid}&i=-rxu-postsmerging-acp-posts_merging_module&mode=separator");
		$main = $crawler->filter('div[class="main"]');
		$this->assertContainsLang('MERGE_SEPARATOR_PREVIEW_EMPTY', $main->text());
		$this->assertStringContainsString('line break', $main->text());
	}

	public function test_separator_preview_works_below_min_post_chars()
	{
		$this->login();
		$this->admin_login();

		$db = self::get_db();
		$sql = 'SELECT config_value
			FROM ' . CONFIG_TABLE . "
			WHERE config_name = 'min_post_chars'";
		$result = $db->sql_query_limit($sql, 1);
		$original_min_post_chars = (string) $db->sql_fetchfield('config_value');
		$db->sql_freeresult($result);

		try
		{
			$db->sql_query('UPDATE ' . CONFIG_TABLE . "
				SET config_value = '10'
				WHERE config_name = 'min_post_chars'");
			$db->sql_query('UPDATE ' . CONFIG_TEXT_TABLE . "
				SET config_value = '{\"en\":\"..\"}'
				WHERE config_name = 'postsmerging_separators'");
			$this->purge_cache();

			$crawler = self::request('GET', "adm/index.php?sid={$this->sid}&i=-rxu-postsmerging-acp-posts_merging_module&mode=separator");

			$this->assertCount(1, $crawler->filter('#merge-separator-preview'));
			$this->assertSame('..', $crawler->filter('#merge-separator-preview p')->text());
			$this->assertStringNotContainsString('Cannot load XML', $crawler->filter('div[class="main"]')->text());
		}
		finally
		{
			$db->sql_query('UPDATE ' . CONFIG_TABLE . "
				SET config_value = '" . $db->sql_escape($original_min_post_chars) . "'
				WHERE config_name = 'min_post_chars'");
			$this->purge_cache();
		}
	}

	public function test_separator_preserves_leading_and_trailing_newlines()
	{
		$this->login();
		$this->admin_login();

		$this->add_lang_ext('rxu/postsmerging', 'info_acp_posts_merging');

		$posted_separator = "\n\nMerged after: {TIME}\n\n";

		$crawler = self::request('GET', "adm/index.php?sid={$this->sid}&i=-rxu-postsmerging-acp-posts_merging_module&mode=separator");
		$form = $crawler->selectButton('Submit')->form();
		$form->setValues([
			'separator_mode'				=> 'custom',
			'postsmerging_separator_text'	=> $posted_separator,
		]);
		$crawler = self::submit($form);
		$this->assertContainsLang('CONFIG_UPDATED', $crawler->filter('div[class="successbox"] > p')->text());

		$map = $this->get_separator_map();
		$this->assertSame($posted_separator, $map['en']);

		$crawler = self::request('GET', "adm/index.php?sid={$this->sid}&i=-rxu-postsmerging-acp-posts_merging_module&mode=separator");
		$textarea = $crawler->filter('textarea[name="postsmerging_separator_text"]');
		$this->assertSame($posted_separator, $textarea->text());
	}

	public function test_separator_with_emoji_is_stored_escaped()
	{
		$this->login();
		$this->admin_login();

		$this->add_lang_ext('rxu/postsmerging', 'info_acp_posts_merging');

		$posted_separator = "Merged \u{1F389} after {TIME}";

		$crawler = self::request('GET', "adm/index.php?sid={$this->sid}&i=-rxu-postsmerging-acp-posts_merging_module&mode=separator");
		$form = $crawler->selectButton('Submit')->form();
		$form->setValues([
			'separator_mode'				=> 'custom',
			'postsmerging_separator_text'	=> $posted_separator,
		]);
		$crawler = self::submit($form);
		$this->assertContainsLang('CONFIG_UPDATED', $crawler->filter('div[class="successbox"] > p')->text());

		$raw = $this->get_config_text_value('postsmerging_separators');
		$this->assertStringContainsString('\\ud83c\\udf89', $raw);
		$this->assertStringNotContainsString("\u{1F389}", $raw);

		$map = $this->get_separator_map();
		$this->assertSame($posted_separator, $map['en']);

		$crawler = self::request('GET', "adm/index.php?sid={$this->sid}&i=-rxu-postsmerging-acp-posts_merging_module&mode=separator");
		$textarea = $crawler->filter('textarea[name="postsmerging_separator_text"]');
		$this->assertSame($posted_separator, $textarea->text());
	}

	public function test_separator_special_characters_round_trip()
	{
		$this->login();
		$this->admin_login();

		$this->add_lang_ext('rxu/postsmerging', 'info_acp_posts_merging');
		$this->add_lang_ext('rxu/postsmerging', 'info_acp_posts_merging_separator');

		$posted_separator = 'Merged & "quoted" <tag> it\'s after {TIME}';
		$stored_separator = 'Merged &amp; &quot;quoted&quot; &lt;tag&gt; it\'s after {TIME}';

		$crawler = self::request('GET', "adm/index.php?sid={$this->sid}&i=-rxu-postsmerging-acp-posts_merging_module&mode=separator");
		$form = $crawler->selectButton('Submit')->form();
		$form->setValues([
			'separator_mode'				=> 'custom',
			'postsmerging_separator_text'	=> $posted_separator,
		]);
		$crawler = self::submit($form);
		$this->assertContainsLang('CONFIG_UPDATED', $crawler->filter('div[class="successbox"] > p')->text());

		$map = $this->get_separator_map();
		$this->assertSame($stored_separator, $map['en']);

		// The textarea must show the original text, not HTML entities.
		$crawler = self::request('GET', "adm/index.php?sid={$this->sid}&i=-rxu-postsmerging-acp-posts_merging_module&mode=separator");
		$textarea = $crawler->filter('textarea[name="postsmerging_separator_text"]');
		$this->assertSame($posted_separator, $textarea->text());

		// Resubmitting the form without changes must not escape it again.
		$form = $crawler->selectButton('Submit')->form();
		$this->assertSame($posted_separator, $form['postsmerging_separator_text']->getValue());
		$crawler = self::submit($form);
		$this->assertContainsLang('CONFIG_UPDATED', $crawler->filter('div[class="successbox"] > p')->text());

		$map = $this->get_separator_map();
		$this->assertSame($stored_separator, $map['en']);

		// The preview receives the escaped value and displays it as text.
		$crawler = self::request('GET', "adm/index.php?sid={$this->sid}&i=-rxu-postsmerging-acp-posts_merging_module&mode=separator");
		$form = $crawler->selectButton('Preview')->form();
		$crawler = self::submit($form);
		$preview = $crawler->filter('#merge-separator-preview')->text();
		$this->assertStringContainsString('Merged & "quoted"', $preview);
		$this->assertStringContainsString('it\'s after', $preview);
		$this->assertStringNotContainsString('Merged &amp;', $preview);
	}

	public function test_saving_excluded_options()
	{
		$this->login();
		$this->admin_login();

		$this->add_lang_ext('rxu/postsmerging', 'info_acp_posts_merging');

		$crawler = self::request('GET', "adm/index.php?sid={$this->sid}&i=-rxu-postsmerging-acp-posts_merging_module&mode=config_posts_merging");
		$form = $crawler->selectButton('Submit')->form();
		$form->setValues([
			'config[postsmerging_interval]'		=> '5',
			'postsmerging_excluded_forums'		=> ['2'],
			'config[postsmerging_excluded_topics]'	=> '10,11',
		]);
		$crawler = self::submit($form);
		$this->assertContainsLang('CONFIG_UPDATED', $crawler->filter('div[class="successbox"] > p')->text());

		$db = self::get_db();
		$sql = 'SELECT config_value
			FROM ' . CONFIG_TABLE . "
			WHERE config_name = 'postsmerging_interval'";
		$result = $db->sql_query_limit($sql, 1);
		$this->assertSame('5', (string) $db->sql_fetchfield('config_value'));
		$db->sql_freeresult($result);

		$this->assertSame('2', $this->get_config_text_value('postsmerging_excluded_forums'));
		$this->assertSame('10,11', $this->get_config_text_value('postsmerging_excluded_topics'));
	}

	public function test_invalid_excluded_topics_are_rejected()
	{
		$this->login();
		$this->admin_login();

		$this->add_lang_ext('rxu/postsmerging', 'info_acp_posts_merging');

		$config_value = $this->get_config_text_value('postsmerging_excluded_topics');

		$crawler = self::request('GET', "adm/index.php?sid={$this->sid}&i=-rxu-postsmerging-acp-posts_merging_module&mode=config_posts_merging");
		$form = $crawler->selectButton('Submit')->form();
		$form->setValues([
			'config[postsmerging_interval]'			=> '5',
			'postsmerging_excluded_forums'			=> ['2'],
			'config[postsmerging_excluded_topics]'	=> '10,invalid',
		]);
		$crawler = self::submit($form);

		$this->assertContainsLang('MERGE_NO_TOPICS_INVALID', $crawler->filter('div[class="errorbox"]')->text());

		// The admin's forum selection must survive the error.
		$option = $crawler->filter('#postsmerging_excluded_forums option[value="2"]');
		$this->assertCount(1, $option);
		$this->assertSame('selected', $option->attr('selected'));

		$this->assertSame($config_value, $this->get_config_text_value('postsmerging_excluded_topics'));
	}
}
