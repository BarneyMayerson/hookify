<script setup lang="ts">
import CodeBlock from '@/components/Docs/CodeBlock.vue';
</script>

<template>
  <h3 id="migrate-oxfmt">migrate oxfmt</h3>
  <p>
    Migrates a Prettier setup to oxfmt on a new local branch, shows exactly what will be committed,
    and commits only if you confirm. If you decline or a step fails, everything is rolled back.
  </p>
  <CodeBlock code="npx hookify-cli migrate oxfmt" />
  <p>
    It never pushes, never removes Prettier and never reformats your codebase: run
    <code>npx oxfmt</code> yourself and commit that separately. There is no automatic migration for
    ESLint: <code>@oxlint/migrate</code> often produces a large config and skips many rules, and
    <code>analyze</code> will point you at the upstream tool when it is relevant.
  </p>
</template>
