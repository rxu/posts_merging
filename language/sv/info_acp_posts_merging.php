<?php
/**
 *
 * Posts Merging extension for the phpBB Forum Software package.
 *
 * @copyright (c) 2020, rxu, https://www.phpbbguru.net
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
	'ACP_POSTS_MERGING'				=> 'Sammanslagning av inlägg',
	'ACP_POSTS_MERGING_SETTINGS'	=> 'Sammanslagning av inlägg',
	'ACP_POSTS_MERGING_SEPARATOR'	=> 'Avgränsare',
	'ACP_POSTS_MERGING_EXPLAIN'		=> 'Här kan du ändra inställningarna för automatisk sammanslagning av inlägg.',
	'ACP_POSTS_MERGING_SEPARATOR_PREVIEW'	=> 'Förhandsgranskning av avgränsare',
	'MERGE_INTERVAL'				=> 'Intervall för sammanslagning av inlägg',
	'MERGE_INTERVAL_EXPLAIN'		=> 'Om en medlem skickar fler än 2 på varandra följande inlägg inom denna tidsperiod så kommer dessa inlägg att läggas ihop till ett inlägg. Information om tiden mellan inläggen kommer att läggas till (för varje inlägg). Lämna fältet tomt eller ange 0 för att deaktivera sammanslagning av inlägg.',
	'MERGE_NO_TOPICS'				=> 'Uteslutna trådar',
	'MERGE_NO_TOPICS_EXPLAIN'		=> 'Sammanslagning av inlägg <strong>inaktiveras i de listade trådarna</strong>. Skriv ett tråd-ID eller en titel för att filtrera listan eller lägga till en tråd; ta bort en tråd med knappen ×. Klicka på ”Skicka” för att spara ändringarna. Endast trådar från forum som du kan läsa är tillgängliga; trådar från forum som du inte kan läsa förblir oförändrade.',
	'MERGE_NO_TOPICS_INVALID'		=> 'Listan med uteslutna trådar är ogiltig. Använd endast positiva heltal separerade med kommatecken.',
	'MERGE_NO_TOPICS_SEARCH'		=> 'Filtrera eller lägg till en tråd',
	'MERGE_NO_TOPICS_CLEAR_INPUT'	=> 'Rensa sökning',
	'MERGE_NO_TOPICS_CLEAR'			=> 'Rensa lista',
	'MERGE_NO_TOPICS_CLEAR_CONFIRM'	=> 'Ta bort alla uteslutna trådar? Ändringarna sparas efter att du klickar på ”Skicka”.',
	'MERGE_NO_TOPICS_NO_MATCHES'	=> 'Inga uteslutna trådar matchar filtret.',
	'MERGE_NO_TOPICS_NO_RESULTS'	=> 'Inga trådar hittades.',
	'MERGE_NO_TOPICS_EMPTY'			=> 'Inga uteslutna trådar.',
	'MERGE_NO_TOPICS_COUNT'			=> 'Uteslutna trådar: %s',
	'MERGE_NO_TOPICS_REMOVE'		=> 'Ta bort tråd #%s',
	'MERGE_NO_TOPICS_TOPIC_NOT_FOUND'	=> 'hittades inte',
	'MERGE_NO_TOPICS_TOPIC_UNAVAILABLE'	=> 'otillgänglig',
	'MERGE_NO_TOPICS_ALREADY_ADDED'	=> 'Tråden finns redan i listan.',
	'MERGE_NO_TOPICS_REQUEST_ERROR'	=> 'Begäran misslyckades. Försök igen.',
	'MERGE_NO_TOPICS_NOT_FOUND_WARNING'	=> 'Tråd-ID:n hittades inte: %s. De sparades som de angavs.',
	'MERGE_NO_TOPICS_FORBIDDEN_WARNING'	=> 'Tråd-ID:n från forum som du inte har åtkomst till lades inte till: %s.',
	'MERGE_NO_TOPICS_PRESERVED'		=> '%d uteslutna trådar från forum som du inte har åtkomst till förblir oförändrade.',
	'MERGE_NO_FORUMS'				=> 'Uteslutna forum',
	'MERGE_NO_FORUMS_EXPLAIN'		=> 'Funktionen sammanslagning av inlägg <strong>inaktiveras i valda forum</strong>. Välj inget forum för att använda sammanslagning av inlägg i alla forum.<br />Markera/avmarkera flera forum genom att hålla <samp>CTRL</samp> och klicka.',
	'MERGE_NO_FORUMS_INVALID'		=> 'Listan med uteslutna forum är ogiltig.',
	'MERGE_SEPARATOR'				=> 'Separator',
	'MERGE_SEPARATOR_EXPLAIN'		=> 'Här kan du konfigurera separatorn som kommer att visas mellan de sammanslagna inläggen.<br />Du kan använda BBCodes som kommer att parsas enligt forumets inställningar.<br /><br />Du kan även använda textsträngar: {L_<em>&lt;STRINGNAME&gt;</em>} där <em>&lt;STRINGNAME&gt;</em> är namnet på den översatta textsträng som du vill använda. Exempel: {L_WROTE} kommer att visa “wrote” eller dess översättning.<br /><br />Använd platshållaren <em>{TIME}</em> för att infoga tiden som gått i separatorn.',
]);
