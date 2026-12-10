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
	'ACP_POSTS_MERGING'				=> 'Fusionar mensajes',
	'ACP_POSTS_MERGING_SETTINGS'	=> 'Fusionar mensajes',
	'ACP_POSTS_MERGING_SEPARATOR' => 'Separador',
	'ACP_POSTS_MERGING_EXPLAIN'		=> 'Aquí puede aplicar los ajustes para la extensión Fusionar mensajes.',
	'ACP_POSTS_MERGING_SEPARATOR_PREVIEW'	=> 'Vista previa de separador',
	'MERGE_INTERVAL'				=> 'Intervalo de fusión de mensajes',
	'MERGE_INTERVAL_EXPLAIN'		=> 'Si un usuario envía más de 2 mensajes en este período de tiempo, los mensajes se fusionarán en un solo mensaje. La información sobre el tiempo transcurrido desde el mensaje anterior se añadirá (para cada mensaje). Dejar en blanco o establecer 0 para desactivar la Fusión de mensajes.',
	'MERGE_NO_TOPICS'				=> 'Temas excluidos',
	'MERGE_NO_TOPICS_EXPLAIN'		=> 'La fusión de mensajes <strong>se desactivará en los temas enumerados</strong>. Escriba un ID o un título de tema para filtrar la lista o añadir un tema; elimine un tema con el botón ×. Haga clic en «Enviar» para guardar los cambios. Solo están disponibles los temas de los foros que puede leer; los temas de los foros que no puede leer se mantienen sin cambios.',
	'MERGE_NO_TOPICS_INVALID'		=> 'La lista de temas excluidos no es válida. Utilice solo números enteros positivos separados por comas.',
	'MERGE_NO_TOPICS_SEARCH'		=> 'Filtrar o añadir un tema',
	'MERGE_NO_TOPICS_CLEAR_INPUT'	=> 'Borrar búsqueda',
	'MERGE_NO_TOPICS_CLEAR'			=> 'Borrar lista',
	'MERGE_NO_TOPICS_CLEAR_CONFIRM'	=> '¿Quitar todos los temas excluidos? Los cambios se guardan después de hacer clic en «Enviar».',
	'MERGE_NO_TOPICS_NO_MATCHES'	=> 'Ningún tema excluido coincide con el filtro.',
	'MERGE_NO_TOPICS_NO_RESULTS'	=> 'No se encontraron temas.',
	'MERGE_NO_TOPICS_EMPTY'			=> 'No hay temas excluidos.',
	'MERGE_NO_TOPICS_COUNT'			=> 'Temas excluidos: %s',
	'MERGE_NO_TOPICS_REMOVE'		=> 'Quitar tema #%s',
	'MERGE_NO_TOPICS_TOPIC_NOT_FOUND'	=> 'no encontrado',
	'MERGE_NO_TOPICS_TOPIC_UNAVAILABLE'	=> 'no disponible',
	'MERGE_NO_TOPICS_ALREADY_ADDED'	=> 'El tema ya está en la lista.',
	'MERGE_NO_TOPICS_REQUEST_ERROR'	=> 'La solicitud falló. Inténtelo de nuevo.',
	'MERGE_NO_TOPICS_NOT_FOUND_WARNING'	=> 'IDs de tema no encontrados: %s. Se guardaron tal como se introdujeron.',
	'MERGE_NO_TOPICS_FORBIDDEN_WARNING'	=> 'No se añadieron los IDs de tema de foros a los que no tiene acceso: %s.',
	'MERGE_NO_TOPICS_PRESERVED'		=> 'Se mantienen sin cambios %d tema(s) excluido(s) de foros a los que no tiene acceso.',
	'MERGE_NO_FORUMS'				=> 'Foros excluidos',
	'MERGE_NO_FORUMS_EXPLAIN'		=> 'La función de fusión de mensajes <strong>se desactivará en los foros seleccionados</strong>. No seleccione ningún foro para usar la fusión de mensajes en todos los foros.<br />Seleccione/Deseleccione varios foros manteniendo pulsada la tecla <samp>CTRL</samp> y haciendo clic.',
	'MERGE_NO_FORUMS_INVALID'		=> 'La lista de foros excluidos no es válida.',
	'MERGE_SEPARATOR'				=> 'Separador',
	'MERGE_SEPARATOR_EXPLAIN'		=> 'Aquí puede configurar el separador que aparecerá entre las partes del mensaje fusionado.<br />Puede usar BBCodes que se analizará en función de la configuración del foro o del mensaje.<br /><br />También puede usar cualquier cadena de idioma presente en su directorio de language/ como esta: {L_<em>&lt;STRINGNAME&gt;</em>} dónde <em>&lt;STRINGNAME&gt;</em> es el nombre de la cadena traducida que desea agregar. Por ejemplo, {L_WROTE} se mostrará como “escribió” o su traducción de acuerdo con la configuración regional del usuario.<br /><br />Use <em>{TIME}</em> marcador de posición para incluir el tiempo transcurrido entre la fusión en el separador.',
]);
