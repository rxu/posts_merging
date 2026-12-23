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

class helper_test extends \phpbb_test_case
{
	protected function setUp(): void
	{
		parent::setUp();

		global $phpbb_dispatcher;
		$phpbb_dispatcher = new \phpbb_mock_event_dispatcher();
	}

	/**
	 * Create the helper with the supplied dependencies.
	 *
	 * @param array                                $config Config values
	 * @param \phpbb\db\driver\driver_interface    $db     DBAL object
	 * @param \phpbb\auth\auth                     $auth   Auth object
	 *
	 * @return \rxu\postsmerging\core\helper
	 */
	protected function get_helper($config = [], $db = null, $auth = null)
	{
		global $phpbb_root_path, $phpEx;

		$config = array_merge([
			'postsmerging_excluded_forums'	=> '',
			'postsmerging_excluded_topics'	=> '',
		], $config);

		$config_text = $this->createMock(\phpbb\config\db_text::class);
		$config_text->method('get')
			->willReturnCallback(function ($name) use ($config) {
				return (string) $config[$name];
			});

		$db = $db ?: $this->createMock(\phpbb\db\driver\driver_interface::class);
		$auth = $auth ?: $this->createMock(\phpbb\auth\auth::class);

		return new \rxu\postsmerging\core\helper($config_text, $db, $auth, $phpbb_root_path, $phpEx, 'phpbb_postsmerging');
	}

	public function excluded_from_merge_data()
	{
		return [
			['', '', 1, 1, false],
			['2', '', 2, 1, true],
			['1,2', '', 2, 1, true],
			[' 2 , 3 ', '', 3, 1, true],
			['', '5', 1, 5, true],
			['', '4,5', 1, 5, true],
			['', ' 5 ', 1, 5, true],
			['2,3', '4,5', 6, 7, false],
		];
	}

	/**
	 * @dataProvider excluded_from_merge_data
	 */
	public function test_excluded_from_merge($excluded_forums, $excluded_topics, $forum_id, $topic_id, $expected)
	{
		$helper = $this->get_helper([
			'postsmerging_excluded_forums'	=> $excluded_forums,
			'postsmerging_excluded_topics'	=> $excluded_topics,
		]);

		$this->assertSame($expected, $helper->excluded_from_merge([
			'forum_id'	=> $forum_id,
			'topic_id'	=> $topic_id,
		]));
	}

	public function post_needs_approval_data()
	{
		return [
			// f_noapprove, force_approved_state, expected
			[false, null, true],
			[false, true, false],
			[false, false, true],
			[true, null, false],
			[true, true, false],
			[true, false, true],
		];
	}

	/**
	 * @dataProvider post_needs_approval_data
	 */
	public function test_post_needs_approval($can_approve, $force_approved_state, $expected)
	{
		$auth = $this->createMock(\phpbb\auth\auth::class);
		$auth->expects($this->once())
			->method('acl_get')
			->with('f_noapprove', 2)
			->willReturn($can_approve);

		$data = ['forum_id' => 2];
		if (!is_null($force_approved_state))
		{
			$data['force_approved_state'] = $force_approved_state;
		}

		$this->assertSame($expected, $this->get_helper([], null, $auth)->post_needs_approval($data));
	}

	public function test_get_time_interval()
	{
		$helper = $this->get_helper();

		$interval = $helper->get_time_interval(1000000000, 1000011056); // 3 hours 4 minutes 16 seconds

		$this->assertEquals(3, $interval->h);
		$this->assertEquals(4, $interval->i);
		$this->assertEquals(16, $interval->s);
	}

	public function count_post_attachments_data()
	{
		return [
			[2, 2],
			[false, 0],
		];
	}

	/**
	 * @dataProvider count_post_attachments_data
	 */
	public function test_count_post_attachments($fetch_result, $expected)
	{
		$db = $this->createMock(\phpbb\db\driver\driver_interface::class);
		$db->expects($this->once())
			->method('sql_query')
			->with($this->stringContains('post_msg_id = 7'))
			->willReturn('result');
		$db->expects($this->once())
			->method('sql_fetchfield')
			->with('num_attachments')
			->willReturn($fetch_result);
		$db->expects($this->once())
			->method('sql_freeresult')
			->with('result');

		$this->assertSame($expected, $this->get_helper([], $db)->count_post_attachments(7));
	}

	public function test_store_original_post_time()
	{
		$db = $this->createMock(\phpbb\db\driver\driver_interface::class);
		$db->expects($this->once())
			->method('sql_build_array')
			->with('INSERT', [
				'post_id'		=> 7,
				'post_created'	=> 1234567890,
				'topic_id'		=> 3,
				'forum_id'		=> 2,
			])
			->willReturn('post_id = 7, post_created = 1234567890, topic_id = 3, forum_id = 2');
		$db->expects($this->once())
			->method('sql_query')
			->with($this->stringContains('INSERT INTO phpbb_postsmerging'));

		$this->get_helper([], $db)->store_original_post_time(7, 1234567890, 3, 2);
	}

	public function test_delete_merged_post_times()
	{
		$db = $this->createMock(\phpbb\db\driver\driver_interface::class);
		$db->expects($this->once())
			->method('sql_in_set')
			->with('post_id', [7, 8])
			->willReturn('post_id IN (7, 8)');
		$db->expects($this->once())
			->method('sql_query')
			->with($this->logicalAnd(
				$this->stringContains('DELETE FROM phpbb_postsmerging'),
				$this->stringContains('post_id IN (7, 8)')
			));

		$this->get_helper([], $db)->delete_merged_post_times([7, 8]);
	}

	public function test_delete_merged_post_times_skips_empty_list()
	{
		$db = $this->createMock(\phpbb\db\driver\driver_interface::class);
		$db->expects($this->never())
			->method('sql_query');

		$this->get_helper([], $db)->delete_merged_post_times([]);
	}

	public function test_prepare_text_for_storage_requires_all_flags()
	{
		$method = new \ReflectionMethod(\rxu\postsmerging\core\helper::class, 'prepare_text_for_storage');

		$this->assertSame(9, $method->getNumberOfParameters());
		$this->assertSame(9, $method->getNumberOfRequiredParameters());
	}

	public function test_prepare_text_for_merge()
	{
		$bbcode_uid = '1a2b3c4d';
		$data = [
			'post_text'		=> "Hello [b:$bbcode_uid]world[/b:$bbcode_uid] &amp; [i:$bbcode_uid]everyone[/i:$bbcode_uid]",
			'bbcode_uid'	=> $bbcode_uid,
		];

		$text = $this->get_helper()->prepare_text_for_merge($data);

		$this->assertStringContainsString('Hello [b]world[/b] & [i]everyone[/i]', $text);
		$this->assertStringNotContainsString($bbcode_uid, $text);
	}
}
