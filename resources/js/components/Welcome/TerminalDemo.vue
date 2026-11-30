<script setup lang="ts">
import { Terminal } from '@lucide/vue';

type TerminalLine =
  | { kind: 'command' | 'heading' | 'ok' | 'fail' | 'item' | 'output' | 'plain'; text: string }
  | { kind: 'blank' };

// Mirrors the real output of `hookify-cli sync` and of the generated pre-commit
// hook. The failing phpstan output is illustrative. Keep it in sync with the CLI.
const terminalLines: TerminalLine[] = [
  { kind: 'command', text: 'HOOKIFY_TOKEN=<project-token> npx hookify-cli sync' },
  { kind: 'heading', text: 'Hookify · my-project' },
  { kind: 'ok', text: 'Config fetched from hookify.to' },
  { kind: 'ok', text: 'pre-commit hook installed (3 checks)' },
  { kind: 'item', text: 'pint' },
  { kind: 'item', text: 'phpstan' },
  { kind: 'item', text: 'oxfmt' },
  { kind: 'blank' },
  { kind: 'plain', text: '1 hook active.' },
  { kind: 'blank' },
  { kind: 'command', text: 'git commit -m "Add login form"' },
  { kind: 'ok', text: 'pint' },
  { kind: 'fail', text: 'phpstan' },
  { kind: 'output', text: 'Line 12  Undefined variable: $user' },
  { kind: 'blank' },
  { kind: 'plain', text: 'phpstan failed. Commit aborted.' },
];
</script>

<template>
  <section class="mx-auto mt-16 max-w-2xl px-6" aria-label="Example of running the Hookify CLI">
    <div class="overflow-hidden rounded-xl border border-zinc-800 bg-zinc-950 shadow-2xl">
      <div
        class="flex items-center gap-2 border-b border-zinc-800 px-4 py-2.5 text-xs text-zinc-400"
      >
        <Terminal class="h-3.5 w-3.5" aria-hidden="true" />
        my-project
      </div>
      <div class="overflow-x-auto p-5 text-left font-mono text-sm leading-relaxed whitespace-pre">
        <template v-for="(line, index) in terminalLines" :key="index">
          <div v-if="line.kind === 'blank'" class="h-4" aria-hidden="true"></div>

          <p v-else-if="line.kind === 'command'" class="text-zinc-100">
            <span class="mr-2 text-violet-400 select-none">$</span>{{ line.text }}
          </p>

          <p v-else-if="line.kind === 'heading'" class="font-semibold text-zinc-100">
            {{ line.text }}
          </p>

          <p v-else-if="line.kind === 'ok'" class="text-zinc-300">
            <span class="mr-2 text-emerald-400 select-none">✔</span>{{ line.text }}
          </p>

          <p v-else-if="line.kind === 'fail'" class="text-zinc-300">
            <span class="mr-2 text-red-400 select-none">✖</span>{{ line.text }}
          </p>

          <p v-else-if="line.kind === 'item'" class="pl-4 text-zinc-300">
            <span class="mr-2 text-zinc-600 select-none">•</span>{{ line.text }}
          </p>

          <p v-else-if="line.kind === 'output'" class="pl-4 text-zinc-500">{{ line.text }}</p>

          <p v-else class="text-zinc-300">{{ line.text }}</p>
        </template>
      </div>
    </div>
  </section>
</template>
