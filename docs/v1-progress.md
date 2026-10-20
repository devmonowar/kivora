# Kivora v1 — State and Remaining Work

What is **left** and **why** decisions were made. What already **shipped** is in
`CHANGELOG.md`; the short version of all of this is in `CLAUDE.md`.

- **Scope rule:** v1 only. No v2 work (dark mode, WooCommerce, 50+ demos,
  advanced customization) until v1 is complete *and approved* by WordPress.org
  — `07-ai-and-roadmap/01-project-roadmap.md` §2, `02-ai-development-rules.md` §8.
- **No new npm/composer packages without explicit approval** (`02-ai-development-rules.md` §3).
- This `docs/` folder is dev-only and excluded from the release ZIP.

Last verified: 2026-08-20. The release ZIP is built last, from the finished
code, and `kivora-build/` is left empty in between — see `CLAUDE.md`. The last
build was 101 files, 163 KB.

---

## Status: v1 is feature-complete

All 12 planned steps plus the official Theme Check pass are done.
Counts: 23 patterns · 7 style variations · 3 page templates · 13 service
classes · 10 stylesheets · 21 validated `style.css` tags.

| Check | Result (2026-08-17) |
|---|---|
| Official Theme Check plugin (against the ZIP) | 0 required, 0 warnings |
| PHPCS, WordPress-Extra + WordPress-Docs | 0 errors, 0 warnings, 68 files |
| WordPress.org review checks | 0 failures |
| Block patterns | 23/23 registered, 6/6 categories |
| i18n | POT valid, compiles, loads, falls back |
| Single post system | 19/19 assertions |
| Page templates + overrides | 21/21 assertions |
| WCAG AA contrast | 8/8 palettes, worst pair 4.83:1 |
| Visual, desktop + mobile | 14/14, no overflow, no JS errors |
| RTL | 12/14 (both are the same 404 console-error false positive, now filtered) |
| Accessibility | 7 page types, 0 problems |
| Keyboard | 14/14 |

---

## Remaining before submission

1. **Manual screen-reader pass** (NVDA/VoiceOver) — needs a human. Automated
   checks cannot judge announcement quality, and the accessibility-ready review
   is done by a person.
2. **Upload to WordPress.org.**
Three demos are built. Nothing else is outstanding before the two items above.

No known open defects.

## Code review pass — 2026-08-19

A deliberate review of the shipping code (`functions.php`, `inc/`, the root
templates, `template-parts/`), separate from the checks. It found nine defects,
all fixed and listed in `CHANGELOG.md`. What is worth carrying forward is *why*
the existing checks could not have found them:

- **The Customizer preview was inert for every Kivora setting** — the worst of
  them, and invisible to every automated check the theme has. `Theme_Settings`
  caches on first read; the sidebar reads at `widgets_init`; the preview installs
  its option filters at `customize_preview_init`, later. Nothing renders wrong,
  so a screenshot cannot see it: the preview simply shows the saved site.
  **Rule this leaves behind:** never read a setting during theme load. `boot()`
  registers hooks; the gate belongs inside the callback.
- **Child themes were broken in two ways** — `style.css` was never enqueued, and
  four templates delegated with `require __DIR__`, so a child's `archive.php` or
  `index.php` was skipped. This install has no child theme, so nothing exercised
  either path. Proven by building a throwaway child theme, rendering with it,
  and confirming the pre-fix code ignored it.
- **Two defects only appear on content this install does not have** — a site
  with exactly one post ("Nothing Found" printed under the featured card), and a
  post with `post_author` 0 (an empty author link).
- **A double `h1` on empty search results** — the a11y check passes over pages
  that have results.

`bin/package.php` now fails on any directory that reaches the archive empty
without being declared in `$intentionally_empty`. That is how `inc/customizer/`
was found: it was dropped from the spec as unused, but git does not track empty
directories and the packager walks the filesystem, so it kept shipping.

Full suite re-run afterwards: Theme Check 0 required / 0 warnings, PHPCS 0/0,
a11y 0 problems, keyboard 14/14, visual and RTL 0 failures.

## Demos — three built

