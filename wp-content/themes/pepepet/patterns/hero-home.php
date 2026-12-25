<?php
/**
 * Title: Hero — homepage
 * Slug: pepepet/hero-home
 * Categories: pepepet-home
 * Viewport Width: 1400
 * Description: Centered hero on one dimmed full-bleed photo: motto, search panel and calls to action.
 */
?>
<!-- wp:group {"tagName":"section","className":"pp-hero","layout":{"type":"default"}} -->
<section class="wp-block-group pp-hero">
	<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"pp-hero__bg"} -->
	<figure class="wp-block-image size-full pp-hero__bg"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/hero-pets.jpg' ) ); ?>" alt="سگ قهوه‌ای و سفید و گربه‌ی راه‌راه کنار هم در یک خانه‌ی گرم" width="1248" height="832" loading="eager" fetchpriority="high" decoding="async"/></figure>
	<!-- /wp:image -->
	<!-- wp:group {"className":"pp-hero__inner","layout":{"type":"default"}} -->
	<div class="wp-block-group pp-hero__inner">
		<!-- wp:group {"className":"pp-hero__copy","layout":{"type":"default"}} -->
		<div class="wp-block-group pp-hero__copy">
			<!-- wp:heading {"level":1,"className":"pp-hero__title"} -->
			<h1 class="wp-block-heading pp-hero__title">شاید دوست همیشگی‌ات،<br><span class="pp-hero__accent">همین‌جا منتظرت باشه!</span></h1>
			<!-- /wp:heading -->
		</div>
		<!-- /wp:group -->
		<!-- wp:group {"className":"pp-hero__search","layout":{"type":"default"}} -->
		<div class="wp-block-group pp-hero__search">
			<!-- wp:pepepet/pet-search /-->
		</div>
		<!-- /wp:group -->
		<!-- wp:buttons {"className":"pp-hero__actions"} -->
		<div class="wp-block-buttons pp-hero__actions">
			<!-- wp:button {"className":"pp-hero__cta-primary"} -->
			<div class="wp-block-button pp-hero__cta-primary"><a class="wp-block-button__link wp-element-button" href="/pets/">دیدن آگهی‌ها</a></div>
			<!-- /wp:button -->
			<!-- wp:button {"className":"is-style-secondary"} -->
			<div class="wp-block-button is-style-secondary"><a class="wp-block-button__link wp-element-button" href="/submit-listing/">ثبت آگهی واگذاری</a></div>
			<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
