<template>
  <h2 id="security">Security</h2>
  <ul>
    <li>Project tokens are shown once and stored only as a hash.</li>
    <li>
      Hook commands come only from the fixed catalog, never from user input. Check ids and tool
      names are validated before they are placed into a hook, and project names are sanitized.
    </li>
    <li>
      Generated hook scripts never contact Hookify. Only <code>sync</code> and
      <code>configs</code> talk to the API.
    </li>
    <li>
      Shared config file names come from a fixed catalog that lists data formats only, never a
      config that is executed as code such as <code>eslint.config.js</code>, and the CLI refuses any
      other name for a tool. The content is still free text written by the project's owner, and some
      tools can load extra code through their config. The CLI never overwrites local changes without
      <code>--force</code> and never commits anything, so read the diff before you do.
    </li>
    <li>Hooks run commands on your machine at every commit, so use only a server you trust.</li>
    <li>The project token is never written to disk or printed by the CLI.</li>
  </ul>
</template>
