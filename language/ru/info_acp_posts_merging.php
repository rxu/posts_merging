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
	'ACP_POSTS_MERGING'				=> 'Склеивание сообщений',
	'ACP_POSTS_MERGING_SETTINGS'	=> 'Склеивание сообщений',
	'ACP_POSTS_MERGING_SEPARATOR' => 'Разделитель',
	'ACP_POSTS_MERGING_EXPLAIN'		=> 'Здесь можно настроить параметры расширения для склеивания сообщений.',
	'ACP_POSTS_MERGING_SEPARATOR_PREVIEW'	=> 'Предпросмотр разделителя',
	'MERGE_INTERVAL'				=> 'Интервал склеивания сообщений',
	'MERGE_INTERVAL_EXPLAIN'		=> 'Количество часов, в течение которого сообщения пользователя будут склеены с его последним сообщением темы. Оставьте поле пустым или установите 0 для отключения этой функции.',
	'MERGE_NO_TOPICS'				=> 'Темы без склеивания',
	'MERGE_NO_TOPICS_EXPLAIN'		=> 'Склейка сообщений <strong>будет отключена в перечисленных темах</strong>. Начните вводить номер или название темы, чтобы отфильтровать список или добавить тему; удаляйте темы крестиком. Изменения сохраняются после нажатия «Отправить». Доступны только темы из форумов, которые вы можете читать; темы из недоступных вам форумов сохраняются без изменений.',
	'MERGE_NO_TOPICS_INVALID'		=> 'Список исключённых тем некорректен. Используйте только разделённые запятыми положительные целые числа.',
	'MERGE_NO_TOPICS_SEARCH'		=> 'Фильтр или добавление темы',
	'MERGE_NO_TOPICS_CLEAR_INPUT'	=> 'Очистить поле',
	'MERGE_NO_TOPICS_CLEAR'			=> 'Очистить список',
	'MERGE_NO_TOPICS_CLEAR_CONFIRM'	=> 'Убрать все исключённые темы? Изменения сохранятся после нажатия «Отправить».',
	'MERGE_NO_TOPICS_NO_MATCHES'	=> 'Нет исключённых тем, подходящих под фильтр.',
	'MERGE_NO_TOPICS_NO_RESULTS'	=> 'Темы не найдены.',
	'MERGE_NO_TOPICS_EMPTY'			=> 'Исключённых тем нет.',
	'MERGE_NO_TOPICS_COUNT'			=> 'Исключено тем: %s',
	'MERGE_NO_TOPICS_REMOVE'		=> 'Убрать тему #%s',
	'MERGE_NO_TOPICS_TOPIC_NOT_FOUND'		=> 'не найдена',
	'MERGE_NO_TOPICS_TOPIC_UNAVAILABLE'	=> 'недоступна',
	'MERGE_NO_TOPICS_ALREADY_ADDED'	=> 'Эта тема уже есть в списке.',
	'MERGE_NO_TOPICS_REQUEST_ERROR'	=> 'Не удалось выполнить запрос. Попробуйте ещё раз.',
	'MERGE_NO_TOPICS_NOT_FOUND_WARNING'	=> 'Номера тем не найдены: %s. Они сохранены как введено.',
	'MERGE_NO_TOPICS_FORBIDDEN_WARNING'	=> 'Номера тем из недоступных вам форумов не были добавлены: %s.',
	'MERGE_NO_TOPICS_PRESERVED'		=> 'Исключения для %d тем(ы) из недоступных вам форумов сохранены без изменений.',
	'MERGE_NO_FORUMS'				=> 'Форумы без склеивания',
	'MERGE_NO_FORUMS_EXPLAIN'		=> 'В выбранных форумах склеивание сообщений <strong>будет отключено</strong>. Не выбирайте ничего, если хотите использовать склеивание сообщений во всех форумах. Чтобы выбрать несколько форумов, пользуйтесь мышью, удерживая кнопку <samp>CTRL</samp>.',
	'MERGE_NO_FORUMS_INVALID'		=> 'Список исключённых форумов некорректен.',
	'MERGE_SEPARATOR'				=> 'Разделитель',
	'MERGE_SEPARATOR_EXPLAIN'		=> 'Здесь можно настроить разделитель между частями склеенного сообщения.<br />Можно использовать BBCode, которые будут обработаны в соответствии с настройками конференции и конкретного сообщения.<br /><br />Можно использовать любые языковые переменные из языковых файлов. Например, {L_<em>&lt;STRINGNAME&gt;</em>}, где <em>&lt;STRINGNAME&gt;</em> — это имя переведённой строки, которую вы хотите добавить. Так, {L_WROTE} будет отображено как «писал(а)» или переведено в зависимости от выбранного пользователем языка.<br /><br />Используйте подстановку <em>{TIME}</em> для отображения временного интервала между сообщениями в разделителе.',
]);
