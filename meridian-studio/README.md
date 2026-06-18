# Meridian Studio

A corporate / professional **GeneratePress child theme**. Centered masthead,
serif-display headings, deep-navy + warm-gold palette. Built for agencies,
consultancies, and professional-services sites.

## Requirements

- WordPress (local)
- **GeneratePress** parent theme (free) installed
- **Secure Custom Fields** (or ACF) active — for the *Page Hero* field group

## Local install

1. Copy the `meridian-studio/` folder into `wp-content/themes/`.
2. In **Appearance → Themes**, activate **Meridian Studio** (GeneratePress must
   already be present as the parent).
3. Make sure **Secure Custom Fields / ACF** is active. Open any **Page** and
   you'll see the **Page Hero** field group below the title.
4. (Optional) Add a logo/site title under **Appearance → Customize → Site
   Identity** — it renders centered at the top of the header.

No build step. Edit the files in `assets/css/` and refresh; versions are
busted by file mtime during local development.

## File map

```
meridian-studio/
├─ style.css              # theme header + cascade notes
├─ functions.php          # enqueues, fonts, hooks, ACF group
├─ README.md
└─ assets/css/
   ├─ tokens.css          # design-token layer (palette + type as CSS vars)
   └─ meridian.css        # layout, header/footer restructure, components
```

## What was uniqueized (vs. a stock child theme & vs. Fernwood Journal)

- **Header** — primary navigation is forced **below the header** via the
  `generate_navigation_location` filter, and CSS centers both the logo row and
  the menu row (two stacked, centered rows).
- **Footer** — a **four equal-column** block (About / Services / Resources /
  Contact) is injected on `generate_before_footer`, and the credit line is
  replaced through the `generate_copyright` filter with
  *"© {year} Meridian Studio. Crafted with precision."*
- **Type system** — Playfair Display (serif headings) + Inter (sans body),
  loaded as one combined Google Fonts request with preconnect hints.
- **Palette** — navy `#1a2744`, gold `#c8a24a`, off-white `#f7f6f2`, slate
  `#2c3340`, expressed as a token layer in `tokens.css`.
- **ACF** — a **Page Hero** group (9 fields: eyebrow, heading, subtext, primary
  CTA label + URL, secondary CTA label + URL, alignment button-group, background
  image) scoped to **Pages**. It is **rendered** on the front end:
  `template-parts/page-hero.php` prints the hero right after the header
  (`generate_after_header`) on any Page that has a heading, and the default page
  title is suppressed so the hero heading is the single `<h1>`.
- **Code** — `meridian_` prefix, mtime-based asset versioning, doc-commented.

## Field rendering

| Field | Where it appears |
|-------|------------------|
| `hero_eyebrow` | Small uppercase kicker above the heading |
| `hero_heading` | Hero `<h1>` (replaces the default page title) |
| `hero_subtext` | Lead paragraph under the heading |
| `hero_cta_label` + `hero_cta_url` | Gold primary CTA button (shown only if both set) |
| `hero_cta2_label` + `hero_cta2_url` | Secondary "ghost" button beside the primary CTA |
| `hero_align` | `center` (default) or `left` alignment of the hero content |
| `hero_bg_image` | Hero background image with a navy legibility scrim |

To see it: edit any **Page**, fill in **Page Hero → Hero Heading** (plus
whatever else), update, and view the page.

## Notes

- The parent theme is never modified — all changes go through GeneratePress
  hooks/filters and the child stylesheets.
- The ACF group registers only when `acf_add_local_field_group()` exists, so
  the theme is safe to activate without the plugin.
