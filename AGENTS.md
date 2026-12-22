# storage-api-php-client-branch-wrapper

PHP library: wrapper of the Storage API PHP client for default and development branches (PHP >= 8.2, PHPUnit 9). This folder is published to the public repository `keboola/storage-api-php-client-branch-wrapper`, so write nothing internal here.

- Run tasks from the monorepo root: `task storage-api-php-client-branch-wrapper:build`, `…:lint`, `…:test`, `…:fix`. They use `docker compose` and need no PHP on the host.
- `test` runs PHPUnit and then Infection (`--min-covered-msi=90`). It needs `TEST_STORAGE_API_TOKEN` (a master token of a Keboola test project) and `TEST_STORAGE_API_URL` (`https://connection.keboola.com`), or `KBC_STACKID` (`connection.keboola.com`) instead of the URL.
- The tests create and delete development branches in that project. One test uses a fixed branch name, so two runs against the same project at the same time fail; CI runs them one by one (`test_lock`).
- `extra.branch-alias` in `composer.json` must be the major of the newest release tag (or one above).
- The imported `.github/` is deleted; do not bring it back.

## Syncing from the old repository

Only while the old repository is the source of truth. `composer.json` here has `extra.branch-alias`, which the old repository does not have, and `tools/sync/sync-from-repo.sh` refuses a folder that differs from the imported one. So: remove the `branch-alias` block and commit, run the sync, add the block again and commit, all in one PR. `composer.json` has CRLF line endings: keep them, or the file still differs after the block is gone and the sync refuses.
