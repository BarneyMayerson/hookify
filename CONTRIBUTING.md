## Adding a check or a stack

Hookify's checks come from one fixed list, `App\Support\ChecksCatalog`. Users switch ready-made
checks on and off; there is deliberately no way to type a custom command. Every command in the
catalog runs on developers' machines at each commit, so a pull request that adds one is a
security-sensitive change and is reviewed as such.

If you are not sure a check fits, open an issue first with the **Add stack** template.

### What a good check looks like

- **A fixed, non-interactive command**, run from the repository root.
- **It only checks.** It must not modify files: use the tool's check mode (`--test`, `--check`).
- **It exits non-zero on failure** and needs no network access. Nothing is downloaded or installed
  while the hook runs, which is why npm tools are run as `npx --no-install <tool>`.
- **It is fast.** Hooks run at every commit.
- **Reviewable on its own.** No shell tricks, pipes into `sh`, or values taken from the
  repository's contents.

### Steps

1. **Add the entry to `ChecksCatalog::all()`** with its label, `ecosystem`, `command`, `tier`, hook
   type and the two flags:
   - `requiresConfig`: the tool needs its own config file in the repository, and fails on the
     first commit without it.
   - `requiresBinary`: it is a standalone binary rather than a composer or npm dependency. Such a
     check must not be `default: true`: on a fresh machine the tool isn't there yet.
2. **A new `ecosystem`?** Today the values are `php`, `js` and `universal`. A new stack also needs
   the value in the catalog's `Check` type, in the TypeScript `Check` type
   (`resources/js/types/project.ts`) and a heading in the grouping on `Projects/Show.vue`.
3. **Add a Pest test** next to the existing catalog tests: the check is listed, belongs to the
   right hook, and appears in the manifest when enabled.
4. **Update the lists in the docs:** the check names in `README.md` and the catalog line on the
   Documentation page.

### The CLI side

For a command of the form `vendor/bin/<tool>`, `npx --no-install <tool>` or a plain binary name,
[hookify-cli](https://github.com/BarneyMayerson/hookify-cli) checks that the tool is installed
before a commit, with no changes needed. Two small things are worth adding there, in a separate
pull request:

- an install hint for the tool: `COMPOSER_PACKAGES`, `NODE_PACKAGES` or `SYSTEM_HINTS` in
  `src/hooks.js`;
- the new command in the command lists of `test/hook-script.test.js` (the `detectTool` table and
  the `sh -n` test), which are marked "keep in sync with `ChecksCatalog`".

Without the hint, a missing tool is still reported, just with a generic message.
