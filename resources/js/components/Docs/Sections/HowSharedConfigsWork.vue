<template>
  <h2 id="how-shared-configs-work">How shared configs work</h2>
  <p>
    The files that can be shared come from a fixed catalog (<code>App\Support\ConfigCatalog</code>):
    for each tool, the file names it reads in the repository root. Only formats that tools read as
    data are listed, never a config that is executed as code. For a tool with several names the
    owner picks one per project, but there is no way to enter another name or path. Every publish is
    stored as an immutable revision with a SHA-256 hash, and the
    <code>/api/v1/configs</code> endpoint returns, for each config, its file name, current revision,
    the hash of that revision, the hashes of all earlier ones and the content. The CLI uses those
    hashes to tell an outdated file from one edited by hand. It keeps its own copy of the allowed
    names and refuses anything else, because it never trusts the server for what it may write. The
    manifest is not affected, so the installed hooks never fetch configs.
  </p>
</template>
