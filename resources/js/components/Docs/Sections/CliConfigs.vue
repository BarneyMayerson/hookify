<script setup lang="ts">
import CodeBlock from '@/components/Docs/CodeBlock.vue';

// Keep the output examples in sync with what hookify-cli really prints.
const configsOutput = `Hookify · configs
✔ pint.json r1 is up to date
✔ phpstan.neon r1 is up to date

Configs are in sync.`;
</script>

<template>
  <h3 id="configs">configs</h3>
  <p>
    Fetches the tool configs published for your project and writes them into the root of your
    repository: <code>pint.json</code>, <code>phpstan.neon</code>, <code>.oxlintrc.json</code> and
    <code>.gitleaks.toml</code>. It is a separate command on purpose: <code>sync</code> only manages
    hooks, while <code>configs</code> changes files that git tracks. Nothing is staged or committed
    for you, so review the diff and commit it yourself. Available since hookify-cli 0.4.0.
  </p>
  <CodeBlock code="HOOKIFY_TOKEN=hk_live_... npx hookify-cli configs" />
  <CodeBlock :code="configsOutput" />
  <p>
    <code>r1</code> is the revision number: it grows every time you publish a change in the
    dashboard. Every file is compared with the project's current revision and with all earlier ones,
    so no state is kept locally and the result is the same for every teammate and in CI. Line
    endings are ignored.
  </p>
  <table>
    <thead>
      <tr>
        <th>Local file</th>
        <th>What happens</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td>Missing</td>
        <td>Created.</td>
      </tr>
      <tr>
        <td>Identical to the current revision</td>
        <td>Left alone.</td>
      </tr>
      <tr>
        <td>An unmodified older revision</td>
        <td>Updated.</td>
      </tr>
      <tr>
        <td>Anything else (edited by hand, or not from Hookify)</td>
        <td>Reported as having local changes and <strong>skipped</strong>.</td>
      </tr>
    </tbody>
  </table>
  <ul>
    <li>
      <code>--force</code> overwrites a file with local changes, after copying the old version to
      <code>.git/hookify/backups/&lt;timestamp&gt;/</code>. That folder is inside <code>.git</code>,
      so backups never show up in <code>git status</code>.
    </li>
    <li>
      <code>--check</code> writes nothing and exits with an error if any config is missing, outdated
      or changed locally. Use it in CI to catch configs that drifted.
    </li>
    <li>Without <code>--force</code>, it exits with an error when it skipped a file.</li>
    <li>
      Only a fixed list of file names in the repository root can be written. Anything else is
      refused, and then nothing is written at all.
    </li>
    <li>
      Unlike <code>sync</code>, it needs the network: there is no cache to fall back on. A rejected
      token is handled the same way as in <code>sync</code>. It refuses to run in a monorepo.
    </li>
  </ul>
</template>
