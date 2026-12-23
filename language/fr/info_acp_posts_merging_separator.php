<?php
/**
 *
 * Posts Merging extension for the phpBB Forum Software package.
 *
 * @copyright (c) 2026, rxu, https://www.phpbbguru.net
 * @license GNU General Public License, version 2 (GPL-2.0)
 *
 * French translation by Galixte (http://www.galixte.com)
 * French translation review by phpBB-fr.com (https://www.phpbb-fr.com)
 *
 */

/**
* DO NOT CHANGE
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
//
// Some characters you may want to copy&paste:
// ’ « » “ ” …
//

$lang = array_merge($lang, [
	'ACP_POSTS_MERGING_SEPARATOR_EXPLAIN'	=> 'Vous pouvez configurer ici le séparateur pour chaque langue installée. Une langue sans séparateur propre utilise le séparateur de la langue par défaut du forum. Si la langue par défaut utilise le séparateur intégré, la chaîne de langue traduite est utilisée pour chaque langue.',
	'MERGE_SEPARATOR_DEFAULT_LANGUAGE'	=> 'Langue par défaut du forum',
	'MERGE_SEPARATOR_LANGUAGE'		=> 'Langue',
	'MERGE_SEPARATOR_LANGUAGES'		=> 'Langues',
	'MERGE_SEPARATOR_ACTION'		=> 'Action',
	'MERGE_SEPARATOR_MODE'			=> 'Mode',
	'MERGE_SEPARATOR_CUSTOM'		=> 'Séparateur personnalisé',
	'MERGE_SEPARATOR_USE_BUILTIN'	=> 'Utiliser le séparateur traduit intégré',
	'MERGE_SEPARATOR_USE_DEFAULT'	=> 'Utiliser le séparateur de la langue par défaut',
	'MERGE_SEPARATOR_USE_CUSTOM'	=> 'Utiliser un séparateur personnalisé',
	'MERGE_SEPARATOR_USE_NONE'		=> 'Ne pas utiliser de séparateur',
	'MERGE_SEPARATOR_STATUS_BUILTIN'	=> 'Intégré',
	'MERGE_SEPARATOR_STATUS_INHERIT'	=> 'Hérité',
	'MERGE_SEPARATOR_STATUS_CUSTOM'	=> 'Personnalisé',
	'MERGE_SEPARATOR_STATUS_NONE'	=> 'Sans séparateur',
	'MERGE_SEPARATOR_STATUS_DEFAULT'	=> 'Langue par défaut',
	'MERGE_SEPARATOR_USES_DEFAULT'	=> 'Utilise le séparateur de %s',
	'MERGE_SEPARATOR_COLOR_CUSTOM'	=> 'Autre couleur',
	'MERGE_SEPARATOR_CUSTOM_EXPLAIN'	=> 'Utilisé pour le mode « Personnalisé ». Prend en charge le BBCode et les substitutions <code>{TIME}</code> (temps écoulé) et <code>{L_...}</code> (chaîne de langue, par exemple <code>{L_WROTE}</code>). Les chaînes de langue suivent la langue de l’auteur ; le texte littéral n’est pas traduit. Les modifications ne s’appliquent qu’aux futures fusions.',
	'MERGE_SEPARATOR_PREVIEW_EMPTY'	=> 'Aucun séparateur ne sera ajouté ; les messages seront séparés par un retour à la ligne.',
	'MERGE_SEPARATOR_MISSING_TRANSLATION'	=> 'Le pack de langue ne contient pas la chaîne de séparateur intégrée. Le séparateur de la langue par défaut du forum (%s) sera utilisé à la place.',
	'MERGE_SEPARATOR_NO_LANGUAGES'	=> 'Aucune langue installée n’a été trouvée.',
	'MERGE_SEPARATOR_ERROR_INVALID_MODE'	=> 'Le mode de séparateur sélectionné est invalide.',
]);
