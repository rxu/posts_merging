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
	'ACP_POSTS_MERGING_SEPARATOR'	=> 'Scheidingsteken',
	'ACP_POSTS_MERGING_EXPLAIN'		=> 'Hier kun je de instellingen beheren voor de "Berichten samenvoegen" extensie.',
	'ACP_POSTS_MERGING_SEPARATOR_PREVIEW'	=> 'Voorbeeld van scheidingsteken',
	'MERGE_INTERVAL'				=> 'Berichten samenvoegen interval',
	'MERGE_INTERVAL_EXPLAIN'		=> 'Als een gebruiker meer dan 2 berichten plaatst binnen deze tijd, zullen de berichten worden samengevoegd tot 1 bericht. Informatie over de tijd van het vorige bericht zal bij het bericht worden geplaatst (voor elk bericht). Laat open of vul 0 in om uit te schakelen.',
	'MERGE_NO_TOPICS'				=> 'Onderwerpen uitsluiten',
	'MERGE_NO_TOPICS_EXPLAIN'		=> 'Berichten samenvoegen <strong>wordt uitgeschakeld in de opgegeven onderwerpen</strong>. Typ een onderwerp-ID of -titel om de lijst te filteren of een onderwerp toe te voegen; verwijder een onderwerp met de knop ×. Klik op „Verzenden“ om de wijzigingen op te slaan. Alleen onderwerpen uit forums die je kunt lezen zijn beschikbaar; onderwerpen uit forums die je niet kunt lezen blijven ongewijzigd.',
	'MERGE_NO_TOPICS_INVALID'		=> 'De lijst met uitgesloten onderwerpen is ongeldig. Gebruik alleen positieve gehele getallen, gescheiden door komma’s.',
	'MERGE_NO_TOPICS_SEARCH'		=> 'Onderwerp filteren of toevoegen',
	'MERGE_NO_TOPICS_CLEAR_INPUT'	=> 'Zoekopdracht wissen',
	'MERGE_NO_TOPICS_CLEAR'			=> 'Lijst wissen',
	'MERGE_NO_TOPICS_CLEAR_CONFIRM'	=> 'Alle uitgesloten onderwerpen verwijderen? Wijzigingen worden opgeslagen nadat je op „Verzenden“ klikt.',
	'MERGE_NO_TOPICS_NO_MATCHES'	=> 'Geen uitgesloten onderwerpen komen overeen met het filter.',
	'MERGE_NO_TOPICS_NO_RESULTS'	=> 'Geen onderwerpen gevonden.',
	'MERGE_NO_TOPICS_EMPTY'			=> 'Geen uitgesloten onderwerpen.',
	'MERGE_NO_TOPICS_COUNT'			=> 'Uitgesloten onderwerpen: %s',
	'MERGE_NO_TOPICS_REMOVE'		=> 'Onderwerp #%s verwijderen',
	'MERGE_NO_TOPICS_TOPIC_NOT_FOUND'	=> 'niet gevonden',
	'MERGE_NO_TOPICS_TOPIC_UNAVAILABLE'	=> 'niet beschikbaar',
	'MERGE_NO_TOPICS_ALREADY_ADDED'	=> 'Het onderwerp staat al in de lijst.',
	'MERGE_NO_TOPICS_REQUEST_ERROR'	=> 'Het verzoek is mislukt. Probeer het opnieuw.',
	'MERGE_NO_TOPICS_NOT_FOUND_WARNING'	=> 'Onderwerp-ID’s niet gevonden: %s. Ze zijn opgeslagen zoals ingevoerd.',
	'MERGE_NO_TOPICS_FORBIDDEN_WARNING'	=> 'Onderwerp-ID’s uit forums waartoe je geen toegang hebt, zijn niet toegevoegd: %s.',
	'MERGE_NO_TOPICS_PRESERVED'		=> '%d uitgesloten onderwerp(en) uit forums waartoe je geen toegang hebt, blijven ongewijzigd.',
	'MERGE_NO_FORUMS'				=> 'Forums uitsluiten',
	'MERGE_NO_FORUMS_EXPLAIN'		=> 'De functie Berichten samenvoegen <strong>wordt uitgeschakeld in de geselecteerde forums</strong>. Selecteer geen forum om Berichten samenvoegen in alle forums te gebruiken.<br />Selecteer/deselecteer meerdere forums door <samp>CTRL</samp> ingedrukt te houden en te klikken.',
	'MERGE_NO_FORUMS_INVALID'		=> 'De lijst met uitgesloten forums is ongeldig.',
	'MERGE_SEPARATOR'				=> 'Separator',
	'MERGE_SEPARATOR_EXPLAIN'		=> 'Hier kun je het scheidingsteken configureren dat tussen de samengevoegde berichtonderdelen verschijnt.<br />Je kunt BBCodes gebruiken die worden verwerkt volgens de board- of berichtinstellingen.<br /><br />Je kunt ook elke taalstring uit je language/-map gebruiken, zoals: {L_<em>&lt;STRINGNAME&gt;</em>}, waarbij <em>&lt;STRINGNAME&gt;</em> de naam is van de vertaalde string die je wilt toevoegen. Bijvoorbeeld: {L_WROTE} wordt weergegeven als „schreef“ of de vertaling daarvan volgens de taal van de gebruiker.<br /><br />Gebruik de plaatsaanduiding <em>{TIME}</em> om de verstreken tijd tussen berichten in het scheidingsteken op te nemen.',
]);
