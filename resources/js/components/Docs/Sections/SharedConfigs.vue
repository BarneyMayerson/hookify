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
      <code>pint.json</code>, <code>.prettierrc.json</code> and <code>.commitlintrc.json</code>
      must be valid JSON, and a config can be up to 64 KB.
    </li>
    <li>
      For a tool that reads several file names (PHPStan, oxlint, Prettier, commitlint), pick the
      name your repositories already use in <strong>File name</strong>. The file is written under
      that name. Only formats that tools read as data are offered, never a config that runs as code.
    </li>
    <li>
      Changing the name of a published config does not delete the old file from repositories that
      already have it, and the tool may keep reading it. Delete it by hand;
      <code>npx hookify-cli configs</code> points out the leftover. Changing only the name does not
      create a new revision.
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
