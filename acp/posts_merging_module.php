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

class posts_merging_module
{
	var $u_action;
	var $new_config = [];

	function main($id, $mode)
	{
		global $phpbb_container;

		if ($mode === 'separator')
		{
			$this->separator($phpbb_container);
			return;
		}

		$this->settings($phpbb_container);
	}

	/**
	 * General settings page.
	 *
	 * @param \phpbb\di\service_collection|\Symfony\Component\DependencyInjection\ContainerInterface $phpbb_container
	 *
	 * @return void
	 */
	function settings($phpbb_container)
	{
		/** @var \phpbb\config\config $config */
		$config = $phpbb_container->get('config');

		/** @var \phpbb\language\language $language */
		$language = $phpbb_container->get('language');

		/** @var \phpbb\request\request $request */
		$request = $phpbb_container->get('request');

		/** @var \phpbb\template\template $template */
		$template = $phpbb_container->get('template');

		$this->page_title = 'SETTINGS';
		$this->tpl_name = 'acp_posts_merging';

		$submit = $request->is_set_post('submit');

		add_form_key('config_posts_merging');

		$display_vars = [
			'title'	=> 'ACP_POSTS_MERGING_SETTINGS',
			'vars'	=> [
				'legend1'	=> 'GENERAL_OPTIONS',
					'postsmerging_interval'			=> ['lang' => 'MERGE_INTERVAL', 'validate' => 'int:0', 'type' => 'number:0:9999', 'explain' => true, 'append' => ' ' . $language->lang('HOURS')],
					'postsmerging_excluded_forums'	=> ['lang' => 'MERGE_NO_FORUMS', 'validate' => 'string', 'type' => 'custom', 'method' => 'select_merge_no_forums', 'explain' => true],
					'postsmerging_excluded_topics'	=> ['lang' => 'MERGE_NO_TOPICS', 'validate' => 'string', 'type' => 'textarea:5:60', 'explain' => true],
			],
		];

		if (isset($display_vars['lang']))
		{
			$language->add_lang($display_vars['lang']);
		}

		$this->new_config = $config;
		$cfg_array = $request->is_set('config') ? $request->variable('config', ['' => ''], true) : $this->new_config;
		$error = [];

		if ($submit)
		{
			$excluded_forums = $this->parse_id_list($request->variable('postsmerging_excluded_forums', []));
			if ($excluded_forums === null)
			{
				$error[] = $language->lang('MERGE_NO_FORUMS_INVALID');
			}
			else
			{
				$cfg_array['postsmerging_excluded_forums'] = $excluded_forums;
			}

			$excluded_topics = $this->parse_id_list(isset($cfg_array['postsmerging_excluded_topics']) ? $cfg_array['postsmerging_excluded_topics'] : '');
			if ($excluded_topics === null)
			{
				$error[] = $language->lang('MERGE_NO_TOPICS_INVALID');
			}
			else
			{
				$cfg_array['postsmerging_excluded_topics'] = $excluded_topics;
			}
		}

		// We validate the complete config if wished
		validate_config_vars($display_vars['vars'], $cfg_array, $error);

		if ($submit && !check_form_key('config_posts_merging'))
		{
			$error[] = $language->lang('FORM_INVALID');
		}

		// Do not write values if there is an error
		if (count($error))
		{
			$template->assign_vars([
				'S_ERROR'	=> true,
				'ERROR_MSG'	=> implode('<br />', $error),
			]);
			$submit = false;
		}

		// We go through the display_vars to make sure no one is trying to set variables he/she is not allowed to...
		foreach ($display_vars['vars'] as $config_name => $null)
		{
			if (!isset($cfg_array[$config_name]) || strpos($config_name, 'legend') !== false)
			{
				continue;
			}

			$this->new_config[$config_name] = $config_value = $cfg_array[$config_name];

			if ($submit)
			{
				$config->set($config_name, $config_value);
			}
		}

		if ($submit)
		{
			trigger_error($language->lang('CONFIG_UPDATED') . adm_back_link($this->u_action));
		}

		// Output relevant page
		foreach ($display_vars['vars'] as $config_key => $vars)
		{
			if (!is_array($vars) && strpos($config_key, 'legend') === false)
			{
				continue;
			}

			if (strpos($config_key, 'legend') !== false)
			{
				$template->assign_block_vars('options', [
					'S_LEGEND'	=> true,
					'LEGEND'	=> $language->lang($vars),
				]);

				continue;
			}

			$type = explode(':', $vars['type']);

			$l_explain = '';
			if ($vars['explain'] && isset($vars['lang_explain']))
			{
				$l_explain = $language->lang($vars['lang_explain']);
			}
			else if ($vars['explain'])
			{
				$l_explain = $language->lang($vars['lang'] . '_EXPLAIN');
			}

			$content = build_cfg_template($type, $config_key, $this->new_config, $config_key, $vars);

			if (empty($content))
			{
				continue;
			}

			$template->assign_block_vars('options', [
				'KEY'			=> $config_key,
				'TITLE'			=> $language->lang($vars['lang']),
				'S_EXPLAIN'		=> $vars['explain'],
				'TITLE_EXPLAIN'	=> $l_explain,
				'CONTENT'		=> $content,
			]);

			unset($display_vars['vars'][$config_key]);
		}

		$template->assign_var('U_ACTION', $this->u_action);
	}

