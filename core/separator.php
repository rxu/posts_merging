<?php
/**
 *
 * Posts Merging extension for the phpBB Forum Software package.
 *
 * @copyright (c) 2026, rxu, https://www.phpbbguru.net
 * @license GNU General Public License, version 2 (GPL-2.0)
 *
 */

namespace rxu\postsmerging\core;

class separator
{
	const CONFIG_KEY = 'postsmerging_separators';
	const EXTENSION_NAME = 'rxu/postsmerging';
	const LANGUAGE_FILE = 'posts_merging';
	const DEFAULT_TEMPLATE = '{L_MERGE_SEPARATOR}';

	/** @var \phpbb\config\config */
	protected $config;

	/** @var \phpbb\config\db_text */
	protected $config_text;

	/** @var \phpbb\db\driver\driver_interface */
	protected $db;

	/** @var \phpbb\language\language_file_loader */
	protected $language_loader;

	/** @var array|null */
	protected $separators;

	/** @var array|null */
	protected $languages;

	/** @var array */
	protected $builtin_separators = [];

	/**
	 * Constructor
	 *
	 * @param \phpbb\config\config                   $config          Config object
	 * @param \phpbb\config\db_text                  $config_text     Config text object
	 * @param \phpbb\db\driver\driver_interface      $db              DBAL object
	 * @param \phpbb\language\language_file_loader    $language_loader Language file loader
	 */
	public function __construct(
		\phpbb\config\config $config,
		\phpbb\config\db_text $config_text,
		\phpbb\db\driver\driver_interface $db,
		\phpbb\language\language_file_loader $language_loader
	)
	{
		$this->config = $config;
		$this->config_text = $config_text;
		$this->db = $db;
		$this->language_loader = $language_loader;
	}

	/**
	 * Get the configured separator templates.
	 *
	 * A missing language key means "inherit from the default language",
	 * null or an empty string means "do not use a separator".
	 *
	 * @return array
	 */
	public function get_map()
	{
		if ($this->separators !== null)
		{
			return $this->separators;
		}

		$separators = json_decode((string) $this->config_text->get(self::CONFIG_KEY), true);
		if (!is_array($separators))
		{
			$separators = [];
		}

		$default_lang = (string) $this->config['default_lang'];

		$this->separators = [];
		foreach ($separators as $lang_iso => $separator)
		{
			if (!is_string($lang_iso) || ($separator !== null && !is_string($separator)))
			{
				continue;
			}

			// An empty legacy value for the default language means the separator
			// was not configured and the built-in translation should be used.
			// An explicit "no separator" is stored as null.
			if ($lang_iso === $default_lang && $separator === '')
			{
				continue;
			}

			$this->separators[$lang_iso] = $separator;
		}

		return $this->separators;
	}

	/**
	 * Store the separator templates.
	 *
	 * @param array $separators Separator templates keyed by language ISO code
	 *
	 * @return void
	 */
	public function save_map(array $separators)
	{
		$this->separators = $separators;

		$this->config_text->set(self::CONFIG_KEY, json_encode(
			(object) $separators,
			JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
		));
	}

	/**
	 * Get the effective separator template for a language.
	 *
	 * @param string $lang_iso Language ISO code
	 *
	 * @return string
	 */
	public function get_template($lang_iso)
	{
		$lang_iso = (string) $lang_iso;
		$separators = $this->get_map();
		$default_lang = (string) $this->config['default_lang'];

		if (array_key_exists($lang_iso, $separators))
		{
			return (string) $separators[$lang_iso];
		}

		if ($lang_iso !== $default_lang && array_key_exists($default_lang, $separators))
		{
			return (string) $separators[$default_lang];
		}

		return self::DEFAULT_TEMPLATE;
	}

	/**
	 * Get the configured state for a language.
	 *
	 * @param string $lang_iso Language ISO code
	 *
	 * @return string One of builtin, inherit, custom or none
	 */
	public function get_state($lang_iso)
	{
		$lang_iso = (string) $lang_iso;
		$separators = $this->get_map();
		$default_lang = (string) $this->config['default_lang'];
		$is_default = ($lang_iso === $default_lang);

		if (array_key_exists($lang_iso, $separators))
		{
			$value = $separators[$lang_iso];

			if ($value === null || $value === '')
			{
				return 'none';
			}

			if ($value === self::DEFAULT_TEMPLATE)
			{
				return 'builtin';
			}

			return 'custom';
		}

		if ($is_default)
		{
			return 'builtin';
		}

		$default_template = $this->get_template($default_lang);

		return ($default_template === self::DEFAULT_TEMPLATE) ? 'builtin' : 'inherit';
	}

	/**
	 * Get installed languages.
	 *
	 * @return array
	 */
	public function get_languages()
	{
		if ($this->languages !== null)
		{
			return $this->languages;
		}

		$sql = 'SELECT lang_iso, lang_local_name, lang_english_name
			FROM ' . LANG_TABLE . '
			ORDER BY lang_local_name ASC';
		$result = $this->db->sql_query($sql);

		$this->languages = [];
		while ($row = $this->db->sql_fetchrow($result))
		{
			$lang_iso = (string) $row['lang_iso'];
			$this->languages[$lang_iso] = [
				'lang_iso'			=> $lang_iso,
				'lang_local_name'	=> (string) $row['lang_local_name'],
				'lang_english_name'	=> (string) $row['lang_english_name'],
			];
		}
		$this->db->sql_freeresult($result);

		$default_lang = (string) $this->config['default_lang'];
		if (isset($this->languages[$default_lang]))
		{
			$default_language = $this->languages[$default_lang];
			unset($this->languages[$default_lang]);
			$this->languages = [$default_lang => $default_language] + $this->languages;
		}

		return $this->languages;
	}

