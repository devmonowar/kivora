# Kivora v1 — Progress and Remaining Work

Working tracker for the v1 (WordPress.org approval) phase, built against the
specification at `C:\github\theme-spec`. `CHANGELOG.md` records *what shipped*;
this file records *what is left and why*.

- **Scope rule:** v1 only. No v2 work (dark mode, WooCommerce, 50+ demos,
  advanced customization) until v1 is complete and approved —
  `07-ai-and-roadmap/01-project-roadmap.md` §2 and `02-ai-development-rules.md` §8.
- **Packaging note:** this `docs/` folder is source documentation
  (`05-ux-and-quality/21-documentation.md` §7) and is excluded from the release
  zip by `bin/package.php`.

Last verified: 2026-08-17.

---

## Status at a glance

| # | Area | Status |
|---|---|---|
| 1 | Sidebar / widget / footer systems | Done |
| 2 | Design tokens + editor styles | Done |
| 3 | Block patterns (18) | Done |
| 4 | Style variations (7) | Done |
| 5 | Page templates + per-page overrides | Done |
| 6 | Single post system | Done |
| 7 | FSE tag vs. empty `parts/` | Done |
| 8 | `languages/kivora.pot` | Done |
| 9 | `rtl.css` | Done |
| 10 | `screenshot.png` | Done |
| 11 | `package.json`, build script, `inc/compatibility/` | Done (one deviation) |
| 12 | Theme Check + PHPCS + readme.txt | Done |
| 13 | Official Theme Check plugin | Done — 0 required, 0 warnings |

Current counts: 18 patterns, 7 style variations, 3 page templates,
12 service classes, 10 stylesheets, 21 validated `style.css` tags.

Still empty by design: `parts/` (no block templates), `assets/fonts/` (system
fonts only), `template-parts/layouts/`. Each is now annotated in the spec's
folder tree.

---

## Completed

### 1. Sidebar, widget, and footer systems
`class-sidebar-manager.php` (`main-sidebar`, `before-content`, `after-content`;
left/right/none layout with a singular override and the `kivora/sidebar/layout`
filter), `class-footer-manager.php` (four auto-collapsing widget columns,
`{year}` / `{site_name}` copyright), the shared `.kivora-layout` wrapper, and
two new Customizer sections.

### 2. Design tokens
`theme.json` rewritten to the exact v1 tables: 8-colour palette, 8-step spacing
scale (`xxs`–`huge`), major-third type scale (`small`, `base`, `h6`–`h1`) with
fluid sizing, plus `blockGap`, link/button/heading element styles, and
radius/border/transition custom tokens. Editor stylesheet registered.

### 3. Block patterns
18 patterns across six categories, including the two v1 demo homepages
(Business, Blog/Portfolio) composed from section patterns via `wp:pattern`.
Custom block styles for `core/list` and `core/group`.

### 4. Style variations
Warm Sand, Forest, Monochrome, Editorial, Vivid Plum, Slate Minimal, High
Contrast. All keep the core token slugs; all pass WCAG AA on every rendered
colour pair.

### 5. Page templates
Full Width, Full Width (Stretched), Landing Page, plus per-page overrides
(hide title, sidebar, transparent header, background colour) as registered
`_kivora_` post meta.

### 6. Single post system
Full post meta with reading time, featured image caption, tags, privacy-first
share links, author bio box, related posts (category then tag fallback), and
BlogPosting JSON-LD that stands down when an SEO plugin is active.

### 7. Accurate `style.css` tags
Took option (a): dropped `full-site-editing` — the theme is classic/hybrid with
no block templates, so `parts/` stays empty and the tag would have been false.
Added ten tags the theme genuinely earns. All tags validate against core's
feature list.

Auditing the tags surfaced two features that were advertised but never wired up,
both now fixed: `custom-logo` had no `add_theme_support()` call, and
`threaded-comments` never enqueued core's `comment-reply` script.

### 8. Translation template
`languages/kivora.pot` generated with WP-CLI: 262 strings, 3 plural forms,
153 contextual strings (the `_x()` sample copy in `patterns/`), and 17
translator comments. No string uses the forbidden `_()` shorthand and every one
carries the `kivora` domain.

Verified end to end, not just generated: `tests/i18n-test.php` compiles a
throwaway translation from the POT, loads it, confirms real theme strings
translate, and confirms untranslated strings fall back to English. It deletes
its temporary files, so no partial translation ships.

**Regenerate whenever strings change** — this is a release-process step:
`npm run i18n`.

### 9. RTL support
`rtl.css` added; WordPress loads it automatically via `locale_stylesheet()` in
right-to-left locales, so it needs no enqueue. It is deliberately tiny — the
stylesheets already use logical properties throughout, so the only rule that
needed mirroring is the mobile navigation's `translateX()`, which has no
logical form. Two stragglers (`.kivora-skip-link`, the search-modal close
button) were converted to `inset-inline-*` rather than overridden.

