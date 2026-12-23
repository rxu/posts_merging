<?php
/**
 *
 * Posts Merging extension for the phpBB Forum Software package.
 *
 * @copyright (c) 2026, rxu, https://www.phpbbguru.net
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
	'ACP_POSTS_MERGING_SEPARATOR_EXPLAIN'	=> 'Hier kun je het scheidingsteken configureren voor elke geïnstalleerde taal. Een taal zonder eigen scheidingsteken gebruikt het scheidingsteken van de standaardtaal van het forum. Als de standaardtaal het ingebouwde scheidingsteken gebruikt, wordt de vertaalde taalstring voor elke taal gebruikt.',
	'MERGE_SEPARATOR_DEFAULT_LANGUAGE'	=> 'Standaardtaal van het forum',
	'MERGE_SEPARATOR_LANGUAGE'		=> 'Taal',
	'MERGE_SEPARATOR_LANGUAGES'		=> 'Talen',
	'MERGE_SEPARATOR_ACTION'		=> 'Actie',
	'MERGE_SEPARATOR_MODE'			=> 'Modus',
	'MERGE_SEPARATOR_CUSTOM'		=> 'Aangepast scheidingsteken',
	'MERGE_SEPARATOR_USE_BUILTIN'	=> 'Het ingebouwde vertaalde scheidingsteken gebruiken',
	'MERGE_SEPARATOR_USE_DEFAULT'	=> 'Het scheidingsteken van de standaardtaal gebruiken',
	'MERGE_SEPARATOR_USE_CUSTOM'	=> 'Een aangepast scheidingsteken gebruiken',
	'MERGE_SEPARATOR_USE_NONE'		=> 'Geen scheidingsteken gebruiken',
	'MERGE_SEPARATOR_STATUS_BUILTIN'	=> 'Ingebouwd',
	'MERGE_SEPARATOR_STATUS_INHERIT'	=> 'Overgenomen',
	'MERGE_SEPARATOR_STATUS_CUSTOM'	=> 'Aangepast',
	'MERGE_SEPARATOR_STATUS_NONE'	=> 'Geen scheidingsteken',
	'MERGE_SEPARATOR_STATUS_DEFAULT'	=> 'Standaardtaal',
	'MERGE_SEPARATOR_USES_DEFAULT'	=> 'Gebruikt het scheidingsteken van %s',
	'MERGE_SEPARATOR_COLOR_CUSTOM'	=> 'Andere kleur',
	'MERGE_SEPARATOR_CUSTOM_EXPLAIN'	=> 'Wordt gebruikt voor de modus ‘Aangepast’. Ondersteunt BBCode en de plaatsaanduidingen <code>{TIME}</code> (verstreken tijd) en <code>{L_...}</code> (taalstring, bijvoorbeeld <code>{L_WROTE}</code>). Taalstrings volgen de taal van de auteur; letterlijke tekst wordt niet vertaald. Wijzigingen gelden alleen voor toekomstige samengevoegde berichten.',
	'MERGE_SEPARATOR_PREVIEW_EMPTY'	=> 'Er wordt geen scheidingsteken toegevoegd; de berichten worden gescheiden door een regeleinde.',
	'MERGE_SEPARATOR_MISSING_TRANSLATION'	=> 'Het taalpakket bevat geen ingebouwde scheidingstekenstring. In plaats daarvan wordt het scheidingsteken van de standaardtaal van het forum (%s) gebruikt.',
	'MERGE_SEPARATOR_NO_LANGUAGES'	=> 'Er zijn geen geïnstalleerde talen gevonden.',
	'MERGE_SEPARATOR_ERROR_INVALID_MODE'	=> 'De geselecteerde scheidingstekenmodus is ongeldig.',
]);
