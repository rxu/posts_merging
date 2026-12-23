<?php
/**
 *
 * Posts Merging extension for the phpBB Forum Software package.
 *
 * @copyright (c) 2026, rxu, https://www.phpbbguru.net
 * @license GNU General Public License, version 2 (GPL-2.0)
 *
 */

namespace rxu\postsmerging\migrations;

/**
 * Add per-language separator settings.
 *
 * The configuration is intentionally added and removed through custom steps:
 * on revert the stored map must still exist when the legacy value is restored.
 */
class v_3_1_0 extends \phpbb\db\migration\migration
{
	const CONFIG_KEY = 'postsmerging_separators';
	const LEGACY_KEY = 'postsmerging_separator_text';
	const DEFAULT_TEMPLATE = '{L_MERGE_SEPARATOR}';

	public static function depends_on()
	{
		return ['\rxu\postsmerging\migrations\v_3_0_1'];
	}

	public function update_data()
	{
		return [
			// Add the separator map before copying the legacy value into it.
			['custom', [[$this, 'add_separators_config']]],
			['custom', [[$this, 'migrate_legacy_separator']]],

			// Add the separator settings mode to the existing ACP module.
			['module.add', ['acp', 'ACP_POSTS_MERGING_SETTINGS', [
					'module_basename'	=> '\rxu\postsmerging\acp\posts_merging_module',
					'module_langname'	=> 'ACP_POSTS_MERGING_SEPARATOR',
					'module_mode'		=> 'separator',
					'module_auth'		=> 'ext_rxu/postsmerging && acl_a_board',
			]]],
		];
	}

	public function revert_data()
	{
		return [
			// Restore the legacy value before the new config row is removed.
			['custom', [[$this, 'restore_legacy_separator']]],
			['custom', [[$this, 'remove_separators_config']]],
		];
	}

	/**
	 * Add the separator map config row if it does not exist yet.
	 *
	 * @return bool
	 */
	public function add_separators_config()
	{
		if ($this->get_config_text(self::CONFIG_KEY) === null)
		{
			$this->set_config_text(self::CONFIG_KEY, '{}');
		}

		return true;
	}

	/**
	 * Copy the legacy separator text into the default language entry.
	 *
	 * The built-in token is left untouched, so every language keeps using its
	 * own translation from the language pack after the upgrade. A legacy
	 * separator explicitly saved as an empty string disables the separator
	 * (stored as null), and the 2.x printf placeholders are converted to the
	 * 3.x template syntax.
	 *
	 * @return bool
	 */
	public function migrate_legacy_separator()
	{
		$legacy = $this->get_config_text(self::LEGACY_KEY);
		if ($legacy === null || $legacy === self::DEFAULT_TEMPLATE)
		{
			return true;
		}

		$separators = $this->decode_map($this->get_config_text(self::CONFIG_KEY));
		$separators[$this->get_default_lang()] = ($legacy === '') ? null : $this->convert_legacy_separator($legacy);

		$this->set_config_text(self::CONFIG_KEY, $this->encode_map($separators));

		return true;
	}

	/**
	 * Convert a 2.x printf separator template to the 3.x template syntax.
	 *
	 * In 2.x `%s` was the time interval and `%%` a literal percent sign.
	 * Scanning both tokens in one pass keeps `%%s` a literal `%s`.
	 *
	 * @param string $template Legacy separator template
	 *
	 * @return string
	 */
	protected function convert_legacy_separator($template)
	{
		return preg_replace_callback('/%%|%s/', function ($matches)
		{
			return ($matches[0] === '%%') ? '%' : '{TIME}';
		}, (string) $template);
	}

	/**
	 * Copy the default language separator back to the legacy config text.
	 *
	 * @return bool
	 */
	public function restore_legacy_separator()
	{
		$separators = $this->decode_map($this->get_config_text(self::CONFIG_KEY));
		$default_lang = $this->get_default_lang();

		if (array_key_exists($default_lang, $separators))
		{
			$legacy = is_string($separators[$default_lang]) ? $separators[$default_lang] : '';
		}
		else
		{
			$legacy = self::DEFAULT_TEMPLATE;
		}

		$this->set_config_text(self::LEGACY_KEY, $legacy);

		return true;
	}

	/**
	 * Remove the separator map config row.
	 *
	 * @return bool
	 */
	public function remove_separators_config()
	{
		$sql = 'DELETE FROM ' . CONFIG_TEXT_TABLE . "
			WHERE config_name = '" . $this->db->sql_escape(self::CONFIG_KEY) . "'";
		$this->db->sql_query($sql);

		return true;
	}

	/**
	 * Get the board default language.
	 *
	 * @return string
	 */
	protected function get_default_lang()
	{
		return isset($this->config['default_lang']) ? (string) $this->config['default_lang'] : 'en';
	}

	/**
	 * Decode the separator map.
	 *
	 * @param string|null $json JSON value
	 *
	 * @return array
	 */
	protected function decode_map($json)
	{
		$separators = json_decode((string) $json, true);
		if (!is_array($separators))
		{
			return [];
		}

		$result = [];
		foreach ($separators as $lang_iso => $separator)
		{
			if (is_string($lang_iso) && ($separator === null || is_string($separator)))
			{
				$result[$lang_iso] = $separator;
			}
		}

		return $result;
	}

	/**
	 * Encode the separator map.
	 *
	 * @param array $separators Separator templates
	 *
	 * @return string
	 */
	protected function encode_map(array $separators)
	{
		return json_encode((object) $separators, JSON_UNESCAPED_SLASHES);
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
}
