<?php
/**
 *
 * Posts Merging extension for the phpBB Forum Software package.
 *
 * @copyright (c) 2026, rxu, https://www.phpbbguru.net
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
	'ACP_POSTS_MERGING_SEPARATOR_EXPLAIN'	=> 'Tutaj możesz skonfigurować separator dla każdego zainstalowanego języka. Język bez własnego separatora używa separatora domyślnego języka forum. Jeśli domyślny język używa wbudowanego separatora, dla każdego języka używany jest przetłumaczony ciąg językowy.',
	'MERGE_SEPARATOR_DEFAULT_LANGUAGE'	=> 'Domyślny język forum',
	'MERGE_SEPARATOR_LANGUAGE'		=> 'Język',
	'MERGE_SEPARATOR_LANGUAGES'		=> 'Języki',
	'MERGE_SEPARATOR_ACTION'		=> 'Działanie',
	'MERGE_SEPARATOR_MODE'			=> 'Tryb',
	'MERGE_SEPARATOR_CUSTOM'		=> 'Własny separator',
	'MERGE_SEPARATOR_USE_BUILTIN'	=> 'Użyj wbudowanego przetłumaczonego separatora',
	'MERGE_SEPARATOR_USE_DEFAULT'	=> 'Użyj separatora domyślnego języka',
	'MERGE_SEPARATOR_USE_CUSTOM'	=> 'Użyj własnego separatora',
	'MERGE_SEPARATOR_USE_NONE'		=> 'Nie używaj separatora',
	'MERGE_SEPARATOR_STATUS_BUILTIN'	=> 'Wbudowany',
	'MERGE_SEPARATOR_STATUS_INHERIT'	=> 'Odziedziczony',
	'MERGE_SEPARATOR_STATUS_CUSTOM'	=> 'Własny',
	'MERGE_SEPARATOR_STATUS_NONE'	=> 'Bez separatora',
	'MERGE_SEPARATOR_STATUS_DEFAULT'	=> 'Domyślny język',
	'MERGE_SEPARATOR_USES_DEFAULT'	=> 'Używa separatora języka %s',
	'MERGE_SEPARATOR_COLOR_CUSTOM'	=> 'Inny kolor',
	'MERGE_SEPARATOR_CUSTOM_EXPLAIN'	=> 'Używany w trybie „Własny”. Obsługuje BBCode oraz symbole zastępcze <code>{TIME}</code> (upływ czasu) i <code>{L_...}</code> (ciąg językowy, np. <code>{L_WROTE}</code>). Ciągi językowe są zgodne z językiem autora; tekst dosłowny nie jest tłumaczony. Zmiany dotyczą tylko przyszłych połączeń.',
	'MERGE_SEPARATOR_PREVIEW_EMPTY'	=> 'Separator nie zostanie dodany; posty zostaną oddzielone znakiem nowej linii.',
	'MERGE_SEPARATOR_MISSING_TRANSLATION'	=> 'Pakiet językowy nie zawiera wbudowanego ciągu separatora. Zamiast niego zostanie użyty separator domyślnego języka forum (%s).',
	'MERGE_SEPARATOR_NO_LANGUAGES'	=> 'Nie znaleziono zainstalowanych języków.',
	'MERGE_SEPARATOR_ERROR_INVALID_MODE'	=> 'Wybrany tryb separatora jest nieprawidłowy.',
]);
