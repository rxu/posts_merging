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
	'ACP_POSTS_MERGING'				=> 'Gönderi birleştirme',
	'ACP_POSTS_MERGING_SETTINGS'	=> 'Gönderi birleştirme',
	'ACP_POSTS_MERGING_SEPARATOR'	=> 'Ayırıcı',
	'ACP_POSTS_MERGING_EXPLAIN'		=> 'Buradan gönderi birleştirme eklentisinin ayarlarını düzenleyebilirsiniz.',
	'ACP_POSTS_MERGING_SEPARATOR_PREVIEW'	=> 'Ayırıcı önizlemesi',
	'MERGE_INTERVAL'				=> 'Gönderi birleştirme aralığı',
	'MERGE_INTERVAL_EXPLAIN'		=> 'Eğer bir kullanıcı bu periyod içinde 2den fazla mesaj gönderirse gönderiler bir gönderide birleştirilecek. Bir önceki mesaj gönderimi hakkındaki bilgi eklenecek(her gönderi için). Gönderi birleştirmeyi kapatmak için 0 yazın veya boş bırakın.',
	'MERGE_NO_TOPICS'				=> 'Hariç tutulan konular',
	'MERGE_NO_TOPICS_EXPLAIN'		=> 'Gönderi birleştirme <strong>listelenen konularda devre dışı bırakılacak</strong>. Listeyi filtrelemek veya konu eklemek için konu kimliği ya da başlığı yazın; konuyu × düğmesiyle kaldırın. Değişiklikleri kaydetmek için «Gönder»e tıklayın. Yalnızca okuyabildiğiniz forumlardaki konular kullanılabilir; okuyamadığınız forumlardaki konular değiştirilmeden korunur.',
	'MERGE_NO_TOPICS_INVALID'		=> 'Hariç tutulan konular listesi geçersiz. Yalnızca virgülle ayrılmış pozitif tam sayılar kullanın.',
	'MERGE_NO_TOPICS_SEARCH'		=> 'Konuyu filtrele veya ekle',
	'MERGE_NO_TOPICS_CLEAR_INPUT'	=> 'Aramayı temizle',
	'MERGE_NO_TOPICS_CLEAR'			=> 'Listeyi temizle',
	'MERGE_NO_TOPICS_CLEAR_CONFIRM'	=> 'Tüm hariç tutulan konular kaldırılsın mı? Değişiklikler «Gönder»e tıkladıktan sonra kaydedilir.',
	'MERGE_NO_TOPICS_NO_MATCHES'	=> 'Filtreyle eşleşen hariç tutulmuş konu yok.',
	'MERGE_NO_TOPICS_NO_RESULTS'	=> 'Konu bulunamadı.',
	'MERGE_NO_TOPICS_EMPTY'			=> 'Hariç tutulmuş konu yok.',
	'MERGE_NO_TOPICS_COUNT'			=> 'Hariç tutulan konular: %s',
	'MERGE_NO_TOPICS_REMOVE'		=> '#%s konusunu kaldır',
	'MERGE_NO_TOPICS_TOPIC_NOT_FOUND'	=> 'bulunamadı',
	'MERGE_NO_TOPICS_TOPIC_UNAVAILABLE'	=> 'kullanılamıyor',
	'MERGE_NO_TOPICS_ALREADY_ADDED'	=> 'Bu konu zaten listede.',
	'MERGE_NO_TOPICS_REQUEST_ERROR'	=> 'İstek başarısız oldu. Lütfen tekrar deneyin.',
	'MERGE_NO_TOPICS_NOT_FOUND_WARNING'	=> 'Bulunamayan konu kimlikleri: %s. Girildiği şekliyle kaydedildi.',
	'MERGE_NO_TOPICS_FORBIDDEN_WARNING'	=> 'Erişiminiz olmayan forumlardaki konu kimlikleri eklenmedi: %s.',
	'MERGE_NO_TOPICS_PRESERVED'		=> 'Erişiminiz olmayan forumlardan %d hariç tutulmuş konu değiştirilmeden korundu.',
	'MERGE_NO_FORUMS'				=> 'Hariç tutulan forumlar',
	'MERGE_NO_FORUMS_EXPLAIN'		=> 'Gönderi birleştirme özelliği <strong>seçilen forumlarda devre dışı bırakılacak</strong>. Tüm forumlarda gönderi birleştirmeyi kullanmak için hiçbir forum seçmeyin.<br />Birden fazla forumu seçmek/seçimi kaldırmak için <samp>CTRL</samp> tuşunu basılı tutup tıklayın.',
	'MERGE_NO_FORUMS_INVALID'		=> 'Hariç tutulan forumlar listesi geçersiz.',
	'MERGE_SEPARATOR'				=> 'Separator',
	'MERGE_SEPARATOR_EXPLAIN'		=> 'Burada birleştirilen ileti parçaları arasında görünecek ayırıcıyı yapılandırabilirsiniz.<br />Pano veya ileti ayarlarına göre işlenecek BBCode’lar kullanabilirsiniz.<br /><br />Ayrıca language/ dizininizde bulunan herhangi bir dil dizesini şu şekilde kullanabilirsiniz: {L_<em>&lt;STRINGNAME&gt;</em>}; burada <em>&lt;STRINGNAME&gt;</em> eklemek istediğiniz çevrilmiş dizenin adıdır. Örneğin {L_WROTE}, kullanıcının diline göre “yazdı” veya çevirisi olarak görüntülenir.<br /><br />Gönderiler arasında geçen süreyi ayırıcıya eklemek için <em>{TIME}</em> yer tutucusunu kullanın.',
]);
