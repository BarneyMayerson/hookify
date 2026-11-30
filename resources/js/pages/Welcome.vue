<script setup lang="ts">
import { Head } from '@inertiajs/vue3';

import FaqSection from '@/components/Welcome/FaqSection.vue';
import FeaturesSection from '@/components/Welcome/FeaturesSection.vue';
import FinalCta from '@/components/Welcome/FinalCta.vue';
import HeroSection from '@/components/Welcome/HeroSection.vue';
import HowItWorks from '@/components/Welcome/HowItWorks.vue';
import ProblemSolution from '@/components/Welcome/ProblemSolution.vue';
import TerminalDemo from '@/components/Welcome/TerminalDemo.vue';

const description =
  'Hookify keeps Git hooks in one place and syncs them to every developer with a single command. Enforce PHP, JS/TS and universal checks across your team.';
</script>

<template>
  <Head title="GitHooks Hub — Centralized Git Hook Management">
    <meta head-key="description" name="description" :content="description" />
    <meta
      head-key="og:title"
      property="og:title"
      content="Hookify — Centralized Git Hook Management"
    />
    <meta head-key="og:description" property="og:description" :content="description" />
  </Head>

  <div>
    <HeroSection />
    <TerminalDemo />
    <ProblemSolution />
    <HowItWorks />
    <FeaturesSection />
    <FaqSection />
    <FinalCta />
  </div>
</template>
