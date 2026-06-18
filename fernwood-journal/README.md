# Fernwood Journal

A warm, editorial **GeneratePress child theme** for long-form blogging.
Left-aligned masthead with inline navigation, terracotta-and-forest palette,
Poppins + Source Sans 3 type pairing.

## You'll need

- A local WordPress install
- **GeneratePress** (free parent theme) installed
- **Secure Custom Fields** / ACF active — powers the *Article Meta* fields on
  posts. The *Related Links* field uses a **repeater**, which requires ACF Pro
  or an SCF build that includes the repeater field type; without it the other
  three fields still register fine.

## Install (local)

1. Drop the `fernwood-journal/` directory into `wp-content/themes/`.
2. **Appearance → Themes → Fernwood Journal → Activate** (GeneratePress stays
   installed as the parent).
3. Activate **Secure Custom Fields / ACF**. Edit any **Post** — the
   **Article Meta** panel appears in the sidebar.
4. Set a site title/logo in **Customize → Site Identity**; it sits on the left
   with the menu floated to the right.

Pure CSS/PHP, no build tooling. The version string (`FWJ_VER` in
`functions.php`) is the cache-buster — bump it when you ship changes.

## Layout

```
fernwood-journal/
├─ style.css                 # theme header
├─ functions.php             # enqueues, fonts, hooks, ACF group  (prefix: fwj_)
├─ README.md
└─ assets/css/
   └─ fernwood.css           # :root token layer + all layout
```

## What makes it its own theme (and not Theme A reskinned)

- **Header** — navigation is set to `nav-float-right`, producing a **single-row
  masthead**: logo left, menu inline on the right (`space-between`). A small
  "Journal" badge is injected through `generate_menu_bar_items` — a structural
  element the corporate theme doesn't have.
- **Footer** — **two asymmetric columns** (a wide lead column with a newsletter
  blurb + signup, a narrow links column) followed by a **separate social-links
  row**, all on `generate_before_footer`. Credit line via `generate_copyright`:
  *"Fernwood Journal — words worth keeping · {year}"*.
- **Type** — Poppins (geometric display) for headings, Source Sans 3 for
  reading body, with a roomy 18px / 1.75 line-height reading measure.
- **Palette** — terracotta `#b5552d`, forest `#2f4030`, cream `#f4ede4`,
  espresso `#33241c`, declared as a `:root` token layer at the top of
  `fernwood.css`.
- **ACF** — an **Article Meta** group scoped to **Posts** with a deliberately
  different shape from the corporate theme's hero group: `reading_time`
  (number), `updated_date` (date picker), `author_note` (wysiwyg), `pull_quote`
  (textarea), `related_links` (**repeater** of label + URL), `show_newsletter`
  (true/false toggle). It is **rendered** on single posts: reading time and the
  last-updated date print under the title (`generate_after_entry_title`), and
  `template-parts/article-meta.php` prints the pull quote, author note,
  related-links list, and optional newsletter prompt after the content
  (`generate_after_entry_content`).
- **Code style** — short-array syntax, `fwj_` prefix, anonymous closures for
  enqueues, constant-based versioning (`FWJ_VER`) — written independently from
  Meridian Studio's.

## Parent-theme safety

Nothing in GeneratePress is edited. Layout changes ride on GeneratePress
filters/actions and the child stylesheet only.
