# Changelog

All notable changes to Kivora are documented in this file.

## [1.0.5] - 2026-11-02

### Changed

- Removed the `accessibility-ready` tag from `style.css` and `readme.txt`, at
  the reviewer's suggestion: the theme keeps all of the accessibility work but
  does not hold the release for a separate accessibility review.
- Removed the One Click Demo Import integration (`class-demo-library.php`). A
  theme may not bundle demo-import code, so the class, its service
  registration, its check and the readme's external-service disclosure are
  gone. The theme now makes no external requests.

### Fixed

- The mobile menu opened underneath the WordPress admin toolbar, which hid its
  top row and close button. It now starts below the toolbar using WordPress's
  `--wp-admin--admin-bar--height`.
- The search dialog had the same problem: its panel and close button slid
  under the toolbar. The panel now starts below it.
- The excerpt-length filter overrode core's excerpt length inside `wp-admin`
  too; admin requests now keep the length they were given.

## [1.0.4] - 2026-10-22

### Fixed

- The closed mobile panel was only moved off-screen with a transform, so Tab
  walked through all of its links before reaching the search and menu buttons,
  and screen readers offered a menu nobody could see. It is now
  `visibility: hidden` while closed (WCAG 2.4.3, 2.4.7).
- The focus trap counted collapsed submenu links as its last element, so Tab
  escaped the mobile panel whenever the last menu item had children. Only
  reachable elements are counted now.
- Back to top hid itself under the focused button, dropping focus onto
  `<body>`. Focus now moves to the main region.
- The mobile menu and the search dialog make everything outside them `inert`
  and lock page scrolling while open (`background-inert.js`). The mobile menu
  also closes when the window widens past the mobile breakpoint, instead of
  staying flagged open with the page still inert.
- The focus ring was the primary colour, which measured 1:1 on primary
  surfaces (announcement bar, CTA cards, dark heroes). It is now a two-tone
  ring: a background-coloured outline with a foreground-coloured ring outside.
- Form field borders were the muted colour at 50%, about 2:1 against every
  palette background. They now use the muted colour whole (WCAG 1.4.11).
- The sticky header covered focused elements and in-page link targets; the
  root now reserves its height with `scroll-padding-top` (WCAG 2.4.11).
- Live search inserted the whole result list into a live region and said
  nothing when there were no results. A status line announces the count, or
  that nothing was found (WCAG 4.1.3). A malformed config block no longer
  throws.
- Submenu toggles were all named "Expand submenu" and claimed
  `aria-haspopup`. Each is now named after its item, without the popup claim.
  A submenu opened by hovering can be dismissed with Escape (WCAG 1.4.13).
- Hero slider dots are 24px targets (WCAG 2.5.8), the pause control is first
  in the slider, and the active dot and the reading progress bar survive
  Windows High Contrast mode.
- The search dialog's close button is at least 32px square.
- Widgets were each wrapped in an unnamed `<aside>`, adding a dozen
  complementary landmarks inside the sidebar. They are `<section>` elements
  now, and the author bio carries a label.
- Pattern buttons had no `href`, so they could not be reached by keyboard.
- A page that hides its title and has no h1 in its content gets a
  screen-reader-only h1. The check follows synced patterns (`core/block`) and
  registered patterns (`core/pattern`), so a heading kept in one of those no
  longer earns the page a second h1.
- The overlay scroll lock also holds `<body>`, and the mobile panel and the
  search dialog contain their own overscroll, so a touch drag on older iOS
  Safari does not scroll the page behind them.

