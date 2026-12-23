<?php
/**
 *
 * Posts Merging extension for the phpBB Forum Software package.
 *
 * @copyright (c) 2026, rxu, https://www.phpbbguru.net
 * @license GNU General Public License, version 2 (GPL-2.0)
 *
 * Translated By : Bassel Taha Alhitary - www.alhitary.net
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
	'ACP_POSTS_MERGING_SEPARATOR_EXPLAIN'	=> 'من هنا يمكنك ضبط الفاصل لكل لغة مثبتة. اللغة التي لا يوجد لها فاصل خاص تستخدم فاصل لغة المنتدى الافتراضية. وإذا كانت اللغة الافتراضية تستخدم الفاصل المدمج، فسيُستخدم النص المترجم للغة لكل اللغات.',
	'MERGE_SEPARATOR_DEFAULT_LANGUAGE'	=> 'لغة المنتدى الافتراضية',
	'MERGE_SEPARATOR_LANGUAGE'		=> 'اللغة',
	'MERGE_SEPARATOR_LANGUAGES'		=> 'اللغات',
	'MERGE_SEPARATOR_ACTION'		=> 'الإجراء',
	'MERGE_SEPARATOR_MODE'			=> 'الوضع',
	'MERGE_SEPARATOR_CUSTOM'		=> 'فاصل مخصص',
	'MERGE_SEPARATOR_USE_BUILTIN'	=> 'استخدام الفاصل المترجم المدمج',
	'MERGE_SEPARATOR_USE_DEFAULT'	=> 'استخدام فاصل اللغة الافتراضية',
	'MERGE_SEPARATOR_USE_CUSTOM'	=> 'استخدام فاصل مخصص',
	'MERGE_SEPARATOR_USE_NONE'		=> 'عدم استخدام فاصل',
	'MERGE_SEPARATOR_STATUS_BUILTIN'	=> 'مدمج',
	'MERGE_SEPARATOR_STATUS_INHERIT'	=> 'موروث',
	'MERGE_SEPARATOR_STATUS_CUSTOM'	=> 'مخصص',
	'MERGE_SEPARATOR_STATUS_NONE'	=> 'بدون فاصل',
	'MERGE_SEPARATOR_STATUS_DEFAULT'	=> 'اللغة الافتراضية',
	'MERGE_SEPARATOR_USES_DEFAULT'	=> 'يستخدم فاصل %s',
	'MERGE_SEPARATOR_COLOR_CUSTOM'	=> 'لون آخر',
	'MERGE_SEPARATOR_CUSTOM_EXPLAIN'	=> 'يُستخدم في الوضع «مخصص». يدعم BBCode والبدائل <code>{TIME}</code> (الوقت المنقضي) و<code>{L_...}</code> (نص لغوي، مثل <code>{L_WROTE}</code>). تتبع النصوص اللغوية لغة كاتب المشاركة؛ ولا يُترجم النص الحرفي. تنطبق التغييرات على المشاركات المدمجة المستقبلية فقط.',
	'MERGE_SEPARATOR_PREVIEW_EMPTY'	=> 'لن يُضاف أي فاصل؛ سيتم فصل المشاركات بفاصل سطر.',
	'MERGE_SEPARATOR_MISSING_TRANSLATION'	=> 'لا تحتوي حزمة اللغة على نص الفاصل المدمج. سيُستخدم فاصل لغة المنتدى الافتراضية (%s) بدلاً من ذلك.',
	'MERGE_SEPARATOR_NO_LANGUAGES'	=> 'لم يتم العثور على لغات مثبتة.',
	'MERGE_SEPARATOR_ERROR_INVALID_MODE'	=> 'وضع الفاصل المحدد غير صالح.',
]);
