<?php
/**
 *
 * Posts Merging extension for the phpBB Forum Software package.
 *
 * @copyright (c) 2026, rxu, https://www.phpbbguru.net
 * @license GNU General Public License, version 2 (GPL-2.0)
 *
 */

namespace rxu\postsmerging\tests\unit;

class migration_v_3_1_0_test extends \phpbb_database_test_case
{
	static protected function setup_extensions()
	{
		return ['rxu/postsmerging'];
	}

	public function getDataSet()
	{
		return new \PHPUnit\DbUnit\DataSet\DefaultDataSet([]);
	}

	/** @var \phpbb\db\driver\driver_interface */
	protected $db;

	/** @var \phpbb\db\tools\tools_interface */
	protected $db_tools;

	/** @var \rxu\postsmerging\migrations\v_3_1_0 */
	protected $migration;

	/** @var string */
	protected $table_prefix;

	protected function setUp(): void
	{
		global $table_prefix, $phpbb_root_path, $phpEx;

		parent::setUp();

		$this->table_prefix = $table_prefix;
		$this->db = $this->new_dbal();
		$this->db_tools = (new \phpbb\db\tools\factory())->get($this->db);
		$this->migration = new \rxu\postsmerging\migrations\v_3_1_0(
			new \phpbb\config\config(['default_lang' => 'en']),
			$this->db,
			$this->db_tools,
			$phpbb_root_path,
			$phpEx,
			$table_prefix
		);

		$this->delete_config_text(['postsmerging_separators', 'postsmerging_separator_text']);
	}

	protected function tearDown(): void
	{
		$this->delete_config_text(['postsmerging_separators', 'postsmerging_separator_text']);

		parent::tearDown();
	}

	public function test_add_separators_config_is_idempotent()
	{
		$this->assertTrue($this->migration->add_separators_config());
		$this->assertSame('{}', $this->get_config_text('postsmerging_separators'));

		$this->set_config_text('postsmerging_separators', '{"en":"custom"}');
		$this->assertTrue($this->migration->add_separators_config());
		$this->assertSame('{"en":"custom"}', $this->get_config_text('postsmerging_separators'));
	}

	public function test_migrate_legacy_separator()
	{
		$this->set_config_text('postsmerging_separators', '{}');
		$this->set_config_text('postsmerging_separator_text', 'Legacy separator');
		$this->migration->migrate_legacy_separator();
		$this->assertSame(['en' => 'Legacy separator'], $this->get_separator_map());

		$this->set_config_text('postsmerging_separators', '{}');
		$this->set_config_text('postsmerging_separator_text', '{L_MERGE_SEPARATOR}');
		$this->migration->migrate_legacy_separator();
		$this->assertSame([], $this->get_separator_map());

		$this->set_config_text('postsmerging_separators', '{}');
		$this->set_config_text('postsmerging_separator_text', '');
		$this->migration->migrate_legacy_separator();
		$this->assertSame(['en' => null], $this->get_separator_map());

		$this->set_config_text('postsmerging_separators', '{"de":"custom"}');
		$this->delete_config_text(['postsmerging_separator_text']);
		$this->migration->migrate_legacy_separator();
		$this->assertSame(['de' => 'custom'], $this->get_separator_map());

		$this->set_config_text('postsmerging_separators', '{}');
		$this->set_config_text('postsmerging_separator_text', 'Добавлено спустя %s:');
		$this->migration->migrate_legacy_separator();
		$this->assertSame(['en' => 'Добавлено спустя {TIME}:'], $this->get_separator_map());

		$this->set_config_text('postsmerging_separators', '{}');
		$this->set_config_text('postsmerging_separator_text', '100%% done %s %%s');
		$this->migration->migrate_legacy_separator();
		$this->assertSame(['en' => '100% done {TIME} %s'], $this->get_separator_map());

		$legacy = 'Legacy / separator';
		$this->set_config_text('postsmerging_separators', '{}');
		$this->set_config_text('postsmerging_separator_text', $legacy);
		$this->migration->migrate_legacy_separator();
		$raw = (string) $this->get_config_text('postsmerging_separators');
		$this->assertStringNotContainsString('\\/', $raw);
		$this->assertSame(['en' => $legacy], $this->get_separator_map());

		// Check non-ASCII escaping without relying on the database encoding.
		$legacy = "Разделитель / separator";
		$encode_map = new \ReflectionMethod($this->migration, 'encode_map');
		$encode_map->setAccessible(true);
		$raw = $encode_map->invoke($this->migration, ['en' => $legacy]);
		$this->assertStringContainsString('\\u0420', $raw);
		$this->assertStringNotContainsString('Разделитель', $raw);
		$this->assertStringNotContainsString('\\/', $raw);
		$this->assertSame(['en' => $legacy], json_decode($raw, true));
	}

	public function test_restore_legacy_separator()
	{
		$this->set_config_text('postsmerging_separators', '{"en":"Custom"}');
		$this->migration->restore_legacy_separator();
		$this->assertSame('Custom', $this->get_config_text('postsmerging_separator_text'));

		$this->set_config_text('postsmerging_separators', '{"en":null}');
		$this->migration->restore_legacy_separator();
		$this->assertSame('', $this->get_config_text('postsmerging_separator_text'));

		$this->set_config_text('postsmerging_separators', '{}');
		$this->migration->restore_legacy_separator();
		$this->assertSame('{L_MERGE_SEPARATOR}', $this->get_config_text('postsmerging_separator_text'));
	}

	public function test_remove_separators_config()
	{
		$this->set_config_text('postsmerging_separators', '{"en":"Custom"}');
		$this->migration->remove_separators_config();
		$this->assertNull($this->get_config_text('postsmerging_separators'));
	}

	protected function get_separator_map()
	{
		$map = json_decode((string) $this->get_config_text('postsmerging_separators'), true);

		return is_array($map) ? $map : [];
	}

	protected function get_config_text($name)
	{
		$sql = 'SELECT config_value
			FROM ' . CONFIG_TEXT_TABLE . "
			WHERE config_name = '" . $this->db->sql_escape($name) . "'";
		$result = $this->db->sql_query_limit($sql, 1);
		$value = $this->db->sql_fetchfield('config_value');
		$this->db->sql_freeresult($result);

		return ($value === false) ? null : (string) $value;
	}

	protected function set_config_text($name, $value)
	{
		$this->delete_config_text([$name]);

		$sql = 'INSERT INTO ' . CONFIG_TEXT_TABLE . ' ' . $this->db->sql_build_array('INSERT', [
			'config_name'	=> $name,
			'config_value'	=> $value,
		]);
		$this->db->sql_query($sql);
	}

	protected function delete_config_text(array $names)
	{
		$sql = 'DELETE FROM ' . CONFIG_TEXT_TABLE . '
			WHERE ' . $this->db->sql_in_set('config_name', $names);
		$this->db->sql_query($sql);
	}
}
