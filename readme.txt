=== Kivora ===
Contributors: kstmonowar
Requires at least: 6.6
Tested up to: 7.1
Requires PHP: 8.0
Stable tag: 1.0.4
License: GPL v2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html
Tags: blog, one-column, two-columns, left-sidebar, right-sidebar, wide-blocks, accessibility-ready, block-patterns, block-styles, style-variations, custom-logo, custom-menu, editor-style, featured-images, footer-widgets, full-width-template, sticky-post, theme-options, threaded-comments, rtl-language-support, translation-ready

Kivora is a fast, accessible, zero-dependency WordPress theme with nothing locked behind a Pro version.

== Description ==

Kivora is a 100% free and open source WordPress theme built for performance, accessibility, and long-term maintainability. It ships no frameworks and no bundled libraries: the stylesheets are hand-written modern CSS and the JavaScript is native ES modules, so pages load only the markup and assets they actually need.

Every colour, spacing step, and type size is a design token defined in theme.json, which means the Styles panel, the block editor, and the front end all stay in agreement — and changing one value updates the whole theme.

Features:

* 29 block patterns across headers, heroes, content sections, calls to action, footers, and three complete starter homepages.
* 7 style variations — Warm Sand, Forest, Monochrome, Editorial, Vivid Plum, Slate Minimal, and High Contrast. Every one meets WCAG AA contrast on all rendered colour pairs.
* Sidebar layouts (left, right, or none) with per-page overrides, a sticky option, and four auto-collapsing footer widget columns.
* Page templates for Full Width, Full Width (Stretched), and a Landing Page that hides the site header and footer.
* Blog and single post system with a featured post, reading time, author bio, related posts, and privacy-first sharing links that load no third-party scripts.
* Accessible by design: skip link, visible focus indicators, semantic landmarks, keyboard-operable navigation and search modal, and a focus-trapped search dialog.
* Translation ready, RTL ready, and free of any required plugin.

== Installation ==

1. In your admin panel, go to Appearance > Themes and click the Add New button.
2. Click Upload Theme and Choose File, then select the theme's .zip file. Click Install Now.
3. Click Activate to use your new theme right away.

== Frequently Asked Questions ==

= Do I need a page builder or any other plugin? =

No. Every layout in the theme is built from core WordPress blocks, so the block editor is the only tool required. Nothing in the theme depends on a plugin.

= Is anything held back for a paid version? =

No. There is no Pro tier and no upgrade prompts. The whole theme is free and GPL licensed.

= How do I change the colours and fonts? =

Kivora's own options - header, blog, sidebar, search and footer - are in Appearance > Customize, under Kivora Options.

The colour palette, spacing and type scale are design tokens, so a change reaches every pattern and template at once. On a WordPress new enough to offer it, the seven bundled style variations are listed under Appearance > Design > Styles. Kivora is a classic theme rather than a block theme, so there is no Appearance > Editor item.

= Does it work with SEO and page builder plugins? =

Yes. Kivora adds no structured data or metadata of its own, so an SEO plugin's titles, descriptions and schema are the only ones on the page. When a page is built with Elementor or Beaver Builder, the theme steps back and lets the builder control that page's layout.

= How do I import the demo site? =

Install the free One Click Demo Import plugin and open Appearance > Import Demo Data. Kivora's starter demos appear there, and importing one brings in its pages, posts, images, menus, widgets and theme settings, and — if the demo names one — switches the site to one of the theme's own style variations. The theme bundles no demo content and adds no admin screen of its own: without that plugin, nothing about the theme changes.

= Where are the sidebar and footer widgets? =

Appearance > Widgets. The theme registers a Main Sidebar, four footer columns, and optional Before Content and After Content areas. Empty footer columns are skipped, so the footer grid adapts to how many you use.

== Copyright ==

Kivora WordPress Theme, Copyright 2026 Monowar Hossain.
Kivora is distributed under the terms of the GNU GPL v2 (or later).

This program is free software; you can redistribute it and/or modify
it under the terms of the GNU General Public License as published by
the Free Software Foundation; either version 2 of the License, or
(at your option) any later version.

This program is distributed in the hope that it will be useful,
but WITHOUT ANY WARRANTY; without even the implied warranty of
MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
GNU General Public License for more details.

Kivora bundles the following resources:

placeholder.svg
Source: bundled with the theme, assets/images/placeholder.svg
Created for this theme by Monowar Hossain.
License: GPLv2 or later

