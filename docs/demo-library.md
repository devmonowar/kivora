# Demos

Where Kivora's starter demos live, how one is built, and what is still open.
The theme itself ships **no demo content** — this is all outside the package.

> **1.0.5:** the theme's demo-import integration (`Kivora\Demo\Library`) was
> removed because a theme may not ship demo-import code. The library and the
> build recipe below still exist; the theme simply does not read the manifest
> any more, and the "Theme side" row and import-test rows are historical.

## The pieces

| Thing | Where |
|---|---|
| Demo library repo | `C:\github\wp-theme-demo-library` (GitHub Pages) |
| Kivora's folder in it | `kivora/` — manifest, per-demo JSON, previews, assets |
| Public manifest | `https://devmonowar.github.io/wp-theme-demo-library/kivora/demo-library.json` |
| Theme side | `Kivora\Demo\Library` (`inc/classes/class-demo-library.php`) |
| Demo build site | `C:\xampp\htdocs\kivora-demo` |
| Import test site | `C:\xampp\htdocs\kivora-import-test` |
| Build scripts | `kivora/build/` **in the library repo** — committed, not scratch |
| Their databases and sign-ins | `docs/local-env.md`, not committed |

The manifest URL is a **frozen public API**: released installs ask for that
exact address, so it must never move.

## Demo 1 — Creative Studio (2026-08-19)

Northline Studio, a fictional three-person design and development studio.
7 pages (Home, About, Our approach as a child page, Services, Journal, Contact,
Privacy policy), 6 posts across 3 categories with tags, excerpts, featured
images, one sticky and a comment thread, 15 images, 2 menus (one with a
submenu), 5 widget areas, logo, site icon, and the theme's own settings.

Every page is assembled from the **theme's registered patterns**, not from
hand-written markup — a demo that drifts from the patterns stops demonstrating
the theme. The build script pulls each pattern out of the registry, swaps the
placeholder for a real photograph, and rewrites only the copy that sells the
theme rather than the studio (the features row and the FAQ). If a pattern's
wording changes in the theme, the build prints a warning instead of silently
shipping the theme's marketing copy inside a client demo.

## Demo 2 — Fieldnotes (2026-08-20)

The niche demo of the original two. A personal journal of
walking and writing: 6 pages (Home, About, Journal, Photographs, Contact,
Privacy policy), 8 posts across 3 categories with one sticky and a comment
thread, a wide gallery, 10 CC0 photographs, 2 menus, the sidebar and three of
the four footer columns.

Two decisions worth keeping:

- **Its settings differ from Creative Studio's on purpose** — sidebar on the
  left, none on a single post, no sticky header. Two demos that look alike
  demonstrate nothing about the controls.
- **No portrait, and nobody identifiable in any photograph.** The CC0 portraits
  Openverse offers are of real people; a demo that lands on other people's
  sites is the wrong place to carry a face. The footer copyright names nobody
  either, because that string is a setting rather than content and would credit
  a fictional author on the importer's own site.

Building it found two defects in the theme, both now fixed: wide and full
alignment did nothing outside a pattern, and the guard against leaving the
build address in a page revision removed a hook WordPress stopped using in
6.4. Openverse is also worth a note — it sits behind Cloudflare now and
answers a burst of anonymous searches with a 429, so the image fetcher paces
itself at one search every twenty-five seconds.

## Demo 3 — Brackenmoor Roastery (2026-08-20)

Built at the maintainer's request on 2026-08-20, which supersedes the two-demo
rule in `03-v1-demo-strategy.md` §1 — see `v1-progress.md`. A small coffee
roastery supplying cafés, delis and offices: 9 pages (Home, About, Services with
Wholesale coffee nested under it, Stockists, Pricing, Journal, Contact, Privacy
policy), 6 posts across 3 categories with one sticky and a comment thread, 16
CC0 photographs, 7 drawn marks, 2 menus, the sidebar and all four footer
columns.

Its shape came from a reference the maintainer supplied — a long, dense,
section-stacked business homepage of the kind sold as an HTML template. What was
copied is the *arrangement*: hero, service cards, features, a grid of work,
a band of numbers, a price list, quotes, recent writing, client logos, a closing
call to action. Nothing else is shared. The colours are the theme's own Forest
variation rather than the reference's indigo and pink, the type is the system
stack rather than Poppins, and every word and photograph is this demo's.

Three decisions worth keeping:

- **It is the demo that changes the theme's colours.** `setup.style_variation`
  is new, and this is the only demo that uses it. Two demos in the theme's
  default navy demonstrate the palette; a third that arrives green demonstrates
  that the palette is a setting.
- **The industry was chosen by what could actually be photographed.** The first
  attempt was a renewable-energy installer, and it died on the image supply:
  Openverse's CC0 for technical subjects is almost entirely rawpixel, which
  prints a watermark across the file it serves, and StockSnap — where the other
  two demos' photographs came from — returns nothing at all for "solar panels".
  Coffee it is. `--source=stocksnap` is now an option on the fetcher so the
  next demo finds that out in one search rather than sixteen.
- **No team section, and no portrait.** Same reasoning as Fieldnotes: the one
  CC0 group photograph on offer was taken at a real event. Creative Studio
  already demonstrates that pattern.