- A second audit pass, theme files only:
  - Over a hero, only the top-level menu links and their submenu chevrons turn
    background-coloured, and only on the wide layout. Dropdowns and the mobile
    panel had background text on a background surface (1:1).
  - Links in Text and paragraph widgets keep their underline; only list links
    in widgets drop it (WCAG 1.4.1). Breadcrumb links are underlined too.
  - The current menu item is underlined, not marked by colour alone.
  - Gold (secondary) eyebrow text on a white surface in the Contact and
    Guarantee patterns is primary now: secondary on background measured
    1.23:1 to 2.16:1.
  - The simple Older/Newer pagination labels pointed the wrong way.
  - Back to top keeps the dark band of the focus ring (its drop shadow
    replaced it), and is never hidden while it has focus.
  - Multi-page post links are 40px targets with an edge, named "Post pages".
  - A page or post whose content already has an h1 (a hero pattern) prints
    its visible title as a paragraph styled like the h1, so there is one h1.
  - Comparison cells say "Not included" instead of a bare em dash; the awards
    pattern says "5/5" instead of a star glyph.
  - The comment form heading is an h2, not core's h3.
  - The email share link no longer claims to open a new tab.
  - The search dialog scrolls itself when its results outgrow the viewport
    (400% zoom, landscape phones), and live search clears a pending request
    when the field is emptied. Result counts use proper plural forms.
  - Each script feature starts in its own try/catch, so one failure does not
    leave the mobile menu dead; without script, submenus open on focus.
  - A submenu opened with its toggle closes when focus leaves the navigation.
  - The hero slider resumes only when neither the pointer nor focus is inside
    it, stops if "reduce motion" is turned on mid-visit, translates its
    carousel/slide role descriptions, darkens its control shells to 70%, and
    mirrors its arrows in right-to-left languages.
  - The sticky sidebar sticks below a sticky header instead of under it.
  - Placeholder text uses the muted colour (4.5:1 in every palette); the
    current page number, tag chips, submit buttons and search panel keep an
    edge in Windows High Contrast mode.
  - The quote border moves to the reading-start side in right-to-left
    languages.
  - The announcement bar is a labelled region, Back to top sits inside the
    footer landmark, Navigation Menu widgets print a labelled `<nav>`, and the
    menu toggle is not rendered when no Primary menu is assigned.
  - An untitled post gets its own breadcrumb ("Untitled") instead of marking
    its category as the current page.
  - If main.js or one of its modules fails to load, the page falls back to
    the no-js styles at the load event, so the mobile menu shows as a plain
    list instead of hiding behind a toggle that does nothing; the toggle is
    only shown when the script runs.
  - Back to top hides again as soon as it loses focus near the top of the
    page, instead of waiting for the next scroll.
  - Tapping a blank part of an open submenu on a touch screen no longer
    closes it; only moving focus to another element outside the menu does.
- Checked against each item of the accessibility-ready guidelines
  (wpaccessibility.org), as a reviewer would:
  - Hero patterns (centered, minimal, split, slider) use an h2 at the h1 size.
    Inserting every pattern into one page, as the review's Block Patterns page
    does, gave that page five h1s; the page title now owns the only h1.
  - The hero slider's overlay is 90% (white text cleared only 4.37:1 over a
    light photo in the Forest palette at 80%), its eyebrow text is white, and
    slides scrolled out of view are inert, so Tab and screen readers stay on
    the visible slide.
  - The extra space above section headings in content skips those hero h2s,
    so the heroes keep the spacing they had as h1s.
  - The footer opens with a screen-reader-only "Footer" heading: a section the
    theme defines that is not a named landmark needs one.
  - The breadcrumb separator and the submenu chevrons are generated content
    with empty alternative text, so screen readers no longer read the glyphs.
  - Four patterns no longer show "This block contains unexpected or invalid
    content" in the editor, checked with the editor's own block parser (all 29
    patterns now validate): the About media-text block lost a padding style the
    block cannot store, the comparison table declares its auto layout and drops
    the colour classes table cells cannot carry (its intro no longer mentions
    ticks and dashes), and the outline buttons in Contact and the hero slider
    lose a stray `has-background` class, which also makes them the transparent
    outline they were meant to be.
- A combined sweep on a site set up the way a reviewer sets one up (a
  three-level menu, announcement bar, sticky header and sidebar, live search,
  a transparent header over a hero, a markup post with page breaks and
  comments, and every pattern on one page): axe-core on fifteen templates at
  desktop and phone widths, the eight palettes, real keyboard runs through the
  desktop and mobile menus, right-to-left, text spacing, and the editor's own
  block validation. It found and fixed:
  - Tables and code blocks that scroll sideways (a four-column table on a
    phone) could not be reached by keyboard. While they overflow they are now
    a focusable group named after their caption, or "Scrollable content"
    (`scrollable-regions.js`, WCAG 2.1.1).
  - The simple header pattern's navigation block had no links of its own, so
    core filled it with a page list rendered as a list inside a list. It now
    carries its sample links.
  - Closing the mobile menu or the search dialog sends focus back to the
    button that opened it even when the browser never focused that button
    (Safari on tap), instead of leaving it inside the hidden panel.
  - `accessibility.txt` follows the standard format: "Audited by" lists the
    WordPress.org user only, and the methodology describes this audit.

