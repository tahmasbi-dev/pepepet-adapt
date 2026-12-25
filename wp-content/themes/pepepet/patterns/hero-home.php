<?php
/**
 * Title: Hero — homepage
 * Slug: pepepet/hero-home
 * Categories: pepepet-home
 * Viewport Width: 1400
 * Description: Deep evergreen hero with RTL copy, pet photo, actions and search panel.
 */
?>
<!-- wp:group {"className":"pp-hero","layout":{"type":"default"}} -->
<div class="wp-block-group pp-hero">
	<!-- wp:group {"className":"pp-container","layout":{"type":"default"}} -->
	<div class="wp-block-group pp-container">
		<!-- wp:group {"className":"pp-hero__grid","layout":{"type":"default"}} -->
		<div class="wp-block-group pp-hero__grid">
			<!-- wp:group {"className":"pp-hero__copy","layout":{"type":"default"}} -->
			<div class="wp-block-group pp-hero__copy">
				<!-- wp:paragraph {"className":"pp-hero__eyebrow"} -->
				<p class="pp-hero__eyebrow">PepePet — سرپرستی و واگذاری مسئولانه</p>
				<!-- /wp:paragraph -->
				<!-- wp:heading {"level":1,"className":"pp-hero__title"} -->
				<h1 class="wp-block-heading pp-hero__title">یک دوست وفادار،<br>در انتظار یک خانه‌ی امن</h1>
				<!-- /wp:heading -->
				<!-- wp:paragraph {"className":"pp-hero__lead"} -->
				<p class="pp-hero__lead">حیوانات خانگی آماده‌ی واگذاری را پیدا کنید و با آگاهی، بهترین همراه را به خانه بیاورید.</p>
				<!-- /wp:paragraph -->
				<!-- wp:buttons {"className":"pp-hero__actions"} -->
				<div class="wp-block-buttons pp-hero__actions">
					<!-- wp:button -->
					<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/pets/">دیدن آگهی‌ها</a></div>
					<!-- /wp:button -->
					<!-- wp:button {"className":"is-style-secondary"} -->
					<div class="wp-block-button is-style-secondary"><a class="wp-block-button__link wp-element-button" href="/submit-listing/">ثبت آگهی واگذاری</a></div>
					<!-- /wp:button -->
				</div>
				<!-- /wp:buttons -->
			</div>
			<!-- /wp:group -->
			<!-- wp:group {"className":"pp-hero__media","layout":{"type":"default"}} -->
			<div class="wp-block-group pp-hero__media">
				<!-- wp:image {"sizeSlug":"large","linkDestination":"none","className":"pp-hero__image"} -->
				<figure class="wp-block-image size-large pp-hero__image"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/hero-pets.jpg' ) ); ?>" alt="سگ و گربه‌ای در کنار هم در یک خانه‌ی گرم"/></figure>
				<!-- /wp:image -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:group -->
		<!-- wp:group {"className":"pp-hero__search","layout":{"type":"default"}} -->
		<div class="wp-block-group pp-hero__search">
			<!-- wp:pepepet/pet-search /-->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
