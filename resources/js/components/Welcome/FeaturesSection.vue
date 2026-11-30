<script setup lang="ts">
import { KeyRound, RefreshCw, ShieldCheck, Users } from '@lucide/vue';

const features = [
  {
    icon: ShieldCheck,
    title: 'Checks by stack',
    text: 'Enable PHP, JS/TS or universal linters and static checks per project, not per machine.',
  },
  {
    icon: RefreshCw,
    title: 'Update once, sync everywhere',
    text: 'Change a rule in Hookify, and each developer gets it on their next sync.',
  },
  {
    icon: KeyRound,
    title: 'A token per project',
    text: 'The CLI authenticates with the project token, so your configuration stays private to your team.',
  },
  {
    icon: Users,
    title: 'No manual onboarding',
    text: 'A new developer clones the repository, runs one command and has the team hooks installed.',
  },
];
</script>

<template>
  <section class="mx-auto mt-28 max-w-5xl px-6">
    <h2 class="text-2xl font-bold tracking-tight sm:text-3xl">
      Built for teams that share a codebase
    </h2>

    <dl class="mt-10 grid gap-x-10 gap-y-8 sm:grid-cols-2">
      <div v-for="feature in features" :key="feature.title" class="flex gap-4">
        <div
          class="bg-primary/10 text-primary flex h-10 w-10 shrink-0 items-center justify-center rounded-lg"
        >
          <component :is="feature.icon" class="h-5 w-5" aria-hidden="true" />
        </div>
        <div>
          <dt class="font-semibold">{{ feature.title }}</dt>
          <dd class="text-muted-foreground mt-1 text-sm leading-relaxed">{{ feature.text }}</dd>
        </div>
      </div>
    </dl>
  </section>
</template>