	/**
	 * Per-language separator settings page.
	 *
	 * @param \phpbb\di\service_collection|\Symfony\Component\DependencyInjection\ContainerInterface $phpbb_container
	 *
	 * @return void
	 */
	function separator($phpbb_container)
	{
		/** @var \phpbb\config\config $config */
		$config = $phpbb_container->get('config');

		/** @var \phpbb\language\language $language */
		$language = $phpbb_container->get('language');

		/** @var \phpbb\request\request $request */
		$request = $phpbb_container->get('request');

		/** @var \phpbb\template\template $template */
		$template = $phpbb_container->get('template');

		/** @var \rxu\postsmerging\core\helper $helper */
		$helper = $phpbb_container->get('rxu.postsmerging.helper');

		/** @var \rxu\postsmerging\core\separator $separator */
		$separator = $phpbb_container->get('rxu.postsmerging.separator');

		/** @var string $phpbb_root_path */
		$phpbb_root_path = $phpbb_container->getParameter('core.root_path');

		/** @var string $php_ext */
		$php_ext = $phpbb_container->getParameter('core.php_ext');

		$this->page_title = 'ACP_POSTS_MERGING_SEPARATOR';
		$this->tpl_name = 'acp_posts_merging_separator';

		$language->add_lang('info_acp_posts_merging_separator', 'rxu/postsmerging');
		$language->add_lang('posting');

		add_form_key('config_posts_merging_separator');

		$default_lang = (string) $config['default_lang'];
		$languages = $separator->get_languages();
		$selected_lang = (string) $request->variable('lang', $default_lang);
		if (!isset($languages[$selected_lang]))
		{
			$selected_lang = isset($languages[$default_lang]) ? $default_lang : (string) key($languages);
		}

		$is_default_language = ($selected_lang === $default_lang);
		$default_language_name = isset($languages[$default_lang]) ? ($languages[$default_lang]['lang_local_name'] ?: $languages[$default_lang]['lang_english_name']) : $default_lang;
		$selected_language_name = isset($languages[$selected_lang]) ? ($languages[$selected_lang]['lang_local_name'] ?: $languages[$selected_lang]['lang_english_name']) : $selected_lang;

		$submit = $request->is_set_post('submit');
		$preview = $request->is_set_post('preview');

		$map = $separator->get_map();
		$state = $separator->get_state($selected_lang);
		$default_template = $separator->get_template($default_lang);
		$default_is_builtin = ($default_template === \rxu\postsmerging\core\separator::DEFAULT_TEMPLATE);
		$allowed_modes = ($is_default_language || $default_is_builtin)
			? ['builtin', 'custom', 'none']
			: ['inherit', 'builtin', 'custom', 'none'];
		$separator_mode = (string) $request->variable('separator_mode', $state);
		$separator_text = $request->variable('postsmerging_separator_text', '', true);
		$error = [];

		if (!in_array($separator_mode, $allowed_modes, true))
		{
			if ($submit)
			{
				$error[] = $language->lang('MERGE_SEPARATOR_ERROR_INVALID_MODE');
			}

			$separator_mode = $state;
		}

		if ($submit && !check_form_key('config_posts_merging_separator'))
		{
			$error[] = $language->lang('FORM_INVALID');
			$submit = false;
		}

		if (!count($error) && $submit)
		{
			if ($separator_mode === 'inherit')
			{
				unset($map[$selected_lang]);
			}
			else if ($separator_mode === 'builtin')
			{
				$map[$selected_lang] = \rxu\postsmerging\core\separator::DEFAULT_TEMPLATE;
			}
			else if ($separator_mode === 'none')
			{
				$map[$selected_lang] = null;
			}
			else
			{
				if ($separator_text === \rxu\postsmerging\core\separator::DEFAULT_TEMPLATE)
				{
					$builtin_template = $separator->get_builtin_template($selected_lang);
					$separator_text = $builtin_template === null ? $separator_text : $builtin_template;
				}

				$map[$selected_lang] = ($separator_text === '') ? null : $separator_text;
			}

			$separator->save_map($map);

			trigger_error($language->lang('CONFIG_UPDATED') . adm_back_link($this->u_action . '&amp;lang=' . urlencode($selected_lang)));
		}

		if (!$submit && !$preview)
		{
			$separator_text = $separator->get_template($selected_lang);
		}

		$selected_status = $language->lang($this->get_status_language_key($separator_mode));
		$preview_template = $this->get_preview_template($separator, $separator_mode, $separator_text, $default_lang);

		$template->assign_vars([
			'S_ERROR'					=> count($error) > 0,
			'ERROR_MSG'					=> implode('<br />', $error),
			'U_ACTION'					=> $this->u_action,
			'DEFAULT_LANGUAGE_NAME'		=> $default_language_name,
			'DEFAULT_LANGUAGE_ISO'		=> $default_lang,
			'SELECTED_LANGUAGE_NAME'	=> $selected_language_name,
			'SELECTED_LANGUAGE_ISO'		=> $selected_lang,
			'SELECTED_STATUS'			=> $selected_status,
			'S_DEFAULT_LANGUAGE'		=> $is_default_language,
			'S_HAS_LANGUAGES'			=> count($languages) > 0,
			'SEPARATOR_TEXT'			=> $separator_text,
			'S_MISSING_TRANSLATION'		=> $separator->is_missing_builtin_translation($selected_lang),
			'MISSING_TRANSLATION'		=> $language->lang('MERGE_SEPARATOR_MISSING_TRANSLATION', $default_language_name),
			'S_SMILIES_ALLOWED'			=> true,
			'S_BBCODE_IMG'				=> true,
			'S_BBCODE_FLASH'			=> true,
			'S_LINKS_ALLOWED'			=> true,
		]);

		foreach ($languages as $lang_iso => $language_data)
		{
			$lang_state = $separator->get_state($lang_iso);
			$status_key = $this->get_status_language_key($lang_state);
			$status_explain = ($lang_iso === $default_lang)
				? $language->lang('MERGE_SEPARATOR_DEFAULT_LANGUAGE')
				: (($lang_state === 'inherit') ? $language->lang('MERGE_SEPARATOR_USES_DEFAULT', $default_language_name) : $language->lang($status_key));

			$template->assign_block_vars('languages', [
				'ISO'				=> $lang_iso,
				'NAME'				=> $language_data['lang_local_name'] ?: $language_data['lang_english_name'],
				'S_DEFAULT'			=> ($lang_iso === $default_lang),
				'S_SELECTED'		=> ($lang_iso === $selected_lang),
				'MODE'				=> $language->lang($status_key),
				'MODE_EXPLAIN'		=> $status_explain,
				'U_SELECT'			=> $this->u_action . '&amp;lang=' . urlencode($lang_iso),
			]);
		}

		foreach ($allowed_modes as $allowed_mode)
		{
			$template->assign_block_vars('modes', [
				'VALUE'		=> $allowed_mode,
				'TITLE'		=> $language->lang($this->get_mode_language_key($allowed_mode)),
				'S_SELECTED'	=> ($separator_mode === $allowed_mode),
			]);
		}

		if (!function_exists('display_custom_bbcodes'))
		{
			include($phpbb_root_path . 'includes/functions_display.' . $php_ext);
		}

		$preview_language = $separator->create_language($selected_lang);
		$interval = $helper->get_time_interval(strtotime('3 hours 17 minutes 56 seconds'), time());
		$preview_text = trim($separator->render($preview_template, $interval, $preview_language, $selected_lang));

		if ($preview_text !== '')
		{
			if (!class_exists('parse_message'))
			{
				include($phpbb_root_path . 'includes/message_parser.' . $php_ext);
			}

			$message_parser = new \parse_message($preview_text);
			$message_parser->parse(true, true, true, true, true, true, true, true);
			$template->assign_var('SEPARATOR_PREVIEW', $message_parser->format_display(true, true, true, false));
			$template->assign_var('S_SEPARATOR_PREVIEW', true);
		}
		else
		{
			$template->assign_var('S_PREVIEW_EMPTY', true);
		}

		display_custom_bbcodes();
	}

