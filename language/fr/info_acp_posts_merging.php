<?php
/**
 *
 * Posts Merging extension for the phpBB Forum Software package.
 *
 * @copyright (c) 2020, rxu, https://www.phpbbguru.net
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
	'ACP_POSTS_MERGING'				=> 'Fusion des messages',
	'ACP_POSTS_MERGING_SETTINGS'	=> 'Fusion des messages',
	'ACP_POSTS_MERGING_SEPARATOR' => 'Séparateur',
	'ACP_POSTS_MERGING_EXPLAIN'		=> 'Cette page sert à modifier les paramètres de l’extension « Fusion des messages ».',
	'ACP_POSTS_MERGING_SEPARATOR_PREVIEW'	=> 'Aperçu',
	'MERGE_INTERVAL'				=> 'Intervalle de fusion des messages',
	'MERGE_INTERVAL_EXPLAIN'		=> 'Lorsqu’un utilisateur publie deux messages consécutifs durant ce laps de temps, les messages sont fusionnés en un seul. Pour chaque message fusionné, il sera ajouté des informations sur le temps écoulé depuis l’envoi du précédent message. Laissez ce champ vide ou à 0 pour désactiver cette fonctionnalité.',
	'MERGE_NO_TOPICS'				=> 'Sujets exclus',
	'MERGE_NO_TOPICS_EXPLAIN'		=> 'La fusion des messages <strong>sera désactivée dans les sujets listés</strong>. Saisissez l’ID ou le titre d’un sujet pour filtrer la liste ou ajouter un sujet ; retirez un sujet avec le bouton ×. Cliquez sur « Envoyer » pour enregistrer les modifications. Seuls les sujets des forums que vous pouvez lire sont disponibles ; les sujets des forums que vous ne pouvez pas lire sont conservés tels quels.',
	'MERGE_NO_TOPICS_INVALID'		=> 'La liste des sujets exclus est invalide. Utilisez uniquement des nombres entiers positifs séparés par des virgules.',
	'MERGE_NO_TOPICS_SEARCH'		=> 'Filtrer ou ajouter un sujet',
	'MERGE_NO_TOPICS_CLEAR_INPUT'	=> 'Effacer la recherche',
	'MERGE_NO_TOPICS_CLEAR'			=> 'Effacer la liste',
	'MERGE_NO_TOPICS_CLEAR_CONFIRM'	=> 'Retirer tous les sujets exclus ? Les modifications sont enregistrées après avoir cliqué sur « Envoyer ».',
	'MERGE_NO_TOPICS_NO_MATCHES'	=> 'Aucun sujet exclu ne correspond au filtre.',
	'MERGE_NO_TOPICS_NO_RESULTS'	=> 'Aucun sujet trouvé.',
	'MERGE_NO_TOPICS_EMPTY'			=> 'Aucun sujet exclu.',
	'MERGE_NO_TOPICS_COUNT'			=> 'Sujets exclus : %s',
	'MERGE_NO_TOPICS_REMOVE'		=> 'Retirer le sujet n° %s',
	'MERGE_NO_TOPICS_TOPIC_NOT_FOUND'	=> 'introuvable',
	'MERGE_NO_TOPICS_TOPIC_UNAVAILABLE'	=> 'indisponible',
	'MERGE_NO_TOPICS_ALREADY_ADDED'	=> 'Le sujet figure déjà dans la liste.',
	'MERGE_NO_TOPICS_REQUEST_ERROR'	=> 'La requête a échoué. Veuillez réessayer.',
	'MERGE_NO_TOPICS_NOT_FOUND_WARNING'	=> 'ID de sujets introuvables : %s. Ils ont été enregistrés tels quels.',
	'MERGE_NO_TOPICS_FORBIDDEN_WARNING'	=> 'Les ID de sujets des forums auxquels vous n’avez pas accès n’ont pas été ajoutés : %s.',
	'MERGE_NO_TOPICS_PRESERVED'		=> '%d sujet(s) exclu(s) des forums auxquels vous n’avez pas accès sont conservés tels quels.',
	'MERGE_NO_FORUMS'				=> 'Forums exclus',
	'MERGE_NO_FORUMS_EXPLAIN'		=> 'La fusion des messages <strong>sera désactivée dans les forums sélectionnés</strong>. Ne sélectionnez aucun forum pour utiliser la fusion des messages dans tous les forums.<br />Sélectionnez/Désélectionnez plusieurs forums en maintenant la touche <samp>CTRL</samp> enfoncée et en cliquant.',
	'MERGE_NO_FORUMS_INVALID'		=> 'La liste des forums exclus est invalide.',
	'MERGE_SEPARATOR'				=> 'Séparateur',
	'MERGE_SEPARATOR_EXPLAIN'		=> 'Configurez le texte séparateur qui sera inséré entre chaque message fusionné.<br />Vous pouvez utiliser les BBCodes, en fonction des paramètres définis au niveau du forum ou des messages.<br /><br />Vous pouvez également utiliser n’importe quelle clé de langue disponible dans le répertoire « language/ », telle que : {L_<em>&lt;NOMDELACLE&gt;</em>} où <em>&lt;NOMDELACLE&gt;</em> est le nom de la clé de langue que l’on souhaite utiliser. Par exemple, {L_WROTE} affiche le mot « a écrit » ou sa traduction en fonction de la langue utilisée par l’utilisateur.<br /><br />Utilisez <em>{TIME}</em> afin d’inclure dans le texte séparateur le temps écoulé entre les messages fusionnés.',
]);
