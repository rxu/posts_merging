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
	'ACP_POSTS_MERGING_SEPARATOR_EXPLAIN'	=> 'Εδώ μπορείτε να ρυθμίσετε το διαχωριστικό για κάθε εγκατεστημένη γλώσσα. Μια γλώσσα χωρίς δικό της διαχωριστικό χρησιμοποιεί το διαχωριστικό της προεπιλεγμένης γλώσσας της Δ. Συζήτησης. Αν η προεπιλεγμένη γλώσσα χρησιμοποιεί το ενσωματωμένο διαχωριστικό, χρησιμοποιείται η μεταφρασμένη γλωσσική συμβολοσειρά για κάθε γλώσσα.',
	'MERGE_SEPARATOR_DEFAULT_LANGUAGE'	=> 'Προεπιλεγμένη γλώσσα Δ. Συζήτησης',
	'MERGE_SEPARATOR_LANGUAGE'		=> 'Γλώσσα',
	'MERGE_SEPARATOR_LANGUAGES'		=> 'Γλώσσες',
	'MERGE_SEPARATOR_ACTION'		=> 'Ενέργεια',
	'MERGE_SEPARATOR_MODE'			=> 'Λειτουργία',
	'MERGE_SEPARATOR_CUSTOM'		=> 'Προσαρμοσμένο διαχωριστικό',
	'MERGE_SEPARATOR_USE_BUILTIN'	=> 'Χρήση του ενσωματωμένου μεταφρασμένου διαχωριστικού',
	'MERGE_SEPARATOR_USE_DEFAULT'	=> 'Χρήση του διαχωριστικού της προεπιλεγμένης γλώσσας',
	'MERGE_SEPARATOR_USE_CUSTOM'	=> 'Χρήση προσαρμοσμένου διαχωριστικού',
	'MERGE_SEPARATOR_USE_NONE'		=> 'Χωρίς διαχωριστικό',
	'MERGE_SEPARATOR_STATUS_BUILTIN'	=> 'Ενσωματωμένο',
	'MERGE_SEPARATOR_STATUS_INHERIT'	=> 'Κληρονομημένο',
	'MERGE_SEPARATOR_STATUS_CUSTOM'	=> 'Προσαρμοσμένο',
	'MERGE_SEPARATOR_STATUS_NONE'	=> 'Χωρίς διαχωριστικό',
	'MERGE_SEPARATOR_STATUS_DEFAULT'	=> 'Προεπιλεγμένη γλώσσα',
	'MERGE_SEPARATOR_USES_DEFAULT'	=> 'Χρησιμοποιεί το διαχωριστικό της γλώσσας %s',
	'MERGE_SEPARATOR_COLOR_CUSTOM'	=> 'Άλλο χρώμα',
	'MERGE_SEPARATOR_CUSTOM_EXPLAIN'	=> 'Χρησιμοποιείται στη λειτουργία «Προσαρμοσμένο». Υποστηρίζει BBCode και τα σύμβολα <code>{TIME}</code> (χρόνος που πέρασε) και <code>{L_...}</code> (γλωσσική συμβολοσειρά, π.χ. <code>{L_WROTE}</code>). Οι γλωσσικές συμβολοσειρές ακολουθούν τη γλώσσα του συγγραφέα· το κυριολεκτικό κείμενο δεν μεταφράζεται. Οι αλλαγές ισχύουν μόνο για μελλοντικές συγχωνεύσεις.',
	'MERGE_SEPARATOR_PREVIEW_EMPTY'	=> 'Δεν θα προστεθεί διαχωριστικό· οι δημοσιεύσεις θα χωριστούν με αλλαγή γραμμής.',
	'MERGE_SEPARATOR_MISSING_TRANSLATION'	=> 'Το γλωσσικό πακέτο δεν περιέχει την ενσωματωμένη συμβολοσειρά διαχωριστικού. Αντί αυτής θα χρησιμοποιηθεί το διαχωριστικό της προεπιλεγμένης γλώσσας της Δ. Συζήτησης (%s).',
	'MERGE_SEPARATOR_NO_LANGUAGES'	=> 'Δεν βρέθηκαν εγκατεστημένες γλώσσες.',
	'MERGE_SEPARATOR_ERROR_INVALID_MODE'	=> 'Η επιλεγμένη λειτουργία διαχωριστικού δεν είναι έγκυρη.',
]);