### Changed

- The readme no longer tells site owners to install One Click Demo Import. The
  accessibility-ready guidelines ask reviewers to test every plugin a theme
  recommends; the theme needs none, and the External Services section still
  discloses the requests made if that plugin is already active.

### Added

- `prefers-reduced-motion` support for every CSS transition and animation.

## [1.0.3] - 2026-10-20

### Fixed

- A post saved without a title renders "Untitled" as its heading and as the
  text of its listing link. Before, such a post lost its only `h1` and its card
  link had no accessible name (WCAG 2.1 SC 2.4.4). The Theme Unit Test data
  includes exactly this case.
- `Requires at least` is now 6.6. The theme's `theme.json` and every bundled
  style variation declare schema version 3, which WordPress only understands
  from 6.6: on 6.5 the palette, type scale and spacing presets were ignored and
  the theme fell back to core defaults.
- The readme's contributor name is the WordPress.org account that exists, its
  pattern count matches the 29 patterns that ship, and its tag list matches
  `style.css`.

### Changed

- Formatting only: the PHP files now pass the theme's own PHPCS ruleset
  (`composer lint:php`), which had been failing on array alignment and inline
  PHP tag placement.

- Theme tags: `custom-colors` was dropped. There is no colour setting for it to
  point at; colours are chosen per block in the editor. The screenshot was
  refreshed at the same time, without the performance claim it used to carry.
- The main landmark keeps a visible focus ring after the skip link moves focus
  to it. The rule that suppressed it is gone, so every focusable target on the
  page is now covered by the same indicator.

### Removed

- The theme's own JSON-LD: the BlogPosting block on single posts and the
  BreadcrumbList block under the trail. Structured data is plugin territory, and
  the theme now emits none, so nothing can compete with the SEO plugin a site
  already runs. `inc/compatibility/seo.php` existed only to stand that schema
  down when such a plugin is active, so it went with it.
- The "Search Trigger Style" Customizer option. It offered Modal and Inline,
  nothing read the setting, and no inline trigger existed, so the second choice
  could not do anything. `header_layout` was checked in the same pass and is
  implemented, with CSS and `tests/header-layout-test.php` covering it.

## [1.0.2] - 2026-10-20

### Added

- `accessibility.txt`, the accessibility statement the guidelines now require,
  covering what was tested, how, to what standard, and where to report a
  problem.
- A pause control on the hero slider. Autoplay stops while the pointer or
  keyboard focus is inside it and never starts when reduced-motion is
  requested; the new control lets a reader stop it for good, with a visible
  label and a longer accessible name.

### Fixed

- The hero slider now gets its controls. The configuration block the script
  reads was gated on the pattern slug appearing in post content, which never
  happens — a pattern built from core groups only leaves its class name — so
  the script returned early and the pattern shipped as a bare scrolling track
  with no arrows, no dots and no autoplay.
- `accessibility.txt` names the audit that was actually run and says plainly
  that the screen-reader pass has not happened yet, instead of implying a
  conformance level nothing has verified.
- The skip link now moves keyboard focus into the main content region: `<main>`
  carries `tabindex="-1"` on every template, so activating the link is
  announced instead of only scrolling.
- Share links announce that they open in a new tab. Each one keeps its
  visible arrow and gains screen-reader text, and the arrow itself now has a
  style rule rather than decorative markup nobody could see.
- Escape closes an open submenu and returns focus to the button that opened
  it. Previously Escape only worked inside the mobile panel, so on the wide
  layout a keyboard-opened submenu had no way out.
- `.screen-reader-text` and `.kivora-sr-only` add `clip-path` and
  `word-wrap: normal` alongside the legacy `clip` property, so the hidden text
  stays hidden in browsers that have dropped `clip`.

## [1.0.1] - Unreleased

### Fixed

- The demo URL rewrite no longer doubles the address when the importing
  site's URL starts with the demo's build URL (the trailing slash is part
  of the match now).
- Breadcrumb trails skip an empty crumb instead of printing the current
  page's title twice: an untitled post or page no longer adds a blank
  segment, and the ancestor chain is left out where it would repeat the
  current title.

## [1.0.0] - Unreleased

### Fixed

