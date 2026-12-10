<script setup lang="ts">
import CliAnalyze from '@/components/Docs/Sections/CliAnalyze.vue';
import CliBinaryChecks from '@/components/Docs/Sections/CliBinaryChecks.vue';
import CliConfigs from '@/components/Docs/Sections/CliConfigs.vue';
import CliConfiguration from '@/components/Docs/Sections/CliConfiguration.vue';
import CliMigrate from '@/components/Docs/Sections/CliMigrate.vue';
import CliSync from '@/components/Docs/Sections/CliSync.vue';
</script>

<template>
  <h2 id="cli">CLI</h2>
  <p>
    The CLI is a separate, open source package:
    <a href="https://github.com/BarneyMayerson/hookify-cli" target="_blank" rel="noopener"
      >hookify-cli</a
    >. There is nothing to install: run it with <code>npx</code>. With
    <code>npm install -g hookify-cli</code> the command is also available as <code>hookify</code>.
  </p>

  <CliSync />
  <CliBinaryChecks />
  <CliConfigs />
  <CliConfiguration />
  <CliAnalyze />
  <CliMigrate />
</template>
