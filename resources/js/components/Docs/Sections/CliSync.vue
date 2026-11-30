<script setup lang="ts">
import CodeBlock from '@/components/Docs/CodeBlock.vue';
import { useDocsNavigation } from '@/composables/useDocsNavigation';

// Keep the output examples in sync with what hookify-cli really prints.
// Separate constants rather than one object: vue-tsc reports a bogus
// "Property 'value' does not exist" for an object used in this template.
const syncOutput = `Hookify · my-project
✔ Config fetched from hookify.to
✔ pre-commit hook installed (3 checks)
  • pint
  • phpstan
  • oxfmt

1 hook active.`;

const hookFailure = `✔ pint
✖ phpstan
   ------ ------------------------------
    Line   app/Foo.php
   ------ ------------------------------
    12     Undefined variable: $user

phpstan failed. Commit aborted.`;

const goTo = useDocsNavigation();
</script>

<template>
  <h3 id="sync">sync</h3>
  <p>
    Fetches the project's current configuration and writes the matching hooks into
    <code>.git/hooks</code>.
  </p>
  <CodeBlock :code="syncOutput" />
  <ul>
    <li>
      Writes only the hook types that have checks enabled, and removes a hook again when you disable
      all of its checks.
    </li>
    <li>
      Never overwrites a hook it doesn't own. A foreign hook (Husky, for example) is backed up to
      <code>pre-commit.backup.&lt;timestamp&gt;</code> first.
    </li>
    <li>
      Works offline: if the API can't be reached, it uses the last cached configuration and says so.
    </li>
    <li>
      Tells apart why a token is rejected. It removes the hooks it installed only when the project
      was deleted; a replaced or unrecognized token leaves them alone. See
      <a href="#token-no-longer-valid" @click.prevent="goTo('token-no-longer-valid')"
        >troubleshooting</a
      >.
    </li>
    <li>Refuses to run in a monorepo.</li>
  </ul>

  <h3 id="hooks-on-commit">What the hook does on commit</h3>
  <p>The installed hooks are plain shell scripts. On every commit they:</p>
  <ol>
    <li>
      Check that every tool is installed, before running anything, and report all the missing ones
      at once.
    </li>
    <li>Run the checks one by one and stop at the first failure.</li>
    <li>
      Stay quiet when a check passes: one line per check, with the time if it took a second or more.
      A failing check shows its own output.
    </li>
  </ol>
  <CodeBlock :code="hookFailure" />
  <p>To skip the hooks for a single commit, use <code>git commit --no-verify</code>.</p>
</template>
