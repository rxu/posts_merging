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
	'ACP_POSTS_MERGING_SEPARATOR_EXPLAIN'	=> 'Hier können Sie den Trenner für jede installierte Sprache konfigurieren. Eine Sprache ohne eigenen Trenner verwendet den Trenner der Standardsprache des Boards. Wenn die Standardsprache den eingebauten Trenner verwendet, wird für jede Sprache die übersetzte Sprachzeichenfolge verwendet.',
	'MERGE_SEPARATOR_DEFAULT_LANGUAGE'	=> 'Standardsprache des Boards',
	'MERGE_SEPARATOR_LANGUAGE'		=> 'Sprache',
	'MERGE_SEPARATOR_LANGUAGES'		=> 'Sprachen',
	'MERGE_SEPARATOR_ACTION'		=> 'Aktion',
	'MERGE_SEPARATOR_MODE'			=> 'Modus',
	'MERGE_SEPARATOR_CUSTOM'		=> 'Eigener Trenner',
	'MERGE_SEPARATOR_USE_BUILTIN'	=> 'Eingebauten übersetzten Trenner verwenden',
	'MERGE_SEPARATOR_USE_DEFAULT'	=> 'Trenner der Standardsprache verwenden',
	'MERGE_SEPARATOR_USE_CUSTOM'	=> 'Eigenen Trenner verwenden',
	'MERGE_SEPARATOR_USE_NONE'		=> 'Keinen Trenner verwenden',
	'MERGE_SEPARATOR_STATUS_BUILTIN'	=> 'Eingebaut',
	'MERGE_SEPARATOR_STATUS_INHERIT'	=> 'Geerbt',
	'MERGE_SEPARATOR_STATUS_CUSTOM'	=> 'Eigener',
	'MERGE_SEPARATOR_STATUS_NONE'	=> 'Kein Trenner',
	'MERGE_SEPARATOR_STATUS_DEFAULT'	=> 'Standardsprache',
	'MERGE_SEPARATOR_USES_DEFAULT'	=> 'Verwendet den Trenner von %s',
	'MERGE_SEPARATOR_COLOR_CUSTOM'	=> 'Andere Farbe',
	'MERGE_SEPARATOR_CUSTOM_EXPLAIN'	=> 'Wird im Modus „Eigener“ verwendet. Unterstützt BBCode und die Platzhalter <code>{TIME}</code> (vergangene Zeit) und <code>{L_...}</code> (Sprachzeichenfolge, z. B. <code>{L_WROTE}</code>). Sprachzeichenfolgen folgen der Sprache des Autors; wörtlicher Text wird nicht übersetzt. Änderungen gelten nur für künftig zusammengefügte Beiträge.',
	'MERGE_SEPARATOR_PREVIEW_EMPTY'	=> 'Es wird kein Trenner hinzugefügt; die Beiträge werden durch einen Zeilenumbruch getrennt.',
	'MERGE_SEPARATOR_MISSING_TRANSLATION'	=> 'Das Sprachpaket enthält keine eingebaute Trenner-Zeichenfolge. Stattdessen wird der Trenner der Standardsprache des Boards (%s) verwendet.',
	'MERGE_SEPARATOR_NO_LANGUAGES'	=> 'Es wurden keine installierten Sprachen gefunden.',
	'MERGE_SEPARATOR_ERROR_INVALID_MODE'	=> 'Der ausgewählte Trenner-Modus ist ungültig.',
]);
