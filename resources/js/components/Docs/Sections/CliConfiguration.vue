<template>
  <h3 id="configuration">Configuration</h3>
  <table>
    <thead>
      <tr>
        <th>Variable or flag</th>
        <th>Description</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td><code>HOOKIFY_TOKEN</code></td>
        <td>Required for <code>sync</code> and <code>configs</code>. The project token.</td>
      </tr>
      <tr>
        <td><code>HOOKIFY_API</code></td>
        <td>
          API base URL. Defaults to <code>https://hookify.to/api/v1</code>. Needed only for a
          self-hosted instance.
        </td>
      </tr>
      <tr>
        <td><code>--quiet</code>, <code>-q</code></td>
        <td>Print only warnings and errors. Useful in CI and install scripts.</td>
      </tr>
      <tr>
        <td><code>--verbose</code>, <code>-v</code></td>
        <td>Also print the command each check runs.</td>
      </tr>
      <tr>
        <td><code>--check</code></td>
        <td>
          <code>configs</code> only. Report what differs and write nothing; exit with an error if
          anything is missing, outdated, changed locally or shadowed by another config of the same
          tool.
        </td>
      </tr>
      <tr>
        <td><code>--force</code></td>
        <td>
          <code>configs</code> only. Overwrite files with local changes, after a backup. Cannot be
          combined with <code>--check</code>.
        </td>
      </tr>
      <tr>
        <td><code>--version</code></td>
        <td>Print the CLI version.</td>
      </tr>
      <tr>
        <td><code>NO_COLOR</code></td>
        <td>Turn colors off. They are off anyway when the output isn't a terminal.</td>
      </tr>
    </tbody>
  </table>
  <p>Keep the token out of version control. In CI, store it as a secret.</p>
</template>
