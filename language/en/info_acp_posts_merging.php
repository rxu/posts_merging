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
	'ACP_POSTS_MERGING'				=> 'Posts merging',
	'ACP_POSTS_MERGING_SETTINGS'	=> 'Posts merging',
	'ACP_POSTS_MERGING_SEPARATOR' => 'Separator',
	'ACP_POSTS_MERGING_EXPLAIN'		=> 'Here you can apply settings for Posts merging extension.',
	'ACP_POSTS_MERGING_SEPARATOR_PREVIEW'	=> 'Separator preview',
	'MERGE_INTERVAL'				=> 'Posts merging interval',
	'MERGE_INTERVAL_EXPLAIN'		=> 'If a user submit more than 2 posts in this time period, posts will be merged into one post. Information about the time passed from the previous post submitting will be added (for each post). Leave blank or set 0 to disable posts merging.',
	'MERGE_NO_TOPICS'				=> 'Excluded topics',
	'MERGE_NO_TOPICS_EXPLAIN'		=> 'Posts merging feature <strong>will be disabled in the checked topics</strong>. Enter a topic ID and click “Add topic” to add it to the list, or uncheck a topic to remove it. Click Submit to save the changes. Only topics from forums you can read are available; topics from forums you cannot read are kept unchanged.',
	'MERGE_NO_TOPICS_INVALID'		=> 'The list of excluded topics is invalid. Use comma-separated positive integers only.',
	'MERGE_NO_TOPICS_INVALID_ID'	=> 'Enter a positive numeric topic ID.',
	'MERGE_NO_TOPICS_INPUT'			=> 'Topic ID',
	'MERGE_NO_TOPICS_ADD'			=> 'Add topic',
	'MERGE_NO_TOPICS_FILTER'		=> 'Filter by ID or title',
	'MERGE_NO_TOPICS_SELECT_ALL'	=> 'Select all',
	'MERGE_NO_TOPICS_DESELECT_ALL'	=> 'Deselect all',
	'MERGE_NO_TOPICS_NO_MATCHES'	=> 'No topics match the filter.',
	'MERGE_NO_TOPICS_EMPTY'			=> 'No excluded topics.',
	'MERGE_NO_TOPICS_TOPIC_NOT_FOUND'		=> 'not found',
	'MERGE_NO_TOPICS_TOPIC_UNAVAILABLE'	=> 'unavailable',
	'MERGE_NO_TOPICS_NOT_FOUND_ADDED'	=> '#%s was not found and will be saved as entered.',
	'MERGE_NO_TOPICS_FORBIDDEN'		=> 'The topic is in a forum you cannot access and was not added.',
	'MERGE_NO_TOPICS_ALREADY_ADDED'	=> 'The topic is already in the list.',
	'MERGE_NO_TOPICS_REQUEST_ERROR'	=> 'The request failed. Please try again.',
	'MERGE_NO_TOPICS_NOT_FOUND_WARNING'	=> 'Topic IDs not found: %s. They were saved as entered.',
	'MERGE_NO_TOPICS_FORBIDDEN_WARNING'	=> 'Topic IDs in forums you cannot access were not added: %s.',
	'MERGE_NO_TOPICS_PRESERVED'		=> '%d excluded topic(s) from forums you cannot access are kept unchanged.',
	'MERGE_NO_FORUMS'				=> 'Excluded forums',
	'MERGE_NO_FORUMS_EXPLAIN'		=> 'Posts merging feature <strong>will be disabled in selected forums</strong>. Select no forum to use posts merging functionality in all forums.<br />Select/Deselect multiple forums by holding <samp>CTRL</samp> and clicking.',
	'MERGE_NO_FORUMS_INVALID'		=> 'The list of excluded forums is invalid.',
	'MERGE_SEPARATOR'				=> 'Separator',
	'MERGE_SEPARATOR_EXPLAIN'		=> 'Here you can configure the separator which will appear between the merged message parts.<br />You can use BBCodes which will be parsed in according to the board or message settings.<br /><br />You can also use any language string present in your language/ directory like this: {L_<em>&lt;STRINGNAME&gt;</em>} where <em>&lt;STRINGNAME&gt;</em> is the name of the translated string you want to add. For example, {L_WROTE} will be displayed as “wrote” or its translation according to user’s locale.<br /><br />Use <code>{TIME}</code> placeholder to put into the separator the time elapsed before merging posts.',
]);