	/**
	 * Get the installed language to use for the current user.
	 *
	 * @param \phpbb\language\language $language Language object
	 *
	 * @return string
	 */
	public function get_effective_language(\phpbb\language\language $language)
	{
		$lang_iso = (string) $language->get_used_language();
		$languages = $this->get_languages();

		if (isset($languages[$lang_iso]))
		{
			return $lang_iso;
		}

		$default_lang = (string) $this->config['default_lang'];

		return isset($languages[$default_lang]) ? $default_lang : 'en';
	}

	/**
	 * Render a separator template.
	 *
	 * @param string                   $template  Separator template
	 * @param \DateInterval            $interval  Time interval since the previous post
	 * @param \phpbb\language\language $language  Language object
	 * @param string                   $lang_iso  Language ISO code
	 *
	 * @return string
	 */
	public function render($template, \DateInterval $interval, \phpbb\language\language $language, $lang_iso)
	{
		$template = (string) $template;
		$lang_iso = (string) $lang_iso;

		$template = preg_replace_callback('/{L_([A-Z0-9_]+)}/', function ($matches) use ($language, $lang_iso)
		{
			if ($matches[1] === 'MERGE_SEPARATOR')
			{
				return $this->resolve_merge_separator($language, $lang_iso);
			}

			return $language->lang($matches[1]);
		}, $template);

		return str_replace(['\n', '{TIME}'], ["\n", $this->format_time($interval, $language)], $template);
	}

	/**
	 * Format a time interval.
	 *
	 * @param \DateInterval            $interval Time interval
	 * @param \phpbb\language\language $language Language object
	 *
	 * @return string
	 */
	public function format_time(\DateInterval $interval, \phpbb\language\language $language)
	{
		$units = [
			'y'	=> 'D_YEAR',
			'm'	=> 'D_MON',
			'd'	=> 'D_MDAY',
			'h'	=> 'D_HOURS',
			'i'	=> 'D_MINUTES',
			's'	=> 'D_SECONDS',
		];

		$time = [];
		foreach ($units as $property => $lang_key)
		{
			if (!empty($interval->{$property}))
			{
				$time[] = $language->lang($lang_key, $interval->{$property});
			}
		}

		if (!count($time))
		{
			return $language->lang('D_SECONDS', 0);
		}

		return implode(' ', $time);
	}

	/**
	 * Create a language object for a specific language.
	 *
	 * @param string $lang_iso Language ISO code
	 *
	 * @return \phpbb\language\language
	 */
	public function create_language($lang_iso)
	{
		$language = new \phpbb\language\language($this->language_loader);
		$language->set_default_language((string) $this->config['default_lang'], false);
		$language->set_user_language((string) $lang_iso, true);
		$language->add_lang('posting');
		$language->add_lang(self::LANGUAGE_FILE, self::EXTENSION_NAME);

		return $language;
	}

	/**
	 * Check whether a language pack is missing the MERGE_SEPARATOR string.
	 *
	 * This only reports a language file which exists but does not contain
	 * the string. A completely missing language file uses phpBB's normal
	 * language fallback and is not reported as broken.
	 *
	 * @param string $lang_iso Language ISO code
	 *
	 * @return bool
	 */
	public function is_missing_builtin_translation($lang_iso)
	{
		$lang = [];
		try
		{
			$this->language_loader->load_extension(self::EXTENSION_NAME, self::LANGUAGE_FILE, [(string) $lang_iso], $lang);
		}
		catch (\phpbb\language\exception\language_file_not_found $e)
		{
			return false;
		}

		return !isset($lang['MERGE_SEPARATOR']);
	}

	/**
	 * Resolve {L_MERGE_SEPARATOR} with fallback to the default language and English.
	 *
	 * @param \phpbb\language\language $language Language object
	 * @param string                   $lang_iso Language ISO code
	 *
	 * @return string
	 */
	protected function resolve_merge_separator(\phpbb\language\language $language, $lang_iso)
	{
		if ($language->is_set('MERGE_SEPARATOR'))
		{
			return $language->lang('MERGE_SEPARATOR');
		}

		$separator = $this->get_builtin_separator($lang_iso);

		return $separator === null ? '' : $separator;
	}

	/**
	 * Get the raw built-in separator template for a language.
	 *
	 * @param string $lang_iso Language ISO code
	 *
	 * @return string|null
	 */
	public function get_builtin_template($lang_iso)
	{
		return $this->get_builtin_separator($lang_iso);
	}

	/**
	 * Get the built-in MERGE_SEPARATOR string for a language.
	 *
	 * @param string $lang_iso Language ISO code
	 *
	 * @return string|null
	 */
	protected function get_builtin_separator($lang_iso)
	{
		$lang_iso = (string) $lang_iso;
		if (array_key_exists($lang_iso, $this->builtin_separators))
		{
			return $this->builtin_separators[$lang_iso];
		}

		$locales = array_unique([$lang_iso, (string) $this->config['default_lang'], 'en']);
		$separator = null;

		foreach ($locales as $locale)
		{
			$lang = [];
			try
			{
				$this->language_loader->load_extension(self::EXTENSION_NAME, self::LANGUAGE_FILE, [$locale], $lang);
			}
			catch (\phpbb\language\exception\language_file_not_found $e)
			{
				continue;
			}

			if (isset($lang['MERGE_SEPARATOR']) && is_string($lang['MERGE_SEPARATOR']))
			{
				$separator = $lang['MERGE_SEPARATOR'];
				break;
			}
		}

		$this->builtin_separators[$lang_iso] = $separator;

		return $separator;
	}
}
