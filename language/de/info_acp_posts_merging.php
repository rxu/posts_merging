<?php
/**
 *
 * Posts Merging extension for the phpBB Forum Software package.
 *
 * @copyright (c) 2020, rxu, https://www.phpbbguru.net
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
	'ACP_POSTS_MERGING'				=> 'Beiträge zusammenfügen',
	'ACP_POSTS_MERGING_SETTINGS'	=> 'Beiträge zusammenfügen',
	'ACP_POSTS_MERGING_SEPARATOR'	=> 'Trennzeichen',
	'ACP_POSTS_MERGING_EXPLAIN'		=> 'Hier kannst du Einstellungen für die "Beiträge zusammenführen Erweiterung" vornehmen.',
	'ACP_POSTS_MERGING_SEPARATOR_PREVIEW'	=> 'Vorschau des Trennzeichens',
	'MERGE_INTERVAL'				=> 'Zeitraum in dem Beiträge zusammengefügt werden können ',
	'MERGE_INTERVAL_EXPLAIN'		=> 'Wenn ein User mehr als 2 Beiträge innerhalb dieses Zeitraums erstellt, werden die Beiträge zu einem Beitrag zusammengefasst. Informationen über die vergangene Zeit seit dem letzten Beitrag werden hinzugefügt (für jeden Beitrag). Leer lassen oder auf 0 setzen um das Zusammenfügen zu deaktivieren.',
	'MERGE_NO_TOPICS'				=> 'Ausgeschlossene Themen',
	'MERGE_NO_TOPICS_EXPLAIN'		=> 'Das Zusammenfügen von Beiträgen <strong>wird in den aufgeführten Themen deaktiviert</strong>. Gib eine Themen-ID oder einen Titel ein, um die Liste zu filtern oder ein Thema hinzuzufügen; ein Thema wird mit der Schaltfläche × entfernt. Klicke auf „Absenden“, um die Änderungen zu speichern. Es stehen nur Themen aus Foren zur Verfügung, die du lesen kannst; Themen aus Foren, die du nicht lesen kannst, bleiben unverändert.',
	'MERGE_NO_TOPICS_INVALID'		=> 'Die Liste der ausgeschlossenen Themen ist ungültig. Verwende nur durch Kommas getrennte positive ganze Zahlen.',
	'MERGE_NO_TOPICS_SEARCH'		=> 'Thema filtern oder hinzufügen',
	'MERGE_NO_TOPICS_CLEAR_INPUT'	=> 'Suche löschen',
	'MERGE_NO_TOPICS_CLEAR'			=> 'Liste leeren',
	'MERGE_NO_TOPICS_CLEAR_CONFIRM'	=> 'Alle ausgeschlossenen Themen entfernen? Die Änderungen werden nach einem Klick auf „Absenden“ gespeichert.',
	'MERGE_NO_TOPICS_NO_MATCHES'	=> 'Keine ausgeschlossenen Themen entsprechen dem Filter.',
	'MERGE_NO_TOPICS_NO_RESULTS'	=> 'Keine Themen gefunden.',
	'MERGE_NO_TOPICS_EMPTY'			=> 'Keine ausgeschlossenen Themen.',
	'MERGE_NO_TOPICS_COUNT'			=> 'Ausgeschlossene Themen: %s',
	'MERGE_NO_TOPICS_REMOVE'		=> 'Thema #%s entfernen',
	'MERGE_NO_TOPICS_TOPIC_NOT_FOUND'	=> 'nicht gefunden',
	'MERGE_NO_TOPICS_TOPIC_UNAVAILABLE'	=> 'nicht verfügbar',
	'MERGE_NO_TOPICS_ALREADY_ADDED'	=> 'Das Thema ist bereits in der Liste.',
	'MERGE_NO_TOPICS_REQUEST_ERROR'	=> 'Die Anfrage ist fehlgeschlagen. Bitte versuche es erneut.',
	'MERGE_NO_TOPICS_NOT_FOUND_WARNING'	=> 'Themen-IDs nicht gefunden: %s. Sie wurden wie eingegeben gespeichert.',
	'MERGE_NO_TOPICS_FORBIDDEN_WARNING'	=> 'Themen-IDs aus Foren, auf die du keinen Zugriff hast, wurden nicht hinzugefügt: %s.',
	'MERGE_NO_TOPICS_PRESERVED'		=> '%d ausgeschlossene Themen aus Foren, auf die du keinen Zugriff hast, bleiben unverändert.',
	'MERGE_NO_FORUMS'				=> 'Ausgeschlossene Foren',
	'MERGE_NO_FORUMS_EXPLAIN'		=> 'Das Zusammenfügen von Beiträgen <strong>wird in den ausgewählten Foren deaktiviert</strong>. Wähle kein Forum aus, um das Zusammenfügen in allen Foren zu verwenden.<br />Mehrere Foren auswählen/abwählen: <samp>CTRL</samp> gedrückt halten und klicken.',
	'MERGE_NO_FORUMS_INVALID'		=> 'Die Liste der ausgeschlossenen Foren ist ungültig.',
	'MERGE_SEPARATOR'				=> 'Separator',
	'MERGE_SEPARATOR_EXPLAIN'		=> 'Hier kannst Du das Trennzeichen konfigurieren, die zwischen den zusammengeführten Beiträge erscheinen.<br />Du kannst BBCodes in entsprechend den Board-Einstellungen oder Nachricht analysiert werden soll.<br /><br />Du kannst auch eine beliebige Sprachzeichenfolge vorhanden in Ihrer Sprache/ Verzeichnis wie folgt: {L_<em>&lt;STRINGNAME&gt;</em>} wo <em>&lt;STRINGNAME&gt;</em> ist der Name des übersetzten String den Du hinzufügen möchtest. Zum Beispiel, {L_WROTE} wird angezeigt als \'schrieb\' oder die Übersetzung nach Gebietsschema des Benutzers.<br /><br />Verwende <em>{TIME}</em> Platzhalter, um die Zeit zwischen Zusammenführen im Separator zu übergeben.',
]);