- The author archive breadcrumb no longer prints the `<span>` from
  `get_the_archive_title()` as visible text: archive titles are stripped
  the same way singular titles already were.
- A static front page with an assigned page template (Full Width, Full Width
  (Stretched), Landing Page) renders through that template instead of the
  wide container: WordPress checks front-page.php before the page's own
  template, so full-bleed landing sections used to get boxed at 1168px.
  Pages with no template keep the wide markup, verified by three new
  page-template assertions.
- The tag cloud renders as pills in a narrow rem range instead of shouting
  from 8pt to 22pt by post count.
- Level 3+ dropdowns drop below their parent instead of marching past the
  viewport edge, so even a ten-level menu causes no page scrollbar.
- The core Navigation block overlay gets content padding instead of sitting
  flush against the viewport edge.
- Submenus collapse for real: hover-reveal is scoped to pointing devices
  (touch tap left a stuck `:hover` behind) and `:focus-within` no longer
  re-shows what the toggle just closed — the toggle owns visibility on
  touch and keyboard alike, verified open/close/trap-cycle by script.
- Post grids use `minmax(0, …)` tracks so long card titles wrap inside their
  card instead of shoving the grid past the viewport on mobile.
- Deep desktop submenus fly out sideways (inward from the last item),
  toggle-opened submenus close on outside-click, the mobile overlay scrolls
  past the viewport height, and search block labels get their gap.
- The About pattern stacks below 960px (image above, copy below) instead of
  squeezing a 50/50 row through the tablet range.
- Related-post grid items can shrink (`min-width: 0`) and their titles wrap,
  closing the last sideways-scroll hole on category-heavy posts.
- Breadcrumb trails strip title markup: the h1 keeps its formatting, but the
  trail shows plain text like core's document title does.
- Embedded players (YouTube and friends ship fixed pixel widths) are capped
  to their column with the aspect ratio intact, instead of scrolling narrow
  viewports sideways — verified at 0px overflow on the embeds test post.
- Sidebar block-widget headings set at the h5 step instead of full h2, and
  the About pattern pairs an h3-size section heading with tablet stacking
  (image above, copy below under 960px) instead of a squeezed 50/50 row.
- Post grids use `minmax(0, …)` tracks so a long card title wraps instead of
  shoving the grid past the viewport on mobile.
- Deep desktop submenus fly out to the side (inward for the last item)
  instead of piling onto one spot, toggle-opened submenus close on
  outside-click, and the mobile overlay scrolls when its items exceed the
  viewport height.
- The search block label gets its gap above the field in widget areas.
- Submenu items carry visible hierarchy cues: the walker-rendered toggle is
  now a styled chevron (it was an invisible keyboard stop), and nested links
  step further in with every level, on desktop dropdowns and in the mobile
  stack alike.
- Added the missing `sticky-post` tag (`.sticky` has always been styled);
  `featured-images` was already tagged.
- RTL mirrors for the two physical values left: classic `alignleft` /
  `alignright` floats swap sides, and the hero slider dots recenter.
- The editor canvas mirrors the front-end table treatment and title
  wrapping, narrowing the preview gap.
- Long unbroken titles and trails no longer scroll the page sideways: entry,
  archive, card, widget, and post-navigation titles, breadcrumbs (plus their
  flex items), and widget content all wrap, verified at 0px overflow on the
  85-character title edge case at desktop and mobile widths.
- The mobile overlay gains a visible Close button: the opening toggle sits
  underneath the overlay and touch screens have no Escape key, so the overlay
  previously had no tappable way back (keyboard ESC and focus trap already
  existed and still do).
- Review hardening: the orphaned `blog_layout` / `blog_pagination_type`
  defaults are gone (no control or consumer ever read them); every select
  sanitizes against its own control choices instead of bare `sanitize_key`;
  the excerpt length is clamped to 5–100 both on save and on read; and the
  avatar/thumbnail echoes carry `phpcs:ignore` justifications like the rest
  of the theme, since they print core-filtered markup.
- **Hero Slider**: slide covers no longer carry `alignfull` (it broke them out
  of the track into 100vw strips with sideways overflow); the track itself
  breaks out instead, and slides are clamped to the track width.
- **Latest Posts** section heading aligns with its card grid instead of
  floating centered above it.

### Changed

- The blog grid is two columns (one under 640px): roomier cards that match
  the featured post row above them.

### Added