Verified by rendering every page type with `dir="rtl"` at desktop and mobile:
layout mirrors, branding moves to the right, no overflow.

### 10. Screenshot
`screenshot.png`, 1200x900, captured from the Business Home demo pattern.

### 11. Build and compatibility scaffolding
Added `package.json` (lint/format/i18n/package scripts), `.wp-env.json`
(WordPress 6.5 + PHP 8.0, the project minimums), `.editorconfig`, `.gitignore`,
and `.gitattributes`.

**Release packaging** — `bin/package.php`, run with `npm run package` or
`php bin/package.php`. Deliberately dependency-free (PHP's bundled ZipArchive),
so a release can be cut without `npm install`. It reads the version from
`style.css`, excludes all dev paths, and fails loudly if a required theme file
is missing. Current output: 100 files, 153 KB zipped.

It packages into a folder named **`kivora`** — see the slug note below.

**Compatibility** — `Kivora\Compatibility\Manager` detects plugins by constant
and loads `inc/compatibility/{key}.php` only when relevant:
- `seo.php` — Yoast, Rank Math, AIOSEO, SEOPress, Slim SEO. Suppresses the
  theme's BlogPosting schema so the page is not described twice. Verified by
  simulating an active plugin.
- `page-builder.php` — Elementor, Beaver Builder. Drops the sidebar and the
  reading-width cap, but only on posts those builders actually own (checked via
  their per-post meta), so ordinary pages on a builder-equipped site keep the
  theme layout.

Form-plugin styling needed no shim: the theme's bare form-control rules were
wrapped in `:where()`, giving them zero specificity so any plugin's own CSS wins
automatically.

#### Deviation from spec: no Vite pipeline
`07-build-system.md` §2 and `12-advanced-tooling-vanilla-css.md` §3 specify a
Vite + PostCSS pipeline. It was **not** added, for three reasons:

1. There is nothing to build. The CSS is hand-written and already uses modern
   native features; the JavaScript is native ES modules loaded with
   `wp_enqueue_script_module()`. Both ship as-authored.
2. `02-ai-development-rules.md` §3 forbids adding npm packages without explicit
   approval, and a Vite pipeline pulls in a large dependency tree.
3. Adopting it means restructuring into `src/` plus `assets/dist/` and rewriting
   every enqueue path — a significant architectural change that would be
   reckless to make mid-v1 without a reason to.

WordPress.org does not require a build step, and the theme already meets the
performance budget without one.

**If the pipeline is wanted:** it is a deliberate follow-up — move sources to
`src/`, add `vite.config.js` with PostCSS and Lightning CSS, point the enqueues
at `assets/dist/`, and confirm the built output still fits the page-weight
budget.

### 12. Review readiness
**PHPCS: 0 errors, 0 warnings** against WordPress-Extra. Getting there fixed
real issues (an unprefixed global, two reserved-keyword parameters, an unused
hook parameter) and added two justified rule exclusions: `bin/` and `tests/` are
CLI tooling that never ships, and `ValidHookName` conflicts with the project's
own mandated `kivora/{location}/{action}` hook format (02-naming-conventions.md §4).

`composer install` also exposed a false `psr-4` autoload claim — the class files
use WordPress's `class-{name}.php` convention, which PSR-4 cannot express, so
Composer was skipping all 12 classes with warnings. Changed to a classmap.

**WordPress.org review checks: 0 failures** (`tests/theme-check.php`). Required
files, style.css headers, screenshot dimensions, forbidden functions, deprecated
functions, API conformance, i18n, and a check that the packaged ZIP carries no
dev files.

**Accessibility.** The checklist run found and fixed two real defects:
- The blog index had **no `h1` at all**; it now takes the posts page's title.
- Post-card thumbnail links had **no accessible name** when a post had no
  featured image (the link contained only an empty-alt placeholder). They are
  now correctly marked as decorative duplicates of the title link beside them.

After those fixes all page types pass the automated checks — landmarks, heading
order, accessible names, form labels, alt attributes, tab order, skip link — and
every interactive component is keyboard operable: the search modal opens on
Enter, traps focus, closes on Escape, and returns focus to its trigger; the
mobile navigation does the same. `accessibility-ready` was therefore restored to
the tags.

> **Still worth doing manually before submission:** a screen-reader pass
> (NVDA/VoiceOver). Automated checks cannot confirm announcement quality, and
> the accessibility-ready review is done by a human.

`readme.txt` rewritten to match the shipped feature set, with real FAQ answers
and the bundled-resource licence declaration.

### 13. Official Theme Check plugin — 2026-08-17
The plugin only reports through a wp-admin screen, so `tests/theme-check-plugin.php`
drives its check engine headlessly and prints the same findings. Its first run
reported **0 required** but three things worth fixing, all now fixed:

1. **Slug mismatch (warning).** The theme directory was `kivora-theme` while the
   plugin derives the expected slug from the Theme Name — `Kivora` → `kivora`.
   The spec had mandated `kivora-theme`, which was simply wrong: WordPress.org
   language packs are keyed on the slug, so a text domain of `kivora` against a
   slug of `kivora-theme` would have received no translations at all. Corrected
   in `bin/package.php` and in `theme-spec-lekhar-niyom.md` §3.
2. **Nine core CSS classes were missing entirely** — `.alignleft`, `.alignright`,
   `.aligncenter`, `.alignnone`, `.wp-caption`, `.wp-caption-text`,
   `.gallery-caption`, `.sticky`, `.bypostauthor`, `.screen-reader-text`. The
   theme styled its own `.kivora-sr-only` but never core's equivalents, so any
   markup WordPress generates itself — captions, galleries, comment navigation,
   the password form — was unstyled. Added to `global.css` §5.
3. **An inline `<script>` sat in `header.php`.** The no-js/js class swap moved to
   `Kivora\Assets\Manager::print_js_detection()` on `wp_head` priority 0, so a
   child theme can now remove it. It stays inline and un-deferred because the
   class must be correct before first paint.

Re-run after the fixes: **0 required, 0 warnings.** The remaining output is
`custom-header` / `custom-background` recommendations, which the theme
deliberately does not implement, and informational notes.

---

## v1 is feature-complete

Current release artifact: `../kivora-build/kivora-1.0.0.zip` — 100 files, 153 KB.

### Verified on 2026-08-17

| Check | Result |
|---|---|
| Official Theme Check plugin (against the ZIP) | 0 required, 0 warnings |
| PHPCS, WordPress-Extra + WordPress-Docs | 0 errors, 0 warnings, 68 files |
| WordPress.org review checks | 0 failures |
| Block patterns | 18/18 registered, 6/6 categories |
| i18n | POT valid, compiles, loads, falls back |
| Single post system | 19/19 assertions |
| Page templates + overrides | 21/21 assertions |
| WCAG AA contrast | 8/8 palettes, worst pair 4.83:1 |
| Visual, desktop + mobile | 14/14, no overflow, no JS errors |
| RTL | 12/14 (the two are the same 404 console-error false positive, now filtered) |
| Accessibility | 7 page types, 0 problems |
| Keyboard | 14/14 |

### Remaining

1. **Open bug: transparent header overlaps the page title.** See below.
2. **Verify against the fresh install** carrying the Theme Unit Test data — it is
   built and loaded (`C:\xampp\htdocs\kivora-fresh`, details in `CLAUDE.md`) but
   the theme has not been visually checked there yet, and its menus and widgets
   are not configured.
3. **Manual screen-reader pass** (NVDA/VoiceOver) — needs a human.
4. Upload to WordPress.org.

### Open bug — transparent header overlaps the page title

On the front page the `h1` renders inside the header band, over the branding:
the header occupies 0–81px and the title starts at 32px.

The condition that turns the header transparent and the condition that adds the
compensating body class are not the same condition:

- `header.php` — transparent when the Customizer's `header_transparent` is on
  **and** it is the front page, **or** the page's `_kivora_transparent_header`
  meta is set.
- `Page\Settings::filter_body_class()` (`inc/classes/class-page-settings.php:264`)
  — adds `kivora-has-transparent-header` **only** from the per-page meta.

So the Customizer route produces a transparent header with no body class, and
every rule written to compensate for the overlay never matches.

The CSS half is done and committed: `global.css` §3 reserves
`--kivora-header-height` on any non-stretched layout under a transparent header,
and `header.css` defines the token from the header's own padding and branding
line box. Both are currently dead code.

The fix is to give the two callers one shared helper for the condition, so they
cannot drift apart again, then re-check the overlap and re-run
`node tests/visual/shots.js`.

---

## Incident: working directory emptied, 2026-08-17

While testing a rebuilt release ZIP, `rm -rf kivora-theme kivora` was run in
`wp-content/themes/`. Windows paths are case-insensitive, so `kivora` matched the
live `Kivora` directory and deleted every file inside it.

**Recovered in full for shipping code** — a release ZIP had been built three
minutes earlier, so all 100 shipping files came back current, including that
day's Theme Check fixes. **Lost and rewritten from scratch:** `bin/package.php`
and every script in `tests/`, plus the Composer and PHPCS configuration.

Two things came out of it, both worth keeping:

- **The repository is now under Git** (`git init`, 2026-08-17). It had no version
  control at all, which is what turned a thirty-second mistake into hours of
  rewriting.
- The rebuilt `tests/contrast-check.php` reproduces the previous run's numbers
  exactly (4.83 / 4.85 / 4.91 / 4.94 / 5.02 / 6.61), which is good evidence the
  reconstruction is faithful rather than merely passing.

The rewrite also found two real defects the originals had missed: `kivora.pot`
pointed translators at `wordpress.org/support/theme/Kivora` (built from the local
directory name, a 404), and `CLAUDE.md` was being shipped inside the release ZIP.

---

## Open decisions (resolved)

### A. Two spec colours failed WCAG AA — resolved, spec updated
`06-color-system.md` §3 fixed `success` and `warning` at values that fail the AA
contrast requirement §4 of the same document mandates. The darker values were
adopted and the spec has been corrected to match:

| Token | Old spec value | Contrast | Now shipping | Contrast |
|---|---|---|---|---|
| `success` | `#16A34A` | 3.30:1 (fail) | `#15803D` | 5.02:1 |
| `warning` | `#D97706` | 3.19:1 (fail) | `#B45309` | 5.02:1 |
| `error` | `#DC2626` | 4.83:1 (pass) | unchanged | — |

### B. `accessibility-ready` — resolved, tag restored
Held back until the checklist actually ran. It ran, found two real defects, both
were fixed, and the tag was restored. A manual screen-reader pass is still
recommended before submission.

### C. Primary colour changed
`primary` is `#1E3A5F` (spec value), not the earlier `#2451ff`.

### D. Theme slug — resolved, `kivora`
Was `kivora-theme`; corrected to `kivora` after the official Theme Check plugin
flagged it. See §13 above.

---

## Spec inconsistencies found while implementing — folded back 2026-08-17

All corrected in `C:\github\theme-spec`; the spec and the theme agree again.
Recorded here so the reasoning is not lost.

1. **Colour contrast** — `03-ui-system/06-color-system.md` §3 vs §4, as above.
2. **`inc/customizer/` was unused** — dropped from the tree in
   `01-foundation/03-folder-structure.md` §6. The Customizer is a service class.
3. **`docs/` was missing from a tree that calls itself exhaustive** — `docs/`,
   `tests/`, `bin/`, `rtl.css`, `CLAUDE.md`, `phpcs.xml.dist`, `.wp-env.json`,
   `.editorconfig` and `.gitignore` were all present but unlisted. All added with
   a dev-only marker. `21-documentation.md` §7 now cross-references the tree.
4. **Unexplained empty folders** — `assets/fonts/`, `parts/` and
   `template-parts/layouts/` are annotated as intentionally empty, with a rule:
   an empty folder is fine, an *unannotated* empty folder is a defect.
5. **Composer autoload claim** — `02-development/03-php-standards.md` §2 required
   Composer's PSR-4 autoloader. Wrong twice over: WordPress.org themes ship
   without `vendor/`, and PSR-4 cannot express `class-{name}.php`. §2 now
   specifies the hand-written autoloader, the flattening rule, and the classmap
   requirement. §8's stale `inc/helpers.php` corrected to `inc/helpers/`.
6. **Theme slug** — `theme-spec-lekhar-niyom.md` §3 said `kivora-theme`; corrected
   to `kivora` with the reason recorded.

---

## How to verify changes

The checks live in **`tests/`** — see `tests/README.md`. `npm run check` runs all
of them; they are excluded from the release ZIP and from PHPCS, and each cleans
up any content it creates.

```
npm run check          # everything
composer lint:php      # PHPCS, WordPress-Extra
php bin/package.php    # build the release ZIP
```

Underlying techniques, for when a new check is needed:

Do not trust markup assertions alone — several real bugs (an empty author link,
a header/content misalignment, a search-results overflow) passed string checks
and were only caught by looking at rendered pages.

- **Templates:** bootstrap WordPress from the CLI and render in-process —
  require `wp-load.php`, build a `WP_Query`, assign it to both
  `$GLOBALS['wp_the_query']` and `$GLOBALS['wp_query']`, also set
  `$GLOBALS['post']`, then include the resolved template. One fresh process per
  case (`tests/render-single.php`, `tests/render-page.php`).
- **Plugin compatibility:** the compatibility layer detects plugins by constant,
  so passing `WPSEO_VERSION=99.9` to a render helper simulates an active Yoast
  without installing anything.
- **Visuals:** Playwright is resolved by `tests/visual/playwright.js`. Screenshot
  at desktop (1440x900) and mobile (390x844), assert
  `scrollWidth - clientWidth === 0`, and actually look at the images.
- **URLs:** this install uses the PATHINFO permalink structure, so pretty URLs
  look like `http://localhost/kivora/index.php/about/`. Content created
  programmatically 404s until rewrite rules are flushed, so
  `tests/visual/urls.php` hands Node query-string URLs (`?p=`, `?page_id=`)
  which always resolve.
- **Test data:** create it programmatically and delete it with
  `wp_delete_post( $id, true )` in the same script.
