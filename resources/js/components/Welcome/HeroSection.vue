<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { ArrowRight } from '@lucide/vue';

import { Button } from '@/components/ui/button';
import { useWelcomeCta } from '@/composables/useWelcomeCta';

const cta = useWelcomeCta();
</script>

<template>
  <section class="mx-auto flex max-w-4xl flex-col items-center px-6 pt-20 text-center">
    <div
      class="border-border bg-muted text-muted-foreground mb-8 inline-flex items-center gap-2 rounded-full border px-3 py-1 text-xs font-medium"
    >
      <span
        class="bg-primary flex h-2 w-2 animate-pulse rounded-full motion-reduce:animate-none"
      ></span>
      Open Source SaaS
    </div>

    <h1 class="mb-6 text-4xl leading-[1.15] font-extrabold tracking-tight sm:text-6xl">
      Centralize & Sync Your <br class="hidden sm:inline" />
      <span
        class="bg-linear-to-r from-indigo-500 via-violet-500 to-purple-500 bg-clip-text text-transparent dark:from-indigo-400 dark:via-violet-400 dark:to-purple-400"
      >
        Git Hooks Across Teams
      </span>
    </h1>

    <p class="text-muted-foreground mb-10 max-w-2xl text-lg leading-relaxed">
      Manage, enforce, and distribute repository hooks seamlessly. Keep code quality standards
      consistent without manual developer setup.
    </p>

    <Button as-child size="lg" class="shadow-lg">
      <Link :href="cta.href" class="gap-2">
        {{ cta.label }}
        <ArrowRight class="h-4 w-4" aria-hidden="true" />
      </Link>
    </Button>
  </section>
</template>