- **Pro extras, free**: an announcement bar (text + optional link, above the
  header; the transparent header stands down while it shows), breadcrumbs
  with `aria-current` and matching BreadcrumbList schema (standing down with
  the rest of the theme schema under SEO plugins), a back-to-top button, and
  a reading progress bar on posts — all with Customizer toggles where one
  makes sense, and covered by `tests/pro-features-test.php`.
- **Blog layouts**: the Blog section gains Layout (Grid, three cards per row;
  List, one full-width row per post) and Pagination Style (Numbered page
  links; Older/Newer pair), applied to the index, archives, and search
  results through `Kivora\Blog\Manager`, with unknown values falling back to
  Grid and Numbered. Covered by `tests/blog-layout-test.php`.
- **Header layouts**: the Customizer's Header Layout control now works —
  Standard (one row), Centered (logo over a centered menu), and Stacked
  (menu on its own divided row). The header and body carry layout classes,
  unknown values fall back to Standard, and the transparent-header height
  reserve follows the two-row height. Covered by `tests/header-layout-test.php`.
- **Hero Slider** pattern (`kivora/hero-slider`): a fullwidth 92vh three-slide
  hero over bundled CC0 photographs, with a gradient primary scrim (dark
  where the copy sits, opening up over the photo), gold eyebrow and calls to
  action. Slides scroll natively with scroll-snap (touch works with no
  script); a zero-dependency ES module adds arrows, dots, autoplay that
  pauses on hover/focus and honours reduced motion, and translated labels via
  a JSON config block. Its CSS rides on `core/cover` so it prints only where
  a cover renders.
- Five more block patterns, taking the theme to 28: **Contact Section**
  (contact details beside a navy call-to-action card), **Comparison Table**
  (feature-by-feature across three plans), **Case Results** (a navy band with
  a client quote and three gold outcome figures), **Awards Row** (four
  certifications in bordered badges) and **Guarantee** (a gold-ruled promise
  card). All five use the theme's own colour tokens, so they follow every
  style variation.
- Five more block patterns, taking the theme to 23: **Pricing Plans** (three
  plans, the middle one marked as the usual choice), **Work Grid** (six pieces
  of past work with captions), **Logo Row** (client or partner logos under a
  short introduction), **Process Steps** (four numbered stages) and **Services
  Home**, a longer full-page pattern composed from the sections through
  `core/pattern`. The existing eighteen had no honest stand-in for a price list
  or a grid of past work.

- A demo may name one of the theme's style variations, and the import switches
  the site to it. A demo is a colour scheme as much as it is content, and the
  palette lives in `styles/`, which nothing in a content export carries.
  `Kivora\Demo\Library` reads `setup.style_variation`, matches it against the
  files the theme actually ships, and leaves global styles alone if they have
  already been edited by hand.

- Starter demos, offered through the free One Click Demo Import plugin. The
  theme bundles no demo content and adds no admin screen: `Kivora\Demo\Library`
  hooks only into that plugin's own filters, reads the demo list from the
  Kivora demo library (cached six hours, version-gated by each demo's
  `requires`), and after an import assigns the front page, posts page, privacy
  page, menu locations and site icon, and repoints the demo's internal links at
  the site it landed on. The external request is disclosed in `readme.txt`.

