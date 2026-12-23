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
	'ACP_POSTS_MERGING_SEPARATOR_EXPLAIN'	=> 'Aquí puede configurar el separador para cada idioma instalado. Un idioma sin separador propio usa el separador del idioma predeterminado del foro. Si el idioma predeterminado usa el separador integrado, se usa la cadena de idioma traducida para cada idioma.',
	'MERGE_SEPARATOR_DEFAULT_LANGUAGE'	=> 'Idioma predeterminado del foro',
	'MERGE_SEPARATOR_LANGUAGE'		=> 'Idioma',
	'MERGE_SEPARATOR_LANGUAGES'		=> 'Idiomas',
	'MERGE_SEPARATOR_ACTION'		=> 'Acción',
	'MERGE_SEPARATOR_MODE'			=> 'Modo',
	'MERGE_SEPARATOR_CUSTOM'		=> 'Separador personalizado',
	'MERGE_SEPARATOR_USE_BUILTIN'	=> 'Usar el separador traducido integrado',
	'MERGE_SEPARATOR_USE_DEFAULT'	=> 'Usar el separador del idioma predeterminado',
	'MERGE_SEPARATOR_USE_CUSTOM'	=> 'Usar un separador personalizado',
	'MERGE_SEPARATOR_USE_NONE'		=> 'No usar separador',
	'MERGE_SEPARATOR_STATUS_BUILTIN'	=> 'Integrado',
	'MERGE_SEPARATOR_STATUS_INHERIT'	=> 'Heredado',
	'MERGE_SEPARATOR_STATUS_CUSTOM'	=> 'Personalizado',
	'MERGE_SEPARATOR_STATUS_NONE'	=> 'Sin separador',
	'MERGE_SEPARATOR_STATUS_DEFAULT'	=> 'Idioma predeterminado',
	'MERGE_SEPARATOR_USES_DEFAULT'	=> 'Usa el separador de %s',
	'MERGE_SEPARATOR_COLOR_CUSTOM'	=> 'Otro color',
	'MERGE_SEPARATOR_CUSTOM_EXPLAIN'	=> 'Se usa en el modo «Personalizado». Admite BBCode y los marcadores <code>{TIME}</code> (tiempo transcurrido) y <code>{L_...}</code> (cadena de idioma, por ejemplo <code>{L_WROTE}</code>). Las cadenas de idioma siguen el idioma del autor; el texto literal no se traduce. Los cambios se aplican solo a futuras fusiones.',
	'MERGE_SEPARATOR_PREVIEW_EMPTY'	=> 'No se añadirá ningún separador; las publicaciones se separarán con un salto de línea.',
	'MERGE_SEPARATOR_MISSING_TRANSLATION'	=> 'El paquete de idioma no contiene la cadena de separador integrada. En su lugar se usará el separador del idioma predeterminado del foro (%s).',
	'MERGE_SEPARATOR_NO_LANGUAGES'	=> 'No se encontraron idiomas instalados.',
	'MERGE_SEPARATOR_ERROR_INVALID_MODE'	=> 'El modo de separador seleccionado no es válido.',
]);
