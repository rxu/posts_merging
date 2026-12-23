<?php
/**
 *
 * Posts Merging extension for the phpBB Forum Software package.
 *
 * @copyright (c) 2026, rxu, https://www.phpbbguru.net
 * @license GNU General Public License, version 2 (GPL-2.0)
 *
 * Swedish translation by Holger (http://www.maskinisten.net)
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
	'ACP_POSTS_MERGING_SEPARATOR_EXPLAIN'	=> 'Här kan du konfigurera avgränsaren för varje installerat språk. Ett språk utan egen avgränsare använder avgränsaren för forumets standardspråk. Om standardspråket använder den inbyggda avgränsaren används den översatta språksträngen för varje språk.',
	'MERGE_SEPARATOR_DEFAULT_LANGUAGE'	=> 'Forumets standardspråk',
	'MERGE_SEPARATOR_LANGUAGE'		=> 'Språk',
	'MERGE_SEPARATOR_LANGUAGES'		=> 'Språk',
	'MERGE_SEPARATOR_ACTION'		=> 'Åtgärd',
	'MERGE_SEPARATOR_MODE'			=> 'Läge',
	'MERGE_SEPARATOR_CUSTOM'		=> 'Anpassad avgränsare',
	'MERGE_SEPARATOR_USE_BUILTIN'	=> 'Använd den inbyggda översatta avgränsaren',
	'MERGE_SEPARATOR_USE_DEFAULT'	=> 'Använd standardspråkets avgränsare',
	'MERGE_SEPARATOR_USE_CUSTOM'	=> 'Använd en anpassad avgränsare',
	'MERGE_SEPARATOR_USE_NONE'		=> 'Använd ingen avgränsare',
	'MERGE_SEPARATOR_STATUS_BUILTIN'	=> 'Inbyggd',
	'MERGE_SEPARATOR_STATUS_INHERIT'	=> 'Ärvd',
	'MERGE_SEPARATOR_STATUS_CUSTOM'	=> 'Anpassad',
	'MERGE_SEPARATOR_STATUS_NONE'	=> 'Ingen avgränsare',
	'MERGE_SEPARATOR_STATUS_DEFAULT'	=> 'Standardspråk',
	'MERGE_SEPARATOR_USES_DEFAULT'	=> 'Använder avgränsaren för %s',
	'MERGE_SEPARATOR_COLOR_CUSTOM'	=> 'Annan färg',
	'MERGE_SEPARATOR_CUSTOM_EXPLAIN'	=> 'Används i läget ”Anpassad”. Stöder BBCode och platshållarna <code>{TIME}</code> (förfluten tid) och <code>{L_...}</code> (språksträng, till exempel <code>{L_WROTE}</code>). Språksträngar följer författarens språk; literal text översätts inte. Ändringar gäller endast framtida sammanslagningar.',
	'MERGE_SEPARATOR_PREVIEW_EMPTY'	=> 'Ingen avgränsare kommer att läggas till; inläggen separeras med en radbrytning.',
	'MERGE_SEPARATOR_MISSING_TRANSLATION'	=> 'Språkpaketet innehåller inte den inbyggda avgränsarsträngen. I stället används avgränsaren för forumets standardspråk (%s).',
	'MERGE_SEPARATOR_NO_LANGUAGES'	=> 'Inga installerade språk hittades.',
	'MERGE_SEPARATOR_ERROR_INVALID_MODE'	=> 'Det valda avgränsarläget är ogiltigt.',
]);
