<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { ArrowRight } from '@lucide/vue';

import { Button } from '@/components/ui/button';
import { useWelcomeCta } from '@/composables/useWelcomeCta';

const cta = useWelcomeCta();
</script>

<template>
  <section class="mx-auto my-28 max-w-3xl px-6 text-center">
    <h2 class="text-2xl font-bold tracking-tight sm:text-3xl">Set up your first project</h2>
    <p class="text-muted-foreground mx-auto mt-3 max-w-xl leading-relaxed">
      Sign in with GitHub, create a project and run one command in your repository.
    </p>
    <Button as-child size="lg" class="mt-8 shadow-lg">
      <Link :href="cta.href" class="gap-2">
        {{ cta.label }}
        <ArrowRight class="h-4 w-4" aria-hidden="true" />
      </Link>
    </Button>
  </section>
</template>
