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
 * stored in config_text instead. The move is done through custom steps so the
 * value is still available on revert.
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
		return [
			['custom', [[$this, 'move_topics_to_config_text']]],
		];
	}

	public function revert_data()
	{
		return [
			['custom', [[$this, 'restore_topics_to_config']]],
		];
	}

	/**
	 * Copy the excluded topics list to config_text and remove the old config.
	 *
	 * @return bool
	 */
	public function move_topics_to_config_text()
	{
		if ($this->get_config_text(self::CONFIG_KEY) === null)
		{
			$value = isset($this->config[self::CONFIG_KEY]) ? (string) $this->config[self::CONFIG_KEY] : '';

			// The default value added by v_3_0_1 is 0, which means "no topics".
			if ($value === '0')
			{
				$value = '';
			}

			$this->set_config_text(self::CONFIG_KEY, $value);
		}

		if (isset($this->config[self::CONFIG_KEY]))
		{
			$this->config->delete(self::CONFIG_KEY);
		}

		return true;
	}

	/**
	 * Copy the excluded topics list back to config.
	 *
	 * @return bool
	 */
	public function restore_topics_to_config()
	{
		$value = $this->get_config_text(self::CONFIG_KEY);
		if ($value === null)
		{
			return true;
		}

		$this->config->set(self::CONFIG_KEY, $value);
		$this->delete_config_text(self::CONFIG_KEY);

		return true;
	}

	/**
	 * Get a config_text value.
	 *
	 * @param string $name Config name
	 *
	 * @return string|null
	 */
	protected function get_config_text($name)
	{
		$sql = 'SELECT config_value
			FROM ' . CONFIG_TEXT_TABLE . "
			WHERE config_name = '" . $this->db->sql_escape($name) . "'";
		$result = $this->db->sql_query_limit($sql, 1);
		$value = $this->db->sql_fetchfield('config_value');
		$this->db->sql_freeresult($result);

		return ($value === false) ? null : (string) $value;
	}

	/**
	 * Insert or update a config_text value.
	 *
	 * @param string $name  Config name
	 * @param string $value Config value
	 *
	 * @return void
	 */
	protected function set_config_text($name, $value)
	{
		if ($this->get_config_text($name) === null)
		{
			$sql = 'INSERT INTO ' . CONFIG_TEXT_TABLE . ' ' . $this->db->sql_build_array('INSERT', [
				'config_name'	=> $name,
				'config_value'	=> $value,
			]);
		}
		else
		{
			$sql = 'UPDATE ' . CONFIG_TEXT_TABLE . '
				SET ' . $this->db->sql_build_array('UPDATE', [
					'config_value'	=> $value,
				]) . "
				WHERE config_name = '" . $this->db->sql_escape($name) . "'";
		}

		$this->db->sql_query($sql);
	}

	/**
	 * Delete a config_text value.
	 *
	 * @param string $name Config name
	 *
	 * @return void
	 */
	protected function delete_config_text($name)
	{
		$sql = 'DELETE FROM ' . CONFIG_TEXT_TABLE . "
			WHERE config_name = '" . $this->db->sql_escape($name) . "'";
		$this->db->sql_query($sql);
	}
}
