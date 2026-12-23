# Posts merging 3.x changelog

This file lists the user-visible changes in the Posts merging 3.x series. The
3.x series requires **phpBB 3.3.0 or later** and **PHP 7.2 or later**. It
replaces Posts merging 2.x; boards running phpBB 3.1 or 3.2 should stay on 2.x.

## 3.1.3 — 23 December 2026

The first public release of the 3.x series. Compared with 2.1.0:

### New features

- Support for phpBB 3.3 and PHP 8.
- Merged replies go through phpBB's normal post submission, so search indexing,
  read tracking, topic watch and notifications work as they do for a regular
  reply. Because the merged post keeps its original `post_id`, phpBB suppresses
  repeated notifications for users who were already notified about that post;
  new topic/forum watchers and new quote recipients can still receive a
  notification.
- The posting form has a "Do not merge with previous post" option. It is
  shown to users who have both merging permissions.
- The separator can be configured separately for every installed language:
  use the built-in translation, enter a custom template, inherit the separator
  of the board default language, or disable it for that language. The ACP
  shows a live preview.
- Separator templates support the `{TIME}` and `{L_*}` placeholders and a
  literal `\n` for a line break.
- The ACP has a searchable picker for excluded topics (by ID or title) with a
  filter, bulk removal and a clear-all button. The search ignores letter case
  (Unicode case folding on MySQL/MariaDB, PostgreSQL and SQL Server; on SQLite
  non-ASCII letters are not case-folded, so a title containing uppercase
  non-ASCII letters requires an exact-case search, including ASCII letters).
- The excluded forums and topics lists are stored as text, so they are no
  longer limited to 255 characters.
- Administrators only see forums and topics they can read. Exclusions that
  belong to other forums are kept unchanged when the settings are saved.
- The original creation time of a merged post is kept when posts, topics or
  forums are moved, and removed when a post or a forum is deleted.

### Fixes

- Special characters (`&`, `"`, `<`, `>`) in the separator and in the merged
  subject are no longer shown double-escaped in the merged post.
- Long forum and topic names are no longer cut in the middle of an HTML entity
  in the ACP.
- Long merged posts keep their BBCode UID, so search result snippets do not
  expose raw markup.
- `posts.post_created` from 2.x is copied only once, so an interrupted upgrade
  can be resumed safely.
- The extension no longer leaves entries behind when merged posts or forums
  are permanently deleted.

### Upgrading from 2.x

Settings, permissions and the original post dates of 2.x are copied
automatically when 3.x is enabled. See [UPGRADE_2_TO_3.md](UPGRADE_2_TO_3.md)
for the supported upgrade paths and the 2.x cleanup steps.

### Notes

- 3.x uses new setting names (`postsmerging_*`) and permissions
  (`u_posts_merging`, `u_posts_merging_ignore`); the old 2.x names are
  migrated automatically.
- The legacy `posts.post_created` column is dropped by the 2.x purge, not by
  the 3.x migration, so the old data stays available until 2.x is removed.

Versions 3.0.0–3.1.2 were development builds and were never published.
