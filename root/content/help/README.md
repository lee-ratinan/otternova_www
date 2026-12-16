# Help center content

Every file here is served by `App\Controllers\Help` at `/{locale}/help/...`. This README is not served.

```
content/help/<locale>/<section>/_index.md   → /<locale>/help/<section>        (optional section page)
content/help/<locale>/<section>/<page>.md   → /<locale>/help/<section>/<page>
```

## Rules

- **en-US decides what exists.** A section or page is listed only when its en-US file exists. Other
  languages translate it under the same folder and file name; a page with no translation is shown in English
  with a "not translated yet" notice.
- **Names**: lowercase letters, digits and single hyphens (`set-up-your-store`). Never translate a file name.
- **Front matter** (optional, flat `key: value` lines between `---`):

  ```markdown
  ---
  title: Create your account
  description: One line, shown in lists and search results
  keywords: sign up, register, activation email, login
  order: 10
  updated: 2026-12-05
  source_rev: 3f9a2c1
  ---
  ```

  `order`: lower comes first (default 1000, then by title). `source_rev`: translations only, the en-US commit
  the translation was made from. `keywords`: comma-separated words and phrases a customer might type for this
  page, especially ones the page itself doesn't use (*staff* for an employees page, *money back* for refunds); the
  contact page's "find a quick answer" box matches against them. A translation lists its own; the en-US ones still
  count. A whole line starting with `#` is a comment; a `#` later in a line is kept.

## Writing

- GitHub-flavoured Markdown: headings, lists, tables, task lists, code. Raw HTML is shown as text.
- Start sections at `##`; the page title is the H1 already. `##` and `###` headings make the "On this page" list.
- Link to another help page with `[[section/page]]`, `[[section]]` or `[[section/page|your own words]]`.
  It links to the reader's language and uses the page's title.
- Callouts:

  ```markdown
  > [!TIP]
  > You can change this later.
  ```

  Types: `NOTE`, `TIP`, `IMPORTANT`, `WARNING`, `CAUTION`.

Set `HELP_EDIT_URL` in `.env` (e.g. `https://github.com/<org>/<repo>/edit/main/root/content/help`) to show an
"Edit this page" link on every page.
