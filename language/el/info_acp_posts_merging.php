<?php
/**
 *
 * Posts Merging extension for the phpBB Forum Software package.
 *
 * @copyright (c) 2026, rxu, https://www.phpbbguru.net
 * @license GNU General Public License, version 2 (GPL-2.0)
 *
 * Ελληνική μετάφραση - el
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
	'ACP_POSTS_MERGING_SETTINGS'	=> 'Συγχώνευση Δημοσιεύσεων',
	'ACP_POSTS_MERGING_SEPARATOR'	=> 'Διαχωριστικό',
	'ACP_POSTS_MERGING_EXPLAIN'		=> 'Εδώ μπορείτε να ρυθμίσετε την επέκταση "Συγχώνευση Δημοσιεύσεων".',
	'ACP_POSTS_MERGING_SEPARATOR_PREVIEW'	=> 'Προεπισκόπηση διαχωριστικού',
	'MERGE_INTERVAL'				=> 'Χρονικό διάστημα συγχώνευσης δημοσιεύσεων',
	'MERGE_INTERVAL_EXPLAIN'		=> 'Αν ένα μέλος κάνει περισσότερες από δυο δημοσιεύσεις σε αυτό το διάστημα, οι δημοσιεύσεις θα συγχωνευτούν σε μια δημοσίευση. Πληροφορίες για το χρόνο που πέρασε από την προηγούμενη δημοσίευση θα προστεθούν (για κάθε δημοσίευση). Αφήστε το κενό ή βάλτε 0 για να απενεργοποιήσετε τη συγχώνευση δημοσιεύσεων.',
	'MERGE_NO_TOPICS'				=> 'Εξαίρεση θεμάτων',
	'MERGE_NO_TOPICS_EXPLAIN'		=> 'Η συγχώνευση δημοσιεύσεων <strong>θα απενεργοποιηθεί στα θέματα που παρατίθενται</strong>. Πληκτρολογήστε το ID ή τον τίτλο ενός θέματος για φιλτράρισμα της λίστας ή προσθήκη θέματος· αφαιρέστε ένα θέμα με το κουμπί ×. Κάντε κλικ στο «Υποβολή» για αποθήκευση των αλλαγών. Διατίθενται μόνο θέματα από Δ. Συζητήσεις στις οποίες έχετε πρόσβαση ανάγνωσης· τα θέματα από Δ. Συζητήσεις στις οποίες δεν έχετε πρόσβαση παραμένουν αμετάβλητα.',
	'MERGE_NO_TOPICS_INVALID'		=> 'Η λίστα των εξαιρούμενων θεμάτων δεν είναι έγκυρη. Χρησιμοποιήστε μόνο θετικούς ακέραιους αριθμούς χωρισμένους με κόμμα.',
	'MERGE_NO_TOPICS_SEARCH'		=> 'Φιλτράρισμα ή προσθήκη θέματος',
	'MERGE_NO_TOPICS_CLEAR_INPUT'	=> 'Εκκαθάριση αναζήτησης',
	'MERGE_NO_TOPICS_CLEAR'			=> 'Εκκαθάριση λίστας',
	'MERGE_NO_TOPICS_CLEAR_CONFIRM'	=> 'Αφαίρεση όλων των εξαιρούμενων θεμάτων; Οι αλλαγές αποθηκεύονται αφού κάνετε κλικ στο «Υποβολή».',
	'MERGE_NO_TOPICS_NO_MATCHES'	=> 'Δεν υπάρχουν εξαιρούμενα θέματα που να ταιριάζουν με το φίλτρο.',
	'MERGE_NO_TOPICS_NO_RESULTS'	=> 'Δεν βρέθηκαν θέματα.',
	'MERGE_NO_TOPICS_EMPTY'			=> 'Δεν υπάρχουν εξαιρούμενα θέματα.',
	'MERGE_NO_TOPICS_COUNT'			=> 'Εξαιρούμενα θέματα: %s',
	'MERGE_NO_TOPICS_REMOVE'		=> 'Αφαίρεση θέματος #%s',
	'MERGE_NO_TOPICS_TOPIC_NOT_FOUND'	=> 'δεν βρέθηκε',
	'MERGE_NO_TOPICS_TOPIC_UNAVAILABLE'	=> 'μη διαθέσιμο',
	'MERGE_NO_TOPICS_ALREADY_ADDED'	=> 'Το θέμα υπάρχει ήδη στη λίστα.',
	'MERGE_NO_TOPICS_REQUEST_ERROR'	=> 'Το αίτημα απέτυχε. Δοκιμάστε ξανά.',
	'MERGE_NO_TOPICS_NOT_FOUND_WARNING'	=> 'Τα ID θεμάτων δεν βρέθηκαν: %s. Αποθηκεύτηκαν όπως καταχωρίστηκαν.',
	'MERGE_NO_TOPICS_FORBIDDEN_WARNING'	=> 'Τα ID θεμάτων από Δ. Συζητήσεις στις οποίες δεν έχετε πρόσβαση δεν προστέθηκαν: %s.',
	'MERGE_NO_TOPICS_PRESERVED'		=> '%d εξαιρούμενα θέματα από Δ. Συζητήσεις στις οποίες δεν έχετε πρόσβαση παραμένουν αμετάβλητα.',
	'MERGE_NO_FORUMS'				=> 'Εξαίρεση Δ. Συζητήσεων',
	'MERGE_NO_FORUMS_EXPLAIN'		=> 'Η λειτουργία συγχώνευσης δημοσιεύσεων <strong>θα απενεργοποιηθεί στις επιλεγμένες Δ. Συζητήσεις</strong>. Μην επιλέξετε καμία Δ. Συζήτηση για χρήση της συγχώνευσης σε όλες.<br />Επιλέξτε/αποεπιλέξτε πολλές Δ. Συζητήσεις κρατώντας πατημένο το <samp>CTRL</samp> και κάνοντας κλικ.',
	'MERGE_NO_FORUMS_INVALID'		=> 'Η λίστα των εξαιρούμενων Δ. Συζητήσεων δεν είναι έγκυρη.',
	'MERGE_NO_FORUMS_TOO_LONG'	=> 'Η λίστα των εξαιρούμενων φόρουμ είναι πολύ μεγάλη. Επιλέξτε λιγότερα φόρουμ.',
]);
