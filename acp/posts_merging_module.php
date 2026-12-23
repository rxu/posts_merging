<?php
/**
 *
 * Posts Merging extension for the phpBB Forum Software package.
 *
 * @copyright (c) 2026, rxu, https://www.phpbbguru.net
 * @license GNU General Public License, version 2 (GPL-2.0)
 *
 */

namespace rxu\postsmerging\acp;

class posts_merging_module
{
	public $u_action;
	public $new_config = [];

	/** @var string ACP page title language key. */
	public $page_title;

	/** @var string ACP template name. */
	public $tpl_name;

	/** @var bool Whether the current admin is a founder. */
	public $is_founder = false;

	/** @var array|null Forum IDs the current admin can read; null for founders. */
	public $readable_forum_ids = null;

	/** @var bool Whether the access data has been initialized. */
	public $access_initialized = false;

	function main($id, $mode)
	{
		global $phpbb_container;

		/** @var \phpbb\request\request $request */
		$request = $phpbb_container->get('request');

		if ($mode === 'separator')
		{
			$this->separator($phpbb_container);
			return;
		}

		if ($request->variable('action', '') === 'topic_search')
		{
			$this->topic_search($phpbb_container);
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

		/** @var \phpbb\config\db_text $config_text */
		$config_text = $phpbb_container->get('config_text');

		/** @var \phpbb\language\language $language */
		$language = $phpbb_container->get('language');

		/** @var \phpbb\request\request $request */
		$request = $phpbb_container->get('request');

		/** @var \phpbb\template\template $template */
		$template = $phpbb_container->get('template');

		$this->page_title = 'SETTINGS';
		$this->tpl_name = 'acp_posts_merging';

		$this->init_access($phpbb_container);

		$submit = $request->is_set_post('submit');

		add_form_key('config_posts_merging');

		$display_vars = [
			'title'	=> 'ACP_POSTS_MERGING_SETTINGS',
			'vars'	=> [
				'legend1'	=> 'GENERAL_OPTIONS',
					'postsmerging_interval'			=> ['lang' => 'MERGE_INTERVAL', 'validate' => 'int:0', 'type' => 'number:0:9999', 'explain' => true, 'append' => ' ' . $language->lang('HOURS')],
					'postsmerging_excluded_forums'	=> ['lang' => 'MERGE_NO_FORUMS', 'type' => 'custom', 'explain' => true],
					'postsmerging_excluded_topics'	=> ['lang' => 'MERGE_NO_TOPICS', 'type' => 'custom', 'explain' => true],
			],
		];

		$this->new_config = $config;
		$this->new_config['postsmerging_excluded_forums'] = (string) $config_text->get('postsmerging_excluded_forums');
		$this->new_config['postsmerging_excluded_topics'] = (string) $config_text->get('postsmerging_excluded_topics');
		$cfg_array = $request->is_set('config') ? $request->variable('config', ['' => ''], true) : $this->new_config;
		$error = [];
		$warnings = [];

		if ($submit)
		{
			$excluded_forums = $this->parse_id_array($request->variable('postsmerging_excluded_forums', ['']));
			if ($excluded_forums === null)
			{
				$error[] = $language->lang('MERGE_NO_FORUMS_INVALID');
			}
			else
			{
				$cfg_array['postsmerging_excluded_forums'] = $this->format_id_list(
					$this->merge_preserved_forums(
						$excluded_forums,
						(string) $config_text->get('postsmerging_excluded_forums')
					)
				);
			}

			$excluded_topics = $this->parse_id_array(isset($cfg_array['postsmerging_excluded_topics']) ? $cfg_array['postsmerging_excluded_topics'] : '');
			if ($excluded_topics === null)
			{
				$error[] = $language->lang('MERGE_NO_TOPICS_INVALID');
			}
			else
			{
				$prepared_topics = $this->prepare_topics_for_save(
					$excluded_topics,
					(string) $config_text->get('postsmerging_excluded_topics'),
					$language
				);

				$cfg_array['postsmerging_excluded_topics'] = $prepared_topics['ids'];
				$warnings = array_merge($warnings, $prepared_topics['warnings']);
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
				if (in_array($config_name, ['postsmerging_excluded_forums', 'postsmerging_excluded_topics'], true))
				{
					$config_text->set($config_name, $config_value);
				}
				else
				{
					$config->set($config_name, $config_value);
				}
			}
		}

		if ($submit)
		{
			$message = $language->lang('CONFIG_UPDATED');
			if (count($warnings))
			{
				$message .= '<br /><br />' . implode('<br />', $warnings);
			}

			trigger_error($message . adm_back_link($this->u_action));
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

			$s_forums = $s_topics = false;

			if ($config_key === 'postsmerging_excluded_forums')
			{
				$this->assign_forums_editor($config_key, (string) $this->new_config[$config_key]);
				$s_forums = true;
				$content = '';
			}
			else if ($config_key === 'postsmerging_excluded_topics')
			{
				$this->assign_topics_editor($config_key, (string) $this->new_config[$config_key]);
				$s_topics = true;
				$content = '';
			}
			else
			{
				$content = build_cfg_template($type, $config_key, $this->new_config, $config_key, $vars);

				if (empty($content))
				{
					continue;
				}
			}

			$template->assign_block_vars('options', [
				'KEY'			=> $config_key,
				'TITLE'			=> $language->lang($vars['lang']),
				'S_EXPLAIN'		=> $vars['explain'],
				'TITLE_EXPLAIN'	=> $l_explain,
				'CONTENT'		=> $content,
				'S_FORUMS'		=> $s_forums,
				'S_TOPICS'		=> $s_topics,
			]);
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
		$separator_text = $request->untrimmed_variable('postsmerging_separator_text', '', true);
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
		$separator_text_display = html_entity_decode((string) $separator_text, ENT_COMPAT, 'UTF-8');

		$template->assign_vars([
			'S_ERROR'					=> count($error) > 0,
			'ERROR_MSG'					=> implode('<br />', $error),
			'U_ACTION'					=> $this->u_action,
			'DEFAULT_LANGUAGE_NAME'		=> $default_language_name,
			'DEFAULT_LANGUAGE_ISO'		=> $default_lang,
			'SELECTED_LANGUAGE_NAME'	=> $selected_language_name,
			'SELECTED_LANGUAGE_ISO'		=> $selected_lang,
			'SELECTED_STATUS'			=> $selected_status,
			'S_HAS_LANGUAGES'			=> count($languages) > 0,
			'SEPARATOR_TEXT'			=> $separator_text_display,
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
			$message_parser->parse(true, true, true, true, true, true, true, true, 'separator');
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
	 * Initialize the forum access data for the current admin.
	 *
	 * @param \phpbb\di\service_collection|\Symfony\Component\DependencyInjection\ContainerInterface $phpbb_container
	 *
	 * @return void
	 */
	protected function init_access($phpbb_container)
	{
		if ($this->access_initialized)
		{
			return;
		}

		/** @var \phpbb\user $user */
		$user = $phpbb_container->get('user');

		/** @var \phpbb\auth\auth $auth */
		$auth = $phpbb_container->get('auth');

		$this->is_founder = (isset($user->data['user_type']) && $user->data['user_type'] == USER_FOUNDER);

		if ($this->is_founder)
		{
			$this->readable_forum_ids = null;
		}
		else
		{
			$readable_forum_ids = array_map('intval', array_keys($auth->acl_getf('f_read', true)));

			if (count($readable_forum_ids))
			{
				$db = $this->get_db();
				$user_id = (int) $user->data['user_id'];
				$sql = 'SELECT f.forum_id
					FROM ' . FORUMS_TABLE . ' f
					LEFT JOIN ' . FORUMS_ACCESS_TABLE . ' fa
						ON (fa.forum_id = f.forum_id
							AND fa.user_id = ' . $user_id . "
							AND fa.session_id = '" . $db->sql_escape((string) $user->session_id) . "')
					WHERE " . $db->sql_in_set('f.forum_id', $readable_forum_ids) . "
						AND (f.forum_password = '' OR fa.user_id IS NOT NULL)";
				$result = $db->sql_query($sql);
				$readable_forum_ids = [];

				while ($row = $db->sql_fetchrow($result))
				{
					$readable_forum_ids[] = (int) $row['forum_id'];
				}
				$db->sql_freeresult($result);
			}

			$this->readable_forum_ids = $readable_forum_ids;
		}

		$this->access_initialized = true;
	}

	/**
	 * Return topic data for a search request.
	 *
	 * @param \phpbb\di\service_collection|\Symfony\Component\DependencyInjection\ContainerInterface $phpbb_container
	 *
	 * @return void
	 */
	protected function topic_search($phpbb_container)
	{
		$this->init_access($phpbb_container);

		/** @var \phpbb\request\request $request */
		$request = $phpbb_container->get('request');

		/** @var \phpbb\json_response $json_response */
		$json_response = new \phpbb\json_response();

		$query = trim((string) $request->variable('q', '', true));
		$topics = [];

		if ($query !== '')
		{
			$db = $this->get_db();
			$is_id = ctype_digit($query);
			$any_char = $db->get_any_char();
			$query_lower = utf8_strtolower($query);
			$sql_where = 'LOWER(t.topic_title) ' . $db->sql_like_expression(
				$any_char . utf8_encode_ucr($query_lower) . $any_char
			);

			if ($query_lower !== $query)
			{
				$sql_where = '(' . $sql_where . ' OR t.topic_title ' . $db->sql_like_expression(
					$any_char . utf8_encode_ucr($query) . $any_char
				) . ')';
			}

			if ($is_id)
			{
				$sql_where = '(t.topic_id = ' . (int) $query . ' OR ' . $sql_where . ')';
			}

			$sql = 'SELECT t.topic_id, t.topic_title, t.forum_id, f.forum_name
				FROM ' . TOPICS_TABLE . ' t
				LEFT JOIN ' . FORUMS_TABLE . ' f ON f.forum_id = t.forum_id
				WHERE ' . $sql_where . '
					AND t.topic_moved_id = 0
					AND t.topic_visibility = ' . ITEM_APPROVED;

			if (!$this->is_founder)
			{
				if (!count((array) $this->readable_forum_ids))
				{
					$json_response->send(['success' => true, 'topics' => []]);
				}

				$sql .= ' AND ' . $db->sql_in_set('t.forum_id', $this->readable_forum_ids);
			}

			$sql .= ' ORDER BY ' . ($is_id ? 'CASE WHEN t.topic_id = ' . (int) $query . ' THEN 0 ELSE 1 END, ' : '') . 't.topic_time DESC';

			$result = $db->sql_query_limit($sql, 10);

			while ($row = $db->sql_fetchrow($result))
			{
				$topics[] = [
					'topic_id'		=> (int) $row['topic_id'],
					'topic_title'	=> html_entity_decode((string) $row['topic_title'], ENT_COMPAT, 'UTF-8'),
					'forum_id'		=> (int) $row['forum_id'],
					'forum_name'	=> html_entity_decode((string) $row['forum_name'], ENT_COMPAT, 'UTF-8'),
				];
			}
			$db->sql_freeresult($result);
		}

		$json_response->send(['success' => true, 'topics' => $topics]);
	}

	/**
	 * Assign the excluded forums editor data.
	 *
	 * @param string $key   Config key
	 * @param string $value Current config value
	 *
	 * @return void
	 */
	protected function assign_forums_editor($key, $value)
	{
		/** @var \phpbb\template\template $template */
		$template = $this->get_container()->get('template');

		$selected_ids = array_filter(array_map('intval', explode(',', $value)));
		$forum_list = make_forum_select(false, false, true, true, true, false, true);

		if (!$this->is_founder)
		{
			$forum_list = array_intersect_key($forum_list, array_flip((array) $this->readable_forum_ids));
		}

		foreach ($forum_list as $forum_id => $forum_row)
		{
			$forum_name = html_entity_decode((string) $forum_row['forum_name'], ENT_COMPAT, 'UTF-8');

			$template->assign_block_vars('forums', [
				'FORUM_ID'		=> (int) $forum_id,
				'FORUM_NAME'	=> truncate_string(utf8_htmlspecialchars($forum_name), 45, 255, false, '…'),
				'FORUM_TITLE'	=> $forum_name,
				'PADDING'		=> $forum_row['padding'],
				'S_SELECTED'	=> in_array((int) $forum_id, $selected_ids, true),
				'S_DISABLED'	=> (bool) $forum_row['disabled'],
			]);
		}

		$template->assign_var('FORUMS_FIELD_NAME', $key);
	}

	/**
	 * Assign the excluded topics editor data.
	 *
	 * @param string $key   Config key
	 * @param string $value Current config value
	 *
	 * @return void
	 */
	protected function assign_topics_editor($key, $value)
	{
		$container = $this->get_container();

		/** @var \phpbb\language\language $language */
		$language = $container->get('language');

		/** @var \phpbb\template\template $template */
		$template = $container->get('template');

		$ids = $this->get_legacy_id_array($value);
		$rows = $this->get_topic_rows($ids);
		$preserved = $this->get_preserved_topic_ids($ids, $rows);
		$display_ids = array_values(array_diff($ids, $preserved));
		sort($display_ids);

		foreach ($display_ids as $topic_id)
		{
			$row = isset($rows[$topic_id]) ? $rows[$topic_id] : null;
			$is_approved = ($row && (int) $row['topic_visibility'] === ITEM_APPROVED);

			if ($is_approved)
			{
				$title = html_entity_decode((string) $row['topic_title'], ENT_COMPAT, 'UTF-8');
				$forum_name = html_entity_decode((string) $row['forum_name'], ENT_COMPAT, 'UTF-8');
			}
			else
			{
				$title = ($row === null)
					? $language->lang('MERGE_NO_TOPICS_TOPIC_NOT_FOUND')
					: $language->lang('MERGE_NO_TOPICS_TOPIC_UNAVAILABLE');
				$forum_name = '';
			}

			$template->assign_block_vars('topics', [
				'TOPIC_ID'		=> (int) $topic_id,
				'TOPIC_TITLE'	=> $title,
				'FORUM_NAME'	=> $forum_name,
				'S_MISSING'		=> !$is_approved,
			]);
		}

		$template->assign_vars([
			'TOPICS_SEARCH_URL'		=> $this->u_action . '&amp;action=topic_search',
			'TOPICS_FIELD_NAME'		=> $key,
			'TOPICS_FIELD_VALUE'	=> $this->format_id_list($display_ids),
			'TOPICS_COUNT'			=> count($display_ids),
			'S_TOPICS_EMPTY'		=> !count($display_ids),
			'S_TOPICS_PRESERVED'	=> count($preserved) > 0,
			'TOPICS_PRESERVED'		=> count($preserved) ? $language->lang('MERGE_NO_TOPICS_PRESERVED', count($preserved)) : '',
		]);
	}

	/**
	 * Keep exclusions for forums the current admin cannot read.
	 *
	 * @param array  $posted_ids IDs posted by the current admin
	 * @param string $old_value  Previously stored config value
	 *
	 * @return array
	 */
	protected function merge_preserved_forums(array $posted_ids, $old_value)
	{
		if ($this->is_founder)
		{
			return $posted_ids;
		}

		$posted_ids = array_filter($posted_ids, [$this, 'is_forum_readable']);
		$old_ids = $this->get_legacy_id_array($old_value);
		$preserved = [];

		foreach ($old_ids as $forum_id)
		{
			if (!in_array($forum_id, (array) $this->readable_forum_ids, true))
			{
				$preserved[$forum_id] = $forum_id;
			}
		}

		return array_merge($posted_ids, $preserved);
	}

	/**
	 * Validate the posted topic IDs and keep exclusions for inaccessible topics.
	 *
	 * @param array                  $posted_ids Posted topic IDs
	 * @param string                 $old_value  Previously stored config value
	 * @param \phpbb\language\language $language Language object
	 *
	 * @return array
	 */
	protected function prepare_topics_for_save(array $posted_ids, $old_value, $language)
	{
		$old_ids = $this->get_legacy_id_array($old_value);
		$rows = $this->get_topic_rows(array_unique(array_merge($old_ids, $posted_ids)));
		$preserved = $this->get_preserved_topic_ids($old_ids, $rows);

		$saved = [];
		$not_found = [];
		$forbidden = [];

		foreach ($posted_ids as $topic_id)
		{
			if (!isset($rows[$topic_id]))
			{
				$not_found[] = $topic_id;
				$saved[$topic_id] = $topic_id;
				continue;
			}

			if (!$this->is_forum_readable($rows[$topic_id]['forum_id']))
			{
				$forbidden[] = $topic_id;
				continue;
			}

			$saved[$topic_id] = $topic_id;
		}

		foreach ($preserved as $topic_id)
		{
			$saved[$topic_id] = $topic_id;
		}

		$warnings = [];
		if (count($not_found))
		{
			$warnings[] = $language->lang('MERGE_NO_TOPICS_NOT_FOUND_WARNING', implode(', ', $not_found));
		}
		if (count($forbidden))
		{
			$warnings[] = $language->lang('MERGE_NO_TOPICS_FORBIDDEN_WARNING', implode(', ', $forbidden));
		}

		return [
			'ids'		=> $this->format_id_list($saved),
			'warnings'	=> $warnings,
		];
	}

	/**
	 * Get old topic IDs that belong to forums the current admin cannot read.
	 *
	 * @param array $old_ids Previously stored topic IDs
	 * @param array $rows    Topic rows indexed by topic ID
	 *
	 * @return array
	 */
	protected function get_preserved_topic_ids(array $old_ids, array $rows)
	{
		$preserved = [];

		if ($this->is_founder)
		{
			return $preserved;
		}

		foreach ($old_ids as $topic_id)
		{
			if (isset($rows[$topic_id]) && !$this->is_forum_readable($rows[$topic_id]['forum_id']))
			{
				$preserved[$topic_id] = $topic_id;
			}
		}

		return $preserved;
	}

	/**
	 * Fetch topic rows for the given IDs.
	 *
	 * @param array $topic_ids Topic IDs
	 *
	 * @return array Topic rows indexed by topic ID
	 */
	protected function get_topic_rows(array $topic_ids)
	{
		$rows = [];

		if (!count($topic_ids))
		{
			return $rows;
		}

		$db = $this->get_db();
		$sql = 'SELECT t.topic_id, t.forum_id, t.topic_title, t.topic_visibility, f.forum_name
			FROM ' . TOPICS_TABLE . ' t
			LEFT JOIN ' . FORUMS_TABLE . ' f ON f.forum_id = t.forum_id
			WHERE ' . $db->sql_in_set('t.topic_id', $topic_ids);
		$result = $db->sql_query($sql);

		while ($row = $db->sql_fetchrow($result))
		{
			$rows[(int) $row['topic_id']] = $row;
		}
		$db->sql_freeresult($result);

		return $rows;
	}

	/**
	 * Check whether the current admin can read a forum.
	 *
	 * @param int $forum_id Forum ID
	 *
	 * @return bool
	 */
	protected function is_forum_readable($forum_id)
	{
		return $this->is_founder || in_array((int) $forum_id, (array) $this->readable_forum_ids, true);
	}

	/**
	 * Parse a comma-separated list of IDs without validating it.
	 *
	 * This is used for values that were already stored, including legacy values
	 * which may contain 0.
	 *
	 * @param string $value Comma-separated value
	 *
	 * @return array IDs indexed by ID
	 */
	protected function get_legacy_id_array($value)
	{
		$ids = [];
		$values = preg_split('/[\s,]+/', (string) $value, -1, PREG_SPLIT_NO_EMPTY);

		foreach ($values as $value)
		{
			$value = (int) $value;
			if ($value > 0)
			{
				$ids[$value] = $value;
			}
		}

		return $ids;
	}

	/**
	 * Validate a list of integer IDs.
	 *
	 * @param array|string $values Comma-separated string or array of values
	 *
	 * @return array|null IDs indexed by ID, or null if the data is invalid
	 */
	protected function parse_id_array($values)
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

		return $ids;
	}

	/**
	 * Format a list of IDs as a sorted, comma-separated string.
	 *
	 * @param array $ids IDs
	 *
	 * @return string
	 */
	protected function format_id_list(array $ids)
	{
		$ids = array_values(array_unique(array_filter(array_map('intval', $ids))));
		sort($ids);

		return implode(',', $ids);
	}

	/**
	 * Get the container.
	 *
	 * @return \phpbb\di\service_collection|\Symfony\Component\DependencyInjection\ContainerInterface
	 */
	protected function get_container()
	{
		global $phpbb_container;

		return $phpbb_container;
	}

	/**
	 * Get the DBAL object.
	 *
	 * @return \phpbb\db\driver\driver_interface
	 */
	protected function get_db()
	{
		return $this->get_container()->get('dbal.conn');
	}
}
