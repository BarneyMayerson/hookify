<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import { computed, watch } from 'vue';

import { destroy, update } from '@/routes/projects/configs';
import type { ProjectConfigItem } from '@/types/project';

const props = defineProps<{
  projectId: number;
  config: ProjectConfigItem;
  maxBytes: number;
}>();

const form = useForm({ content: props.config.content });
const removal = useForm({});

const isPublished = computed(() => props.config.revision !== null);

// The server limit is in bytes, not characters.
const byteLength = computed(() => new TextEncoder().encode(form.content).length);
const isTooLarge = computed(() => byteLength.value > props.maxBytes);

// The server normalizes content (LF endings, one trailing newline); follow it
// so the form is not reported as changed right after saving.
watch(
  () => props.config.content,
  (content) => {
    form.defaults({ content });
    form.reset();
  },
);

function save(): void {
  form.put(update({ project: props.projectId, tool: props.config.tool }).url, {
    preserveScroll: true,
    onSuccess: () => form.defaults(),
  });
}

function remove(): void {
  if (!window.confirm(`Remove ${props.config.path} from this project?`)) {
    return;
  }

  removal.delete(destroy({ project: props.projectId, tool: props.config.tool }).url, {
    preserveScroll: true,
  });
}
</script>

<template>
  <section class="rounded-lg border border-neutral-200 p-4 dark:border-neutral-800">
    <header class="mb-3 flex items-center justify-between gap-3">
      <h2 class="font-mono text-sm font-semibold">{{ config.path }}</h2>
      <span class="text-xs text-neutral-500">
        {{ isPublished ? `Revision ${config.revision}` : 'Not published' }}
      </span>
    </header>

    <form @submit.prevent="save">
      <label class="sr-only" :for="`config-${config.tool}`">{{ config.path }}</label>
      <textarea
        :id="`config-${config.tool}`"
        v-model="form.content"
        rows="12"
        spellcheck="false"
        autocomplete="off"
        class="w-full rounded-md border border-neutral-300 bg-transparent p-3 font-mono text-sm dark:border-neutral-700"
        :class="{ 'border-red-500 dark:border-red-500': form.errors.content }"
        :aria-invalid="form.errors.content ? 'true' : undefined"
        :aria-describedby="form.errors.content ? `config-${config.tool}-error` : undefined"
      />

      <p
        v-if="form.errors.content"
        :id="`config-${config.tool}-error`"
        class="mt-1 text-sm text-red-600"
      >
        {{ form.errors.content }}
      </p>

      <div class="mt-3 flex flex-wrap items-center gap-3">
        <button
          type="submit"
          class="rounded-md bg-neutral-900 px-3 py-1.5 text-sm text-white disabled:opacity-50 dark:bg-neutral-100 dark:text-neutral-900"
          :disabled="form.processing || !form.isDirty || isTooLarge"
        >
          {{ isPublished ? 'Publish new revision' : 'Publish' }}
        </button>

        <button
          v-if="isPublished"
          type="button"
          class="rounded-md border border-neutral-300 px-3 py-1.5 text-sm disabled:opacity-50 dark:border-neutral-700"
          :disabled="removal.processing"
          @click="remove"
        >
          Remove
        </button>

        <span v-if="form.recentlySuccessful" class="text-sm text-green-600">Saved</span>

        <span class="ml-auto text-xs" :class="isTooLarge ? 'text-red-600' : 'text-neutral-500'">
          {{ byteLength }} / {{ maxBytes }} bytes
        </span>
      </div>
    </form>
  </section>
</template>
