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

class acp_posts_merging_module_test extends \phpbb_test_case
{
	/**
	 * Create the ACP module with the given access data.
	 *
	 * @param bool  $is_founder        Whether the admin is a founder
	 * @param array $readable_forum_ids Forum IDs the admin can read
	 *
	 * @return \rxu\postsmerging\acp\posts_merging_module
	 */
	protected function get_module($is_founder, array $readable_forum_ids = [])
	{
		$module = new class extends \rxu\postsmerging\acp\posts_merging_module {
			public function merge_forums(array $posted_ids, $config)
			{
				return $this->merge_preserved_forums($posted_ids, $config);
			}

			public function forums_list_too_long($value)
			{
				return $this->is_forums_list_too_long($value);
			}
		};

		$module->is_founder = $is_founder;
		$module->readable_forum_ids = $is_founder ? null : $readable_forum_ids;

		return $module;
	}

	public function test_founder_keeps_all_posted_forums()
	{
		$config = new \phpbb\config\config([
			'postsmerging_excluded_forums'	=> '2,3',
		]);

		$module = $this->get_module(true);

		$this->assertSame([2, 5], $module->merge_forums([2, 5], $config));
	}

	public function test_non_founder_drops_unreadable_posted_forums()
	{
		$config = new \phpbb\config\config([
			'postsmerging_excluded_forums'	=> '2,3',
		]);

		$module = $this->get_module(false, [2, 4]);

		// Forum 5 is posted but not readable, forum 3 was stored earlier
		// and is not readable either, so it must be preserved.
		$this->assertSame([2, 3], array_values($module->merge_forums([2, 5], $config)));
	}

	public function test_non_founder_keeps_only_preserved_forums()
	{
		$config = new \phpbb\config\config([
			'postsmerging_excluded_forums'	=> '3',
		]);

		$module = $this->get_module(false, [2, 4]);

		$this->assertSame([3], array_values($module->merge_forums([5], $config)));
	}

	public function test_forums_list_length()
	{
		$module = $this->get_module(true);

		$this->assertFalse($module->forums_list_too_long(str_repeat('1', 255)));
		$this->assertTrue($module->forums_list_too_long(str_repeat('1', 256)));
	}
}
