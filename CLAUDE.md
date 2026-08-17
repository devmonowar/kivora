# Kivora — project memory

Everything a fresh session needs to continue this theme without re-deriving it.
This file is loaded automatically; keep it current when a decision changes.

- **Detailed state:** `docs/v1-progress.md` (what is left and why)
- **Shipped history:** `CHANGELOG.md`
- **Specification (source of truth):** `C:\github\theme-spec`
- **Verification scripts:** `tests/README.md`

---

## Where things are

| Thing | Path |
|---|---|
| Working directory | `C:\xampp\htdocs\kivora\wp-content\themes\Kivora` |
| Local site | `http://localhost/kivora/` (XAMPP) |
| Release ZIP | `..\kivora-build\kivora-1.0.0.zip` |
| Spec repo | `C:\github\theme-spec` |
| Playwright | `C:\Users\88018\playwright-tools\` |

The folder is `Kivora` but the **WordPress.org slug is `kivora`** — it must equal
`sanitize_title_with_dashes()` of the Theme Name, and must equal the text domain,
or language packs never arrive. `bin/package.php` packages into a `kivora/`
folder. The local folder is not renamed only because that would deactivate the
theme on this install.

**The repository is under Git** (initialised 2026-08-17, after an accidental
deletion — see the incident note in `docs/v1-progress.md`). Commit before running
anything destructive.

> **Windows paths are case-insensitive.** `rm -rf kivora` in `wp-content/themes/`
> deletes `Kivora`. Never pass a bare theme-ish name to a recursive delete; use
> an absolute path and list it first.

---

## Scope rule — read before starting anything

**v1 only.** No v2 work (dark mode, WooCommerce, 50+ demos, advanced
customization) until v1 is complete *and approved* by WordPress.org —
`07-ai-and-roadmap/01-project-roadmap.md` §2, `02-ai-development-rules.md` §8.

Also: **no new npm/composer packages without explicit approval**
(`02-ai-development-rules.md` §3).

---

## Current status — v1 is feature-complete (2026-08-17)

All 12 planned steps are done, plus the official Theme Check pass. Verified at
the last run:

- **Official Theme Check plugin: 0 required, 0 warnings** (`tests/theme-check-plugin.php`)
- PHPCS (WordPress-Extra): **0 errors, 0 warnings**
- WordPress.org review checks: **0 failures** (`tests/theme-check.php`)
- Accessibility: 7 page types, 0 problems; 14/14 keyboard checks
- WCAG AA contrast: all 8 palettes, worst pair 4.83:1
- RTL, visual (desktop + mobile): pass
- Counts: 18 patterns · 7 style variations · 3 page templates · 12 services

### Remaining before submission

1. **Finish the transparent-header bug below** — the only known open defect.
2. **Verify against the fresh install** (built and loaded, see below; the theme
   is installed there but has not been visually checked yet).
3. **Manual screen-reader pass** (NVDA/VoiceOver) — needs a human. Automated
   checks cannot judge announcement quality, and the accessibility-ready review
   is done by a person.
4. Upload to WordPress.org.

Spec fold-back is **done** (2026-08-17): six inconsistencies are corrected in
`C:\github\theme-spec`, with the reasoning recorded in `docs/v1-progress.md`.
Spec and theme now agree.

---

## ⚠️ Pick up here — open bug, root cause already found

**The transparent header overlaps the page title.** On the front page the title
renders *inside* the header band, on top of the branding: header occupies
0–81px, the `h1` starts at 32px.

**Root cause — two conditions that should agree, don't:**

- `header.php` makes the header transparent when *either* the Customizer setting
  `header_transparent` is on **and** it is the front page, **or** the page's own
  `_kivora_transparent_header` meta is set.
- `Page\Settings::filter_body_class()` (`inc/classes/class-page-settings.php:264`)
  adds the `kivora-has-transparent-header` body class **only** from the per-page
  meta.

So on the front page with the Customizer setting, the header goes transparent
but the body class is never added, and every stylesheet rule that compensates
for the overlay is inert. Confirmed in the browser: `bodyHasClass: false` while
the header carries `kivora-site-header--transparent`.

**The CSS half is already written and committed** — `global.css` §3 reserves
`--kivora-header-height` for any non-stretched layout under a transparent
header, and `header.css` defines that token. Both are correct and both are
currently dead code.

**The fix:** make `filter_body_class()` use the same condition as `header.php`.
Best done by extracting that condition into one helper both call, so they cannot
drift again. Then re-check the overlap and re-run `node tests/visual/shots.js`.

---

## Fresh WordPress install for Theme Unit Test data

Built 2026-08-17 and ready to use — this is task 2 above.

| | |
|---|---|
| Path | `C:\xampp\htdocs\kivora-fresh` |
| URL | `http://localhost/kivora-fresh` |
| Database | `kivora_fresh` (root, no password) |
| Admin | `admin` / `admin` |
| WordPress | 7.0.4, clean install |
| Theme | installed **from the release ZIP** as slug `kivora`, activated |
| Content | Theme Unit Test data imported: 59 posts, 23 pages, 37 attachments |

