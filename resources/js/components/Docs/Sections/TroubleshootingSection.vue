<script setup lang="ts">
import CodeBlock from '@/components/Docs/CodeBlock.vue';

const missingTool = `✖ oxlint is not installed
  Fix: npm install -D oxlint
  Or disable this check in the Hookify dashboard and run: npx hookify-cli sync`;

const configsSkipped = `Hookify · configs
✔ pint.json r1 is up to date
! phpstan.neon has local changes.
  Skipped. Run with --force to overwrite (a backup is kept).
✖ 1 config skipped because of local changes.
  Review them, then run \`npx hookify-cli configs --force\`.`;

const configsForced = `Hookify · configs
✔ pint.json r1 is up to date
! phpstan.neon had local changes and was overwritten.
  Backup: /path/to/repo/.git/hookify/backups/2026-11-29T07-23-31-990Z/phpstan.neon

Configs are in sync.`;
</script>
<template>
  <h2 id="troubleshooting">Troubleshooting</h2>

  <h3 id="token-no-longer-valid">sync reports a token problem</h3>
  <p>
    The server rejected the token. <code>sync</code> says why, and what happens to your hooks
    depends on the reason:
  </p>
  <ul>
    <li>
      <strong>“This project token was replaced.”</strong> The token was regenerated. Your installed
      hooks keep working, but they won't update. Copy the new token from the project's page, or
      regenerate it again, and run <code>sync</code>.
    </li>
    <li>
      <strong>“This project no longer exists.”</strong> The project was deleted.
      <code>sync</code> removes the hooks it installed and its cache.
    </li>
    <li>
      <strong>“This token is not recognized.”</strong> A typo, or a token from another server (a
      development token used against hookify.to, for example). Your hooks are left alone. Check
      <code>HOOKIFY_TOKEN</code> and <code>HOOKIFY_API</code>.
    </li>
  </ul>

  <h3 id="tool-not-installed">“… is not installed”</h3>
  <p>
    A check's tool is missing in this project, so the commit is stopped before anything runs.
    Install it as the message says, or disable the check in the dashboard and run
    <code>sync</code> again.
  </p>
  <CodeBlock :code="missingTool" />

  <h3 id="configs-skipped">configs says a file has local changes</h3>
  <p>
    The file in your repository matches none of the published revisions, so
    <code>configs</code> left it alone and exited with an error:
  </p>
  <CodeBlock :code="configsSkipped" />
  <p>
    Look at what differs with <code>git diff</code>. If your version should win, publish it in
    <strong>Manage configs</strong>. If the project's version should win, run
    <code>npx hookify-cli configs --force</code>. Your file is copied to
    <code>.git/hookify/backups/</code> first, and the message tells you where:
  </p>
  <CodeBlock :code="configsForced" />

  <h3 id="hooks-do-not-run">The hooks don't run</h3>
  <p>
    Check that <code>core.hooksPath</code> isn't set (<code>git config core.hooksPath</code>), that
    <code>sync</code> was run in this clone, and that the commit wasn't made with
    <code>--no-verify</code>.
  </p>

  <h3 id="wrong-server">sync talks to the wrong server</h3>
  <p>
    Versions before 0.2 used a different default server, and <code>npx</code> may keep an old copy
    in its cache. Run the latest version and check which one you got:
  </p>
  <CodeBlock code="npx hookify-cli@latest --version" />
</template>