- v1 foundation: theme architecture, PSR-4-style service autoloading, folder structure per `theme-spec`.
- Core theme setup (title tag, post thumbnails, HTML5 support, nav menus, sidebar widget area).
- Design tokens via `theme.json` with `kivora-` prefixed CSS custom property aliases.
- Base template hierarchy: `index`, `single`, `page`, `archive`, `category`, `tag`, `search`, `404`, `front-page`, `home`, `comments`.
- Sidebar system: `main-sidebar` widget area, left/right/none layout with a singular-view override, sticky option, and the `kivora/sidebar/layout` filter.
- Widget system: `before-content` / `after-content` widget areas and a global widget-title visibility toggle.
- Footer system: four auto-collapsing widget columns, footer navigation, and customizable copyright text with `{year}` / `{site_name}` placeholders.
- Layout wrapper (`.kivora-layout`) shared by every content template, with reading-width and wide-width variants.
- Previous/next post navigation on single posts.
- Block editor stylesheet (`assets/css/editor.css`) registered via `add_editor_style()`.
- Stylesheets for entry content, pagination, comments, form controls, sidebar/widgets, and the footer.
- 23 block patterns across six categories (header, hero, content, call to action, footer, full pages), including the three full-page homepages — Business, Blog/Portfolio and Services — composed from the section patterns.
- Custom block styles: "Plain" for `core/list` and "Card" for `core/group`, each with per-block CSS loaded only when the block renders.
- Seven style variations in `styles/`: Warm Sand, Forest, Monochrome, Editorial, Vivid Plum, Slate Minimal, and High Contrast. Every variation keeps the core token slugs and passes WCAG AA on all rendered color pairs.
- Page templates: Full Width, Full Width (Stretched), and Landing Page. The Landing Page template suppresses the site header and footer while still running `wp_head()` and `wp_footer()`.
- Per-page layout overrides (hide title, sidebar, transparent header, background color) via a "Kivora Page Layout" meta box, stored as registered `_kivora_` post meta and exposed over REST.
- `kivora/layout/show_chrome` filter for suppressing the site header and footer.
- Single post system: full post meta (author, date, categories, reading time), featured image caption, tags, privacy-first share links, author bio box, related posts, and BlogPosting structured data that stands down when an SEO plugin is active.
- `screenshot.png` (1200x900), captured from the Business Home demo pattern.
- Real SVG icons for the header search and mobile menu triggers, replacing placeholder circles.

- `languages/kivora.pot` translation template covering all 331 strings.
- Release packaging via `bin/package.php` (`npm run package`): builds a clean, dependency-free ZIP under the `kivora` slug and fails if a required file is missing.
- Development scaffolding: `package.json`, `.wp-env.json`, `.editorconfig`, `.gitignore`, `.gitattributes`.
- Styles for the CSS classes WordPress generates rather than the theme: `.alignleft`, `.alignright`, `.aligncenter`, `.alignnone`, `.wp-caption`, `.wp-caption-text`, `.gallery-caption`, `.sticky`, `.bypostauthor`, and `.screen-reader-text` (with its focus state). Without these, captions, galleries, comment navigation, and the password form rendered unstyled.
- Plugin compatibility layer: SEO plugins suppress the theme's duplicate structured data, and page-builder-owned posts drop the sidebar and reading-width cap.
- `rtl.css`, loaded automatically by WordPress in right-to-left locales.
- Custom logo support, and core's `comment-reply` script on singular views with threading enabled.

### Changed

- `Tested up to` now reads 7.0. The theme is verified against WordPress 7.0.4
  — a clean install carrying the Theme Unit Test data — and claiming 6.7 would
  have shown visitors a compatibility warning the theme does not deserve.

- Darkened the `success` (`#15803D`) and `warning` (`#B45309`) palette colors so
  every token pair meets WCAG AA contrast; the previous values failed at 3.3:1
  and 3.2:1 on white.
- Form-control styles are wrapped in `:where()` so they carry no specificity and
  form plugins' own CSS wins without a compatibility shim.
- `style.css` tags now describe only features the theme actually ships:
  dropped `full-site-editing` (the theme is classic/hybrid and has no block
  templates); added `block-styles`, `style-variations`, `footer-widgets`,
  `full-width-template`, `theme-options`, `left-sidebar`, `right-sidebar`,
  `one-column`, `two-columns`, and `wide-blocks`. `accessibility-ready` was
  restored once its checklist had actually been run.
- The theme slug is `kivora`, not `kivora-theme`. It has to equal both the text
  domain and `sanitize_title_with_dashes()` of the Theme Name: the official Theme
  Check plugin warns on a directory that does not match, and WordPress.org
  language packs are keyed on the slug, so the old pairing would have received no
  translations.
- The `no-js`/`js` class swap moved out of `header.php` into
  `Kivora\Assets\Manager::print_js_detection()` on `wp_head`, so a child theme or
  plugin can remove it. It stays inline and un-deferred because the class must be
  correct before first paint.

### Fixed

- Wide and Full width did nothing outside a pattern. `align-wide` support is
  what puts those two buttons in the editor and `theme.json` declares both
  widths, so the editor drew a wide block breaking out of the text column --
  but nothing styled `.alignwide` on the front end, and a block anyone aligned
  by hand came out at the reading width. Patterns were never affected, which is
  why it survived every demo: their own constrained groups get layout rules
  from WordPress. Both alignments now break out where there is room, stay
  inside the column beside a sidebar, and collapse to the column on a phone.
  `tests/visual/align-check.js` measures all three cases.

