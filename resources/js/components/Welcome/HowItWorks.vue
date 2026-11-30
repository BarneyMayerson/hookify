<script setup lang="ts">
const steps = [
  {
    title: 'Create a project',
    text: 'Register your repository as a project. Hookify generates a secure API token for it.',
  },
  {
    title: 'Configure rules',
    text: 'Turn on the linters and static checks you need: PHP, JS/TS or universal ones.',
  },
  {
    title: 'Run the CLI sync',
    text: 'Run the command below in your repository. Hooks are installed and kept up to date.',
    code: 'HOOKIFY_TOKEN=<project-token> npx hookify-cli sync',
  },
];
</script>

<template>
  <section class="mx-auto mt-28 max-w-5xl px-6">
    <h2 class="text-2xl font-bold tracking-tight sm:text-3xl">How Hookify works</h2>
    <p class="text-muted-foreground mt-3 max-w-2xl leading-relaxed">
      Keep your local Git hooks synchronized across your entire team in three steps.
    </p>

    <ol class="mt-10 grid gap-4 sm:grid-cols-3">
      <li
        v-for="(step, index) in steps"
        :key="step.title"
        class="bg-card border-border rounded-xl border p-5"
      >
        <div
          class="bg-primary/10 text-primary flex h-8 w-8 items-center justify-center rounded-full text-sm font-bold"
        >
          {{ index + 1 }}
        </div>
        <h3 class="mt-4 font-semibold">{{ step.title }}</h3>
        <p class="text-muted-foreground mt-1.5 text-sm leading-relaxed">{{ step.text }}</p>
        <code
          v-if="step.code"
          class="bg-muted text-foreground mt-3 block overflow-x-auto rounded-md px-3 py-2 font-mono text-xs whitespace-nowrap"
        >
          {{ step.code }}
        </code>
      </li>
    </ol>
  </section>
</template>
