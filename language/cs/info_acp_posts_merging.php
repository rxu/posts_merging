<?php
/**
 *
 * Posts Merging extension for the phpBB Forum Software package.
 *
 * @copyright (c) 2020, rxu, https://www.phpbbguru.net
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
	'ACP_POSTS_MERGING'				=> 'Slučování příspěvků',
	'ACP_POSTS_MERGING_SETTINGS'	=> 'Slučování příspěvků',
	'ACP_POSTS_MERGING_SEPARATOR' => 'Oddělovač',
	'ACP_POSTS_MERGING_EXPLAIN'		=> 'Zde můžete zvolit nastavení rozšíření Slučování příspěvků.',
	'ACP_POSTS_MERGING_SEPARATOR_PREVIEW'	=> 'Náhled oddělovače',
	'MERGE_INTERVAL'				=> 'Interval pro sloučení',
	'MERGE_INTERVAL_EXPLAIN'		=> 'Pokud uživatel v zadaném intervalu odešle do stejného tématu další příspěvek, bude jeho obsah sloučen s prvním příspěvkem. Do příspěvku bude také přidána informace o tom, jak dlouhá doba uběhla mezi odesláním původního a nového příspěvku. Pokud chcete tuto funkcionalitu vypnout, nechte pole prázné, nebo zadejte 0.',
	'MERGE_NO_TOPICS'				=> 'Vyloučená témata',
	'MERGE_NO_TOPICS_EXPLAIN'		=> 'Slučování příspěvků <strong>bude v uvedených tématech vypnuto</strong>. Začněte psát ID nebo název tématu pro filtrování seznamu nebo přidání tématu; téma odeberete tlačítkem ×. Změny se uloží po kliknutí na „Odeslat“. Dostupné jsou pouze témata z fór, která můžete číst; témata z fór, která číst nemůžete, zůstanou beze změny.',
	'MERGE_NO_TOPICS_INVALID'		=> 'Seznam vyloučených témat není platný. Použijte pouze kladná celá čísla oddělená čárkami.',
	'MERGE_NO_TOPICS_SEARCH'		=> 'Filtrovat nebo přidat téma',
	'MERGE_NO_TOPICS_CLEAR_INPUT'	=> 'Vymazat hledání',
	'MERGE_NO_TOPICS_CLEAR'			=> 'Vymazat seznam',
	'MERGE_NO_TOPICS_CLEAR_CONFIRM'	=> 'Odebrat všechna vyloučená témata? Změny se uloží po kliknutí na „Odeslat“.',
	'MERGE_NO_TOPICS_NO_MATCHES'	=> 'Filtru neodpovídají žádná vyloučená témata.',
	'MERGE_NO_TOPICS_NO_RESULTS'	=> 'Nebyla nalezena žádná témata.',
	'MERGE_NO_TOPICS_EMPTY'			=> 'Nejsou vyloučena žádná témata.',
	'MERGE_NO_TOPICS_COUNT'			=> 'Vyloučená témata: %s',
	'MERGE_NO_TOPICS_REMOVE'		=> 'Odebrat téma #%s',
	'MERGE_NO_TOPICS_TOPIC_NOT_FOUND'	=> 'nenalezeno',
	'MERGE_NO_TOPICS_TOPIC_UNAVAILABLE'	=> 'nedostupné',
	'MERGE_NO_TOPICS_ALREADY_ADDED'	=> 'Toto téma je již v seznamu.',
	'MERGE_NO_TOPICS_REQUEST_ERROR'	=> 'Požadavek se nezdařil. Zkuste to prosím znovu.',
	'MERGE_NO_TOPICS_NOT_FOUND_WARNING'	=> 'ID témat nebyla nalezena: %s. Byla uložena tak, jak byla zadána.',
	'MERGE_NO_TOPICS_FORBIDDEN_WARNING'	=> 'ID témat z fór, ke kterým nemáte přístup, nebyla přidána: %s.',
	'MERGE_NO_TOPICS_PRESERVED'		=> 'U %d vyloučených témat z fór, ke kterým nemáte přístup, zůstává stav beze změny.',
	'MERGE_NO_FORUMS'				=> 'Vyloučená fóra',
	'MERGE_NO_FORUMS_EXPLAIN'		=> 'Slučování příspěvků <strong>bude ve vybraných fórech vypnuto</strong>. Pokud nevyberete žádné fórum, bude slučování příspěvků fungovat ve všech fórech.<br />Více fór vyberete/zrušíte výběr podržením <samp>CTRL</samp> a kliknutím.',
	'MERGE_NO_FORUMS_INVALID'		=> 'Seznam vyloučených fór není platný.',
	'MERGE_SEPARATOR'				=> 'Oddělovač',
	'MERGE_SEPARATOR_EXPLAIN'		=> 'Zde můžete nastavit podobu oddělovače, který bude zobrazen mezi sloučenými příspěvky.<br />Můžete používat tagy BBCode.<br /><br />Můžete také použít jakékoliv řetězce jazykových lokalizací ve složce language/ následujícím způsobem: {L_<em>&lt;ŘETĚZEC&gt;</em>} kde <em>&lt;ŘETĚZEC&gt;</em> je název přeloženého řetězce, který chcete přidat. Příklad: {L_WROTE} bude v příspěvku zobrazeno jako „napsal“ v závislosti na uživatelově nastavení jazyka.<br /><br />Pro zobrazení doby uplynulé mezi sloučením můžete použít následující zástupný symbol: <em>{TIME}</em>.',
]);