	/**
	 * Get the template to render for the currently selected mode.
	 *
	 * @param \rxu\postsmerging\core\separator $separator      Separator object
	 * @param string                           $mode           Selected mode
	 * @param string                           $separator_text Posted separator text
	 * @param string                           $default_lang   Default language ISO code
	 *
	 * @return string
	 */
	protected function get_preview_template($separator, $mode, $separator_text, $default_lang)
	{
		switch ($mode)
		{
			case 'none':
				return '';
			case 'custom':
				return $separator_text;
			case 'inherit':
				return $separator->get_template($default_lang);
			case 'builtin':
			default:
				return \rxu\postsmerging\core\separator::DEFAULT_TEMPLATE;
		}
	}

	/**
	 * Get the language key for a separator state.
	 *
	 * @param string $state Separator state
	 *
	 * @return string
	 */
	protected function get_status_language_key($state)
	{
		switch ($state)
		{
			case 'none':
				return 'MERGE_SEPARATOR_STATUS_NONE';
			case 'custom':
				return 'MERGE_SEPARATOR_STATUS_CUSTOM';
			case 'builtin':
				return 'MERGE_SEPARATOR_STATUS_BUILTIN';
			case 'inherit':
			default:
				return 'MERGE_SEPARATOR_STATUS_INHERIT';
		}
	}

