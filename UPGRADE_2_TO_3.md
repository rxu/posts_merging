# Upgrading Posts merging 2.x to 3.x

Posts merging 3.x targets **phpBB 3.3.x**.

The recommended end state is: **only Posts merging 3.x is installed**. Keeping
Posts merging 2.x enabled forever is not supported. The 2.x extension must be
removed with the normal **Delete data** (purge) action after the 3.x migration
has copied the data it needs.

There are two supported upgrade paths:

* **Path A (recommended): migrate first, purge 2.x afterwards.**
  Preserves the original creation time of posts merged by 2.x, the extension
  settings and custom permission assignments.
* **Path B: purge 2.x first, then install 3.x from scratch.**
  Simpler, but settings and custom permissions must be configured again, and
  original creation times are lost unless they are exported manually.

> **Windows, macOS and other case-insensitive filesystems:** use **Path B**.
> There `ext/rxu/PostsMerging` and `ext/rxu/postsmerging` are the same
> directory, so uploading 3.x replaces the 2.x files. The 2.x purge in Path A
> can then no longer run, and the old settings, permissions, module and
> `posts.post_created` values remain. Path A is only supported on
> case-sensitive filesystems such as Linux. If you need to keep the 2.x
> settings and dates on a case-insensitive filesystem, perform the upgrade on
> a Linux copy of the board or export the data manually as described in
> Path B step 1.

## Before you start

1. Back up the database and the `ext/rxu` directory.
2. Check that you can run a maintenance window. The 2.x purge drops
   `posts.post_created`, which can rebuild the `posts` table on some database
   servers (most notably on MySQL/MariaDB and SQLite). On large boards this can
   take a long time.
3. If you use a case-insensitive filesystem (for example Windows or macOS),
   remember that `ext/rxu/PostsMerging` and `ext/rxu/postsmerging` refer to
   the same directory. Do not use Path A there; see the note above.

## Path A: migrate first, purge 2.x afterwards

### 1. Disable 2.x, do not purge it

Disable Posts merging 2.x in ACP, but **do not use Delete data** and do not
delete its files yet. The 2.x migration classes are needed later for the purge.

### 2. Upload and enable 3.x

Upload Posts merging 3.x to `ext/rxu/postsmerging` and enable it.

The 3.x migration performs the following:

* creates the new `postsmerging` table;
* creates the new settings (`postsmerging_*`), copying the old values when
  present;
* copies the old separator text (`posts_merging_separator_text`) into the
  `postsmerging_separators` JSON map, converting the 2.x printf placeholders
  (`%s` → `{TIME}`, `%%` → `%`); an empty 2.x separator is kept as "no
  separator";
* adds the new permissions (`u_posts_merging`, `u_posts_merging_ignore`) and
  copies role, group and user ACL assignments from the old permissions
  (`u_postsmerging`, `u_postsmerging_ignore`);
* copies `posts.post_created` values into `postsmerging` in small batches;
* records the topic and forum of every merged post, so the stored dates are
  cleaned up when posts or forums are moved or deleted, and removes entries
  whose posts no longer exist.

The migration intentionally does **not**:

* drop `posts.post_created`;
* create an index on `post_created`;
* delete old 2.x settings, modules or permissions.

The legacy column is left in place until the 2.x purge. This keeps the old data
available if the migration is interrupted or if you need to roll back.

### 3. Verify the migration

Run these checks before purging 2.x:

```sql
-- Number of legacy merged posts
SELECT COUNT(*) FROM phpbb_posts WHERE post_created > 0;

-- This query must return 0
SELECT COUNT(*)
FROM phpbb_posts p
LEFT JOIN phpbb_postsmerging pm ON pm.post_id = p.post_id
WHERE p.post_created > 0
  AND pm.post_id IS NULL;
```

Then check in the browser:

* old merged posts show their original creation time;
* the ACP module opens and shows the imported settings;
* users and groups still have the expected merge / ignore permissions;
* a new reply within the merge interval is merged as expected.

### 4. Purge 2.x

Use ACP > Customise > Extensions > Posts merging 2.x > **Delete data**.

This removes the 2.x settings, ACP module, permissions and finally drops
`posts.post_created`. It also removes the 2.x record from the extensions table.

