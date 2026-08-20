<?php
/**
 * Title: Page: Services Home
 * Slug: kivora/page-services-home
 * Categories: kivora-pages
 * Block Types: core/post-content
 * Post Types: page
 * Description: A longer services homepage — hero, what you offer, recent work, numbers, prices, quotes, writing, clients, and a closing call to action.
 * Keywords: home, homepage, services, company, pricing, landing
 * Viewport Width: 1200
 *
 * @package Kivora
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/*
 * Composed from the section patterns via core/pattern rather than duplicating
 * their markup, so editing a section updates it everywhere
 * (05-ux-and-quality/01-block-patterns.md §8 "Do not create duplicate
 * patterns with only minor variations").
 *
 * Where kivora/page-business-home is the short version — hero, proof, one call
 * to action — this is the long one a company with a price list needs.
 */
?>
<!-- wp:pattern {"slug":"kivora/hero-split"} /-->

<!-- wp:pattern {"slug":"kivora/content-services-grid"} /-->

<!-- wp:pattern {"slug":"kivora/content-features-3col"} /-->

<!-- wp:pattern {"slug":"kivora/content-work-grid"} /-->

<!-- wp:pattern {"slug":"kivora/content-stats"} /-->

<!-- wp:pattern {"slug":"kivora/content-pricing"} /-->

<!-- wp:pattern {"slug":"kivora/content-testimonials"} /-->

<!-- wp:pattern {"slug":"kivora/content-latest-posts"} /-->

<!-- wp:pattern {"slug":"kivora/content-logos"} /-->

<!-- wp:pattern {"slug":"kivora/cta-banner"} /-->
