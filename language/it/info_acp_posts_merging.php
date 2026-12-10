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
	'ACP_POSTS_MERGING'				=> 'Unione messaggi',
	'ACP_POSTS_MERGING_SETTINGS'	=> 'Unione messaggi',
	'ACP_POSTS_MERGING_SEPARATOR' => 'Separatore',
	'ACP_POSTS_MERGING_EXPLAIN'		=> 'Qui è possibile modificare le impostazioni per l’estensione <em>Unione messaggi</em>.',
	'ACP_POSTS_MERGING_SEPARATOR_PREVIEW'	=> 'Anteprima separatore',
	'MERGE_INTERVAL'				=> 'Intervallo unione messaggi',
	'MERGE_INTERVAL_EXPLAIN'		=> 'Se un utente scrive più di due messaggi in questo lasso di tempo, i messaggi saranno uniti in uno; Le informazioni sull’ora di scrittura del messaggio saranno sovrascritte con quelle dell’ultimo messaggio inviato. Lasciare il campo vuoto (o a 0) per disabilitare l’unione dei messaggi.',
	'MERGE_NO_TOPICS'				=> 'Argomenti esclusi',
	'MERGE_NO_TOPICS_EXPLAIN'		=> 'L’unione dei messaggi <strong>sarà disabilitata negli argomenti elencati</strong>. Digita l’ID o il titolo di un argomento per filtrare l’elenco o aggiungere un argomento; rimuovi un argomento con il pulsante ×. Fai clic su «Invia» per salvare le modifiche. Sono disponibili solo gli argomenti dei forum che puoi leggere; gli argomenti dei forum che non puoi leggere restano invariati.',
	'MERGE_NO_TOPICS_INVALID'		=> 'L’elenco degli argomenti esclusi non è valido. Usa solo numeri interi positivi separati da virgole.',
	'MERGE_NO_TOPICS_SEARCH'		=> 'Filtra o aggiungi un argomento',
	'MERGE_NO_TOPICS_CLEAR_INPUT'	=> 'Cancella ricerca',
	'MERGE_NO_TOPICS_CLEAR'			=> 'Cancella elenco',
	'MERGE_NO_TOPICS_CLEAR_CONFIRM'	=> 'Rimuovere tutti gli argomenti esclusi? Le modifiche vengono salvate dopo aver fatto clic su «Invia».',
	'MERGE_NO_TOPICS_NO_MATCHES'	=> 'Nessun argomento escluso corrisponde al filtro.',
	'MERGE_NO_TOPICS_NO_RESULTS'	=> 'Nessun argomento trovato.',
	'MERGE_NO_TOPICS_EMPTY'			=> 'Nessun argomento escluso.',
	'MERGE_NO_TOPICS_COUNT'			=> 'Argomenti esclusi: %s',
	'MERGE_NO_TOPICS_REMOVE'		=> 'Rimuovi argomento #%s',
	'MERGE_NO_TOPICS_TOPIC_NOT_FOUND'	=> 'non trovato',
	'MERGE_NO_TOPICS_TOPIC_UNAVAILABLE'	=> 'non disponibile',
	'MERGE_NO_TOPICS_ALREADY_ADDED'	=> 'L’argomento è già nell’elenco.',
	'MERGE_NO_TOPICS_REQUEST_ERROR'	=> 'Richiesta non riuscita. Riprova.',
	'MERGE_NO_TOPICS_NOT_FOUND_WARNING'	=> 'ID argomento non trovati: %s. Sono stati salvati come inseriti.',
	'MERGE_NO_TOPICS_FORBIDDEN_WARNING'	=> 'Gli ID argomento dei forum a cui non hai accesso non sono stati aggiunti: %s.',
	'MERGE_NO_TOPICS_PRESERVED'		=> '%d argomento/i escluso/i dai forum a cui non hai accesso restano invariati.',
	'MERGE_NO_FORUMS'				=> 'Forum esclusi',
	'MERGE_NO_FORUMS_EXPLAIN'		=> 'L’unione dei messaggi <strong>sarà disabilitata nei forum selezionati</strong>. Non selezionare alcun forum per usare l’unione dei messaggi in tutti i forum.<br />Seleziona/Deseleziona più forum tenendo premuto <samp>CTRL</samp> e facendo clic.',
	'MERGE_NO_FORUMS_INVALID'		=> 'L’elenco dei forum esclusi non è valido.',
	'MERGE_SEPARATOR'				=> 'Separatore',
	'MERGE_SEPARATOR_EXPLAIN'		=> 'Qui è possibile configurare il separatore che apparirà tra le parti unite del messaggio.<br />È possibile far uso di BBCode che saranno interpretati secondo le impostazioni messaggi della board.<br /><br />È anche possibile usare le linee di traduzione della propria cartella di lingua (es.: <samp>it/</samp>) così: {L_<em>&lt;STRINGNAME&gt;</em>} dove <em>&lt;STRINGNAME&gt;</em> è il nome della riga di traduzione che si vuole aggiungere.Per esempio, {L_WROTE} sarà mostrata come “wrote” o nella sua forma tradotta in base alla lingua impostata dall’utente.<br /><br />Usare il segnaposto <em>{TIME}</em> per aggiungere il tempo passato tra le due unioni nel separatore.',
]);