Point the checks at it without copying `tests/` over:

```
KIVORA_WP_LOAD=C:/xampp/htdocs/kivora-fresh/wp-load.php node tests/visual/shots.js
KIVORA_WP_LOAD=C:/xampp/htdocs/kivora-fresh/wp-load.php node tests/visual/a11y-check.js
```

Menus and widgets are **not** set up there yet — the Theme Unit Test procedure
expects a menu assigned to each location and widgets in each area, so do that
before judging the visuals.

---

## Architecture facts that are easy to get wrong

- **Autoloader is hand-written** in `functions.php`, not Composer. Themes on
  WordPress.org ship without `vendor/`. `Kivora\Assets\Manager` →
  `inc/classes/class-assets-manager.php` (namespace segments hyphenated,
  lowercased, flattened into one folder).
- **Composer uses `classmap`, not `psr-4`.** PSR-4 cannot express the
  `class-{name}.php` convention and was silently skipping all 12 classes.
  Composer is dev-only (PHPCS); it must never be required to run the theme.
- **Every service exposes `boot()`** and is registered in the `$kivora_services`
  array in `functions.php`.
- **Hook format is `kivora/{location}/{action}`** (`02-naming-conventions.md` §4).
  This conflicts with WPCS `ValidHookName`, which is excluded in
  `phpcs.xml.dist` for that reason. The spec wins — do not "fix" the hooks.
- **No build step, deliberately.** The spec's Vite/PostCSS pipeline
  (`07-build-system.md` §2) was not adopted: CSS is hand-written modern CSS, JS
  is native ES modules via `wp_enqueue_script_module()`, and both ship
  as-authored. Rationale and the migration path are in `docs/v1-progress.md`.
- **Form controls use `:where()`** so plugin CSS wins with zero specificity — no
  form-plugin shim needed.
- **Compatibility layer** loads `inc/compatibility/{key}.php` only when a plugin
  constant is detected (SEO plugins suppress the theme's JSON-LD; page builders
  drop the sidebar only on posts they actually own).
- **Intentionally empty folders:** `parts/` (classic/hybrid theme, no block
  templates — `full-site-editing` tag was deliberately dropped),
  `assets/fonts/` (system fonts only), `template-parts/layouts/`.
- **Text domain is `kivora`.** Never use the `_()` shorthand. Regenerate the POT
  whenever strings change: `npm run i18n`. Check the `Report-Msgid-Bugs-To`
  header afterwards — WP-CLI builds it from the *directory* name, so it comes out
  as `/theme/Kivora` and must be lowercased.
- **Core CSS classes are the theme's job.** `.alignleft`, `.alignright`,
  `.aligncenter`, `.wp-caption`, `.wp-caption-text`, `.gallery-caption`,
  `.sticky`, `.bypostauthor` and `.screen-reader-text` are generated by
  WordPress, not by the theme, and live in `global.css` §5. The theme's own
  utility is `.kivora-sr-only`; both are styled.

---

## Verifying changes

```
npm run check          # all PHP + visual + a11y checks
composer lint:php      # PHPCS, WordPress-Extra
php bin/package.php    # build the release ZIP
```

**Do not trust markup assertions alone.** Several real bugs (an empty author
link, a header/content misalignment, a search-results overflow) passed string
checks and were caught only by looking at rendered pages.

- **Templates:** bootstrap WordPress from the CLI and render in-process —
  require `wp-load.php`, build a `WP_Query`, assign it to both
  `$GLOBALS['wp_the_query']` and `$GLOBALS['wp_query']`, set `$GLOBALS['post']`,
  then include the resolved template. One fresh process per case.
- **Visuals:** screenshot at 1440x900 and 390x844, assert
  `scrollWidth - clientWidth === 0`, and actually look at the images.
- **Permalinks:** this install uses PATHINFO, so URLs look like
  `http://localhost/kivora/index.php/about/`. Programmatically created content
  404s until rewrite rules are flushed; `?pagename=slug` is the fallback.
- **Test data:** create it programmatically and delete it with
  `wp_delete_post( $id, true )` in the same script.

---

## Decisions already made (do not re-open without asking)

- **`success` / `warning` colours differ from the spec.** The spec's values fail
  the AA contrast rule the same document mandates, so darker values ship:
  `success #15803D`, `warning #B45309`. `06-color-system.md` §3 has been updated
  to match.
- **`primary` is `#1E3A5F`** (the spec value), not the earlier `#2451ff`.
- **`full-site-editing` tag dropped**, `accessibility-ready` restored after the
  checklist actually ran and two real defects were fixed.
- **`bin/` and `tests/` are dev tooling** — excluded from the release ZIP and
  from PHPCS.

---

## Working language

The maintainer writes in Bengali (and Banglish); reply in Bengali. Code,
comments, commit messages, and documentation stay in English.