All three are in `C:\github\wp-theme-demo-library\kivora\`: **Creative Studio**
(a design studio, 2026-08-19), **Fieldnotes** (a personal journal, 2026-08-20)
and **Brackenmoor Roastery** (a coffee roastery with a price list, 2026-08-20).
Each was imported onto a clean WordPress and checked before it was published.
Details and the build recipe are in `docs/demo-library.md`.

**The third demo overrides the spec, on the maintainer's instruction.**
`07-ai-and-roadmap/03-v1-demo-strategy.md` §1 said "only two demos will be
included in v1", and on 2026-08-20 the maintainer asked for a third — built to
the arrangement of a business-template homepage they supplied, in different
colours and different type. The spec has been updated to say three rather than
left disagreeing with the theme. Nothing else about the v1 scope rule moved:
this is still v1 only, and the fourth demo, dark mode and WooCommerce remain
v2 work that has not been started.

Building the second one found two theme defects the first could not, both fixed
and in `CHANGELOG.md`: Wide and Full width did nothing outside a pattern (the
patterns' own constrained groups had been hiding it), and the guard meant to
keep the demo's build address out of a page revision removed a hook WordPress
stopped using in 6.4.

The third needed five new patterns — a price list, a grid of past work, a logo
row, numbered process steps, and the composite homepage that stacks them — and
one new capability: a demo may name a style variation, and the import switches
the site to it. Two things about that write are not obvious, and both are
commented at the call site: kses strips global styles for anyone who cannot post
unfiltered HTML, and a WP-CLI import has no current user at all, so the filter
is lifted for that one write of the theme's own shipped file; and core attaches
the `wp_theme` term only when the current user may assign terms, so the same
import would otherwise leave the post orphaned and the styles would never load.

The theme side is `Kivora\Demo\Library`: it hooks *only* into One Click Demo
Import's filters, so a site without that plugin is untouched — no bundled
importer, no admin screen, no plugin nag. The manifest fetch is disclosed in
`readme.txt` under **External Services**, which WordPress.org requires.

### Theme Unit Test verification — done 2026-08-18

`C:\xampp\htdocs\kivora-fresh` now has a menu in both locations (with a submenu
and a Greek entry) and widgets in all seven widget areas, so the visuals could
actually be judged. The theme there is installed from the release ZIP; reinstall
it after a change with `Expand-Archive` over `wp-content/themes/`, since a copy
is what the reviewer will run.

Everything passes against it — 7 page types, RTL, a11y, keyboard, plus a pass
over the unit data's stress pages (markup and formatting, image alignment,
clearing floats, comments, Greek, gallery and featured-image posts) at both
viewports. Getting there found three real defects that this install could never
show, all fixed and recorded in `CHANGELOG.md`:

- The blog index rendered full page entries with twelve `h1` elements on a
  posts-on-front site, because `front-page.php` also serves the blog home.
  `tests/blog-index-test.php` now covers that configuration by filter, without
  changing any setting.
- A wide `<pre>` scrolled the whole page sideways (1002px at 390px).
- Plain HTML tables had no styling whatsoever.

### How the transparent header now behaves — fixed 2026-08-18

Three separate faults, all in one feature:

1. The header went transparent from the Customizer setting on the front page or
   from the per-page meta, but the body class that reserves room for the overlay
   was added from the meta alone — so on the Customizer route the compensating
   CSS never matched and the title rendered inside the header band. Both callers
   now go through `kivora_has_transparent_header()`.
2. `--kivora-header-height` was a guess (container padding + branding line box)
   and came out 24px short of the rendered 81px header, so the reserved space
   did not clear it either way. The header is now built so it cannot exceed the
   token: `--kivora-header-control-size` (2.5rem) sizes the search and menu
   buttons, caps the logo and the branding line box, and the token is that plus
   the container padding plus the 1px border — 57px, measured and confirmed.
3. The light-on-dark text was applied whenever the header was transparent, so on
   a page with no hero the branding was white on white. It is now scoped to
   `.kivora-header-over-hero`, added only for the stretched page template with
   the title hidden — the one combination whose first block runs edge to edge
   under the header.

Verified in the browser at 1440x900 and 390x844: header 0–57px, `h1` starts at
57px, no overlap; and on a stretched hero page the header overlays the cover
with legible white branding. Full suite re-run afterwards, all green.

**Related behaviour, by design, not a bug:** the stretched template has no
container at all, so an ordinary paragraph on such a page sits flush against the
viewport edge. That template is meant for page-builder content and full-bleed
patterns, which carry their own widths.

---

## Open questions a person has to answer

None of these blocks anything. They are judgement calls that were noticed and
deliberately left alone, written down so they are not re-discovered as if new.

### The Customizer controls that did nothing (resolved 2026-10-20)

The earlier note claimed two. Re-checking each one against the code found that
`header_layout` is implemented after all: `header.php` adds
`kivora-site-header--layout-{standard|centered|stacked}`, `header.css` styles
both two-row variants, and rendering a page with each value measures differently
(centered centers the branding at x=690 and moves the menu to a second row;
stacked gives the menu its own full-width row). Its test is
`tests/header-layout-test.php`. `blog_layout` and `blog_pagination_type` are
read by `Blog\Manager` and controlled in the Customizer, so they are not dead
either.

`search_trigger_style` was the one that did nothing: no reader, no CSS, no JS,
only a select offering "Inline". It was removed in 1.0.3 rather than ship a
control that cannot work; the Search section now holds `live_search_enabled`,
which `Search\Manager` reads.

### Theme-generated schema (removed 2026-10-20)

The theme printed its own JSON-LD: a `BlogPosting` block on single posts and a
`BreadcrumbList` block under the trail, with `inc/compatibility/seo.php`
standing both down when Yoast, Rank Math, AIOSEO, SEOPress or Slim SEO was
active. Structured data is plugin territory in the theme directory, and a theme
that ships it invites the question of what happens when two graphs describe the
same page. Both blocks, the `kivora/post/schema` and `kivora/post/print_schema`
filters, and the `seo` integration went in 1.0.3; the theme now emits none and
the page belongs entirely to whichever SEO plugin the site runs. The visible
breadcrumb trail is unchanged. The spec's §7 (`06-single-post-system.md`) and
§10 (`08-seo.md`) still describe the old behaviour and are now out of date.

### CSS and JavaScript have never been linted

`node_modules/` is empty on this machine, so `npm run lint:css`, `lint:js`,
`format` and the `wp-env` scripts have never run. Playwright is resolved
separately, which is why the browser checks work. PHPCS covers the PHP and
nothing covers the rest.

`stylelint`, `eslint` and `prettier` are already declared in `package.json`, so
installing them is not adding a dependency -- but it is a change to the
environment and was not made without asking.

### The old local credentials are still in the git history

They were removed from the working tree on 2026-08-19 and moved to
`docs/local-env.md`, which is ignored. The earlier commits still contain them.
Rewriting that means force-pushing over published commits; for localhost-only
accounts on throwaway installs it did not seem worth it.

## Deviation from spec: no Vite pipeline

`07-build-system.md` §2 and `12-advanced-tooling-vanilla-css.md` §3 specify a
Vite + PostCSS pipeline. It was **not** adopted, for three reasons:

1. There is nothing to build — the CSS is hand-written modern CSS, the JS is
   native ES modules via `wp_enqueue_script_module()`; both ship as-authored.
2. Adding it means new npm packages, which need approval (§3 above).
3. It would force a `src/` + `assets/dist/` restructure and a rewrite of every
   enqueue path — reckless mid-v1 without a reason.

WordPress.org requires no build step and the theme already meets the performance
budget. **If it is ever wanted:** move sources to `src/`, add `vite.config.js`
with PostCSS and Lightning CSS, point the enqueues at `assets/dist/`, and
re-check the page-weight budget.

---

## Decisions already made (do not re-open without asking)

- **`success` / `warning` differ from the original spec values.** The spec's
  `#16A34A` (3.30:1) and `#D97706` (3.19:1) fail the AA rule the same document
  mandates. Shipping `#15803D` and `#B45309`, both 5.02:1. `error` `#DC2626`
  (4.83:1) is unchanged. `06-color-system.md` §3 has been corrected.
