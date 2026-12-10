<?php
/**
 *
 * Posts Merging extension for the phpBB Forum Software package.
 *
 * @copyright (c) 2020, rxu, https://www.phpbbguru.net
 * @license GNU General Public License, version 2 (GPL-2.0)
 *
 * Brazilian Portuguese translation by vinny and update by eunaumtenhoid (c) 2017 [ver 2.1.0] (https://github.com/phpBBTraducoes)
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
	'ACP_POSTS_MERGING'				=> 'Mesclar postagens',
	'ACP_POSTS_MERGING_SETTINGS'	=> 'Mesclar postagens',
	'ACP_POSTS_MERGING_SEPARATOR' => 'Separador',
	'ACP_POSTS_MERGING_EXPLAIN'		=> 'Aqui você pode aplicar as configurações da extensão Posts merging.',
	'ACP_POSTS_MERGING_SEPARATOR_PREVIEW'	=> 'Prever separador',
	'MERGE_INTERVAL'				=> 'Intervalo',
	'MERGE_INTERVAL_EXPLAIN'		=> 'Se um usuário enviar mais que 2 posts neste período de tempo, os posts serão mesclados num único post. Informação sobre horário, que será baseado de acordo a com último post enviado, será adicionada para cada post. Deixe em branco ou defina 0 para desativar este recurso.',
	'MERGE_NO_TOPICS'				=> 'Deletar estes tópicos',
	'MERGE_NO_TOPICS_EXPLAIN'		=> 'A mesclagem de postagens <strong>será desativada nos tópicos listados</strong>. Digite o ID ou o título de um tópico para filtrar a lista ou adicionar um tópico; remova um tópico com o botão ×. Clique em «Enviar» para salvar as alterações. Apenas tópicos de fóruns que você pode ler estão disponíveis; tópicos de fóruns que você não pode ler permanecem inalterados.',
	'MERGE_NO_TOPICS_INVALID'		=> 'A lista de tópicos excluídos é inválida. Use apenas números inteiros positivos separados por vírgulas.',
	'MERGE_NO_TOPICS_SEARCH'		=> 'Filtrar ou adicionar um tópico',
	'MERGE_NO_TOPICS_CLEAR_INPUT'	=> 'Limpar pesquisa',
	'MERGE_NO_TOPICS_CLEAR'			=> 'Limpar lista',
	'MERGE_NO_TOPICS_CLEAR_CONFIRM'	=> 'Remover todos os tópicos excluídos? As alterações são salvas após clicar em «Enviar».',
	'MERGE_NO_TOPICS_NO_MATCHES'	=> 'Nenhum tópico excluído corresponde ao filtro.',
	'MERGE_NO_TOPICS_NO_RESULTS'	=> 'Nenhum tópico encontrado.',
	'MERGE_NO_TOPICS_EMPTY'			=> 'Nenhum tópico excluído.',
	'MERGE_NO_TOPICS_COUNT'			=> 'Tópicos excluídos: %s',
	'MERGE_NO_TOPICS_REMOVE'		=> 'Remover tópico #%s',
	'MERGE_NO_TOPICS_TOPIC_NOT_FOUND'	=> 'não encontrado',
	'MERGE_NO_TOPICS_TOPIC_UNAVAILABLE'	=> 'indisponível',
	'MERGE_NO_TOPICS_ALREADY_ADDED'	=> 'O tópico já está na lista.',
	'MERGE_NO_TOPICS_REQUEST_ERROR'	=> 'A solicitação falhou. Tente novamente.',
	'MERGE_NO_TOPICS_NOT_FOUND_WARNING'	=> 'IDs de tópicos não encontrados: %s. Foram salvos conforme inseridos.',
	'MERGE_NO_TOPICS_FORBIDDEN_WARNING'	=> 'IDs de tópicos de fóruns aos quais você não tem acesso não foram adicionados: %s.',
	'MERGE_NO_TOPICS_PRESERVED'		=> '%d tópico(s) excluído(s) de fóruns aos quais você não tem acesso permanecem inalterados.',
	'MERGE_NO_FORUMS'				=> 'Deletar estes fóruns',
	'MERGE_NO_FORUMS_EXPLAIN'		=> 'O recurso de mesclagem de postagens <strong>será desativado nos fóruns selecionados</strong>. Não selecione nenhum fórum para usar a mesclagem em todos os fóruns.<br />Selecione/desmarque vários fóruns mantendo <samp>CTRL</samp> pressionado e clicando.',
	'MERGE_NO_FORUMS_INVALID'		=> 'A lista de fóruns excluídos é inválida.',
	'MERGE_SEPARATOR'				=> 'Separador',
	'MERGE_SEPARATOR_EXPLAIN'		=> 'Aqui você pode configurar o separador que será exibido entre os posts mesclados.<br />Você poderá usar BBCodes de acordo com as configurações do fórum ou configuração de mensagens.<br /><br />Você também pode usar qualquer string de idioma dos arquivos do pacote de idioma: {L_<em>&lt;STRINGNAME&gt;</em>} onde <em>&lt;STRINGNAME&gt;</em> é o nome da string traduzida que você quer adicionar. Por exemplo, {L_WROTE} será exibido como “escreveu”.<br /><br />Use o marcador <em>{TIME}</em> para incluir o horário entre o separador de posts mesclados.',
]);
