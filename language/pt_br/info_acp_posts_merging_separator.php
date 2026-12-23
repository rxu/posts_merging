<?php
/**
 *
 * Posts Merging extension for the phpBB Forum Software package.
 *
 * @copyright (c) 2026, rxu, https://www.phpbbguru.net
 * @license GNU General Public License, version 2 (GPL-2.0)
 *
 * Brazilian Portuguese translation by vinny and update by eunaumtenhoid (c) 2017 [ver 2.1.0] (https://github.com/phpBBTraducoes)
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
	'ACP_POSTS_MERGING_SEPARATOR_EXPLAIN'	=> 'Aqui você pode configurar o separador para cada idioma instalado. Um idioma sem separador próprio usa o separador do idioma padrão do fórum. Se o idioma padrão usar o separador integrado, a string de idioma traduzida será usada para cada idioma.',
	'MERGE_SEPARATOR_DEFAULT_LANGUAGE'	=> 'Idioma padrão do fórum',
	'MERGE_SEPARATOR_LANGUAGE'		=> 'Idioma',
	'MERGE_SEPARATOR_LANGUAGES'		=> 'Idiomas',
	'MERGE_SEPARATOR_ACTION'		=> 'Ação',
	'MERGE_SEPARATOR_MODE'			=> 'Modo',
	'MERGE_SEPARATOR_CUSTOM'		=> 'Separador personalizado',
	'MERGE_SEPARATOR_USE_BUILTIN'	=> 'Usar o separador traduzido integrado',
	'MERGE_SEPARATOR_USE_DEFAULT'	=> 'Usar o separador do idioma padrão',
	'MERGE_SEPARATOR_USE_CUSTOM'	=> 'Usar um separador personalizado',
	'MERGE_SEPARATOR_USE_NONE'		=> 'Não usar separador',
	'MERGE_SEPARATOR_STATUS_BUILTIN'	=> 'Integrado',
	'MERGE_SEPARATOR_STATUS_INHERIT'	=> 'Herdado',
	'MERGE_SEPARATOR_STATUS_CUSTOM'	=> 'Personalizado',
	'MERGE_SEPARATOR_STATUS_NONE'	=> 'Sem separador',
	'MERGE_SEPARATOR_STATUS_DEFAULT'	=> 'Idioma padrão',
	'MERGE_SEPARATOR_USES_DEFAULT'	=> 'Usa o separador de %s',
	'MERGE_SEPARATOR_COLOR_CUSTOM'	=> 'Outra cor',
	'MERGE_SEPARATOR_CUSTOM_EXPLAIN'	=> 'Usado no modo «Personalizado». Suporta BBCode e os marcadores <code>{TIME}</code> (tempo decorrido) e <code>{L_...}</code> (string de idioma, por exemplo <code>{L_WROTE}</code>). As strings de idioma seguem o idioma do autor; o texto literal não é traduzido. As alterações se aplicam apenas a futuras mesclagens.',
	'MERGE_SEPARATOR_PREVIEW_EMPTY'	=> 'Nenhum separador será adicionado; as mensagens serão separadas por uma quebra de linha.',
	'MERGE_SEPARATOR_MISSING_TRANSLATION'	=> 'O pacote de idioma não contém a string de separador integrada. O separador do idioma padrão do fórum (%s) será usado em vez disso.',
	'MERGE_SEPARATOR_NO_LANGUAGES'	=> 'Nenhum idioma instalado foi encontrado.',
	'MERGE_SEPARATOR_ERROR_INVALID_MODE'	=> 'O modo de separador selecionado é inválido.',
]);