	/**
	 * Get the language key for a separator mode.
	 *
	 * @param string $mode Separator mode
	 *
	 * @return string
	 */
	protected function get_mode_language_key($mode)
	{
		switch ($mode)
		{
			case 'builtin':
				return 'MERGE_SEPARATOR_USE_BUILTIN';
			case 'inherit':
				return 'MERGE_SEPARATOR_USE_DEFAULT';
			case 'custom':
				return 'MERGE_SEPARATOR_USE_CUSTOM';
			case 'none':
			default:
				return 'MERGE_SEPARATOR_USE_NONE';
		}
	}

	/**
	 * Validate and normalize a list of integer IDs.
	 *
	 * @param array|string $values Comma-separated string or array of values
	 *
	 * @return string|null Comma-separated list of IDs, or null if the data is invalid
	 */
	protected function parse_id_list($values)
	{
		$ids = [];
		$values = is_array($values) ? $values : preg_split('/[\s,]+/', (string) $values, -1, PREG_SPLIT_NO_EMPTY);

		foreach ($values as $value)
		{
			if (!is_scalar($value))
			{
				return null;
			}

			$value = trim((string) $value);
			if ($value === '')
			{
				continue;
			}

			if (!ctype_digit($value) || (int) $value < 1)
			{
				return null;
			}

			$ids[(int) $value] = (int) $value;
		}

		return implode(',', $ids);
	}

	function select_merge_no_forums($value, $key)
	{
		$merge_no_forums = array_filter(array_map('intval', explode(',', (string) $value)));
		$forum_list = make_forum_select(false, false, true, true, true, false, true);

		// Build forum options
		$s_forum_options = '<select id="' . $key . '" name="' . $key . '[]" multiple="multiple">';
		foreach ($forum_list as $f_id => $f_row)
		{
			$f_row['selected'] = in_array((int) $f_id, $merge_no_forums, true);

			$s_forum_options .= '<option value="' . $f_id . '"' . (($f_row['selected']) ? ' selected="selected"' : '') . (($f_row['disabled']) ? ' disabled="disabled" class="disabled-option"' : '') . '>' . $f_row['padding'] . $f_row['forum_name'] . '</option>';
		}
		$s_forum_options .= '</select>';

		return $s_forum_options;
	}
}
