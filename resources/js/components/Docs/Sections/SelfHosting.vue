<script setup lang="ts">
import CodeBlock from '@/components/Docs/CodeBlock.vue';
</script>

<template>
  <h2 id="self-hosting">Self-hosting</h2>
  <p>
    Hookify is open source. To use your own instance, point the CLI at it. The dashboard of an
    instance adds <code>HOOKIFY_API</code> to the commands it shows automatically, based on its
    <code>APP_URL</code>.
  </p>
  <CodeBlock
    code="HOOKIFY_TOKEN=hk_live_... HOOKIFY_API=https://your-hookify-instance/api/v1 npx hookify-cli sync"
  />
  <p>
    The server reports why it rejects a token. An instance that doesn't (older versions) is treated
    as “token not recognized”: hooks are kept, and a deleted project's hooks are not removed
    automatically.
  </p>
  <p>
    <code>configs</code> needs an instance that provides <code>/api/v1/configs</code>. Against an
    older one it fails with “Configs request failed: 404” and changes nothing;
    <code>sync</code> keeps working.
  </p>
  <p>
    Only point <code>HOOKIFY_API</code> at a server you trust: the server decides which commands the
    generated hooks run on your machine. See the
    <a href="https://github.com/BarneyMayerson/hookify" target="_blank" rel="noopener"
      >main repository</a
    >
    for how to run an instance.
  </p>
</template>
