# Changelog

All notable changes to the Hookify web application (the dashboard and the API behind
[hookify.to](https://hookify.to)) are documented here. The command-line client has its own
changelog in [hookify-cli](https://github.com/BarneyMayerson/hookify-cli).

The format follows [Keep a Changelog](https://keepachangelog.com/en/1.1.0/). The application is
deployed continuously and has no version numbers, so entries are grouped by the month they went
live. Add a line under **Unreleased** in the same commit as the change, and move it under a dated
heading when it is deployed.

## Unreleased

## December 2026

### Added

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

### Security

- Shared config file names come from a fixed catalog, so no other file name or path can be
  published or written. Only the owner of a project can publish or remove its configs.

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
