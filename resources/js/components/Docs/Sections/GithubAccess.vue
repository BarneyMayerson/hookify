<template>
  <h2 id="github-access">GitHub access</h2>
  <ul>
    <li>
      Signing in asks GitHub only for your public profile and email address, read-only. Your name
      and email are refreshed from GitHub every time you sign in. To change them, change them on
      GitHub and sign in again.
    </li>
    <li>
      Linking a repository to a project is optional. The picker lists your public repositories by
      default. To include private ones, press
      <strong>Include private repositories</strong>: only then does Hookify ask GitHub for the
      broader <code>repo</code> scope, because GitHub OAuth Apps have no read-only scope for private
      repositories. Hookify uses it only to list your repositories.
    </li>
    <li>
      The GitHub access token is stored encrypted. You can revoke Hookify's access at any time under
      Settings → Applications on GitHub.
    </li>
    <li>
      If you don't see an organization's repository, an owner of the organization may need to
      approve Hookify on GitHub.
    </li>
  </ul>
</template>
