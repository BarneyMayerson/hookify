<script setup lang="ts">
const faq = [
  {
    q: 'What are Git hooks?',
    a: 'Git hooks are scripts that Git runs at certain moments, for example before a commit is created. Teams use them to run linters and static analysis locally, before problems reach code review or CI.',
  },
  {
    q: 'What do I need to run the CLI?',
    a: 'Node.js, so that npx is available. Set HOOKIFY_TOKEN to your project token and run npx hookify-cli sync in the root of your repository.',
  },
  {
    q: 'Which languages are supported?',
    a: 'PHP: Laravel Pint, PHPStan and Mago. JS/TS: oxlint, oxfmt, ESLint and Prettier. Universal: gitleaks for secret scanning and commitlint for commit messages. If a tool you use is missing, open an "Add stack" issue on GitHub.',
  },
  {
    q: 'Do I have to install the tools myself?',
    a: 'Tools that belong to your project (Pint, PHPStan, oxlint, ESLint and the like) come from your own Composer or npm dependencies. gitleaks and Mago are standalone binaries, so they are not enabled by default: install them on your machine first. The hook checks before every commit and tells you exactly what is missing.',
  },
  {
    q: 'Is Hookify open source?',
    a: 'Yes. Hookify is an open source project.',
  },
];
</script>

<template>
  <section class="mx-auto mt-28 max-w-3xl px-6">
    <h2 class="text-2xl font-bold tracking-tight sm:text-3xl">Questions</h2>

    <div class="divide-border border-border mt-8 divide-y border-y">
      <details v-for="item in faq" :key="item.q" class="group py-4">
        <summary
          class="focus-visible:ring-ring flex cursor-pointer list-none items-center justify-between gap-4 rounded font-medium outline-none focus-visible:ring-2"
        >
          {{ item.q }}
          <span
            class="text-muted-foreground text-xl leading-none transition-transform group-open:rotate-45"
            aria-hidden="true"
          >
            +
          </span>
        </summary>
        <p class="text-muted-foreground mt-3 max-w-2xl text-sm leading-relaxed">{{ item.a }}</p>
      </details>
    </div>
  </section>
</template>
