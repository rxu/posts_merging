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
	'ACP_POSTS_MERGING_SEPARATOR_EXPLAIN'	=> 'Here you can configure the separator for each installed language. A language without its own separator uses the separator of the board default language. If the default language uses the built-in separator, the translated language string is used for every language.',
	'MERGE_SEPARATOR_DEFAULT_LANGUAGE'		=> 'Default board language',
	'MERGE_SEPARATOR_LANGUAGE'				=> 'Language',
	'MERGE_SEPARATOR_LANGUAGES'				=> 'Languages',
	'MERGE_SEPARATOR_ACTION'				=> 'Action',
	'MERGE_SEPARATOR_MODE'					=> 'Mode',
	'MERGE_SEPARATOR_CUSTOM'				=> 'Custom separator',
	'MERGE_SEPARATOR_USE_BUILTIN'			=> 'Use the built-in translated separator',
	'MERGE_SEPARATOR_USE_DEFAULT'			=> 'Use the default language separator',
	'MERGE_SEPARATOR_USE_CUSTOM'			=> 'Use a custom separator',
	'MERGE_SEPARATOR_USE_NONE'				=> 'Do not use a separator',
	'MERGE_SEPARATOR_STATUS_BUILTIN'		=> 'Built-in',
	'MERGE_SEPARATOR_STATUS_INHERIT'		=> 'Inherited',
	'MERGE_SEPARATOR_STATUS_CUSTOM'			=> 'Custom',
	'MERGE_SEPARATOR_STATUS_NONE'			=> 'No separator',
	'MERGE_SEPARATOR_STATUS_DEFAULT'		=> 'Default language',
	'MERGE_SEPARATOR_USES_DEFAULT'			=> 'Uses the separator of %s',
	'MERGE_SEPARATOR_COLOR_CUSTOM'			=> 'Other colour',
	'MERGE_SEPARATOR_CUSTOM_EXPLAIN'		=> 'Used for the “Custom” mode. Supports BBCode and the placeholders <code>{TIME}</code> (elapsed time) and <code>{L_...}</code> (language string, for example <code>{L_WROTE}</code>). Language strings follow the poster’s language; literal text is not translated. Changes apply to future merged posts only.',
	'MERGE_SEPARATOR_PREVIEW_EMPTY'			=> 'No separator will be added; the posts will be separated by a line break.',
	'MERGE_SEPARATOR_MISSING_TRANSLATION'	=> 'The language pack does not contain the built-in separator string. The separator of the board default language (%s) will be used instead.',
	'MERGE_SEPARATOR_NO_LANGUAGES'			=> 'No installed languages were found.',
	'MERGE_SEPARATOR_ERROR_INVALID_MODE'	=> 'The selected separator mode is invalid.',
]);
