# Posts merging extension for the phpBB 3.3 Forum Software package.
# Allows to merge current post with previous if the former is by same author.

## Installation

Copy the extension to phpBB/ext/rxu/postsmerging

Go to "ACP" > "Customise" > "Extensions" and enable the "Posts merging" extension.

If you are upgrading from Posts merging 2.x, follow [UPGRADE_2_TO_3.md](UPGRADE_2_TO_3.md).

## Configuration

The ACP module has two tabs:

* **Settings** — merging interval, excluded forums and excluded topics.
* **Separator** — the separator inserted between merged posts.

The separator can be configured for each installed language. A language without
its own separator uses the separator of the board default language. The default
value is `{L_MERGE_SEPARATOR}`, which is replaced with the translated separator
from the language pack of the user who posts the merged message.

The following placeholders are supported in the separator template:

* `{TIME}` — time elapsed since the previous post;
* `{L_STRING_NAME}` — a language string, e.g. `{L_WROTE}`.

Changes apply only to posts merged after saving. Already merged posts are not
modified.

## Changelog

See [CHANGELOG 3.x.md](<CHANGELOG 3.x.md>) for the user-visible changes in the
3.x series.

## License

[GPLv2](license.txt)
