<script setup lang="ts">
import CodeBlock from '@/components/Docs/CodeBlock.vue';
import { useDocsNavigation } from '@/composables/useDocsNavigation';
import { login } from '@/routes';

const goTo = useDocsNavigation();
</script>

<template>
  <h2 id="getting-started">Getting started</h2>
  <ol>
    <li>Sign in at <a :href="login().url">hookify.to</a> with your GitHub account.</li>
    <li>
      Create a project. Hookify shows its token <strong>once</strong>, together with the command to
      run.
    </li>
    <li>Open the project's <strong>Settings</strong> and enable the checks you need.</li>
    <li>Run the command in the root of your repository:</li>
  </ol>
  <CodeBlock code="HOOKIFY_TOKEN=hk_live_... npx hookify-cli sync" />
  <p>
    Hooks live in each clone's <code>.git/hooks</code>, so every developer runs
    <code>sync</code> once in their own clone, and again after the checks change in the dashboard.
  </p>
  <p>
    To share tool configs such as <code>pint.json</code> or <code>phpstan.neon</code> as well, see
    <a href="#configs" @click.prevent="goTo('configs')">configs</a>.
  </p>
</template>
