<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { ref } from 'vue';

import OnThisPage from '@/components/Docs/OnThisPage.vue';
import CliSection from '@/components/Docs/Sections/CliSection.vue';
import GettingStarted from '@/components/Docs/Sections/GettingStarted.vue';
import GithubAccess from '@/components/Docs/Sections/GithubAccess.vue';
import HowChecksWork from '@/components/Docs/Sections/HowChecksWork.vue';
import HowSharedConfigsWork from '@/components/Docs/Sections/HowSharedConfigsWork.vue';
import KnownLimitations from '@/components/Docs/Sections/KnownLimitations.vue';
import ProjectsAndTokens from '@/components/Docs/Sections/ProjectsAndTokens.vue';
import RequirementsSection from '@/components/Docs/Sections/RequirementsSection.vue';
import SecuritySection from '@/components/Docs/Sections/SecuritySection.vue';
import SelfHosting from '@/components/Docs/Sections/SelfHosting.vue';
import SharedConfigs from '@/components/Docs/Sections/SharedConfigs.vue';
import TroubleshootingSection from '@/components/Docs/Sections/TroubleshootingSection.vue';
import { provideDocsNavigation } from '@/composables/useDocsNavigation';
import { useTableOfContents } from '@/composables/useTableOfContents';

defineOptions({
  layout: {
    breadcrumbs: [
      {
        title: 'Home',
        href: '/',
      },
      {
        title: 'Documentation',
        href: '/docs',
      },
    ],
  },
});

const description =
  'How to set up Hookify: create a project, pick checks, sync Git hooks with one command, share tool configs, and keep everything up to date across your team.';

const article = ref<HTMLElement | null>(null);
const { items, activeId, goTo } = useTableOfContents(article);

// Sections use goTo for in-page links.
provideDocsNavigation(goTo);
</script>

<template>
  <Head title="Documentation">
    <meta head-key="description" name="description" :content="description" />
    <meta head-key="og:title" property="og:title" content="Hookify documentation" />
    <meta head-key="og:description" property="og:description" :content="description" />
  </Head>

  <div class="mx-auto max-w-5xl px-6 py-10">
    <!-- On small screens the outline is a collapsible block above the article -->
    <details class="border-border mb-8 rounded-lg border px-4 py-3 xl:hidden">
      <summary class="cursor-pointer text-sm font-semibold uppercase">On this page</summary>
      <div class="mt-3">
        <OnThisPage :items :active-id @navigate="goTo" />
      </div>
    </details>

    <div class="xl:grid xl:grid-cols-[minmax(0,1fr)_15rem] xl:gap-12">
      <article
        ref="article"
        class="prose prose-neutral dark:prose-invert prose-headings:scroll-mt-8 max-w-none min-w-0"
      >
        <h1>Documentation</h1>

        <p>
          Hookify keeps Git hooks in one place and syncs them to every developer on your team. You
          pick checks from a fixed catalog in the dashboard, and a single CLI command writes the
          matching hooks into each repository.
        </p>

        <GettingStarted />
        <CliSection />
        <ProjectsAndTokens />
        <GithubAccess />
        <HowChecksWork />
        <SharedConfigs />
        <HowSharedConfigsWork />
        <SelfHosting />
        <KnownLimitations />
        <TroubleshootingSection />
        <SecuritySection />
        <RequirementsSection />
      </article>

      <aside class="hidden xl:block">
        <div class="sticky top-8 max-h-[calc(100vh-4rem)] overflow-y-auto pb-8">
          <OnThisPage :items :active-id @navigate="goTo" />
        </div>
      </aside>
    </div>
  </div>
</template>
