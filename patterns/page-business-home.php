<?php
/**
 * Title: Page: Business Home
 * Slug: kivora/page-business-home
 * Categories: kivora-pages
 * Block Types: core/post-content
 * Post Types: page
 * Description: The complete Clean Corporate homepage — hero, features, services, about, testimonials, statistics, and a closing call to action.
 * Keywords: home, homepage, business, corporate, agency, landing
 * Viewport Width: 1200
 *
 * @package Kivora
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/*
 * Demo 1 of the two v1 demos (07-ai-and-roadmap/03-v1-demo-strategy.md).
 * Composed from the section patterns via core/pattern rather than duplicating
 * their markup, so editing a section updates it everywhere
 * (05-ux-and-quality/01-block-patterns.md §8 "Do not create duplicate
 * patterns with only minor variations").
 */
?>
<!-- wp:pattern {"slug":"kivora/hero-split"} /-->

<!-- wp:pattern {"slug":"kivora/content-features-3col"} /-->

<!-- wp:pattern {"slug":"kivora/content-services-grid"} /-->

<!-- wp:pattern {"slug":"kivora/content-about-media-text"} /-->

<!-- wp:pattern {"slug":"kivora/content-stats"} /-->

<!-- wp:pattern {"slug":"kivora/content-testimonials"} /-->

<!-- wp:pattern {"slug":"kivora/content-faq"} /-->

<!-- wp:pattern {"slug":"kivora/cta-banner"} /-->