Building it needed five new patterns in the theme — pricing, work grid, logo
row, process steps and the composite homepage — and found one defect in the
library's own tooling: the build scripts merged the demo's settings onto
whatever was already saved on the rebuildable demo install, so Fieldnotes'
footer line turned up at the bottom of a coffee roastery. They start from
`Theme_Settings::defaults()` now.

## How the theme offered it (1.0.4 and earlier)

*Removed in 1.0.5 — kept here as a record of what the integration did.*

`Kivora\Demo\Library` added `ocdi/import_files` and `ocdi/after_import` and
nothing else, so it was inert unless One Click Demo Import was active. It
fetched the manifest and each demo's descriptor, cached them for six hours, and
dropped any demo whose `requires` was newer than the running theme. After an
import it set the front page, posts page and privacy page by title, assigned
menus by name, sideloaded the site icon, switched to the style variation the
demo named, and replaced the demo's build URL with the site's own, deleting any
revision that still carried it — the content importer makes revisions of its
own before the theme is called, so suppressing the hooks around the rewrite was
necessary but not sufficient.

The integration is gone because a theme may not ship demo-import code. The
theme now reads no manifest and makes no external request, so `readme.txt` no
longer needs an **External Services** section.

## Rebuilding or adding a demo

1. Build the site on `kivora-demo` from the library repo:
   `php kivora/build/fieldnotes/build.php` (or `creative-studio/build-demo.php`,
   or `roastery/build.php`).
   Re-runnable; each run clears the previous one. The copy is in that folder's
   `content.php`; the images are the published ones in `assets/<id>/uploads/`.
   `kivora/build/README.md` describes the whole loop, including how the CC0
   photographs were found.
2. Look at every page at 1440x900 and 390x844, and run the theme's own checks
   against it: `KIVORA_WP_LOAD=C:/xampp/htdocs/kivora-demo/wp-load.php node tests/visual/shots.js`
   (and `a11y-check.js`, `keyboard-check.js`, `rtl-check.js`).
3. Export: `wp eval-file tools/export-demo.php <demo-id> C:\github\wp-theme-demo-library`
   from the demo site. It writes content, widgets, customizer, uploads and the
   attachment map, and rewrites media URLs to the library.
4. By hand: `demos/<id>.json` (files + `setup`: `source_url`, and optionally
   `site_icon` and `style_variation`),
   the `demo-library.json` entry, a 1200x675 preview, the `CREDITS.md` rows,
   and the browsable pages.
5. Test the import end to end before pushing — below. (The theme's
   `tests/demo-library-check.php` was removed with the integration in 1.0.5, so
   there is no automated pass left to run; the import rig below is the check.)
6. Commit and push the library. **No theme release is needed.**

## Testing an import locally

WordPress blocks loopback HTTP requests, so the rig is:

1. Copy the library to a scratch dir and rewrite
   `https://devmonowar.github.io/wp-theme-demo-library` to
   `http://127.0.0.1:8099` in its JSON and `content.xml`.
2. `php -S 127.0.0.1:8099` in that copy.
3. In the test install, an mu-plugin returning true for
   `http_request_host_is_external` and adding 8099 to `http_allowed_safe_ports`.
4. Install the theme from the release ZIP, point `MANIFEST_URL` at the local
   server **in that copy only**, activate One Click Demo Import, then
   `wp ocdi list` and `wp ocdi import --predefined=0`.
5. Check: pages and posts, images actually sideloaded into the site's own
   uploads, menus in both locations, front/posts/privacy pages, the site icon,
   `kivora_theme_settings`, the colour of `--wp--preset--color--primary` if the
   demo names a variation, and that no content still points at the build URL.

Last run (Brackenmoor Roastery, 2026-08-20): 9 pages, 6 posts, 3 comments, both
menus, all five widget areas, logo and site icon set, primary `#166534`, exactly
one `wp_global_styles` post and it carries the `wp_theme` term. No broken
images, no horizontal overflow, 0 accessibility problems.

Two things this run caught. The export carried the site's `wp_global_styles`
post, because WordPress marks that type `can_export` — so a colour scheme would
have travelled twice, once as an opaque post and once through `style_variation`.
The export tool drops it now. And the demo had no site icon after import, for
the dull reason that the descriptor did not name one; `site_icon` is a `setup`
key and it is easy to forget.

## Verified live (before 1.0.5)

GitHub Pages serves the whole library: manifest, every descriptor, the asset
files, the previews and the images. Until 1.0.5, `tests/demo-library-check.php`
asked `Kivora\Demo\Library` itself for the demos, over the real URLs, and
passed. That script went with the integration, so the theme no longer touches
these URLs at all.

Brackenmoor Roastery is **not published yet** — it is committed and verified
against a local copy of the library.

That check found one defect immediately: neither theme in the library wrote
`preview_url`, which the theme read and handed to One Click Demo Import, so the
demo card had no **Preview Demo** button and there was no way to see the demo
without importing it. Fixed in the library, not the theme — no release needed,
which is the point of hosting the demos outside the package.

## Open

- **Three demos are built.** The spec said two; the third was authorised on
  2026-08-20 and `03-v1-demo-strategy.md` has been updated to match. A fourth
  is not planned.
- The importer **adds** content, it does not replace it, so a site that already
  has posts ends up with both. The demo page says so; there is nothing to fix.
- Images are 1024px at their widest, which is what the CC0 sources offered.
  Fine for the layouts in use, and it keeps the import light.
