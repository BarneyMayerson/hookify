<script setup lang="ts">
import CodeBlock from '@/components/Docs/CodeBlock.vue';

const missingBinary = `✖ mago is not installed
  Fix: install Mago and pin its version (https://mago.carthage.software/latest/en/guide/installation/); the mago binary must be on your PATH
  Or disable this check in the Hookify dashboard and run: npx hookify-cli sync

Commit aborted.`;
</script>

<template>
  <h3 id="binary-checks">Checks that need a binary on your PATH</h3>
  <p>
    Most checks run a tool that belongs to your project (<code>vendor/bin/pint</code>,
    <code>node_modules/.bin/oxlint</code>). Two kinds are standalone binaries that you install on
    the machine: gitleaks and Mago. They are never enabled by default, because on a fresh machine
    the binary is not there yet, and the dashboard marks them as needing extra setup. The hook looks
    for the binary before it runs anything, and reports a missing one once, however many checks use
    it:
  </p>
  <CodeBlock :code="missingBinary" />
  <p>
    Mago comes as three independent checks that share one <code>mago.toml</code>. They need
    hookify-cli 0.6.0 or later for the install hint:
  </p>
  <table>
    <thead>
      <tr>
        <th>Check</th>
        <th>Runs</th>
        <th>Good to know</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td><code>mago-lint</code></td>
        <td><code>mago lint --staged</code></td>
        <td>
          Staged files only. What fails the commit is set by
          <code>minimum-fail-level</code> in <code>mago.toml</code> (errors by default, so warnings
          do not block).
        </td>
      </tr>
      <tr>
        <td><code>mago-fmt</code></td>
        <td><code>mago fmt --check</code></td>
        <td>
          The configured source paths, not only staged files, so an unformatted file that is already
          in the repository blocks every commit. Without <code>mago.toml</code> it checks nothing.
        </td>
      </tr>
      <tr>
        <td><code>mago-analyze</code></td>
        <td><code>mago analyze --staged</code></td>
        <td>
          Needs a <code>mago.toml</code> with source paths, otherwise it reports errors for valid
          code.
        </td>
      </tr>
    </tbody>
  </table>
  <ul>
    <li>
      Install the binary, pin its version and keep it on your <code>PATH</code>. The Composer
      package (<code>vendor/bin/mago</code>) is not enough: it is not on the <code>PATH</code>, and
      its wrapper downloads the binary on its first run, which must not happen in the middle of a
      commit.
    </li>
    <li>
      Mago's formatter has its own rules, not Pint's. Enable only one of them: code that satisfies
      one can fail the other, and both only check, they never reformat anything.
    </li>
  </ul>
</template>
