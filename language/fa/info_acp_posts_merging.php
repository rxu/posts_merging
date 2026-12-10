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
	'ACP_POSTS_MERGING'				=> 'پیوند ارسالها',
	'ACP_POSTS_MERGING_SETTINGS'	=> 'پیوند ارسالها',
	'ACP_POSTS_MERGING_SEPARATOR'	=> 'جداکننده',
	'ACP_POSTS_MERGING_EXPLAIN'		=> 'اینجا مکانی است برای اعمال تنظیمات بر روی افزونه پیوند ارسالها',
	'ACP_POSTS_MERGING_SEPARATOR_PREVIEW'	=> 'پیش‌نمایش جداکننده',
	'MERGE_INTERVAL'				=> 'فاصله پیوند ارسالها',
	'MERGE_INTERVAL_EXPLAIN'		=> 'در صورت ارسال 2 نوشته در این بازه زمانی هر دو به یک ارسال پیوند خواهند شد. اطلاعات زمانی مربوط به زمان نوشته ارسال شده قبلی نمایش داده خواهد شد(برای هر دو ارسال). برای غیرفعال سازی پیوند ارسال 0 یا خالی بگذارید.',
	'MERGE_NO_TOPICS'				=> 'موضوع های جداشده',
	'MERGE_NO_TOPICS_EXPLAIN'		=> 'پیوند ارسالها <strong>در موضوع‌های فهرست‌شده غیرفعال خواهد شد</strong>. برای فیلتر کردن فهرست یا افزودن موضوع، شناسه یا عنوان موضوع را وارد کنید؛ موضوع را با دکمه × حذف کنید. برای ذخیره تغییرات روی «ارسال» کلیک کنید. فقط موضوع‌های انجمن‌هایی که می‌توانید بخوانید در دسترس هستند؛ موضوع‌های انجمن‌هایی که نمی‌توانید بخوانید بدون تغییر می‌مانند.',
	'MERGE_NO_TOPICS_INVALID'		=> 'فهرست موضوع‌های جداشده نامعتبر است. فقط از اعداد صحیح مثبت جدا شده با کاما استفاده کنید.',
	'MERGE_NO_TOPICS_SEARCH'		=> 'فیلتر یا افزودن موضوع',
	'MERGE_NO_TOPICS_CLEAR_INPUT'	=> 'پاک کردن جستجو',
	'MERGE_NO_TOPICS_CLEAR'			=> 'پاک کردن فهرست',
	'MERGE_NO_TOPICS_CLEAR_CONFIRM'	=> 'همه موضوع‌های جداشده حذف شوند؟ تغییرات پس از کلیک روی «ارسال» ذخیره می‌شود.',
	'MERGE_NO_TOPICS_NO_MATCHES'	=> 'هیچ موضوع جداشده‌ای با فیلتر مطابقت ندارد.',
	'MERGE_NO_TOPICS_NO_RESULTS'	=> 'هیچ موضوعی یافت نشد.',
	'MERGE_NO_TOPICS_EMPTY'			=> 'موضوع جداشده‌ای وجود ندارد.',
	'MERGE_NO_TOPICS_COUNT'			=> 'موضوع‌های جداشده: %s',
	'MERGE_NO_TOPICS_REMOVE'		=> 'حذف موضوع #%s',
	'MERGE_NO_TOPICS_TOPIC_NOT_FOUND'	=> 'یافت نشد',
	'MERGE_NO_TOPICS_TOPIC_UNAVAILABLE'	=> 'در دسترس نیست',
	'MERGE_NO_TOPICS_ALREADY_ADDED'	=> 'این موضوع از قبل در فهرست است.',
	'MERGE_NO_TOPICS_REQUEST_ERROR'	=> 'درخواست ناموفق بود. لطفاً دوباره تلاش کنید.',
	'MERGE_NO_TOPICS_NOT_FOUND_WARNING'	=> 'شناسه‌های موضوع یافت نشدند: %s. همان‌طور که وارد شده بودند ذخیره شدند.',
	'MERGE_NO_TOPICS_FORBIDDEN_WARNING'	=> 'شناسه‌های موضوع از انجمن‌هایی که به آن‌ها دسترسی ندارید اضافه نشدند: %s.',
	'MERGE_NO_TOPICS_PRESERVED'		=> 'تعداد %d موضوع جداشده از انجمن‌هایی که به آن‌ها دسترسی ندارید بدون تغییر باقی ماند.',
	'MERGE_NO_FORUMS'				=> 'انجمن های جداشده',
	'MERGE_NO_FORUMS_EXPLAIN'		=> 'قابلیت پیوند ارسالها <strong>در انجمن‌های انتخاب‌شده غیرفعال خواهد شد</strong>. برای استفاده از پیوند ارسالها در همه انجمن‌ها، هیچ انجمنی انتخاب نکنید.<br />برای انتخاب/لغو انتخاب چند انجمن، کلید <samp>CTRL</samp> را نگه دارید و کلیک کنید.',
	'MERGE_NO_FORUMS_INVALID'		=> 'فهرست انجمن‌های جداشده نامعتبر است.',
	'MERGE_SEPARATOR'				=> 'Separator',
	'MERGE_SEPARATOR_EXPLAIN'		=> 'در اینجا می‌توانید جداکننده‌ای را تنظیم کنید که بین بخش‌های پیوندخورده پیام نمایش داده می‌شود.<br />می‌توانید از BBCodeهایی استفاده کنید که بر اساس تنظیمات انجمن یا پیام پردازش می‌شوند.<br /><br />همچنین می‌توانید هر رشته زبانی موجود در پوشه language/ را به این شکل استفاده کنید: {L_<em>&lt;STRINGNAME&gt;</em>} که در آن <em>&lt;STRINGNAME&gt;</em> نام رشته ترجمه‌شده‌ای است که می‌خواهید اضافه کنید. برای مثال، {L_WROTE} به صورت «نوشت» یا ترجمه آن بر اساس زبان کاربر نمایش داده می‌شود.<br /><br />از جایگزین <em>{TIME}</em> برای درج زمان سپری‌شده بین ارسال‌ها در جداکننده استفاده کنید.',
]);
