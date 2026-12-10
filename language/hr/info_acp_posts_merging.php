<?php
/**
 *
 * Posts Merging extension for the phpBB Forum Software package.
 *
 * @copyright (c) 2020, rxu, https://www.phpbbguru.net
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
	'ACP_POSTS_MERGING'				=>'Spajanje postova',
	'ACP_POSTS_MERGING_SETTINGS'	=> 'Spajanje postova',
	'ACP_POSTS_MERGING_SEPARATOR' => 'Razdjelnik',
	'ACP_POSTS_MERGING_EXPLAIN'		=>'Ovdje možeš podesiti postavke ekstenzije “Spajanje postova”.',
	'ACP_POSTS_MERGING_SEPARATOR_PREVIEW'	=> 'Pregled razdjelnika',
	'MERGE_INTERVAL'				=>'Interval spajanja postova',
	'MERGE_INTERVAL_EXPLAIN'		=>'Ukoliko korisnik/ca posta više od dva uzastopna posta, u postavljenom vremenskom intervalu, isti će biti spojeni u jedan post.<br />Za svaki [prethodni] post, prilikom spajanja postova, bit će dodano (i) proteklo vrijeme od postanja prethodnog posta.<br /> Za onemogućavanje spajanja postova, vrijednost postavi na 0 ili ostavi praznim.',
	'MERGE_NO_TOPICS'				=>'Izuzete teme',
	'MERGE_NO_TOPICS_EXPLAIN'		=> 'Spajanje postova <strong>bit će onemogućeno u navedenim temama</strong>. Upišite ID ili naslov teme za filtriranje popisa ili dodavanje teme; temu uklonite gumbom ×. Kliknite na „Pošalji“ za spremanje promjena. Dostupne su samo teme iz foruma koje možete čitati; teme iz foruma koje ne možete čitati ostaju nepromijenjene.',
	'MERGE_NO_TOPICS_INVALID'		=> 'Popis izuzetih tema nije valjan. Koristite samo pozitivne cijele brojeve odvojene zarezima.',
	'MERGE_NO_TOPICS_SEARCH'		=> 'Filtriraj ili dodaj temu',
	'MERGE_NO_TOPICS_CLEAR_INPUT'	=> 'Očisti pretragu',
	'MERGE_NO_TOPICS_CLEAR'			=> 'Očisti popis',
	'MERGE_NO_TOPICS_CLEAR_CONFIRM'	=> 'Ukloniti sve izuzete teme? Promjene se spremaju nakon klika na „Pošalji“.',
	'MERGE_NO_TOPICS_NO_MATCHES'	=> 'Nijedna izuzeta tema ne odgovara filtru.',
	'MERGE_NO_TOPICS_NO_RESULTS'	=> 'Nema pronađenih tema.',
	'MERGE_NO_TOPICS_EMPTY'			=> 'Nema izuzetih tema.',
	'MERGE_NO_TOPICS_COUNT'			=> 'Izuzete teme: %s',
	'MERGE_NO_TOPICS_REMOVE'		=> 'Ukloni temu #%s',
	'MERGE_NO_TOPICS_TOPIC_NOT_FOUND'	=> 'nije pronađena',
	'MERGE_NO_TOPICS_TOPIC_UNAVAILABLE'	=> 'nije dostupna',
	'MERGE_NO_TOPICS_ALREADY_ADDED'	=> 'Ova tema je već na popisu.',
	'MERGE_NO_TOPICS_REQUEST_ERROR'	=> 'Zahtjev nije uspio. Pokušajte ponovno.',
	'MERGE_NO_TOPICS_NOT_FOUND_WARNING'	=> 'ID-evi tema nisu pronađeni: %s. Spremljeni su onako kako su uneseni.',
	'MERGE_NO_TOPICS_FORBIDDEN_WARNING'	=> 'ID-evi tema iz foruma kojima nemate pristup nisu dodani: %s.',
	'MERGE_NO_TOPICS_PRESERVED'		=> '%d izuzetih tema iz foruma kojima nemate pristup ostaje nepromijenjeno.',
	'MERGE_NO_FORUMS'				=>'Izuzeti forumi',
	'MERGE_NO_FORUMS_EXPLAIN'		=> 'Značajka spajanja postova <strong>bit će onemogućena u odabranim forumima</strong>. Ne odaberite nijedan forum da biste koristili spajanje postova u svim forumima.<br />Odaberite/poništite odabir više foruma držeći <samp>CTRL</samp> i klikćući.',
	'MERGE_NO_FORUMS_INVALID'		=> 'Popis izuzetih foruma nije valjan.',
	'MERGE_SEPARATOR'				=>'Razdjelnik',
	'MERGE_SEPARATOR_EXPLAIN'		=>'Ovdje možeš podesiti razdjelnik koji će se pojaviti između spojenih dijelova poruke.<br />Možeš koristiti BBKodove koji će biti parsirani u skladu s postavkama foruma/poruka.<br /><br />Također, možeš koristiti bilo koju, u tvojoj jezičnoj mapi postojeću, jezičnu varijablu/niz tipa: {L_<em>&lt;STRINGNAME&gt;</em>} gdje je <em>&lt;STRINGNAME&gt;</em> ime prevedene jezične varijable/niza kojeg želiš dodati. Npr., {L_WROTE} će biti prikazano kao “wrote” odnosno kao što je prevedeno u lokaliziranom jezičnom paketu [“je napisao/la”].<br /><br />Za uključivanje vremena prošlog između spajanja razdjelnikom, koristi <em>{TIME}</em>.',
]);
