<?php
/**
 *
 * Posts Merging extension for the phpBB Forum Software package.
 *
 * @copyright (c) 2020, rxu, https://www.phpbbguru.net
 * @license GNU General Public License, version 2 (GPL-2.0)
 *
 */

namespace rxu\postsmerging\acp;

class posts_merging_info
{
	function module()
	{
		return [
			'filename'	=> '\rxu\postsmerging\acp\posts_merging_module',
			'title'		=> 'ACP_POSTS_MERGING_SETTINGS',
			'version'	=> '3.1.1',
			'modes'		=> [
				'config_posts_merging'	=> ['title' => 'SETTINGS', 'auth' => 'ext_rxu/postsmerging && acl_a_board', 'cat' => ['ACP_POSTS_MERGING_SETTINGS']],
				'separator'				=> ['title' => 'ACP_POSTS_MERGING_SEPARATOR', 'auth' => 'ext_rxu/postsmerging && acl_a_board', 'cat' => ['ACP_POSTS_MERGING_SETTINGS']],
			],
		];
	}
}
