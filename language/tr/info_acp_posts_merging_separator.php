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
	'ACP_POSTS_MERGING_SEPARATOR_EXPLAIN'	=> 'Burada yüklü her dil için ayırıcıyı yapılandırabilirsiniz. Kendi ayırıcısı olmayan bir dil, pano varsayılan dilinin ayırıcısını kullanır. Varsayılan dil yerleşik ayırıcıyı kullanıyorsa her dil için çevrilmiş dil dizesi kullanılır.',
	'MERGE_SEPARATOR_DEFAULT_LANGUAGE'	=> 'Pano varsayılan dili',
	'MERGE_SEPARATOR_LANGUAGE'		=> 'Dil',
	'MERGE_SEPARATOR_LANGUAGES'		=> 'Diller',
	'MERGE_SEPARATOR_ACTION'		=> 'İşlem',
	'MERGE_SEPARATOR_MODE'			=> 'Mod',
	'MERGE_SEPARATOR_CUSTOM'		=> 'Özel ayırıcı',
	'MERGE_SEPARATOR_USE_BUILTIN'	=> 'Yerleşik çevrilmiş ayırıcıyı kullan',
	'MERGE_SEPARATOR_USE_DEFAULT'	=> 'Varsayılan dilin ayırıcısını kullan',
	'MERGE_SEPARATOR_USE_CUSTOM'	=> 'Özel ayırıcı kullan',
	'MERGE_SEPARATOR_USE_NONE'		=> 'Ayırıcı kullanma',
	'MERGE_SEPARATOR_STATUS_BUILTIN'	=> 'Yerleşik',
	'MERGE_SEPARATOR_STATUS_INHERIT'	=> 'Devralınan',
	'MERGE_SEPARATOR_STATUS_CUSTOM'	=> 'Özel',
	'MERGE_SEPARATOR_STATUS_NONE'	=> 'Ayırıcı yok',
	'MERGE_SEPARATOR_STATUS_DEFAULT'	=> 'Varsayılan dil',
	'MERGE_SEPARATOR_USES_DEFAULT'	=> '%s dilinin ayırıcısını kullanır',
	'MERGE_SEPARATOR_COLOR_CUSTOM'	=> 'Başka renk',
	'MERGE_SEPARATOR_CUSTOM_EXPLAIN'	=> '«Özel» modunda kullanılır. BBCode ile <code>{TIME}</code> (geçen süre) ve <code>{L_...}</code> (dil dizesi, örneğin <code>{L_WROTE}</code>) yer tutucularını destekler. Dil dizeleri mesaj yazarının dilini izler; birebir metin çevrilmez. Değişiklikler yalnızca gelecekteki birleştirmeler için geçerlidir.',
	'MERGE_SEPARATOR_PREVIEW_EMPTY'	=> 'Hiçbir ayırıcı eklenmeyecek; gönderiler satır sonuyla ayrılacak.',
	'MERGE_SEPARATOR_MISSING_TRANSLATION'	=> 'Dil paketi yerleşik ayırıcı dizesini içermiyor. Bunun yerine pano varsayılan dilinin (%s) ayırıcısı kullanılacak.',
	'MERGE_SEPARATOR_NO_LANGUAGES'	=> 'Yüklü dil bulunamadı.',
	'MERGE_SEPARATOR_ERROR_INVALID_MODE'	=> 'Seçilen ayırıcı modu geçersiz.',
]);