- **`primary` is `#1E3A5F`** (spec value), not the earlier `#2451ff`.
- **Slug is `kivora`**, not `kivora-theme`. It must equal both the text domain
  and `sanitize_title_with_dashes()` of the Theme Name, or WordPress.org
  language packs never arrive.
- **`full-site-editing` tag dropped**; **`accessibility-ready` restored** after
  the checklist actually ran and two real defects were fixed (the blog index had
  no `h1`; post-card thumbnail links had no accessible name without a featured
  image).
- **`bin/` and `tests/` are dev tooling** — excluded from the release ZIP and
  from PHPCS.

## Spec fold-back — done 2026-08-17

Six inconsistencies found while implementing are corrected in
`C:\github\theme-spec`; spec and theme agree. Recorded so the reasoning survives:

1. **Colour contrast** — `06-color-system.md` §3 vs §4, as above.
2. **`inc/customizer/` was unused** — dropped from the tree in
   `01-foundation/03-folder-structure.md` §6; the Customizer is a service class.
3. **`docs/` missing from a tree that calls itself exhaustive** — `docs/`,
   `tests/`, `bin/`, `rtl.css`, `CLAUDE.md`, `phpcs.xml.dist`, `.wp-env.json`,
   `.editorconfig`, `.gitignore` added with a dev-only marker.
