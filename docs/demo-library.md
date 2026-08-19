# Demos

Where Kivora's starter demos live, how one is built, and what is still open.
The theme itself ships **no demo content** — this is all outside the package.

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

The niche demo v1 also allows, and the last one v1 gets. A personal journal of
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

## How the theme offers it

`Kivora\Demo\Library` adds `ocdi/import_files` and `ocdi/after_import` and
nothing else, so it is inert unless One Click Demo Import is active. It fetches
the manifest and each demo's descriptor, caches them for six hours, and drops
any demo whose `requires` is newer than the running theme. After an import it
sets the front page, posts page and privacy page by title, assigns menus by
name, sideloads the site icon, and replaces the demo's build URL with the site's
own, and deletes any revision that still carries it — the content importer
makes revisions of its own before the theme is called, so suppressing the
hooks around the rewrite is necessary but not sufficient.

WordPress.org sensitivities, all deliberate: no plugin is bundled or required,
there is no admin page and no nag, and the outbound request is disclosed in
`readme.txt` under **External Services**.

## Rebuilding or adding a demo

1. Build the site on `kivora-demo` from the library repo:
   `php kivora/build/fieldnotes/build.php` (or `creative-studio/build-demo.php`).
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
4. By hand: `demos/<id>.json` (files + `setup`, including `source_url`),
   the `demo-library.json` entry, a 1200x675 preview, the `CREDITS.md` rows,
   and the browsable pages.
5. `php tests/demo-library-check.php` — the shipped code against the real
   public URLs. Then test the import end to end before pushing — below.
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
   `kivora_theme_settings`, and that no content still points at the build URL.

Last run: everything above passed, with no broken images and no horizontal
overflow on any imported page.

## Verified live

GitHub Pages serves the whole library (both demos, rechecked 2026-08-20):
manifest, both descriptors, the asset files, the previews and all 25 images. `tests/demo-library-check.php`
asks `Kivora\Demo\Library` itself for the demos, over the real URLs, and passes.

That check found one defect immediately: neither theme in the library wrote
`preview_url`, which the theme reads and hands to One Click Demo Import, so the
demo card had no **Preview Demo** button and there was no way to see the demo
without importing it. Fixed in the library, not the theme — no release needed,
which is the point of hosting the demos outside the package.

## Open

- **Both demos v1 allows are built.** A third is v2 work.
- The importer **adds** content, it does not replace it, so a site that already
  has posts ends up with both. The demo page says so; there is nothing to fix.
- Images are 1024px at their widest, which is what the CC0 sources offered.
  Fine for the layouts in use, and it keeps the import light.
