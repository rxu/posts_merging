<?php
/**
 *
 * Posts Merging extension for the phpBB Forum Software package.
 *
 * @copyright (c) 2020, rxu, https://www.phpbbguru.net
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
		$db->sql_query('UPDATE ' . CONFIG_TABLE . " SET config_value = '' WHERE config_name = 'postsmerging_excluded_forums'");
		$db->sql_query('UPDATE ' . CONFIG_TABLE . " SET config_value = '' WHERE config_name = 'postsmerging_excluded_topics'");
		$db->sql_query('UPDATE ' . CONFIG_TEXT_TABLE . " SET config_value = '{L_MERGE_SEPARATOR}' WHERE config_name = 'postsmerging_separator_text'");
		$this->purge_cache();
	}

	public function test_acp_module()
	{
		$this->login();
		$this->admin_login();

		$this->add_lang_ext('rxu/postsmerging', 'info_acp_posts_merging');

		$crawler = self::request('GET', "adm/index.php?sid={$this->sid}&i=-rxu-postsmerging-acp-posts_merging_module&mode=config_posts_merging");
		$this->assertContainsLang('ACP_POSTS_MERGING', $crawler->filter('div[class="main"] > h1')->text());
		$this->assertContainsLang('ACP_POSTS_MERGING_EXPLAIN', $crawler->filter('div[class="main"] > p')->text());

		$form = $crawler->selectButton('Preview')->form();
		$crawler = self::submit($form);
		$this->assertContainsLang('ACP_POSTS_MERGING_SEPARATOR_PREVIEW', $crawler->filter('fieldset > fieldset > legend')->text());

		$form = $crawler->selectButton('Submit')->form();
		$crawler = self::submit($form);
		$this->assertContainsLang('CONFIG_UPDATED', $crawler->filter('div[class="successbox"] > p')->text());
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
		$sql = 'SELECT config_name, config_value
			FROM ' . CONFIG_TABLE . "
			WHERE config_name IN ('postsmerging_interval', 'postsmerging_excluded_forums', 'postsmerging_excluded_topics')";
		$result = $db->sql_query($sql);
		$config = $db->sql_fetchrowset($result);
		$db->sql_freeresult($result);

		$config = array_column($config, 'config_value', 'config_name');
		$this->assertSame('5', $config['postsmerging_interval']);
		$this->assertSame('2', $config['postsmerging_excluded_forums']);
		$this->assertSame('10,11', $config['postsmerging_excluded_topics']);
	}

	public function test_changing_merge_separator()
	{
		$this->login();
		$this->admin_login();

		$this->add_lang_ext('rxu/postsmerging', 'info_acp_posts_merging');

		$crawler = self::request('GET', "adm/index.php?sid={$this->sid}&i=-rxu-postsmerging-acp-posts_merging_module&mode=config_posts_merging");
		$this->assertContainsLang('ACP_POSTS_MERGING', $crawler->filter('div[class="main"] > h1')->text());
		$this->assertContainsLang('ACP_POSTS_MERGING_EXPLAIN', $crawler->filter('div[class="main"] > p')->text());

		$form = $crawler->selectButton('Preview')->form([
			'postsmerging_separator_text' => 'Merged after the time: {TIME}',
		]);
		$crawler = self::submit($form);
		$this->assertStringContainsString('Merged after the time: 3 hours 17 minutes 56 seconds', $crawler->filter('fieldset > fieldset > p')->text());

		// test saving new separator
		$form = $crawler->selectButton('Submit')->form();
		$crawler = self::submit($form);
		$this->assertContainsLang('CONFIG_UPDATED', $crawler->filter('div[class="successbox"] > p')->text());
		$crawler = self::request('GET', "adm/index.php?sid={$this->sid}&i=-rxu-postsmerging-acp-posts_merging_module&mode=config_posts_merging");
		$this->assertStringContainsString('Merged after the time: {TIME}', $crawler->filter('textarea')->text());

		// Revert separator back to default {L_MERGE_SEPARATOR}
		$form = $crawler->selectButton('Submit')->form([
			'postsmerging_separator_text' => '{L_MERGE_SEPARATOR}',
		]);
		$crawler = self::submit($form);
		$this->assertContainsLang('CONFIG_UPDATED', $crawler->filter('div[class="successbox"] > p')->text());
		$crawler = self::request('GET', "adm/index.php?sid={$this->sid}&i=-rxu-postsmerging-acp-posts_merging_module&mode=config_posts_merging");
		$this->assertStringContainsString('{L_MERGE_SEPARATOR}', $crawler->filter('textarea')->text());
	}
}