- Every Kivora control in the Customizer did nothing in the live preview. The
  preview works by filtering the settings option, and it installs those filters
  at `customize_preview_init` — but `Theme_Settings` caches the merged settings
  the first time anything asks for one, and the sidebar's widget registration
  asks at `widgets_init`, several hooks earlier. The preview frame therefore
  rendered the saved values, whatever the panel said. The live-search gate has
  moved out of `Search\Manager::boot()` into the callbacks it guards, and
  `Theme_Settings` now drops its cache when the preview starts or the option is
  written, so an early read cannot freeze it again.
- A no-results search or archive rendered two `h1` elements: the template's own
  heading and a second one inside the "Nothing Found" fragment. On a theme
  tagged `accessibility-ready` that is a review failure. The fragment now uses
  an `h2`.
- On a site with exactly one published post, the blog index printed "Nothing
  Found" directly beneath that post. The post is the Featured Post, so it
  renders as the card above the grid and is excluded from the loop below —
  leaving the loop empty and the empty-state message wrong. The message now
  appears only when the page really has nothing on it.
- A child theme's `style.css` never loaded, because the theme enqueued its own
  four stylesheets and never `get_stylesheet_uri()`. The one file every child
  theme author is told to edit had no effect. It is now enqueued last, and only
  when a child theme is active — Kivora's own `style.css` holds nothing but the
  theme header and is not worth a request.
- `category.php`, `tag.php`, `home.php` and `front-page.php` delegate to another
  template, and did it with `require __DIR__ . '/…'`. WordPress hands the parent
  theme's `category.php` to a child theme that overrides only `archive.php`, and
  a hard-coded path never looks back at the child — so the override was silently
  ignored. They now go through `locate_template()`. Verified with a real child
  theme: before, the child's `archive.php` was skipped; after, it renders.
- The `BlogPosting` structured data named an author even when the post had none.
  Imported content commonly carries `post_author` 0, which produced a `Person`
  with an empty `name` and a URL ending in a bare slash. The property is now
  omitted, matching what the visible byline already did.
- The Featured Post exclusion assigned `post__not_in` rather than merging into
  it, discarding exclusions any other `pre_get_posts` callback had already set.
- Demo import: the code that stops the URL rewrite leaving a revision behind
  removed only `wp_save_post_revision` from `post_updated`. WordPress has
  saved revisions from `wp_after_insert_post` since 6.4, so the guard looked
  right and did nothing. Both hooks are now removed and put back, and any
  revision that still carries the address the demo was built on is deleted --
  the content importer makes its own before the theme is given a turn.

- Demo import: post content was handed to `wp_update_post()` unslashed during
  the URL rewrite, so a backslash anywhere in an imported demo — a path in a
  code block, a regex in a snippet — was stripped on arrival.
- Demo import: a failed fetch of the demo library was cached as "no demos" for
  six hours, and stayed that way after the host recovered. A failure is now
  remembered for fifteen minutes and a success still for six hours.
- `inc/customizer/` shipped inside the release ZIP as an empty directory. It was
  dropped from the spec as unused, but git does not track empty directories and
  `bin/package.php` walks the filesystem, so nothing noticed. The packager now
  fails on any directory that lands in the archive empty without being declared
  intentional, which is how the folder was found.

- The Latest Posts pattern floated each post's featured image to the left of its
  own excerpt, so in the three-column grid the text wrapped around the image and
  spilled under the neighbouring columns. The image now sits above the text at
  the medium size, and the theme keeps grid thumbnails to one shape so the
  titles line up.
- On a site that shows posts on the front page, the blog index rendered every
  post as a full page entry — whole post bodies stacked on the index, each with
  its own `h1`, twelve of them on one page. WordPress picks `front-page.php` for
  the front page whichever way the site is configured, and that template only
  ever handled the static-page case; it now hands the blog case to the posts
  index. `tests/blog-index-test.php` covers the configuration this install does
  not use.
- A `<pre>` block wider than the column made the entire page scroll sideways —
  1002px of horizontal overflow at 390px on the Theme Unit Test's "Markup: HTML
  Tags and Formatting" post. Preformatted text now scrolls inside its own box,
  and long unbroken strings in entry and comment content break instead of
  pushing the column open.
