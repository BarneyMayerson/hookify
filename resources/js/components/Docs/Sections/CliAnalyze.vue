<script setup lang="ts">
import CodeBlock from '@/components/Docs/CodeBlock.vue';
</script>

<template>
  <h3 id="analyze">analyze</h3>
  <p>
    Read-only. Reports what ESLint, Prettier and OXC tooling are present, whether anything actually
    runs them, and whether a git hook calls a tool that isn't installed.
  </p>
  <CodeBlock code="npx hookify-cli analyze" />
  <p>
    It never writes files, never installs anything, and never talks to the network. “Probably
    unused” is a prompt to verify, not a verdict.
  </p>
</template>
