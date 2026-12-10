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
	'ACP_POSTS_MERGING'				=> 'Postituste ühendamine',
	'ACP_POSTS_MERGING_SETTINGS'	=> 'Postituste ühendamine',
	'ACP_POSTS_MERGING_SEPARATOR'	=> 'Eraldaja',
	'ACP_POSTS_MERGING_EXPLAIN'		=> 'Siin saad seadistada laienduse "Postituste Ühendamine" seadeid.',
	'ACP_POSTS_MERGING_SEPARATOR_PREVIEW'	=> 'Eraldaja eelvaade',
	'MERGE_INTERVAL'				=> 'Postituste ühendamise ajavahemik',
	'MERGE_INTERVAL_EXPLAIN'		=> 'Kui kasutaja sisestab rohkem kui 2 postitust sama aja sees, siis need ühendatakse üheks postituseks. Jäta tühjaks või kirjuta väärtuseks "0", et keelata postituste ühendamine.',
	'MERGE_NO_TOPICS'				=> 'Välistatud teemad',
	'MERGE_NO_TOPICS_EXPLAIN'		=> 'Postituste ühendamine <strong>lülitatakse loetletud teemades välja</strong>. Teema ID või pealkirja sisestamisega saate nimekirja filtreerida või teema lisada; teema eemaldamiseks kasutage nuppu ×. Muudatuste salvestamiseks klõpsake „Esita“. Saadaval on ainult teemad foorumitest, mida saate lugeda; teemad foorumitest, mida te lugeda ei saa, jäävad muutmata.',
	'MERGE_NO_TOPICS_INVALID'		=> 'Välistatud teemade nimekiri on sobimatu. Kasutage ainult komadega eraldatud positiivseid täisarve.',
	'MERGE_NO_TOPICS_SEARCH'		=> 'Filtreeri või lisa teema',
	'MERGE_NO_TOPICS_CLEAR_INPUT'	=> 'Tühjenda otsing',
	'MERGE_NO_TOPICS_CLEAR'			=> 'Tühjenda nimekiri',
	'MERGE_NO_TOPICS_CLEAR_CONFIRM'	=> 'Kas eemaldada kõik välistatud teemad? Muudatused salvestatakse pärast nupule „Esita“ klõpsamist.',
	'MERGE_NO_TOPICS_NO_MATCHES'	=> 'Filtriga ei vasta ükski välistatud teema.',
	'MERGE_NO_TOPICS_NO_RESULTS'	=> 'Teemasid ei leitud.',
	'MERGE_NO_TOPICS_EMPTY'			=> 'Välistatud teemasid pole.',
	'MERGE_NO_TOPICS_COUNT'			=> 'Välistatud teemad: %s',
	'MERGE_NO_TOPICS_REMOVE'		=> 'Eemalda teema #%s',
	'MERGE_NO_TOPICS_TOPIC_NOT_FOUND'	=> 'ei leitud',
	'MERGE_NO_TOPICS_TOPIC_UNAVAILABLE'	=> 'pole saadaval',
	'MERGE_NO_TOPICS_ALREADY_ADDED'	=> 'See teema on juba nimekirjas.',
	'MERGE_NO_TOPICS_REQUEST_ERROR'	=> 'Päring ebaõnnestus. Proovige uuesti.',
	'MERGE_NO_TOPICS_NOT_FOUND_WARNING'	=> 'Teemade ID-sid ei leitud: %s. Need salvestati sisestatud kujul.',
	'MERGE_NO_TOPICS_FORBIDDEN_WARNING'	=> 'Teemade ID-sid foorumitest, millele teil juurdepääs puudub, ei lisatud: %s.',
	'MERGE_NO_TOPICS_PRESERVED'		=> '%d välistatud teemat foorumitest, millele teil juurdepääs puudub, jäävad muutmata.',
	'MERGE_NO_FORUMS'				=> 'Välistatud foorumid',
	'MERGE_NO_FORUMS_EXPLAIN'		=> 'Postituste ühendamise funktsioon <strong>lülitatakse valitud foorumites välja</strong>. Kui te ei vali ühtegi foorumit, kasutatakse postituste ühendamist kõigis foorumites.<br />Mitme foorumi valimiseks/tühistamiseks hoidke all <samp>CTRL</samp> ja klõpsake.',
	'MERGE_NO_FORUMS_INVALID'		=> 'Välistatud foorumite nimekiri on sobimatu.',
	'MERGE_SEPARATOR'				=> 'Separator',
	'MERGE_SEPARATOR_EXPLAIN'		=> 'Siin saate seadistada eraldaja, mis kuvatakse ühendatud sõnumi osade vahel.<br />Võite kasutada BBCode, mida töödeldakse vastavalt foorumi või sõnumi seadetele.<br /><br />Võite kasutada ka mis tahes keelefailis olevat keelestringi kujul {L_<em>&lt;STRINGNAME&gt;</em>}, kus <em>&lt;STRINGNAME&gt;</em> on lisatava tõlgitud stringi nimi. Näiteks {L_WROTE} kuvatakse kujul „kirjutas“ või selle tõlkena vastavalt kasutaja keelele.<br /><br />Kasutage kohatäidet <em>{TIME}</em>, et lisada eraldajasse postituste vahel möödunud aeg.',
]);
