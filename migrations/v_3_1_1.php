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
 * Rename the general settings mode so the ACP menu does not duplicate
 * the parent "Posts merging" entry.
 */
class v_3_1_1 extends \phpbb\db\migration\migration
{
	const MODULE_BASENAME = '\rxu\postsmerging\acp\posts_merging_module';
	const MODULE_MODE = 'config_posts_merging';
	const OLD_LANGNAME = 'ACP_POSTS_MERGING_SETTINGS';
	const NEW_LANGNAME = 'SETTINGS';

	public static function depends_on()
	{
		return ['\rxu\postsmerging\migrations\v_3_1_0'];
	}

	public function update_data()
	{
		return [
			['custom', [[$this, 'rename_settings_mode']]],
		];
	}

	public function revert_data()
	{
		return [
			['custom', [[$this, 'restore_settings_mode_name']]],
		];
	}

	/**
	 * Rename the mode from "Posts merging" to "Settings".
	 *
	 * @return bool
	 */
	public function rename_settings_mode()
	{
		$this->update_module_langname(self::OLD_LANGNAME, self::NEW_LANGNAME);

		return true;
	}

	/**
	 * Restore the old mode language name on revert.
	 *
	 * @return bool
	 */
	public function restore_settings_mode_name()
	{
		$this->update_module_langname(self::NEW_LANGNAME, self::OLD_LANGNAME);

		return true;
	}

	/**
	 * Update the module language name and clear the ACP module cache.
	 *
	 * @param string $old_name Old language key
	 * @param string $new_name New language key
	 *
	 * @return void
	 */
	protected function update_module_langname($old_name, $new_name)
	{
		$sql = 'UPDATE ' . MODULES_TABLE . "
			SET module_langname = '" . $this->db->sql_escape($new_name) . "'
			WHERE module_class = 'acp'
				AND module_mode = '" . $this->db->sql_escape(self::MODULE_MODE) . "'
				AND module_langname = '" . $this->db->sql_escape($old_name) . "'
				AND module_basename = '" . $this->db->sql_escape(self::MODULE_BASENAME) . "'";
		$this->db->sql_query($sql);

		$this->clear_module_cache();
	}

	/**
	 * Remove the cached ACP module list.
	 *
	 * @return void
	 */
	protected function clear_module_cache()
	{
		global $phpbb_container;

		if (isset($phpbb_container) && $phpbb_container->has('module.manager'))
		{
			$phpbb_container->get('module.manager')->remove_cache_file('acp');
		}
	}
}
