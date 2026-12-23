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
	'ACP_POSTS_MERGING_SEPARATOR_EXPLAIN'	=> 'Zde můžete nastavit oddělovač pro každý nainstalovaný jazyk. Jazyk bez vlastního oddělovače používá oddělovač výchozího jazyka fóra. Pokud výchozí jazyk používá vestavěný oddělovač, použije se pro každý jazyk přeložený jazykový řetězec.',
	'MERGE_SEPARATOR_DEFAULT_LANGUAGE'	=> 'Výchozí jazyk fóra',
	'MERGE_SEPARATOR_LANGUAGE'		=> 'Jazyk',
	'MERGE_SEPARATOR_LANGUAGES'		=> 'Jazyky',
	'MERGE_SEPARATOR_ACTION'		=> 'Akce',
	'MERGE_SEPARATOR_MODE'			=> 'Režim',
	'MERGE_SEPARATOR_CUSTOM'		=> 'Vlastní oddělovač',
	'MERGE_SEPARATOR_USE_BUILTIN'	=> 'Použít vestavěný přeložený oddělovač',
	'MERGE_SEPARATOR_USE_DEFAULT'	=> 'Použít oddělovač výchozího jazyka',
	'MERGE_SEPARATOR_USE_CUSTOM'	=> 'Použít vlastní oddělovač',
	'MERGE_SEPARATOR_USE_NONE'		=> 'Nepoužívat oddělovač',
	'MERGE_SEPARATOR_STATUS_BUILTIN'	=> 'Vestavěný',
	'MERGE_SEPARATOR_STATUS_INHERIT'	=> 'Zděděný',
	'MERGE_SEPARATOR_STATUS_CUSTOM'	=> 'Vlastní',
	'MERGE_SEPARATOR_STATUS_NONE'	=> 'Bez oddělovače',
	'MERGE_SEPARATOR_STATUS_DEFAULT'	=> 'Výchozí jazyk',
	'MERGE_SEPARATOR_USES_DEFAULT'	=> 'Používá oddělovač jazyka %s',
	'MERGE_SEPARATOR_COLOR_CUSTOM'	=> 'Jiná barva',
	'MERGE_SEPARATOR_CUSTOM_EXPLAIN'	=> 'Používá se v režimu „Vlastní“. Podporuje BBCode a zástupné symboly <code>{TIME}</code> (uplynulý čas) a <code>{L_...}</code> (jazykový řetězec, např. <code>{L_WROTE}</code>). Jazykové řetězce se řídí jazykem autora příspěvku; doslovný text se nepřekládá. Změny se projeví pouze u budoucích sloučených příspěvků.',
	'MERGE_SEPARATOR_PREVIEW_EMPTY'	=> 'Oddělovač nebude přidán; příspěvky budou odděleny zalomením řádku.',
	'MERGE_SEPARATOR_MISSING_TRANSLATION'	=> 'Jazykový balíček neobsahuje vestavěný řetězec oddělovače. Místo něj bude použit oddělovač výchozího jazyka fóra (%s).',
	'MERGE_SEPARATOR_NO_LANGUAGES'	=> 'Nebyly nalezeny žádné nainstalované jazyky.',
	'MERGE_SEPARATOR_ERROR_INVALID_MODE'	=> 'Vybraný režim oddělovače není platný.',
]);
