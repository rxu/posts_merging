<?php
/**
 *
 * Posts Merging extension for the phpBB Forum Software package.
 *
 * @copyright (c) 2026, rxu, https://www.phpbbguru.net
 * @license GNU General Public License, version 2 (GPL-2.0)
 *
 * Croatian translation by Ančica Sečan (http://ancica.sunceko.net)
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
	'ACP_POSTS_MERGING_SEPARATOR_EXPLAIN'	=> 'Ovdje možete podesiti razdjelnik za svaki instalirani jezik. Jezik bez vlastitog razdjelnika koristi razdjelnik zadanog jezika foruma. Ako zadani jezik koristi ugrađeni razdjelnik, za svaki se jezik koristi prevedeni jezični niz.',
	'MERGE_SEPARATOR_DEFAULT_LANGUAGE'	=> 'Zadani jezik foruma',
	'MERGE_SEPARATOR_LANGUAGE'		=> 'Jezik',
	'MERGE_SEPARATOR_LANGUAGES'		=> 'Jezici',
	'MERGE_SEPARATOR_ACTION'		=> 'Radnja',
	'MERGE_SEPARATOR_MODE'			=> 'Način rada',
	'MERGE_SEPARATOR_CUSTOM'		=> 'Prilagođeni razdjelnik',
	'MERGE_SEPARATOR_USE_BUILTIN'	=> 'Koristi ugrađeni prevedeni razdjelnik',
	'MERGE_SEPARATOR_USE_DEFAULT'	=> 'Koristi razdjelnik zadanog jezika',
	'MERGE_SEPARATOR_USE_CUSTOM'	=> 'Koristi prilagođeni razdjelnik',
	'MERGE_SEPARATOR_USE_NONE'		=> 'Ne koristi razdjelnik',
	'MERGE_SEPARATOR_STATUS_BUILTIN'	=> 'Ugrađeno',
	'MERGE_SEPARATOR_STATUS_INHERIT'	=> 'Naslijeđeno',
	'MERGE_SEPARATOR_STATUS_CUSTOM'	=> 'Prilagođeno',
	'MERGE_SEPARATOR_STATUS_NONE'	=> 'Bez razdjelnika',
	'MERGE_SEPARATOR_STATUS_DEFAULT'	=> 'Zadani jezik',
	'MERGE_SEPARATOR_USES_DEFAULT'	=> 'Koristi razdjelnik jezika %s',
	'MERGE_SEPARATOR_COLOR_CUSTOM'	=> 'Druga boja',
	'MERGE_SEPARATOR_CUSTOM_EXPLAIN'	=> 'Koristi se u načinu rada „Prilagođeno“. Podržava BBCode i zamjenske oznake <code>{TIME}</code> (proteklo vrijeme) i <code>{L_...}</code> (jezični niz, npr. <code>{L_WROTE}</code>). Jezični nizovi prate jezik autora; doslovni tekst se ne prevodi. Promjene se primjenjuju samo na buduća spajanja.',
	'MERGE_SEPARATOR_PREVIEW_EMPTY'	=> 'Razdjelnik neće biti dodan; postovi će biti odvojeni prijelomom retka.',
	'MERGE_SEPARATOR_MISSING_TRANSLATION'	=> 'Jezični paket ne sadrži ugrađeni niz razdjelnika. Umjesto njega koristit će se razdjelnik zadanog jezika foruma (%s).',
	'MERGE_SEPARATOR_NO_LANGUAGES'	=> 'Nisu pronađeni instalirani jezici.',
	'MERGE_SEPARATOR_ERROR_INVALID_MODE'	=> 'Odabrani način rada razdjelnika nije valjan.',
]);