> **Large boards:** this step runs `ALTER TABLE ... DROP COLUMN post_created`.
> On MySQL/MariaDB and SQLite this may rebuild the `posts` table. Run it during
> maintenance, with a backup, and monitor replication if applicable.

Do not drop `posts.post_created` in the 3.x migration. The 2.x purge is the
expected owner of that operation and dropping it twice can make the old purge
fail.

### 5. Remove 2.x files

After the purge has completed successfully, remove the old 2.x files
(`ext/rxu/PostsMerging` or the equivalent directory). Clear the board cache.

### 6. Final state

* only `rxu/postsmerging` is enabled;
* old 2.x settings/permissions/modules are gone;
* the new `postsmerging` table contains the legacy creation times;
* `posts.post_created` has been dropped by the 2.x purge.

## Path B: purge 2.x first, install 3.x from scratch

Use this path only if you do not need the old settings, custom permissions or
the original creation time of old merged posts.

### 1. Export the original creation times (optional)

If you want to keep the original dates of old merged posts, export them before
purging 2.x.

For MySQL, MariaDB, PostgreSQL and SQLite:

```sql
CREATE TABLE phpbb_postsmerging_legacy AS
SELECT post_id, post_created
FROM phpbb_posts
WHERE post_created > 0;
```

For SQL Server:

```sql
SELECT post_id, post_created
INTO phpbb_postsmerging_legacy
FROM phpbb_posts
WHERE post_created > 0;
```

### 2. Purge 2.x

Use ACP > Customise > Extensions > Posts merging 2.x > **Delete data**, then
remove the 2.x files.

This drops `posts.post_created`.

### 3. Install 3.x

Upload and enable Posts merging 3.x. Configure the interval, excluded forums,
excluded topics, separator and permissions again.

### 4. Import the original creation times (optional)

If you exported them in step 1, import them together with the topic and forum
of each post. Posts merging 3.x uses `topic_id` and `forum_id` to keep the
stored dates in sync and to remove them when posts or forums are deleted, so a
plain `post_id`/`post_created` insert leaves entries that 3.x cannot clean up.

```sql
INSERT INTO phpbb_postsmerging (post_id, post_created, topic_id, forum_id)
SELECT pm.post_id, pm.post_created, p.topic_id, p.forum_id
FROM phpbb_postsmerging_legacy pm
INNER JOIN phpbb_posts p ON p.post_id = pm.post_id;

DROP TABLE phpbb_postsmerging_legacy;
```

The inner join skips legacy entries for posts that were deleted after the
export. Replace the `phpbb_` prefix if your board uses another one.

Clear the board cache afterwards.

## Identifier changes

| 2.x | 3.x |
| --- | --- |
| `merge_interval` | `postsmerging_interval` |
| `merge_no_forums` | `postsmerging_excluded_forums` |
| `merge_no_topics` | `postsmerging_excluded_topics` |
| `posts_merging_separator_text` | `postsmerging_separators` (JSON map) |
| `u_postsmerging` | `u_posts_merging` |
| `u_postsmerging_ignore` | `u_posts_merging_ignore` |
| `ACP_POSTS_MERGING` | `ACP_POSTS_MERGING_SETTINGS` |

## Notes for developers and beta users

* Do not upgrade directly from a 3.0.0-dev build that used the old identifiers
  (`merge_interval`, `u_postsmerging`, `ACP_POSTS_MERGING`). The 3.0.1 migration
  creates the new identifiers, but the old ACP module, settings and permissions
  from such a build may remain behind. Purge that build or reinstall 3.x.
* `posts.post_created` is deliberately kept until the 2.x purge. Do not remove
  it in a 3.x migration.
* Do not create an index on `posts.post_created` for the migration. Building
  the index costs more than one sequential scan, and the index disappears with
  the column anyway.
* The copy of `posts.post_created` is resumable. If the migration is
  interrupted, run it again; already copied post IDs are skipped.

## Rollback

If the 3.x migration or the ACP checks fail before the 2.x purge:

1. disable 3.x;
2. re-enable 2.x (its files, settings, permissions and the
   `posts.post_created` column are still present);
3. investigate the error before trying again.

After the 2.x purge has completed, rolling back to 2.x is no longer possible
without restoring a backup.
