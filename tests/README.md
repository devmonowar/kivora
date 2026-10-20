# Kivora verification scripts

Checks written while building v1. They are **development tooling** — excluded
from the release ZIP by `bin/package.php` and from PHPCS by `phpcs.xml.dist`.

Run them after any substantial change, and again before submitting to
WordPress.org. Several real defects reached "looks finished" and were caught
only by these: a missing `h1` on the blog index, links with no accessible name,
entire page bodies rendering inside search results, a header that never lined up
with the content, and a POT that sent translators to a 404.

All scripts create any test content they need and delete it again, so running
them leaves the database as it was.

## PHP checks

Run from the theme root:

```
php tests/theme-check.php         # WordPress.org review requirements
php tests/theme-check-plugin.php  # the official Theme Check plugin, headless
php tests/contrast-check.php      # WCAG AA contrast, theme.json + every style variation
php tests/pattern-check.php       # block pattern headers, markup, registration
php tests/i18n-test.php           # compiles a throwaway translation and proves it loads
php tests/single-post-test.php    # every Single Post System feature end to end
php tests/page-template-test.php  # page templates and per-page overrides
php tests/blog-index-test.php     # the posts index on a posts-on-front site
php tests/accessibility-ready.php # the accessibility-ready tag's static evidence
php tests/hero-slider-test.php    # the slider pattern and the script that drives it
```

`accessibility-ready.php` is the machine-checkable half of the WordPress.org
accessibility-ready review: `accessibility.txt` exists and every field in it is
filled in, the screen-reader class it names is really styled (with `clip-path`,
not only the retired `clip`), the skip link is the first focusable element and
every template's `<main>` carries `tabindex="-1"` so focus moves into it, no
file uses a positive `tabindex`, no `target="_blank"` link opens a new tab
without announcing it, and the slider's autoplay has a pause control that
honours reduced-motion. It asserts that the new-tab check found a link at all,
so a broken selector cannot make it pass over nothing. The behavioural half --
focus order, zoom reflow, announcement quality -- is in the browser checks and
in the manual screen-reader pass, and cannot be proved here.

`hero-slider-test.php` covers the join between the pattern and the script,
which is where the slider actually broke: the configuration block was gated on
the pattern slug, which never appears in post content, so nothing was printed
and the module returned at its first line. It renders a real page carrying the
pattern, then asserts the JSON is there, is valid, and carries every label —
including the pause control — and that the stylesheet still loads.

`contrast-check.php` needs no WordPress; the rest bootstrap it via
`bootstrap.php`, which finds `wp-load.php` by walking up from this directory.

`theme-check-plugin.php` additionally needs the official plugin present (it need
not be activated):

```
wp plugin install theme-check
```

`render-single.php`, `render-page.php` and `render-home.php` are helpers, not
standalone checks: they render one post, page, or the posts index through the
template hierarchy in a fresh process. That avoids depending on permalink
behaviour and stops enqueue state leaking between cases. `render-home.php`
additionally forces `show_on_front` to `posts` by filter, so the configuration
this install does not use is still covered without changing any setting.

The first two take an optional `CONSTANT=value` argument that is defined before
WordPress loads — which is how plugin compatibility is tested, since the
compatibility layer detects plugins by constant:

```
php tests/render-single.php 15 WPSEO_VERSION=99.9
```

`align-check.js` is the odd one: it creates a throwaway page carrying a wide-
and a full-aligned block (`align-fixture.php`), measures them against the
reading column at both viewports, and deletes it again. No install is
guaranteed to have content using those two buttons, and the failure it guards
is invisible to markup assertions -- the block renders, it is simply the wrong
width. It checks both directions: wide has to break out of the column where
there is room, and has to stay inside it beside a sidebar, where breaking out
puts the block on top of the widgets.

## The demo library

```
php tests/demo-library-check.php   # the public demo library, as the theme reads it
```

This one goes over the network, so it is **not** part of `npm run check`; run
it before publishing a demo and after any change to the library repo
(`C:\github\wp-theme-demo-library`). It calls the shipped
`Kivora\Demo\Library` against the real manifest URL, so it exercises the same
path a buyer will, and asserts every URL resolves, every field the theme reads
is actually written, the export is well-formed XML, and `setup.source_url`
still appears inside it -- that last one fails silently otherwise, importing
cleanly while every internal link keeps pointing at the machine the demo was
built on. See `docs/demo-library.md`.

## Browser checks

```
node tests/visual/shots.js           # 7 page types at desktop + mobile, flags overflow and JS errors
node tests/visual/rtl-check.js       # same pages with dir="rtl" and rtl.css applied
node tests/visual/a11y-check.js      # landmarks, headings, accessible names, labels, alt, tab order, skip link
node tests/visual/keyboard-check.js  # search modal focus trap + Escape + focus restore; mobile nav; skip link
```

Screenshots land in `tests/visual/shots/`.

The URLs under test are not hardcoded — `tests/visual/urls.php` resolves them
through WordPress and hands them to Node as JSON. It returns query-string forms
(`?p=`, `?page_id=`) because those resolve even when rewrite rules have not been
flushed.

Playwright is resolved by `visual/playwright.js`, which tries a local install,
then `$KIVORA_PLAYWRIGHT`, then the shared install this project has been using.
If none is present:

```
npm install --no-save playwright
npx playwright install chromium
```

## Coding standards

```
composer install        # once
composer lint:php       # PHPCS, WordPress-Extra
vendor/bin/phpcbf       # auto-fix what is fixable
```

## What these do not cover

- **Screen reader testing.** Automated checks confirm structure, not how a page
  actually sounds. Do a manual NVDA or VoiceOver pass before submission.
- **Real plugin integrations.** The compatibility layer is verified by
  simulating plugin constants, not by installing Elementor or Yoast.
- **A fresh install with Theme Unit Test data.** These run against whatever
  content this site has.
- **Child themes.** Nothing here runs with one active, and two defects lived
  there: `style.css` was never enqueued, and four templates delegated with
  `require __DIR__` instead of `locate_template()`. Verified once by hand --
  drop a `style.css` with `Template: Kivora` and an `archive.php` into
  `wp-content/themes/`, point the `stylesheet` option at it, load the site and a
  category archive, then put the option back.
- **Importing a demo.** `demo-library-check.php` proves the library is
  reachable and coherent, not that a real import lands correctly. That rig is in
  `docs/demo-library.md` and needs a throwaway install.