- Plain HTML tables (imported content, classic posts — anything that is not a
  core Table block) had no styling at all and rendered as cramped, borderless
  columns. They now get collapsed borders, cell padding, and a styled caption,
  all through `:where()` so the Table block's own styles still win.
- A transparent header overlapped the page title. Two conditions that had to
  agree did not: `header.php` made the header transparent from the Customizer
  setting on the front page *or* from the per-page meta, while the body class
  that reserves room for the overlay came from the per-page meta alone. Both now
  come from one function, `kivora_has_transparent_header()`, so they cannot
  drift apart again.
- `--kivora-header-height`, the space a transparent header's page has to
  reserve, was derived from the container padding and the branding line box and
  came out 24px short of the rendered header — so even where the reserving rule
  did match, the title still landed inside the header band. The header is now
  built from parts that cannot exceed the token: the branding and the logo are
  capped at the same control size as the search and menu buttons, the site title
  paragraph no longer carries default margins, and the token counts the bottom
  border.
- A transparent header painted its text and icons in the background color
  whether or not anything dark sat underneath, so on an ordinary page the
  branding and menu were invisible — white on white. The light treatment now
  applies only where a full-bleed section actually runs under the header (the
  stretched page template with the title hidden, marked by the new
  `kivora-header-over-hero` body class); everywhere else the header keeps its
  normal colors and the content below reserves its height.
- The blog index rendered no `h1` at all, leaving the page without a top-level
  heading; it now uses the posts page's title.
- Post card thumbnail links had no accessible name when a post had no featured
  image, because the link's only content was an empty-alt placeholder image.
  They are now marked as decorative duplicates of the adjacent title link.
- `composer.json` declared a `psr-4` autoload map that the theme's
  `class-{name}.php` file naming cannot satisfy, so Composer skipped every class
  with a warning. Replaced with a classmap.
- `custom-logo` was advertised in `style.css` and `the_custom_logo()` was called
  in the header, but `add_theme_support( 'custom-logo' )` was never declared, so
  the Customizer offered no way to set a logo.
- `threaded-comments` was advertised but core's `comment-reply` script was never
  enqueued, leaving the "Reply" links inert.
- Nine CSS classes that WordPress generates itself — `.alignleft`, `.alignright`,
  `.aligncenter`, `.wp-caption`, `.wp-caption-text`, `.gallery-caption`,
  `.sticky`, `.bypostauthor`, `.screen-reader-text` — had no styles at all. The
  theme styled its own `.kivora-sr-only` but never core's equivalent, so anything
  core renders (captions, galleries, comment navigation, the password form) was
  unstyled. Found by the official Theme Check plugin.
- `languages/kivora.pot` sent translators to
  `wordpress.org/support/theme/Kivora`, built from the local directory name
  rather than the slug — a 404. `tests/i18n-test.php` now checks that header
  case-sensitively.
- `Kivora\Navigation\Walker::start_el()` was documented as returning a string.
  Core's `Walker_Nav_Menu::start_el()` returns nothing and mutates its first
  argument by reference, which is what the override does too.

- The site header and footer were constrained to the 720px reading width while
  content templates use the 1200px wide width, so branding and navigation did
  not line up with the content below them on any page.
- Search results and archives passed `get_post_type()` to the loop template
  part, which resolved to `content-page.php` and printed entire page bodies —
  including full-width patterns — inside the results grid, overflowing the
  viewport horizontally.
- Posts whose author account is missing (`post_author` of 0, common in
  imported content) rendered an author link with no text, which has no
  accessible name (WCAG 2.1 SC 2.4.4). The author is now omitted entirely
  when it cannot be resolved.

### Changed

- Design tokens now match the v1 spec tables exactly: the color palette
  (`primary`, `secondary`, `foreground`, `background`, `border-muted`,
  `success`, `error`, `warning`), the 8-step spacing scale (`xxs`–`huge`),
  and the major-third type scale (`small`, `base`, `h6`–`h1`) with fluid
  sizing. CSS custom-property aliases were renamed to match.
- `theme.json` gained `blockGap`, link/button/heading element styles, and
  radius/border/transition custom tokens.
- Core's default font-size and spacing presets are disabled
  (`defaultFontSizes` / `defaultSpacingSizes`), so the editor offers only the
  theme's token scales. This also stops WordPress from silently dropping the
  theme's `small` font size, whose slug collides with a core default.
