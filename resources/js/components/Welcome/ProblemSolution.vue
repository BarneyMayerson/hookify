<script setup lang="ts">
import { Check, X } from '@lucide/vue';

const before = [
  'Hook scripts are copied between machines by hand.',
  'New teammates skip the setup and nobody notices.',
  'Changing a rule means asking everyone to update.',
];

const after = [
  'Rules live in one project on Hookify.',
  'One command installs or updates the hooks.',
  'Every developer runs the same checks.',
];
</script>

<template>
  <section class="mx-auto mt-28 max-w-5xl px-6">
    <div class="max-w-2xl">
      <h2 class="text-2xl font-bold tracking-tight sm:text-3xl">
        Git hooks only work when everyone has them
      </h2>
      <p class="text-muted-foreground mt-3 leading-relaxed">
        Hooks live on each developer's machine, not in the repository history. Without a shared way
        to distribute them, quality checks depend on who remembered to set them up.
      </p>
    </div>

    <div class="mt-10 grid gap-6 md:grid-cols-2">
      <div class="border-border rounded-xl border p-6">
        <h3 class="text-muted-foreground font-semibold">Without Hookify</h3>
        <ul class="mt-4 space-y-3">
          <li v-for="item in before" :key="item" class="text-muted-foreground flex gap-3 text-sm">
            <X class="text-muted-foreground/70 mt-0.5 h-4 w-4 shrink-0" aria-hidden="true" />
            {{ item }}
          </li>
        </ul>
      </div>
      <div class="border-primary/40 bg-primary/5 rounded-xl border p-6">
        <h3 class="text-primary font-semibold">With Hookify</h3>
        <ul class="mt-4 space-y-3">
          <li v-for="item in after" :key="item" class="flex gap-3 text-sm">
            <Check class="text-primary mt-0.5 h-4 w-4 shrink-0" aria-hidden="true" />
            {{ item }}
          </li>
        </ul>
      </div>
    </div>
  </section>
</template>
