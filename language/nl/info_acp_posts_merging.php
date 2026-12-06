<?php
/**
 *
 * Posts Merging extension for the phpBB Forum Software package.
 *
 * @copyright (c) 2020, rxu, https://www.phpbbguru.net
 * @license GNU General Public License, version 2 (GPL-2.0)
 *
 * Dutch translation by Dutch Translators (https://github.com/dutch-translators)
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
	'ACP_POSTS_MERGING'				=> 'Berichten samenvoegen',
	'ACP_POSTS_MERGING_SETTINGS'	=> 'Berichten samenvoegen',
	'ACP_POSTS_MERGING_SEPARATOR' => 'Separator',
	'ACP_POSTS_MERGING_EXPLAIN'		=> 'Hier kun je de instellingen beheren voor de "Berichten samenvoegen" extensie.',
	'ACP_POSTS_MERGING_SEPARATOR_PREVIEW'	=> 'Separator preview',
	'MERGE_INTERVAL'				=> 'Berichten samenvoegen interval',
	'MERGE_INTERVAL_EXPLAIN'		=> 'Als een gebruiker meer dan 2 berichten plaatst binnen deze tijd, zullen de berichten worden samengevoegd tot 1 bericht. Informatie over de tijd van het vorige bericht zal bij het bericht worden geplaatst (voor elk bericht). Laat open of vul 0 in om uit te schakelen.',
	'MERGE_NO_TOPICS'				=> 'Onderwerpen uitsluiten',
	'MERGE_NO_TOPICS_EXPLAIN'		=> 'Gescheiden met een komma de lijst met onderwerp ids waar berichten niet worden samengevoegd, als de functie is ingeschakeld.',
	'MERGE_NO_FORUMS'				=> 'Forums uitsluiten',
	'MERGE_NO_FORUMS_EXPLAIN'		=> 'Gescheiden met een komma de lijst met forum ids waar berichten niet worden samengevoegd, als de functie is ingeschakeld.',
	'MERGE_SEPARATOR'				=> 'Separator',
	'MERGE_SEPARATOR_EXPLAIN'		=> 'Here you can configure the separator which will appear between the merged message parts.<br />You can use BBCodes which will be parsed in according to the board or message settings.<br /><br />You can also use any language string present in your language/ directory like this: {L_<em>&lt;STRINGNAME&gt;</em>} where <em>&lt;STRINGNAME&gt;</em> is the name of the translated string you want to add. For example, {L_WROTE} will be displayed as “wrote” or its translation according to user’s locale.<br /><br />Use <em>{TIME}</em> placeholder to include the time passed between merging in the separator.',
]);
