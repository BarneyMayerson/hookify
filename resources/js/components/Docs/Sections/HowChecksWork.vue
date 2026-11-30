<template>
  <h2 id="how-checks-work">How checks work</h2>
  <p>
    Users toggle ready-made checks on and off; there is deliberately no way to enter a custom
    command. The catalog (<code>App\Support\ChecksCatalog</code>) is the single source of truth for
    each check's command, its hook type and whether it needs something the project doesn't ship
    with, such as a config file or an external binary like <code>gitleaks</code>. A project's
    enabled checks are stored in <code>project_rules</code>, and the
    <code>/api/v1/manifest</code> endpoint turns them into a versioned JSON manifest that the CLI
    uses to write the hooks. A CLI that doesn't know the manifest's schema version refuses to use
    it.
  </p>
</template>
