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
	'ACP_POSTS_MERGING_SEPARATOR_EXPLAIN'	=> 'Qui puoi configurare il separatore per ogni lingua installata. Una lingua senza un proprio separatore usa il separatore della lingua predefinita del forum. Se la lingua predefinita usa il separatore integrato, per ogni lingua viene usata la stringa di lingua tradotta.',
	'MERGE_SEPARATOR_DEFAULT_LANGUAGE'	=> 'Lingua predefinita del forum',
	'MERGE_SEPARATOR_LANGUAGE'		=> 'Lingua',
	'MERGE_SEPARATOR_LANGUAGES'		=> 'Lingue',
	'MERGE_SEPARATOR_ACTION'		=> 'Azione',
	'MERGE_SEPARATOR_MODE'			=> 'Modalità',
	'MERGE_SEPARATOR_CUSTOM'		=> 'Separatore personalizzato',
	'MERGE_SEPARATOR_USE_BUILTIN'	=> 'Usa il separatore tradotto integrato',
	'MERGE_SEPARATOR_USE_DEFAULT'	=> 'Usa il separatore della lingua predefinita',
	'MERGE_SEPARATOR_USE_CUSTOM'	=> 'Usa un separatore personalizzato',
	'MERGE_SEPARATOR_USE_NONE'		=> 'Non usare un separatore',
	'MERGE_SEPARATOR_STATUS_BUILTIN'	=> 'Integrato',
	'MERGE_SEPARATOR_STATUS_INHERIT'	=> 'Ereditato',
	'MERGE_SEPARATOR_STATUS_CUSTOM'	=> 'Personalizzato',
	'MERGE_SEPARATOR_STATUS_NONE'	=> 'Senza separatore',
	'MERGE_SEPARATOR_STATUS_DEFAULT'	=> 'Lingua predefinita',
	'MERGE_SEPARATOR_USES_DEFAULT'	=> 'Usa il separatore di %s',
	'MERGE_SEPARATOR_COLOR_CUSTOM'	=> 'Altro colore',
	'MERGE_SEPARATOR_CUSTOM_EXPLAIN'	=> 'Usato per la modalità «Personalizzato». Supporta BBCode e i segnaposto <code>{TIME}</code> (tempo trascorso) e <code>{L_...}</code> (stringa di lingua, ad esempio <code>{L_WROTE}</code>). Le stringhe di lingua seguono la lingua dell’autore; il testo letterale non viene tradotto. Le modifiche si applicano solo alle future unioni.',
	'MERGE_SEPARATOR_PREVIEW_EMPTY'	=> 'Non verrà aggiunto alcun separatore; i messaggi saranno separati da un\'interruzione di riga.',
	'MERGE_SEPARATOR_MISSING_TRANSLATION'	=> 'Il pacchetto di lingua non contiene la stringa del separatore integrata. Verrà invece usato il separatore della lingua predefinita del forum (%s).',
	'MERGE_SEPARATOR_NO_LANGUAGES'	=> 'Nessuna lingua installata trovata.',
	'MERGE_SEPARATOR_ERROR_INVALID_MODE'	=> 'La modalità del separatore selezionata non è valida.',
]);
