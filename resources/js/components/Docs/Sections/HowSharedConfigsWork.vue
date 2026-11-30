<template>
  <h2 id="how-shared-configs-work">How shared configs work</h2>
  <p>
    The files that can be shared come from a fixed catalog (<code>App\Support\ConfigCatalog</code>):
    a list of tool ids mapped to file names in the repository root. You edit the content, but there
    is no way to choose another name or path. Every publish is stored as an immutable revision with
    a SHA-256 hash, and the
    <code>/api/v1/configs</code> endpoint returns, for each config, its current revision, the hash
    of that revision, the hashes of all earlier ones and the content. The CLI uses those hashes to
    tell an outdated file from one edited by hand. The manifest is not affected, so the installed
    hooks never fetch configs.
  </p>
</template>
