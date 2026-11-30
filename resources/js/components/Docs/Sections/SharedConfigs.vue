<template>
  <h2 id="shared-configs">Shared configs</h2>
  <p>
    Open the project's <strong>Settings</strong> and choose <strong>Manage configs</strong>. The
    page lists every config Hookify can share. Paste the content, press <strong>Publish</strong>,
    and every developer gets it with <code>npx hookify-cli configs</code>.
  </p>
  <ul>
    <li>
      Each publish creates a new revision. Publishing the same content again creates nothing.
      <code>pint.json</code> must be valid JSON, and a config can be up to 64 KB.
    </li>
    <li>
      Content is stored with LF line endings and exactly one trailing newline, so the file the CLI
      writes may differ from what you pasted in that respect only.
    </li>
    <li>
      <strong>Remove</strong> stops sharing a config and deletes its revision history. Files already
      written to repositories stay where they are.
    </li>
    <li>Do not put secrets or tokens in a config: they are written into repositories.</li>
  </ul>
</template>
