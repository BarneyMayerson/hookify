# Changelog

All notable changes to the Hookify web application (the dashboard and the API behind
[hookify.to](https://hookify.to)) are documented here. The command-line client has its own
changelog in [hookify-cli](https://github.com/BarneyMayerson/hookify-cli).

## December 2026

### Added

- **Mago checks.** Three independent secondary PHP checks: `mago lint --staged`, `mago fmt --check`
  and `mago analyze --staged` (ids `mago-lint`, `mago-fmt`, `mago-analyze`). Mago is a standalone
  binary, so they are never enabled by default and the dashboard shows _Needs extra setup_.
  `mago-fmt` and `mago-analyze` are marked as needing a config file: without `mago.toml` the
  formatter checks nothing and the analyzer reports errors for valid code. The hook needs the
  `mago` binary on the `PATH`; the Composer wrapper is not enough. hookify-cli 0.6.0 or later is
  recommended: it gives the install hint and reports a missing tool once even when several checks
  use it. Older clients still run the checks.
- **Documentation page, README and landing page** cover Mago and the checks that need a binary
  on the `PATH`.
- **Shared configs.** The project's Settings page links to a _Shared configs_ page (_Manage
  configs_) where the owner publishes `pint.json`, `phpstan.neon`, `.oxlintrc.json` and
  `.gitleaks.toml` once, so every developer gets the same files with `npx hookify-cli configs`.
  Each publish creates an immutable revision; publishing identical content creates none. Content
  is stored with LF line endings and exactly one trailing newline, `pint.json` must be valid JSON,
  and a config is limited to 64 KB. Removing a config deletes its revision history, and so does
  deleting the project. New tables: `project_configs` and `project_config_revisions`.
- **`GET /api/v1/configs`.** Authenticated with the project token. For each published config, in
  catalog order, it returns the path, the current revision, its hash, the hashes of all earlier
  revisions and the content. The CLI uses the hashes to tell an outdated file from one edited by
  hand. The manifest is unchanged. Needs hookify-cli 0.4.0 or later; older clients are not
  affected.
- **Choose the file name of a shared config.** For a tool that reads several file names the
  _Shared configs_ page has a _File name_ selector, so the file is written under the name your
  repositories already use. The choice is stored in a new `project_configs.path` column, and
  `GET /api/v1/configs` returns it (the default name when none was chosen). Changing only the name
  saves it without a new revision, and the page warns that repositories keep the file under the
  old name. Non-default names need hookify-cli 0.5.0 or later; 0.4.0 refuses them.
- **More names and tools.** PHPStan (`phpstan.neon`, `phpstan.neon.dist`, `phpstan.dist.neon`),
  oxlint (`.oxlintrc.json`, `.oxlintrc.jsonc`), Prettier (`.prettierrc.json`, `.prettierrc`,
  `.prettierrc.yaml`, `.prettierrc.yml`, `.prettierrc.json5`, `.prettierrc.toml`) and commitlint
  (`.commitlintrc.json`, `.commitlintrc`, `.commitlintrc.yaml`, `.commitlintrc.yml`). Only formats
  that tools read as data are offered.
- **Documentation page** covers the file names, the warnings about other config sources and how
  to fix them.

### Changed

- Content is validated as strict JSON by file name: `pint.json`, `.prettierrc.json` and
  `.commitlintrc.json`. The other names are treated as text.

### Security

- `mago.toml` is deliberately not offered as a shared config. A `[extension-hosts.*]` table with a
  `command` makes Mago start that program, so the file is not plain data.
- Shared config file names come from a fixed catalog, so no other file name or path can be
  published or written. Only the owner of a project can publish or remove its configs.
- Configs that are executed as code (`eslint.config.js`, `prettier.config.js`,
  `commitlint.config.js`, `oxlint.config.ts`, `rector.php` and the like) are deliberately not
  offered, because they would run on every developer's machine. A test fails if such a name is
  added to the catalog.
- The chosen file name must belong to the tool; anything else is rejected with a validation
  error and nothing is saved.

## November 2026

### Added

- **Project token regeneration.** The project's Settings page has an _API token_ card with a
  confirmed _Regenerate token_ action. The new token is shown once, and the old one stops working
  immediately. The one-time banner is now a shared component used after creating a project and
  after regenerating a token.
- **Reasons for rejected tokens.** A `401` response from the API now carries a `reason`:
  `invalid_token` (unknown token), `token_revoked` (replaced by a newer one) or `project_deleted`.
  The hashes of replaced and deleted tokens are kept in a new `retired_tokens` table so they can
  be told apart from tokens that never existed. Account deletion retires the tokens of the
  account's projects too. Needs hookify-cli 0.3.0 or later to take effect; older clients keep
  working and treat every `401` as before.
- **Private repositories are opt-in.** The repository picker lists public repositories by
  default. _Include private repositories_ asks GitHub for the broader `repo` scope only when
  pressed, and brings you back to the picker with the full list. Granted scopes are stored in a
  new `users.github_scopes` column, and private repositories are marked in the list.
- **A shared notice for GitHub flow results**, such as a cancelled sign-in or access to private
  repositories not granted. It is neutral and can be dismissed.
- **Documentation page rewrite.** Covers getting started, the CLI commands, configuration,
  tokens, GitHub access, self-hosting, limitations and troubleshooting. It has an _On this page_
  outline that follows the scroll position, stable anchors, and copy buttons on code blocks.
- **New landing page sections:** how it works, a terminal example of `sync` and of a failing
  commit, features, FAQ and a closing call to action.
- **New login page** with what the service does and an explicit note about what Hookify asks
  GitHub for.
- Page descriptions and Open Graph tags, `robots.txt` and `sitemap.xml`.

### Changed

- **Signing in asks GitHub only for `user:email`.** It used to request `repo` on every sign-in.
- **Name and email are refreshed from GitHub on every sign-in**, matching the read-only profile
  page. A hidden GitHub email no longer overwrites a stored address, and an address already
  owned by another account no longer breaks the sign-in.
- **The commands shown in the dashboard omit `HOOKIFY_API`** for hookify.to, because hookify-cli
  0.2.0 and later default to it. Other servers (development, self-hosted) still get it
  automatically from their `APP_URL`.
- The wording about what happens to hooks when a token is replaced or a project is deleted now
  matches hookify-cli 0.3.0: hooks are removed only when the project was deleted.
- The note about checks that need a standalone binary now says the hook reports the missing tool
  and blocks the commit, instead of failing with `command not found`.
- README rewritten for both the live service and local development: `vendor/bin/sail` and
  `key:generate` steps were missing.

### Fixed

- **Repository picker error handling.** A GitHub rate limit used to be reported as an invalid
  token. It now gets its own message (`429`), and other `403` answers suggest approving the app
  for the organization. A GitHub outage or timeout gives a clear error instead of a `500`, a
  revoked token is forgotten, and the dialog offers _Reconnect GitHub_ when needed.
- A response that is not JSON (for example an expired session) no longer shows
  `Unexpected token '<'` in the picker.

### Security

- Sign-in no longer requests access to private repositories. The broader scope is requested only
  on explicit action, and only the owner of a project can link a repository through that flow.
  A different GitHub account than the signed-in one is rejected.
- Regenerating a token revokes the old one at once. A mistyped or outdated token can no longer
  lead to a client removing working hooks: that now happens only for a deleted project.