4. **Unexplained empty folders** — `assets/fonts/`, `parts/`,
   `template-parts/layouts/` annotated as intentionally empty. Rule: an empty
   folder is fine, an *unannotated* empty folder is a defect.
5. **Composer autoload claim** — `02-development/03-php-standards.md` §2 required
   PSR-4. Wrong twice over: WordPress.org themes ship without `vendor/`, and
   PSR-4 cannot express `class-{name}.php`. §2 now specifies the hand-written
   autoloader, the flattening rule, and the classmap.
6. **Theme slug** — `theme-spec-lekhar-niyom.md` §3 said `kivora-theme`.

## Incident: working directory emptied, 2026-08-17

`rm -rf kivora-theme kivora` in `wp-content/themes/` — Windows paths are
case-insensitive, so `kivora` matched the live `Kivora` directory and deleted
everything in it. All 100 shipping files were recovered from a release ZIP built
three minutes earlier; `bin/package.php`, all of `tests/`, and the Composer and
PHPCS configuration were rewritten from scratch.

What came out of it, worth keeping:

- **The repo is now under Git** — it had no version control at all, which is what
  turned a thirty-second mistake into hours of rewriting. Commit before anything
  destructive, and never pass a bare theme-ish name to a recursive delete.
- The rebuilt `tests/contrast-check.php` reproduces the earlier numbers exactly
  (4.83 / 4.85 / 4.91 / 4.94 / 5.02 / 6.61) — evidence the reconstruction is
  faithful, not merely passing.
- The rewrite found two real defects the originals missed: `kivora.pot` pointed
  translators at a 404 (`.../theme/Kivora`, built from the directory name), and
  `CLAUDE.md` was being shipped inside the release ZIP.

---

## How to verify changes

The checks live in `tests/` — see `tests/README.md`. Each cleans up any content
it creates.

```
npm run check          # all PHP + visual + a11y checks
composer lint:php      # PHPCS, WordPress-Extra
php bin/package.php    # build the release ZIP
```

Point them at another install without copying `tests/` over:

```
KIVORA_WP_LOAD=C:/xampp/htdocs/kivora-fresh/wp-load.php node tests/visual/shots.js
```

**Do not trust markup assertions alone** — an empty author link, a
header/content misalignment and a search-results overflow all passed string
checks and were caught only by looking at rendered pages.

- **Templates:** bootstrap WordPress from the CLI and render in-process — require
  `wp-load.php`, build a `WP_Query`, assign it to both `$GLOBALS['wp_the_query']`
  and `$GLOBALS['wp_query']`, set `$GLOBALS['post']`, then include the resolved
  template. One fresh process per case (`tests/render-single.php`,
  `tests/render-page.php`).
- **Plugin compatibility:** the layer detects plugins by constant, so passing
  `WPSEO_VERSION=99.9` to a render helper simulates an active Yoast without
  installing anything.
- **Visuals:** Playwright is resolved by `tests/visual/playwright.js`. Shoot at
  1440x900 and 390x844, assert `scrollWidth - clientWidth === 0`, and actually
  look at the images.
- **URLs:** this install uses PATHINFO permalinks
  (`http://localhost/kivora/index.php/about/`). Programmatically created content
  404s until rewrite rules are flushed, so `tests/visual/urls.php` hands Node
  query-string URLs (`?p=`, `?page_id=`), which always resolve.
- **Test data:** create it programmatically and delete it with
  `wp_delete_post( $id, true )` in the same script.
