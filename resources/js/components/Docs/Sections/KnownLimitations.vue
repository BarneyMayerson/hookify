<template>
  <h2 id="limitations">Known limitations</h2>
  <ul>
    <li>
      Monorepos are not supported yet. <code>sync</code> and <code>configs</code> stop when they
      find more than one manifest.
    </li>
    <li>
      <code>configs</code> writes only the file names it knows for each tool, in the repository
      root, has no offline cache, and does not run from the installed hooks: run it by hand, or with
      <code>--check</code> in CI. Its warning about other config sources is best effort: it does not
      read a <code>"prettier"</code> key in <code>package.yaml</code>, and it sees only the
      environment it runs in.
    </li>
    <li>
      Hooks are installed into <code>.git/hooks</code>. If your repository sets
      <code>core.hooksPath</code> (Husky does), Git ignores that directory and the Hookify hooks
      won't run until you remove the setting.
    </li>
    <li>
      Mago has to be a standalone binary on the <code>PATH</code>. A Composer-only install
      (<code>vendor/bin/mago</code>) is not found by the hook.
    </li>
    <li>
      Hooks are POSIX <code>sh</code> scripts. On Windows they run through the <code>sh</code> that
      comes with Git for Windows.
    </li>
  </ul>
</template>
