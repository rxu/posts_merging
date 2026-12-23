<?php
/**
 *
 * Posts Merging extension for the phpBB Forum Software package.
 *
 * @copyright (c) 2026, rxu, https://www.phpbbguru.net
 * @license GNU General Public License, version 2 (GPL-2.0)
 *
 */

/**
* @ignore
*/
if (!defined('IN_PHPBB'))
{
	exit;
}

if (empty($lang) || !is_array($lang))
{
	$lang = [];
}

// DEVELOPERS PLEASE NOTE
//
// All language files should use UTF-8 as their encoding and the files must not contain a BOM.
//
// Placeholders can now contain order information, e.g. instead of
// 'Page %s of %s' you can (and should) write 'Page %1$s of %2$s', this allows
// translators to re-order the output of data while ensuring it remains correct
//
// You do not need this where single placeholders are used, e.g. 'Message %d' is fine
// equally where a string contains only two placeholders which are used to wrap text
// in a url you again do not need to specify an order e.g., 'Click %sHERE%s' is fine

$lang = array_merge($lang, [
	'ACP_POSTS_MERGING_SEPARATOR_EXPLAIN'	=> 'Тут можна налаштувати розділювач для кожної встановленої мови. Мова без власного розділювача використовує розділювач мови форуму за умовчанням. Якщо мова за умовчанням використовує вбудований розділювач, для кожної мови використовується перекладений мовний рядок.',
	'MERGE_SEPARATOR_DEFAULT_LANGUAGE'	=> 'Мова форуму за умовчанням',
	'MERGE_SEPARATOR_LANGUAGE'		=> 'Мова',
	'MERGE_SEPARATOR_LANGUAGES'		=> 'Мови',
	'MERGE_SEPARATOR_ACTION'		=> 'Дія',
	'MERGE_SEPARATOR_MODE'			=> 'Режим',
	'MERGE_SEPARATOR_CUSTOM'		=> 'Власний розділювач',
	'MERGE_SEPARATOR_USE_BUILTIN'	=> 'Використовувати вбудований перекладений розділювач',
	'MERGE_SEPARATOR_USE_DEFAULT'	=> 'Використовувати розділювач мови за умовчанням',
	'MERGE_SEPARATOR_USE_CUSTOM'	=> 'Використовувати власний розділювач',
	'MERGE_SEPARATOR_USE_NONE'		=> 'Не використовувати розділювач',
	'MERGE_SEPARATOR_STATUS_BUILTIN'	=> 'Вбудований',
	'MERGE_SEPARATOR_STATUS_INHERIT'	=> 'Успадкований',
	'MERGE_SEPARATOR_STATUS_CUSTOM'	=> 'Власний',
	'MERGE_SEPARATOR_STATUS_NONE'	=> 'Без розділювача',
	'MERGE_SEPARATOR_STATUS_DEFAULT'	=> 'Мова за умовчанням',
	'MERGE_SEPARATOR_USES_DEFAULT'	=> 'Використовує розділювач мови %s',
	'MERGE_SEPARATOR_COLOR_CUSTOM'	=> 'Інший колір',
	'MERGE_SEPARATOR_CUSTOM_EXPLAIN'	=> 'Використовується в режимі «Власний». Підтримує BBCode і заповнювачі <code>{TIME}</code> (минулий час) та <code>{L_...}</code> (мовний рядок, наприклад <code>{L_WROTE}</code>). Мовні рядки відповідають мові автора; буквальний текст не перекладається. Зміни застосовуються лише до майбутніх об’єднань.',
	'MERGE_SEPARATOR_PREVIEW_EMPTY'	=> 'Розділювач не буде додано; повідомлення буде розділено перенесенням рядка.',
	'MERGE_SEPARATOR_MISSING_TRANSLATION'	=> 'Мовний пакет не містить вбудованого рядка розділювача. Замість нього буде використано розділювач мови форуму за умовчанням (%s).',
	'MERGE_SEPARATOR_NO_LANGUAGES'	=> 'Встановлених мов не знайдено.',
	'MERGE_SEPARATOR_ERROR_INVALID_MODE'	=> 'Вибраний режим розділювача некоректний.',
]);
