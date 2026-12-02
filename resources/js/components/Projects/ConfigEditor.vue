<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import { AlertTriangle } from '@lucide/vue';
import { computed, watch } from 'vue';

import { destroy, update } from '@/routes/projects/configs';
import type { ProjectConfigItem } from '@/types/project';

const props = defineProps<{
  projectId: number;
  config: ProjectConfigItem;
  maxBytes: number;
}>();

const form = useForm({ content: props.config.content, path: props.config.path });
const removal = useForm({});

const isPublished = computed(() => props.config.revision !== null);
const hasChoice = computed(() => props.config.paths.length > 1);

// Repositories that already got the file under the old name keep it.
const isRenamed = computed(() => isPublished.value && form.path !== props.config.path);
const isContentChanged = computed(() => form.content !== props.config.content);

const submitLabel = computed(() => {
  if (!isPublished.value) {
    return 'Publish';
  }

  return isContentChanged.value ? 'Publish new revision' : 'Save file name';
});

// The server limit is in bytes, not characters.
const byteLength = computed(() => new TextEncoder().encode(form.content).length);
const isTooLarge = computed(() => byteLength.value > props.maxBytes);

// The server normalizes content (LF endings, one trailing newline) and may change the name;
// follow it so the form is not reported as changed right after saving.
watch([() => props.config.content, () => props.config.path], ([content, path]) => {
  // defaults() without arguments snapshots the current values and clears isDirty. Passing values
  // to it would leave isDirty stale when they already equal what is in the form.
  form.content = content;
  form.path = path;
  form.defaults();
});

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
      <h2 class="font-mono text-sm font-semibold">{{ form.path }}</h2>
      <span class="text-xs text-neutral-500">
        {{ isPublished ? `Revision ${config.revision}` : 'Not published' }}
      </span>
    </header>

    <form @submit.prevent="save">
      <div v-if="hasChoice" class="mb-3">
        <label
          :for="`config-${config.tool}-path`"
          class="mb-1 block text-xs font-medium text-neutral-500"
        >
          File name
        </label>
        <select
          :id="`config-${config.tool}-path`"
          v-model="form.path"
          class="rounded-md border border-neutral-300 bg-transparent px-2 py-1.5 font-mono text-sm dark:border-neutral-700 dark:bg-neutral-900"
          :class="{ 'border-red-500 dark:border-red-500': form.errors.path }"
          :aria-invalid="form.errors.path ? 'true' : undefined"
        >
          <option v-for="name in config.paths" :key="name" :value="name">{{ name }}</option>
        </select>
        <p class="mt-1 text-xs text-neutral-500">
          Pick the name your repositories already use. The file is written to the repository root
          under this name.
        </p>
        <p v-if="form.errors.path" class="mt-1 text-sm text-red-600">{{ form.errors.path }}</p>

        <div
          v-if="isRenamed"
          class="mt-2 flex items-start gap-1.5 rounded-md border border-amber-500/20 bg-amber-500/10 p-2 text-xs text-amber-700 dark:text-amber-300"
        >
          <AlertTriangle class="mt-0.5 h-3.5 w-3.5 shrink-0 text-amber-600 dark:text-amber-400" />
          <p class="leading-normal">
            Repositories that already have <code class="font-mono">{{ config.path }}</code> keep it,
            and the tool may read it instead of the new file. Delete the old file by hand after
            running <code class="font-mono">npx hookify-cli configs</code>; the command never
            deletes files, but it will point out the leftover.
          </p>
        </div>
      </div>

      <label class="sr-only" :for="`config-${config.tool}`">{{ form.path }}</label>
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
          {{ submitLabel }}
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
