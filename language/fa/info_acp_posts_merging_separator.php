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
	'ACP_POSTS_MERGING_SEPARATOR_EXPLAIN'	=> 'در اینجا می‌توانید جداکننده را برای هر زبان نصب‌شده تنظیم کنید. زبانی که جداکننده اختصاصی ندارد از جداکننده زبان پیش‌فرض انجمن استفاده می‌کند. اگر زبان پیش‌فرض از جداکننده مدمج استفاده کند، رشته ترجمه‌شده زبان برای هر زبان استفاده می‌شود.',
	'MERGE_SEPARATOR_DEFAULT_LANGUAGE'	=> 'زبان پیش‌فرض انجمن',
	'MERGE_SEPARATOR_LANGUAGE'		=> 'زبان',
	'MERGE_SEPARATOR_LANGUAGES'		=> 'زبان‌ها',
	'MERGE_SEPARATOR_ACTION'		=> 'عملیات',
	'MERGE_SEPARATOR_MODE'			=> 'حالت',
	'MERGE_SEPARATOR_CUSTOM'		=> 'جداکننده اختصاصی',
	'MERGE_SEPARATOR_USE_BUILTIN'	=> 'استفاده از جداکننده ترجمه‌شده مدمج',
	'MERGE_SEPARATOR_USE_DEFAULT'	=> 'استفاده از جداکننده زبان پیش‌فرض',
	'MERGE_SEPARATOR_USE_CUSTOM'	=> 'استفاده از جداکننده اختصاصی',
	'MERGE_SEPARATOR_USE_NONE'		=> 'استفاده نکردن از جداکننده',
	'MERGE_SEPARATOR_STATUS_BUILTIN'	=> 'مدمج',
	'MERGE_SEPARATOR_STATUS_INHERIT'	=> 'به ارث رسیده',
	'MERGE_SEPARATOR_STATUS_CUSTOM'	=> 'اختصاصی',
	'MERGE_SEPARATOR_STATUS_NONE'	=> 'بدون جداکننده',
	'MERGE_SEPARATOR_STATUS_DEFAULT'	=> 'زبان پیش‌فرض',
	'MERGE_SEPARATOR_USES_DEFAULT'	=> 'از جداکننده %s استفاده می‌کند',
	'MERGE_SEPARATOR_COLOR_CUSTOM'	=> 'رنگ دیگر',
	'MERGE_SEPARATOR_CUSTOM_EXPLAIN'	=> 'در حالت «اختصاصی» استفاده می‌شود. از BBCode و جایگزین‌های <code>{TIME}</code> (زمان سپری‌شده) و <code>{L_...}</code> (رشته زبان، مثلاً <code>{L_WROTE}</code>) پشتیبانی می‌کند. رشته‌های زبان از زبان نویسنده پیروی می‌کنند؛ متن عینی ترجمه نمی‌شود. تغییرات فقط بر پیوندهای آینده اعمال می‌شود.',
	'MERGE_SEPARATOR_PREVIEW_EMPTY'	=> 'هیچ جداکننده‌ای اضافه نخواهد شد؛ نوشته‌ها با شکست خط از هم جدا می‌شوند.',
	'MERGE_SEPARATOR_MISSING_TRANSLATION'	=> 'بسته زبان رشته جداکننده مدمج را ندارد. در عوض از جداکننده زبان پیش‌فرض انجمن (%s) استفاده می‌شود.',
	'MERGE_SEPARATOR_NO_LANGUAGES'	=> 'هیچ زبان نصب‌شده‌ای یافت نشد.',
	'MERGE_SEPARATOR_ERROR_INVALID_MODE'	=> 'حالت جداکننده انتخاب‌شده نامعتبر است.',
]);
