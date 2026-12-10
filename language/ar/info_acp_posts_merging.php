<?php
/**
 *
 * Posts Merging extension for the phpBB Forum Software package.
 *
 * @copyright (c) 2020, rxu, https://www.phpbbguru.net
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
	'ACP_POSTS_MERGING'				=> 'دمج المشاركات ',
	'ACP_POSTS_MERGING_SETTINGS'	=> 'دمج المشاركات ',
	'ACP_POSTS_MERGING_SEPARATOR'	=> 'الفاصل',
	'ACP_POSTS_MERGING_EXPLAIN'		=> 'من هنا تستطيع ضبط الإعدادات لهذه الإضافة.',
	'ACP_POSTS_MERGING_SEPARATOR_PREVIEW'	=> 'استعراض الفاصل',
	'MERGE_INTERVAL'				=> 'الفترة ',
	'MERGE_INTERVAL_EXPLAIN'		=> 'سيتم دمج المُشاركات إلى مُشاركة واحدة في حالة أن العضو أضاف أكثر من 2 مُشاركات خلال هذه الفترة التي تحددها هُنا. سيتم أيضاً إضافة المعلومات حول الوقت الذي اُستغرق منذ المُشاركة السابقة ( كُل مُشاركة على حدة ). اتركه فارغاً أو اكتب القيمة صفر لتعطيل عملية دمج المُشاركات.',
	'MERGE_NO_TOPICS'				=> 'استبعاد المواضيع ',
	'MERGE_NO_TOPICS_EXPLAIN'		=> 'سيتم <strong>تعطيل دمج المُشاركات في المواضيع المدرجة</strong>. اكتب رقم الموضوع أو عنوانه لتصفية القائمة أو إضافة موضوع؛ احذف موضوعًا بزر ×. انقر على «إرسال» لحفظ التغييرات. تتوفر فقط المواضيع من المنتديات التي يمكنك قراءتها؛ وتُحفظ مواضيع المنتديات التي لا يمكنك قراءتها دون تغيير.',
	'MERGE_NO_TOPICS_INVALID'		=> 'قائمة المواضيع المستبعدة غير صالحة. استخدم أعدادًا صحيحة موجبة مفصولة بفواصل فقط.',
	'MERGE_NO_TOPICS_SEARCH'		=> 'تصفية أو إضافة موضوع',
	'MERGE_NO_TOPICS_CLEAR_INPUT'	=> 'مسح البحث',
	'MERGE_NO_TOPICS_CLEAR'			=> 'مسح القائمة',
	'MERGE_NO_TOPICS_CLEAR_CONFIRM'	=> 'إزالة جميع المواضيع المستبعدة؟ تُحفظ التغييرات بعد النقر على «إرسال».',
	'MERGE_NO_TOPICS_NO_MATCHES'	=> 'لا توجد مواضيع مستبعدة تطابق عامل التصفية.',
	'MERGE_NO_TOPICS_NO_RESULTS'	=> 'لم يتم العثور على مواضيع.',
	'MERGE_NO_TOPICS_EMPTY'			=> 'لا توجد مواضيع مستبعدة.',
	'MERGE_NO_TOPICS_COUNT'			=> 'المواضيع المستبعدة: %s',
	'MERGE_NO_TOPICS_REMOVE'		=> 'إزالة الموضوع #%s',
	'MERGE_NO_TOPICS_TOPIC_NOT_FOUND'	=> 'غير موجود',
	'MERGE_NO_TOPICS_TOPIC_UNAVAILABLE'	=> 'غير متاح',
	'MERGE_NO_TOPICS_ALREADY_ADDED'	=> 'الموضوع موجود بالفعل في القائمة.',
	'MERGE_NO_TOPICS_REQUEST_ERROR'	=> 'فشل الطلب. يُرجى المحاولة مرة أخرى.',
	'MERGE_NO_TOPICS_NOT_FOUND_WARNING'	=> 'أرقام المواضيع غير الموجودة: %s. تم حفظها كما تم إدخالها.',
	'MERGE_NO_TOPICS_FORBIDDEN_WARNING'	=> 'لم تتم إضافة أرقام المواضيع الموجودة في منتديات لا يمكنك الوصول إليها: %s.',
	'MERGE_NO_TOPICS_PRESERVED'		=> 'تم الحفاظ على %d موضوع/مواضيع مستبعدة من منتديات لا يمكنك الوصول إليها دون تغيير.',
	'MERGE_NO_FORUMS'				=> 'استبعاد المنتديات ',
	'MERGE_NO_FORUMS_EXPLAIN'		=> 'سيتم <strong>تعطيل ميزة دمج المُشاركات في المنتديات المحددة</strong>. لا تحدد أي منتدى لاستخدام ميزة دمج المُشاركات في جميع المنتديات.<br />لتحديد/إلغاء تحديد عدة منتديات، اضغط باستمرار على <samp>CTRL</samp> وانقر.',
	'MERGE_NO_FORUMS_INVALID'		=> 'قائمة المنتديات المستبعدة غير صالحة.',
	'MERGE_SEPARATOR'				=> 'الفاصل ',
	'MERGE_SEPARATOR_EXPLAIN'		=> 'من هنا تستطيع إعداد الفاصل الذي سيظهر بين المُشاركات التي تم دمجها.<br />تستطيع استخدام أكواد الكتابة BBCodes التي سيتم تحليلها بحسب إعدادات المنتدى أو المُشاركة.<br /><br />تستطيع أيضاً استخدام أي سلسلة لغة موجودة في مجلد اللغة لديك مثل هذا : {L_<em>&lt;STRINGNAME&gt;</em>} حيث أن الـ <em>&lt;STRINGNAME&gt;</em> هو إسم السلسلة المُترجمة التي تريد إضافتها. على سبيل المثال : {L_WROTE} سوف تظهر كـ “كتب” أو الكلمة المُترجمة بحسب اللغة المُستخدمة بواسطة العضو.<br /><br />استخدم العنصر <em>{TIME}</em> ( مرة واحدة ) لإضافة الوقت الذي مر بين ا.',
]);
