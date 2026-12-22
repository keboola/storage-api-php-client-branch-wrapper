# storage-api-php-client-branch-wrapper

PHP library: wrapper of the Storage API PHP client for default and development branches (PHP >= 8.2, PHPUnit 9). This folder in Keboola's monorepo is the source of truth. The public repository `keboola/storage-api-php-client-branch-wrapper` is a read-only copy of it: make changes here. Everything in this folder becomes public, so write nothing internal.

- Run tasks from the monorepo root: `task storage-api-php-client-branch-wrapper:build`, `…:lint`, `…:test`, `…:fix`. They use `docker compose` and need no PHP on the host.
- `test` runs PHPUnit and then Infection (`--min-covered-msi=90`). It needs `TEST_STORAGE_API_TOKEN` (a master token of a Keboola test project) and `TEST_STORAGE_API_URL` (`https://connection.keboola.com`), or `KBC_STACKID` (`connection.keboola.com`) instead of the URL.
- The tests create and delete development branches in that project. One test uses a fixed branch name, so two runs against the same project at the same time fail; CI runs them one by one (`test_lock`).
- `extra.branch-alias` in `composer.json` must be the major of the newest release tag (or one above).
- Do not add a `.github/` folder here: CI runs in the monorepo.
