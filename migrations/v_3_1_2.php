<?php
/**
 *
 * Posts Merging extension for the phpBB Forum Software package.
 *
 * @copyright (c) 2020, rxu, https://www.phpbbguru.net
 * @license GNU General Public License, version 2 (GPL-2.0)
 *
 */

namespace rxu\postsmerging\migrations;

/**
 * Move the excluded topics list from config to config_text.
 *
 * The value can exceed the varchar(255) limit of the config table, so it is
 * stored in config_text instead. The old config row is removed afterwards.
 */
class v_3_1_2 extends \phpbb\db\migration\migration
{
	const CONFIG_KEY = 'postsmerging_excluded_topics';

	static public function depends_on()
	{
		return ['\rxu\postsmerging\migrations\v_3_1_1'];
	}

	public function update_data()
	{
		$value = isset($this->config[self::CONFIG_KEY]) ? (string) $this->config[self::CONFIG_KEY] : '';

		// The default value added by v_3_0_1 is 0, which means "no topics".
		if ($value === '0')
		{
			$value = '';
		}

		return [
			['config_text.add', [self::CONFIG_KEY, $value]],
			['config.remove', [self::CONFIG_KEY]],
		];
	}
}
