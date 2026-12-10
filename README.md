# Hookify

Open source web app that keeps Git hooks in one place and syncs them to every developer on your team. Live at **[hookify.to](https://hookify.to)**.

Hookify lets a team pick pre-commit and commit-msg checks from a fixed catalog (Laravel Pint, PHPStan, Mago, OXC — oxlint/oxfmt, ESLint/Prettier, gitleaks, commitlint) in a visual constructor, then keeps every repository's local hooks in sync with a single CLI command. It can also share the tool configs those checks need (`pint.json`, `phpstan.neon` and a few more), so every repository uses the same ones. No more copy-pasting shell scripts or config files between projects or watching them drift between teammates.

This is the web/API half of the project. The CLI client lives in [hookify-cli](https://github.com/BarneyMayerson/hookify-cli) ([npm](https://www.npmjs.com/package/hookify-cli)).

## How it works

1. Sign in with GitHub and create a project. Hookify generates a project token and shows it **once**.
2. Open the project's settings and enable the checks you need.
3. In your repository, run the command shown after creation:

```bash
HOOKIFY_TOKEN=hk_live_... npx hookify-cli sync
```

The CLI fetches the project's configuration and writes the matching `pre-commit` and `commit-msg` hooks into `.git/hooks`. Change the checks in the dashboard, run `sync` again, and every developer gets the same setup. The dashboard shows when each project last synced.

Shared tool configs work the same way. Publish them once under the project's settings (**Manage configs**), choose the file name your repositories use when a tool reads several, and each developer writes them into their repository with `npx hookify-cli configs`. The CLI compares every file with the published revisions, skips files that were edited by hand, backs up anything it overwrites and warns when another config of the same tool could take precedence; see the [hookify-cli docs](https://github.com/BarneyMayerson/hookify-cli) for the flags.

## Why

Setting up pre-commit hooks by hand — linting, formatting, secret scanning, commit message conventions — is fiddly to configure correctly and easy to let rot across a team's repositories. Hookify centralizes the configuration in one place and lets a CLI pull the current setup into any repo's `.git/hooks` on demand.

## Stack

- Laravel 13 · PHP 8.5 · MySQL 8.4
- Inertia.js · Vue 3 (Composition API, `<script setup>`) · TypeScript · Tailwind CSS
- Auth via GitHub OAuth only (no passwords)
- Pest for tests, PHPStan for static analysis, [vite-plus](https://github.com/voidzero-dev/vite-plus) (oxlint/oxfmt) for linting and formatting

## How checks work

`App\Support\ChecksCatalog` is the single source of truth for every available check: its command, which hook type it belongs to (`pre-commit` or `commit-msg`), and whether it needs something the project doesn't ship with (a config file, or an external binary like `gitleaks`). Users toggle ready-made checks on and off; there is deliberately no way to enter a custom command.

A project's enabled checks live in `project_rules`. The `/api/v1/manifest` endpoint, authenticated with the project token, turns them into a versioned JSON manifest (`schema_version`) that the CLI consumes to write the actual hook files. A CLI that doesn't know the manifest's schema version refuses to use it.

Some tools are standalone binaries rather than Composer or npm dependencies (gitleaks, Mago). Their entries have `requiresBinary`: they are never enabled by default, because on a fresh machine the binary is not there yet, and the dashboard marks them as needing extra setup. Mago is three independent checks that share one `mago.toml`: `mago-lint` (`mago lint --staged`), `mago-fmt` (`mago fmt --check`) and `mago-analyze` (`mago analyze --staged`). The commands come from the official pre-commit recipe and were checked against a real binary: `fmt --check` cannot be combined with `--staged`, so it covers the configured source paths, and without `mago.toml` the formatter checks nothing and the analyzer reports errors for valid code, which is why those two are marked `requiresConfig`. The hook needs `mago` on the `PATH`, not the Composer wrapper, which downloads its binary on the first run.

## How shared configs work

`App\Support\ConfigCatalog` is the single source of truth for the files that can be shared: for each tool id, the file names the tool reads in the repository root, each with the format used to validate it (`pint.json`; `phpstan.neon`, `phpstan.neon.dist` or `phpstan.dist.neon`; `.oxlintrc.json` or `.oxlintrc.jsonc`; `.gitleaks.toml`; the `.prettierrc*` and `.commitlintrc*` variants that are plain JSON, YAML or TOML). The first name of a tool is its default.

Only formats that tools read as data are listed. A config that is executed as code (`eslint.config.js`, `prettier.config.js`, `oxlint.config.ts`, `rector.php`) must never be added, and a test guards that. The owner edits the content and, for a tool with several names, picks one of the listed names per project; the choice is stored in `project_configs.path`. There is no way to enter another name or path. hookify-cli carries its own copy of the table, because it never trusts the server for what it may write, so the two must change together; both repositories pin the table in a test. A project that picks a non-default name needs hookify-cli 0.5.0 or later. `mago.toml` is deliberately not in the catalog although it is plain TOML: a `[extension-hosts.*]` table with a `command` makes Mago start that program, which was verified against a real binary. Offering it would need a real TOML parser and an allowlist of keys on the server.

Every publish creates an immutable revision in `project_config_revisions`; `project_configs` holds the current revision number. Publishing identical content creates nothing new. Content is stored with LF line endings and exactly one trailing newline, and each revision keeps a SHA-256 hash of it.

The `/api/v1/configs` endpoint, authenticated with the project token like the manifest, returns for each config its file name, current revision, the hash of that revision, the hashes of all earlier revisions and the content. The CLI uses the hashes to tell an outdated file from one edited by hand, so it needs no state of its own and works the same for every teammate and in CI. The manifest is not affected, so the hooks themselves never fetch configs.

## Local development

```bash
git clone https://github.com/BarneyMayerson/hookify.git
cd hookify
cp .env.example .env
composer install            # no local PHP? see "Installing Composer dependencies" in the Laravel Sail docs
vendor/bin/sail up -d
vendor/bin/sail artisan key:generate
vendor/bin/sail artisan migrate
vendor/bin/sail npm install
vendor/bin/sail npm run dev
```

The examples below use `sail` as a shorthand for `vendor/bin/sail`.

You'll need a GitHub OAuth App with its callback URL set to `{APP_URL}/auth/github/callback`, and `GITHUB_CLIENT_ID` / `GITHUB_CLIENT_SECRET` in `.env`. Use a separate OAuth App for each environment; GitHub allows only one callback URL per app.

```bash
sail artisan test            # Pest
sail bin phpstan analyse     # static analysis
```

### Trying the CLI against your local instance

The dashboard builds the command from `APP_URL`, so set it to the address you actually use. For any host other than hookify.to the command includes `HOOKIFY_API` automatically:

```bash
HOOKIFY_TOKEN=hk_live_... HOOKIFY_API=http://localhost/api/v1 npx hookify-cli sync
```

If your local instance uses a certificate from a private CA (for example `mkcert`), add `NODE_EXTRA_CA_CERTS="$(mkcert -CAROOT)/rootCA.pem"`.

## Production

Hookify needs PHP 8.5, MySQL 8.4 and a reverse proxy that terminates TLS. A few things to get right:

- Set `APP_URL` to the public HTTPS URL. The dashboard builds the CLI commands and the OAuth callback from it.
- Trust the proxy so Laravel sees the original scheme and client IP (`$middleware->trustProxies(at: '*')` in `bootstrap/app.php` when the app is only reachable through your proxy).
- Run `php artisan migrate --force` on every deploy and keep `APP_DEBUG=false`.
- Provide `APP_KEY`, the `DB_*` settings and the GitHub OAuth credentials through the environment.

A production `Dockerfile` is included as a starting point.

## Security

- Project tokens are stored only as a hash (plus a short prefix for display). The full token is shown once, right after the project is created, and cannot be recovered.
- If you lose a project token, regenerate it in the project settings; the old one stops working immediately.
- Hook commands come only from the fixed catalog, never from user input. A project's name is the only free text that ends up in a generated hook, and the CLI sanitizes it.
- The hooks run commands on developers' machines at every commit, so the manifest endpoint is a sensitive surface. If you run your own instance, keep it up to date and behind HTTPS.
- Shared configs: file names come only from the fixed catalog, which lists data formats only (never a config that is executed as code, and not `mago.toml`, which can start programs), and the CLI refuses any other name for a tool, but the file contents are free text written by the project's owner and delivered to developers' machines. Some tools can load extra code through their config (PHPStan, for example), so only point the CLI at an instance you trust. Only the owner can publish or remove configs, the CLI never overwrites local changes without `--force` (and keeps a backup when it does), and nothing is committed for you. The dashboard warns against storing secrets in configs.
- Sign-in requests only the GitHub scope `user:email`. Listing your private repositories needs the broader `repo` scope, because GitHub OAuth Apps have no read-only scope for them. Hookify asks for it only when you press "Include private repositories" in the repository picker, and uses it only to list your repositories.
- Your GitHub access token is stored encrypted and is never sent to the browser. Hookify also records which scopes GitHub actually granted, and forgets a token as soon as GitHub rejects it. You can revoke the access at any time in your GitHub settings under Applications.

Please report vulnerabilities privately through GitHub's [security advisories](https://github.com/BarneyMayerson/hookify/security/advisories/new) rather than in a public issue.

## Status

Early and actively developed. See the open issues for what's next. Not affiliated with GitHub.

## License

MIT, see [LICENSE](LICENSE).
