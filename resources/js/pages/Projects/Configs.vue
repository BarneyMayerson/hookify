<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ArrowLeft } from '@lucide/vue';

import ConfigEditor from '@/components/Projects/ConfigEditor.vue';
import { dashboard } from '@/routes';
import { index as projectsIndex, show as projectsShow } from '@/routes/projects';
import type { ProjectConfigItem } from '@/types/project';

const props = defineProps<{
  project: { id: number; name: string };
  configs: ProjectConfigItem[];
  maxBytes: number;
}>();

defineOptions({
  // Receives the page props; no reference to local setup() variables.
  layout: (props: { project: { id: number; name: string } }) => ({
    breadcrumbs: [
      { title: 'Dashboard', href: dashboard().url },
      { title: 'Projects', href: projectsIndex().url },
      { title: 'Settings', href: projectsShow(props.project.id).url },
      { title: 'Configs' },
    ],
  }),
});
</script>

<template>
  <Head :title="`Configs · ${project.name}`" />

  <div class="mx-auto w-full max-w-7xl space-y-8 p-6">
    <header class="space-y-1">
      <Link
        :href="projectsShow(project.id).url"
        class="text-muted-foreground hover:text-foreground inline-flex items-center gap-1 text-xs font-medium transition-colors"
      >
        <ArrowLeft class="h-3.5 w-3.5" />
        Back to settings
      </Link>
      <h1 class="pt-3 text-xl font-semibold">Shared configs</h1>
      <p class="text-muted-foreground text-sm">
        Published configs are written into every repository by
        <code class="font-mono">hookify configs</code>. Do not put secrets or tokens here.
      </p>
    </header>

    <ConfigEditor
      v-for="config in configs"
      :key="config.tool"
      :project-id="project.id"
      :config="config"
      :max-bytes="maxBytes"
    />
  </div>
</template>
