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
	'ACP_POSTS_MERGING_SEPARATOR_EXPLAIN'	=> 'Siin saate seadistada eraldaja iga paigaldatud keele jaoks. Keelel, millel pole oma eraldajat, kasutatakse foorumi vaikekeele eraldajat. Kui vaikekeel kasutab sisseehitatud eraldajat, kasutatakse iga keele jaoks tõlgitud keelestringi.',
	'MERGE_SEPARATOR_DEFAULT_LANGUAGE'	=> 'Foorumi vaikekeel',
	'MERGE_SEPARATOR_LANGUAGE'		=> 'Keel',
	'MERGE_SEPARATOR_LANGUAGES'		=> 'Keeled',
	'MERGE_SEPARATOR_ACTION'		=> 'Tegevus',
	'MERGE_SEPARATOR_MODE'			=> 'Režiim',
	'MERGE_SEPARATOR_CUSTOM'		=> 'Kohandatud eraldaja',
	'MERGE_SEPARATOR_USE_BUILTIN'	=> 'Kasuta sisseehitatud tõlgitud eraldajat',
	'MERGE_SEPARATOR_USE_DEFAULT'	=> 'Kasuta vaikekeele eraldajat',
	'MERGE_SEPARATOR_USE_CUSTOM'	=> 'Kasuta kohandatud eraldajat',
	'MERGE_SEPARATOR_USE_NONE'		=> 'Ära kasuta eraldajat',
	'MERGE_SEPARATOR_STATUS_BUILTIN'	=> 'Sisseehitatud',
	'MERGE_SEPARATOR_STATUS_INHERIT'	=> 'Päritud',
	'MERGE_SEPARATOR_STATUS_CUSTOM'	=> 'Kohandatud',
	'MERGE_SEPARATOR_STATUS_NONE'	=> 'Eraldaja puudub',
	'MERGE_SEPARATOR_STATUS_DEFAULT'	=> 'Vaikekeel',
	'MERGE_SEPARATOR_USES_DEFAULT'	=> 'Kasutab keele %s eraldajat',
	'MERGE_SEPARATOR_COLOR_CUSTOM'	=> 'Muu värv',
	'MERGE_SEPARATOR_CUSTOM_EXPLAIN'	=> 'Kasutatakse režiimis „Kohandatud“. Toetab BBCode’i ja kohatäiteid <code>{TIME}</code> (möödunud aeg) ja <code>{L_...}</code> (keelestring, näiteks <code>{L_WROTE}</code>). Keelestringid järgivad postitaja keelt; sõnasõnalist teksti ei tõlgita. Muudatused kehtivad ainult tulevastele ühendatud postitustele.',
	'MERGE_SEPARATOR_PREVIEW_EMPTY'	=> 'Eraldajat ei lisata; postitused eraldatakse reavahetusega.',
	'MERGE_SEPARATOR_MISSING_TRANSLATION'	=> 'Keelepakett ei sisalda sisseehitatud eraldaja stringi. Selle asemel kasutatakse foorumi vaikekeele eraldajat (%s).',
	'MERGE_SEPARATOR_NO_LANGUAGES'	=> 'Paigaldatud keeli ei leitud.',
	'MERGE_SEPARATOR_ERROR_INVALID_MODE'	=> 'Valitud eraldaja režiim on sobimatu.',
]);
