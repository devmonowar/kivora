# Kivora — project memory

Everything a fresh session needs to continue this theme without re-deriving it.
This file is loaded automatically; keep it current when a decision changes.

- **Detailed state:** `docs/v1-progress.md` (what is left and why)
- **Shipped history:** `CHANGELOG.md`
- **Specification (source of truth):** `C:\github\theme-spec`
- **Verification scripts:** `tests/README.md`
- **Demos:** `docs/demo-library.md` (the demo library, how one is built and tested)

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
- PHPCS (the theme's ruleset, built on WordPress-Extra with the hook-naming sniff
  excluded): **0 errors, 0 warnings**
- WordPress.org review checks: **0 failures** (`tests/theme-check.php`)
- Accessibility: 7 page types, 0 problems; 14/14 keyboard checks
- WCAG AA contrast: all 8 palettes, worst pair 4.83:1
- RTL, visual (desktop + mobile): pass
- Counts: 23 patterns · 7 style variations · 3 page templates · 14 services

### Review status (2026-11-02)

Ticket `https://themes.trac.wordpress.org/ticket/293741`, owner `@acosmin`.
**1.0.4** is the build under review; it carries the full accessibility pass
(closed-menu focus, inert backgrounds, two-tone focus ring, field contrast,
`scroll-padding`, reduced motion, 24px targets, live-search status, and the
accessibility.txt rewrite).

The reviewer left three defects on 1.0.4, all fixed in **1.0.5**:
the admin toolbar covered the mobile menu, `class-demo-library.php` is
demo-import code a theme may not ship, and `excerpt_length()` also ran in
`wp-admin`. The `accessibility-ready` tag was dropped in 1.0.5 at the
maintainer's choice, to avoid a separate accessibility review; the
accessibility work and `accessibility.txt` remain.

Still outstanding:

1. **Manual screen-reader pass** (NVDA/VoiceOver) — needs a human. Automated
   checks cannot judge announcement quality.
2. Playwright is not installed on this machine, so the browser checks
   (`check:visual`, `check:a11y`, `check:align`) cannot run here; the static
   evidence is covered by `check:a11y-ready`.

`docs/v1-progress.md` also lists three judgement calls left for a person — two
Customizer controls that deliberately do nothing in v1, that CSS and JS have
never been linted (`node_modules/` and `vendor/` are both empty), and old local
credentials still in the git history.

**Three demos are built** (2026-08-20): **Creative Studio** (business),
**Fieldnotes** (personal blog) and **Brackenmoor Roastery** (services with a
price list), each imported and verified end to end on a clean install. The third
was authorised by the maintainer over the spec's two-demo rule, and
`03-v1-demo-strategy.md` has been updated to match — see `docs/v1-progress.md`.
Only the roastery is unpublished; the library repo has it committed but not
pushed. The demo library, the build recipe and the import test rig are in
`docs/demo-library.md`. The theme's One Click Demo Import integration was
removed in 1.0.5 (review requirement): the library remains a separate repo, but
the theme no longer reads its manifest.

No known open defects. A code-review pass over the shipping code on 2026-08-19
found and fixed nine, none of which the checks could have caught — the worst
left every Kivora Customizer control inert in the live preview. The reasoning is
in `docs/v1-progress.md`; the rule it leaves behind is in the architecture notes
below.

The transparent-header bug is fixed (2026-08-18), and the
fresh install carrying Theme Unit Test data has been verified — that pass found
and fixed three more defects (blog index on a posts-on-front site, a `<pre>` that
scrolled the page sideways, unstyled tables). Details in `docs/v1-progress.md`.

Spec fold-back is **done** (2026-08-17): six inconsistencies are corrected in
`C:\github\theme-spec`, with the reasoning recorded in `docs/v1-progress.md`.
Spec and theme now agree.

---

## Fresh WordPress install for Theme Unit Test data

Built 2026-08-17. Verified against 2026-08-18: menus are assigned in both
locations and all seven widget areas hold widgets, so the visuals can be judged
as the Theme Unit Test procedure intends.

| | |
|---|---|
| Path | `C:\xampp\htdocs\kivora-fresh` |
| URL | `http://localhost/kivora-fresh` |
| WordPress | 7.0.4, clean install |
| Theme | installed **from the release ZIP** as slug `kivora`, activated |
| Content | Theme Unit Test data imported: 59 posts, 23 pages, 37 attachments |

The database name and the sign-in are in `docs/local-env.md`, which is not
committed — this repository is public, and the same goes for the other two
throwaway installs in `docs/demo-library.md`.

