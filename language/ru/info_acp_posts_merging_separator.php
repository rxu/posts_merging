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
	'ACP_POSTS_MERGING_SEPARATOR_EXPLAIN'	=> 'Здесь можно настроить разделитель для каждого установленного языка. Если для языка разделитель не задан, используется разделитель языка по умолчанию. Если для языка по умолчанию выбран встроенный разделитель, для каждого языка используется его перевод из языкового пакета.',
	'MERGE_SEPARATOR_DEFAULT_LANGUAGE'		=> 'Язык по умолчанию',
	'MERGE_SEPARATOR_LANGUAGE'				=> 'Язык',
	'MERGE_SEPARATOR_LANGUAGES'				=> 'Языки',
	'MERGE_SEPARATOR_ACTION'				=> 'Действие',
	'MERGE_SEPARATOR_MODE'					=> 'Режим',
	'MERGE_SEPARATOR_CUSTOM'				=> 'Свой разделитель',
	'MERGE_SEPARATOR_USE_BUILTIN'			=> 'Использовать встроенный переведённый разделитель',
	'MERGE_SEPARATOR_USE_DEFAULT'			=> 'Использовать разделитель языка по умолчанию',
	'MERGE_SEPARATOR_USE_CUSTOM'			=> 'Использовать свой разделитель',
	'MERGE_SEPARATOR_USE_NONE'				=> 'Не использовать разделитель',
	'MERGE_SEPARATOR_STATUS_BUILTIN'		=> 'Встроенный',
	'MERGE_SEPARATOR_STATUS_INHERIT'		=> 'Наследуется',
	'MERGE_SEPARATOR_STATUS_CUSTOM'			=> 'Свой',
	'MERGE_SEPARATOR_STATUS_NONE'			=> 'Без разделителя',
	'MERGE_SEPARATOR_STATUS_DEFAULT'		=> 'Язык по умолчанию',
	'MERGE_SEPARATOR_USES_DEFAULT'			=> 'Используется разделитель языка «%s»',
	'MERGE_SEPARATOR_COLOR_CUSTOM'			=> 'Другой цвет',
	'MERGE_SEPARATOR_CUSTOM_EXPLAIN'		=> 'Используется в режиме «Свой разделитель». Поддерживаются BBCode и подстановки <code>{TIME}</code> (прошедшее время) и <code>{L_...}</code> (языковая строка, например <code>{L_WROTE}</code>). Языковые строки переводятся на язык автора сообщения; литеральный текст не переводится. Изменения применяются только к будущим объединениям.',
	'MERGE_SEPARATOR_PREVIEW_EMPTY'			=> 'Разделитель не будет добавлен; сообщения будут разделены переносом строки.',
	'MERGE_SEPARATOR_MISSING_TRANSLATION'	=> 'В языковом пакете отсутствует встроенная строка разделителя. Будет использован разделитель языка по умолчанию (%s).',
	'MERGE_SEPARATOR_NO_LANGUAGES'			=> 'Установленные языки не найдены.',
	'MERGE_SEPARATOR_ERROR_INVALID_MODE'	=> 'Выбран недопустимый режим разделителя.',
]);
