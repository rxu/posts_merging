<?php
/**
 *
 * Posts Merging extension for the phpBB Forum Software package.
 *
 * @copyright (c) 2020, rxu, https://www.phpbbguru.net
 * @license GNU General Public License, version 2 (GPL-2.0)
 *
 * Polish translation by sebag23 (www.nostatic.pl & www.sebag23.pl)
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
	'ACP_POSTS_MERGING'				=> 'Łączenie postów',
	'ACP_POSTS_MERGING_SETTINGS'	=> 'Łączenie postów',
	'ACP_POSTS_MERGING_SEPARATOR' => 'Separator',
	'ACP_POSTS_MERGING_EXPLAIN'		=> 'Ustawienia automatycznego łączenia postów.',
	'ACP_POSTS_MERGING_SEPARATOR_PREVIEW'	=> 'Podgląd separatora',
	'MERGE_INTERVAL'				=> 'Odstęp czasowy między postami',
	'MERGE_INTERVAL_EXPLAIN'		=> 'Jeżeli użytkownik napisze więcej niż dwa posty w danym czasie, zostaną one połączone ze sobą. Wpisz 0, aby wyłączyć',
	'MERGE_NO_TOPICS'				=> 'Wykluczone tematy',
	'MERGE_NO_TOPICS_EXPLAIN'		=> 'Łączenie postów <strong>zostanie wyłączone w wymienionych tematach</strong>. Wpisz ID lub tytuł tematu, aby filtrować listę lub dodać temat; usuń temat przyciskiem ×. Kliknij „Wyślij”, aby zapisać zmiany. Dostępne są tylko tematy z działów, które możesz czytać; tematy z działów, których nie możesz czytać, pozostaną bez zmian.',
	'MERGE_NO_TOPICS_INVALID'		=> 'Lista wykluczonych tematów jest nieprawidłowa. Używaj wyłącznie dodatnich liczb całkowitych oddzielonych przecinkami.',
	'MERGE_NO_TOPICS_SEARCH'		=> 'Filtruj lub dodaj temat',
	'MERGE_NO_TOPICS_CLEAR_INPUT'	=> 'Wyczyść wyszukiwanie',
	'MERGE_NO_TOPICS_CLEAR'			=> 'Wyczyść listę',
	'MERGE_NO_TOPICS_CLEAR_CONFIRM'	=> 'Usunąć wszystkie wykluczone tematy? Zmiany zostaną zapisane po kliknięciu „Wyślij”.',
	'MERGE_NO_TOPICS_NO_MATCHES'	=> 'Żaden wykluczony temat nie pasuje do filtra.',
	'MERGE_NO_TOPICS_NO_RESULTS'	=> 'Nie znaleziono tematów.',
	'MERGE_NO_TOPICS_EMPTY'			=> 'Brak wykluczonych tematów.',
	'MERGE_NO_TOPICS_COUNT'			=> 'Wykluczone tematy: %s',
	'MERGE_NO_TOPICS_REMOVE'		=> 'Usuń temat #%s',
	'MERGE_NO_TOPICS_TOPIC_NOT_FOUND'	=> 'nie znaleziono',
	'MERGE_NO_TOPICS_TOPIC_UNAVAILABLE'	=> 'niedostępny',
	'MERGE_NO_TOPICS_ALREADY_ADDED'	=> 'Ten temat jest już na liście.',
	'MERGE_NO_TOPICS_REQUEST_ERROR'	=> 'Żądanie nie powiodło się. Spróbuj ponownie.',
	'MERGE_NO_TOPICS_NOT_FOUND_WARNING'	=> 'Nie znaleziono ID tematów: %s. Zapisano je w postaci wprowadzonej.',
	'MERGE_NO_TOPICS_FORBIDDEN_WARNING'	=> 'ID tematów z działów, do których nie masz dostępu, nie zostały dodane: %s.',
	'MERGE_NO_TOPICS_PRESERVED'		=> '%d wykluczonych tematów z działów, do których nie masz dostępu, pozostaje bez zmian.',
	'MERGE_NO_FORUMS'				=> 'Wykluczone działy',
	'MERGE_NO_FORUMS_EXPLAIN'		=> 'Funkcja łączenia postów <strong>zostanie wyłączona w wybranych działach</strong>. Nie wybieraj żadnego działu, aby korzystać z łączenia postów we wszystkich działach.<br />Aby zaznaczyć/odznaczyć wiele działów, przytrzymaj <samp>CTRL</samp> i kliknij.',
	'MERGE_NO_FORUMS_INVALID'		=> 'Lista wykluczonych działów jest nieprawidłowa.',
	'MERGE_SEPARATOR'				=> 'Separator',
	'MERGE_SEPARATOR_EXPLAIN'		=> 'Tutaj możesz skonfigurować separator wyświetlany między połączonymi częściami posta.<br />Możesz używać BBCode, które zostaną przetworzone zgodnie z ustawieniami forum lub posta.<br /><br />Możesz także użyć dowolnego ciągu językowego z katalogu language/, np. {L_<em>&lt;STRINGNAME&gt;</em>}, gdzie <em>&lt;STRINGNAME&gt;</em> to nazwa tłumaczonego ciągu, który chcesz dodać. Na przykład {L_WROTE} zostanie wyświetlone jako „napisał” lub jego tłumaczenie zgodnie z językiem użytkownika.<br /><br />Użyj symbolu zastępczego <em>{TIME}</em>, aby wstawić do separatora czas, który upłynął między postami.',
]);
