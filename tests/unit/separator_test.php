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

class separator_test extends \phpbb_test_case
{
	/**
	 * Create a separator service.
	 *
	 * @param array                                        $map          Separator map
	 * @param array                                        $config       Config values
	 * @param \phpbb\db\driver\driver_interface|null       $db           DBAL object
	 * @param \phpbb\language\language_file_loader|null    $loader       Language loader
	 * @param \phpbb\config\db_text|null                   $config_text  Config text object
	 *
	 * @return \rxu\postsmerging\core\separator
	 */
	protected function get_separator(array $map = [], array $config = [], $db = null, $loader = null, $config_text = null)
	{
		$config = new \phpbb\config\config(array_merge([
			'default_lang'	=> 'en',
		], $config));

		if ($config_text === null)
		{
			$config_text = $this->createMock(\phpbb\config\db_text::class);
			$config_text->method('get')
				->with('postsmerging_separators')
				->willReturn(json_encode((object) $map, JSON_UNESCAPED_SLASHES));
		}

		$db = $db ?: $this->createMock(\phpbb\db\driver\driver_interface::class);
		$loader = $loader ?: $this->createMock(\phpbb\language\language_file_loader::class);

		return new \rxu\postsmerging\core\separator($config, $config_text, $db, $loader);
	}

	/**
	 * Create a language mock with the extension time strings.
	 *
	 * @return \phpbb\language\language|\PHPUnit\Framework\MockObject\MockObject
	 */
	protected function get_language()
	{
		$language = $this->createMock(\phpbb\language\language::class);
		$language->method('lang')
			->willReturnCallback(function ($key, $value = null)
			{
				switch ($key)
				{
					case 'D_YEAR':
						return $value . ' years';
					case 'D_MON':
						return $value . ' months';
					case 'D_MDAY':
						return $value . ' days';
					case 'D_HOURS':
						return $value . ' hours';
					case 'D_MINUTES':
						return $value . ' minutes';
					case 'D_SECONDS':
						return ($value === 0) ? 'less than a second' : $value . ' seconds';
					case 'TEST':
						return 'Test';
					default:
						return $key;
				}
			});

		return $language;
	}

	public function get_template_data()
	{
		return [
			['en', ['en' => 'custom'], 'en', 'custom'],
			['de', ['en' => 'custom'], 'en', 'custom'],
			['de', ['de' => null], 'en', ''],
			['de', ['de' => ''], 'en', ''],
			['en', ['en' => ''], 'en', '{L_MERGE_SEPARATOR}'],
			['de', [], 'en', '{L_MERGE_SEPARATOR}'],
			['en', ['en' => 'custom'], 'de', 'custom'],
			['fr', ['en' => 'custom'], 'de', '{L_MERGE_SEPARATOR}'],
		];
	}

	/**
	 * @dataProvider get_template_data
	 */
	public function test_get_template($lang_iso, $map, $default_lang, $expected)
	{
		$separator = $this->get_separator($map, ['default_lang' => $default_lang]);

		$this->assertSame($expected, $separator->get_template($lang_iso));
	}

	public function get_state_data()
	{
		return [
			['en', [], 'builtin'],
			['en', ['en' => 'custom'], 'custom'],
			['en', ['en' => null], 'none'],
			['en', ['en' => ''], 'builtin'],
			['en', ['en' => '{L_MERGE_SEPARATOR}'], 'builtin'],
			['de', [], 'builtin'],
			['de', ['de' => 'custom'], 'custom'],
			['de', ['de' => null], 'none'],
			['de', ['de' => ''], 'none'],
			['de', ['de' => '{L_MERGE_SEPARATOR}'], 'builtin'],
			['de', ['en' => 'custom'], 'inherit'],
			['de', ['en' => '{L_MERGE_SEPARATOR}'], 'builtin'],
			['de', ['en' => ''], 'builtin'],
		];
	}

	/**
	 * @dataProvider get_state_data
	 */
	public function test_get_state($lang_iso, $map, $expected)
	{
		$separator = $this->get_separator($map);

		$this->assertSame($expected, $separator->get_state($lang_iso));
	}

	public function test_format_time()
	{
		$separator = $this->get_separator();
		$language = $this->get_language();

		$this->assertSame('less than a second', $separator->format_time(new \DateInterval('PT0S'), $language));
		$this->assertSame('1 seconds', $separator->format_time(new \DateInterval('PT1S'), $language));
		$this->assertSame('3 hours 17 minutes 56 seconds', $separator->format_time(new \DateInterval('PT3H17M56S'), $language));
		$this->assertSame('1 years 2 months 3 days 4 hours 5 minutes 6 seconds', $separator->format_time(new \DateInterval('P1Y2M3DT4H5M6S'), $language));
	}

	public function test_render()
	{
		$separator = $this->get_separator();
		$language = $this->get_language();

		$this->assertSame(
			"Test Test\n3 hours 17 minutes 56 seconds",
			$separator->render('Test {L_TEST}\n{TIME}', new \DateInterval('PT3H17M56S'), $language, 'en')
		);
	}

	public function test_render_merge_separator_fallback()
	{
		$language = $this->get_language();
		$language->method('is_set')
			->with('MERGE_SEPARATOR')
			->willReturn(false);

		$loader = $this->createMock(\phpbb\language\language_file_loader::class);
		$loader->method('load_extension')
			->willReturnCallback(function ($extension, $component, $locale, &$lang)
			{
				if (in_array('en', (array) $locale, true))
				{
					$lang['MERGE_SEPARATOR'] = 'Built-in separator';
				}
			});

		$separator = $this->get_separator([], [], null, $loader);

		$this->assertSame(
			'Built-in separator',
			$separator->render('{L_MERGE_SEPARATOR}', new \DateInterval('PT0S'), $language, 'de')
		);
	}

	public function test_save_map()
	{
		$map = ['en' => "Merged \u{1F389} / test", 'de' => null];

		$config_text = $this->createMock(\phpbb\config\db_text::class);
		$config_text->expects($this->once())
			->method('set')
			->with(
				'postsmerging_separators',
				$this->callback(function ($json) use ($map)
				{
					return strpos($json, '\\ud83c\\udf89') !== false
						&& strpos($json, '/ test') !== false
						&& json_decode($json, true) === $map;
				})
			);

		$separator = $this->get_separator([], [], null, null, $config_text);
		$separator->save_map($map);
	}

	public function test_get_effective_language()
	{
		$db = $this->createMock(\phpbb\db\driver\driver_interface::class);
		$db->method('sql_query')->willReturn('result');
		$db->method('sql_fetchrow')
			->willReturnOnConsecutiveCalls(
				['lang_iso' => 'en', 'lang_local_name' => 'English', 'lang_english_name' => 'English'],
				['lang_iso' => 'de', 'lang_local_name' => 'Deutsch', 'lang_english_name' => 'German'],
				false
			);

		$separator = $this->get_separator([], [], $db);

		$language = $this->createMock(\phpbb\language\language::class);
		$language->method('get_used_language')->willReturn('de');
		$this->assertSame('de', $separator->get_effective_language($language));

		$language = $this->createMock(\phpbb\language\language::class);
		$language->method('get_used_language')->willReturn('fr');
		$this->assertSame('en', $separator->get_effective_language($language));
	}
}
