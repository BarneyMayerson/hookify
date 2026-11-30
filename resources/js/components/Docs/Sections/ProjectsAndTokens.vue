<template>
  <h2 id="projects">Projects and tokens</h2>
  <p>
    Each project has its own token. Hookify stores only a hash of it, so the full token is shown
    once, right after the project is created. The project page and the project card show the token's
    prefix and when the project last synced.
  </p>

  <h3 id="regenerate-token">Regenerating a token</h3>
  <p>
    If a token is lost or leaked, open the project's <strong>Settings</strong> and choose
    <strong>Regenerate token</strong>. A new token is shown once, and the old one stops working
    immediately. Update it wherever it was used: in your teammates' environments and in CI secrets.
    Anyone who runs <code>sync</code> with the old token gets an error. Their installed hooks keep
    working, but won't update until they use the new token.
  </p>

  <h3 id="deleting-a-project">Deleting a project</h3>
  <p>
    Deleting a project revokes its token and deletes its shared configs. Hooks already installed
    keep running locally, since they don't contact Hookify. The next
    <code>sync</code> reports that the project no longer exists and removes them.
  </p>
</template>