Point the checks at it without copying `tests/` over:

```
KIVORA_WP_LOAD=C:/xampp/htdocs/kivora-fresh/wp-load.php node tests/visual/shots.js
KIVORA_WP_LOAD=C:/xampp/htdocs/kivora-fresh/wp-load.php node tests/visual/a11y-check.js
```

After changing the theme, reinstall it there from the release ZIP rather than
copying single files — the reviewer runs the ZIP, and hand-copied files hide
packaging mistakes.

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
- **Never read a setting during theme load.** `boot()` runs while the theme
  loads. `Theme_Settings` caches on first read, and the Customizer preview only
  installs the option filters it works through at `customize_preview_init`, much
  later — so one early read freezes the saved values into the preview and every
  control stops doing anything. `boot()` registers hooks; the gate goes inside
  the callback. `Theme_Settings::flush()` is hooked as a backstop, not a licence.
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
  constant is detected (page builders drop the sidebar only on posts they
  actually own). The theme emits no schema of its own; structured data is plugin
  territory.
- **Wide and Full alignment is the theme's job, and only without a sidebar.**
  `add_theme_support( 'align-wide' )` puts the buttons in the editor;
  WordPress styles `.alignwide` only inside a `layout: constrained` group, so
  patterns worked and ordinary content did not. The rules are in
  `content.css`, scoped to `.kivora-layout:not([class*="--sidebar-"])` — beside
  a sidebar the column is all the width there is, and breaking out of it puts
  the block on top of the widgets. `npm run check:align` measures all of it.
- **Templates that delegate use `locate_template()`, never `__DIR__`.**
  `category.php`, `tag.php`, `home.php` and `front-page.php` hand off to another
  template; a hard-coded path skips a child theme's override.
- **Intentionally empty folders:** `parts/` (classic/hybrid theme, no block
  templates — `full-site-editing` tag was deliberately dropped),
  `assets/fonts/` (system fonts only), `template-parts/layouts/`.
  They are declared in `$intentionally_empty` in `bin/package.php`, which fails
  the build on any other directory that reaches the ZIP empty — that is how a
  stray `inc/customizer/` was caught still shipping.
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

## The three throwaway installs, and what is in them

All disposable; none of them is the theme's source of truth. Paths, databases
and sign-ins are in `docs/local-env.md` (not committed).

| Install | Holds | Notes |
|---|---|---|
| `kivora-fresh` | Theme Unit Test data | judge visuals here; it has the alignment and markup stress posts |
| `kivora-demo` | the **Brackenmoor Roastery** demo | the demo build site; every build clears it first, global styles included |
| `kivora-import-test` | **Brackenmoor Roastery**, imported | its `MANIFEST_URL` is patched to `127.0.0.1:8099`, on purpose |

Each carries its **own copy of the theme**, installed from the release ZIP. A
copy goes stale the moment the theme changes: Demo 2 was first judged against
a four-day-old copy without anyone noticing. Reinstall before trusting what
you see there.

## Verifying changes

```
npm run check          # all PHP + visual + a11y checks
composer lint:php      # PHPCS, WordPress-Extra
php bin/package.php    # build the release ZIP
```

`npm run check` is offline. The theme no longer talks to the demo library:
that integration was removed in 1.0.5, so there is no network check to run.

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
- **`full-site-editing` tag dropped.** `accessibility-ready` was kept through
  1.0.4 and dropped in 1.0.5 at the reviewer's offer: the accessibility work
  ships, but the release does not wait on a separate accessibility review.
- **`bin/` and `tests/` are dev tooling** — excluded from the release ZIP and
  from PHPCS.
- **Every upload to the ticket gets its own version number.** The first
  submission was 1.0.1; the accessibility-ready fixes are 1.0.2. The reviewer
  has to be able to tell one set of files from the next, and `readme.txt`,
  `style.css` and `KIVORA_VERSION` must agree or the update is rejected.
- **The release ZIP is built last, once, from the finished code.** `kivora-build/`
  is kept empty in between: a stale ZIP beside a current one is how the wrong
  file gets uploaded (an old `kivora-theme-1.0.0.zip` sat there for four days).
  Build it with `php bin/package.php` when the work is done, not as you go.
  `tests/theme-check-plugin.php` refuses to run until the ZIP for the current
  version exists.

---

## Working language

The maintainer writes in Bengali (and Banglish); reply in Bengali. Code,
comments, commit messages, and documentation stay in English.