hero-slide-office.jpg ("Home Office" by Matt Bango, https://stocksnap.io/photo/home-office-YODJNTOBN9),
hero-slide-desk.jpg ("Iphone Keyboard" by Bridget Braun, https://stocksnap.io/photo/iphone-keyboard-R7GVMRJWW9),
hero-slide-city.jpg ("Streets Roads" by Daryan Shamkhali, https://stocksnap.io/photo/streets-roads-SQ0FRS7SG6)
Source: bundled with the theme, assets/images/
License: CC0 1.0 public domain (openly licensed photographs found through
Openverse, WordPress's own search for open media, filtered to CC0 only).
These particular files were first published through the Kivora demo library;
their CC0 dedication allows redistribution.

== External Services ==

Kivora offers starter demos through the One Click Demo Import plugin. If, and only if, that plugin is installed and activated, the theme reads a list of available demos from the Kivora demo library:

Service: Kivora demo library, hosted on GitHub Pages
Requested: https://devmonowar.github.io/wp-theme-demo-library/kivora/demo-library.json and the demo files it links to
When: only in wp-admin, when the Import Demo Data screen is opened; the result is cached for six hours
Sent: nothing. The request carries no site data, no personal data and no identifiers; it is an ordinary read of a static file.
Provider: GitHub Pages, https://pages.github.com/
Terms of service: https://docs.github.com/en/site-policy/github-terms/github-terms-of-service
Privacy policy: https://docs.github.com/en/site-policy/privacy-policies/github-general-privacy-statement

Importing a demo then downloads that demo's content, widget, settings and image files from the same address, so the images end up in your own Media Library. Nothing is requested unless you open that screen or start an import.

== Changelog ==

= 1.0.4 =
* The closed mobile menu is no longer in the tab order or the accessibility tree: Tab used to walk through its hidden links.
* The mobile menu and the search dialog make the rest of the page inert and stop it scrolling while they are open, and the mobile menu closes itself when the window widens past the mobile layout.
* Keyboard focus is kept inside the mobile menu even when its last item has a collapsed submenu, and Back to top moves focus to the main content instead of dropping it.
* Focus rings are drawn in two tones, so they stay visible on primary-coloured and dark surfaces.
* Form fields have a border that meets the 3:1 contrast WCAG asks of controls, in every style variation.
* A sticky header no longer covers focused elements or in-page link targets.
* Live search announces how many results it found, or that it found none.
* Submenu toggles are named after their menu item, and a submenu opened by hovering closes on Escape.
* Hero slider dots are 24px targets, the pause control comes first, and the active dot stays visible in Windows High Contrast mode.
* The theme honours the "reduce motion" setting for every transition.
* Widgets are no longer separate unnamed landmarks inside the sidebar, and the author bio is labelled.
* Pattern buttons carry a link, so they can be reached with the keyboard.
* A page that hides its title and has no h1 of its own keeps a screen-reader-only h1.

= 1.0.3 =
* Raised the minimum WordPress version to 6.6, the release that understands theme.json schema version 3. On 6.5 the palette, type scale and spacing presets were silently ignored.
* A post saved without a title now prints a heading of its own, and its link in listings is no longer empty.
* Corrected the contributor name and the pattern count in this readme, and made its tag list match style.css.
* Removed the Search Trigger Style option, which offered an "Inline" search that no code implemented.
* The theme no longer prints its own structured data for posts or breadcrumbs; that belongs to SEO plugins.
* Using the skip link no longer suppresses the focus ring on the main content.
* Refreshed the screenshot, and dropped the custom-colors tag: the theme has no colour setting, only the editor's palette.
* The theme's own PHPCS ruleset passes again (formatting only; no behaviour change).

= 1.0.2 =
* Added accessibility.txt, the accessibility statement the guidelines require.
* The hero slider's arrows, dots and autoplay now work; a configuration check looked for the pattern slug, which never appears in post content.
* The skip link now moves keyboard focus into the main content.
* Share links announce that they open in a new tab.
* Escape closes an open submenu and returns focus to the button that opened it.
* The hero slider gains a pause control for its autoplay.

= 1.0.1 =
* Fixed the demo URL rewrite doubling the address when the importing site's URL starts with the demo's build URL.
* The author archive breadcrumb no longer prints markup as text.
* Breadcrumb trails no longer show an empty crumb for an untitled post or page.

= 1.0.0 =
* Initial release.
