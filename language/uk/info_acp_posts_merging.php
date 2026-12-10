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
	'ACP_POSTS_MERGING'				=> 'Cклеювання повідомлень',
	'ACP_POSTS_MERGING_SETTINGS'	=> 'Cклеювання повідомлень',
	'ACP_POSTS_MERGING_SEPARATOR'	=> 'Розділювач',
	'ACP_POSTS_MERGING_EXPLAIN'		=> 'Тут можна налаштувати параметри розширення для склеювання повідомлень.',
	'ACP_POSTS_MERGING_SEPARATOR_PREVIEW'	=> 'Попередній перегляд розділювача',
	'MERGE_INTERVAL'				=> 'Інтервал склеювання повідомлень',
	'MERGE_INTERVAL_EXPLAIN'		=> 'Кількість годин, протягом якого повідомлення користувача будуть склеєні з його останнім повідомленням теми. Залиште поле порожнім або встановіть 0 для вимкнення цієї функції.',
	'MERGE_NO_TOPICS'				=> 'Теми без склеювання',
	'MERGE_NO_TOPICS_EXPLAIN'		=> 'Склеювання повідомлень <strong>буде вимкнено в перелічених темах</strong>. Введіть номер або назву теми, щоб відфільтрувати список чи додати тему; видаляйте тему кнопкою ×. Зміни зберігаються після натискання «Надіслати». Доступні лише теми з форумів, які ви можете читати; теми з форумів, які ви не можете читати, зберігаються без змін.',
	'MERGE_NO_TOPICS_INVALID'		=> 'Список виключених тем некоректний. Використовуйте лише додатні цілі числа, розділені комами.',
	'MERGE_NO_TOPICS_SEARCH'		=> 'Фільтр або додавання теми',
	'MERGE_NO_TOPICS_CLEAR_INPUT'	=> 'Очистити пошук',
	'MERGE_NO_TOPICS_CLEAR'			=> 'Очистити список',
	'MERGE_NO_TOPICS_CLEAR_CONFIRM'	=> 'Прибрати всі виключені теми? Зміни зберігаються після натискання «Надіслати».',
	'MERGE_NO_TOPICS_NO_MATCHES'	=> 'Жодна виключена тема не відповідає фільтру.',
	'MERGE_NO_TOPICS_NO_RESULTS'	=> 'Тем не знайдено.',
	'MERGE_NO_TOPICS_EMPTY'			=> 'Виключених тем немає.',
	'MERGE_NO_TOPICS_COUNT'			=> 'Виключено тем: %s',
	'MERGE_NO_TOPICS_REMOVE'		=> 'Прибрати тему #%s',
	'MERGE_NO_TOPICS_TOPIC_NOT_FOUND'	=> 'не знайдено',
	'MERGE_NO_TOPICS_TOPIC_UNAVAILABLE'	=> 'недоступна',
	'MERGE_NO_TOPICS_ALREADY_ADDED'	=> 'Ця тема вже є у списку.',
	'MERGE_NO_TOPICS_REQUEST_ERROR'	=> 'Не вдалося виконати запит. Спробуйте ще раз.',
	'MERGE_NO_TOPICS_NOT_FOUND_WARNING'	=> 'Номери тем не знайдено: %s. Їх збережено як введено.',
	'MERGE_NO_TOPICS_FORBIDDEN_WARNING'	=> 'Номери тем із недоступних вам форумів не додано: %s.',
	'MERGE_NO_TOPICS_PRESERVED'		=> 'Виключення для %d тем із недоступних вам форумів збережено без змін.',
	'MERGE_NO_FORUMS'				=> 'Форуми без склеювання',
	'MERGE_NO_FORUMS_EXPLAIN'		=> 'Склеювання повідомлень <strong>буде вимкнено у вибраних форумах</strong>. Не вибирайте жодного форуму, щоб використовувати склеювання в усіх форумах.<br />Щоб вибрати/зняти вибір кількох форумів, утримуйте <samp>CTRL</samp> і клацайте.',
	'MERGE_NO_FORUMS_INVALID'		=> 'Список виключених форумів некоректний.',
	'MERGE_SEPARATOR'				=> 'Separator',
	'MERGE_SEPARATOR_EXPLAIN'		=> 'Тут можна налаштувати розділювач, який відображатиметься між частинами склеєного повідомлення.<br />Можна використовувати BBCode, які оброблятимуться відповідно до налаштувань форуму або повідомлення.<br /><br />Також можна використовувати будь-який мовний рядок із каталогу language/, наприклад: {L_<em>&lt;STRINGNAME&gt;</em>}, де <em>&lt;STRINGNAME&gt;</em> — назва перекладеного рядка, який потрібно додати. Наприклад, {L_WROTE} відображатиметься як «написав» або його переклад відповідно до мови користувача.<br /><br />Використовуйте заповнювач <em>{TIME}</em>, щоб вставити в розділювач час, що минув між повідомленнями.',
]);
