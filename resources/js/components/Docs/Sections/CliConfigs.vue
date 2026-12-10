<script setup lang="ts">
import CodeBlock from '@/components/Docs/CodeBlock.vue';

// Keep the output examples in sync with what hookify-cli really prints.
const configsOutput = `Hookify · configs
✔ pint.json r1 is up to date
✔ phpstan.neon r1 is up to date

Configs are in sync.`;

const configsShadowed = `Hookify · configs
✔ pint.json r1 is up to date
✔ phpstan.neon r1 is up to date
! phpstan.neon may not take effect: its tool has another config source.
  Also found: phpstan.neon.dist
  The tool reads only one of them. Remove the others; this command never deletes files.
✖ 1 config may be ignored because of another config of the same tool.
  Remove the extra files, then run \`npx hookify-cli configs --check\`.`;
</script>

<template>
  <h3 id="configs">configs</h3>
  <p>
    Fetches the tool configs published for your project and writes them into the root of your
    repository. It is a separate command on purpose: <code>sync</code> only manages hooks, while
    <code>configs</code> changes files that git tracks. Nothing is staged or committed for you, so
    review the diff and commit it yourself. Available since hookify-cli 0.4.0; choosing the file
    name, Prettier and commitlint configs and the warnings about other config sources need 0.5.0.
  </p>
  <CodeBlock code="HOOKIFY_TOKEN=hk_live_... npx hookify-cli configs" />
  <CodeBlock :code="configsOutput" />
  <p>
    <code>r1</code> is the revision number: it grows every time you publish a change in the
    dashboard.
  </p>

  <p>Which tools and file names are supported:</p>
  <table>
    <thead>
      <tr>
        <th>Tool</th>
        <th>File names</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td>Pint</td>
        <td><code>pint.json</code></td>
      </tr>
      <tr>
        <td>PHPStan</td>
        <td>
          <code>phpstan.neon</code>, <code>phpstan.neon.dist</code>,
          <code>phpstan.dist.neon</code>
        </td>
      </tr>
      <tr>
        <td>oxlint</td>
        <td><code>.oxlintrc.json</code>, <code>.oxlintrc.jsonc</code></td>
      </tr>
      <tr>
        <td>gitleaks</td>
        <td><code>.gitleaks.toml</code></td>
      </tr>
      <tr>
        <td>Prettier</td>
        <td>
          <code>.prettierrc.json</code>, <code>.prettierrc</code>, <code>.prettierrc.yaml</code>,
          <code>.prettierrc.yml</code>, <code>.prettierrc.json5</code>,
          <code>.prettierrc.toml</code>
        </td>
      </tr>
      <tr>
        <td>commitlint</td>
        <td>
          <code>.commitlintrc.json</code>, <code>.commitlintrc</code>,
          <code>.commitlintrc.yaml</code>, <code>.commitlintrc.yml</code>
        </td>
      </tr>
    </tbody>
  </table>
  <p>
    When a tool reads several file names, the project owner picks the one your repositories use in
    the dashboard, and the file is written under that name. Only formats that tools read as data are
    offered. Configs that are executed as code (<code>eslint.config.js</code>,
    <code>prettier.config.js</code>, <code>commitlint.config.js</code>,
    <code>oxlint.config.ts</code> and the like) are deliberately not supported: they would run on
    every developer's machine. <code>mago.toml</code> is not offered either, although it is plain
    TOML: it can declare programs for Mago to start (<code>extension-hosts</code>), which is the
    same risk.
  </p>

  <p>
    Every file is compared with the project's current revision and with all earlier ones, so no
    state is kept locally and the result is the same for every teammate and in CI. Line endings and
    the number of trailing newlines are ignored.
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

  <p>
    A tool reads only one config, so <code>configs</code> also looks for other sources of the same
    tool next to the file it manages, and warns about them:
  </p>
  <ul>
    <li>
      another file name of the same tool in the repository root (for example
      <code>phpstan.neon</code> next to <code>phpstan.neon.dist</code>: PHPStan takes
      <code>phpstan.neon</code> first);
    </li>
    <li>
      for Prettier, a <code>"prettier"</code> key in <code>package.json</code>, which takes
      precedence over every <code>.prettierrc</code> file;
    </li>
    <li>
      for gitleaks, the <code>GITLEAKS_CONFIG</code> or
      <code>GITLEAKS_CONFIG_TOML</code> environment variable, which overrides
      <code>.gitleaks.toml</code>.
    </li>
  </ul>
  <CodeBlock :code="configsShadowed" />
  <p>
    The managed file is still written, but the command exits with an error (with
    <code>--check</code> too), because the shared config may not take effect. It never deletes
    anything: remove the extra source yourself. This is also what you will see after the project
    owner switches to another file name, because the old file stays in your repository.
  </p>
  <p>
    A tool this version of the CLI does not know (a newer server may offer more) is skipped with a
    hint to update. The other configs are still applied, and the command exits with an error.
  </p>

  <ul>
    <li>
      <code>--force</code> overwrites a file with local changes, after copying the old version to
      <code>.git/hookify/backups/&lt;timestamp&gt;/</code>. That folder is inside <code>.git</code>,
      so backups never show up in <code>git status</code>.
    </li>
    <li>
      <code>--check</code> writes nothing and exits with an error if any config is missing,
      outdated, changed locally or shadowed by another config of the same tool. Use it in CI to
      catch configs that drifted.
    </li>
    <li>
      Without <code>--force</code>, it exits with an error when it skipped a file, found a shadowing
      config or met an unknown tool.
    </li>
    <li>
      Only the file names listed above, in the repository root, can be written, and each only for
      its own tool. If the server sends any other name for a tool the CLI knows, it is refused, and
      then nothing is written at all.
    </li>
    <li>
      Unlike <code>sync</code>, it needs the network: there is no cache to fall back on. A rejected
      token is handled the same way as in <code>sync</code>. It refuses to run in a monorepo.
    </li>
  </ul>
</template>
