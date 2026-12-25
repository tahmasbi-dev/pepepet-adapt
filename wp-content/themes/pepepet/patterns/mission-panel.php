<?php
/**
 * Title: Mission panel
 * Slug: pepepet/mission-panel
 * Categories: pepepet-home
 * Viewport Width: 1400
 * Description: Editorial mission band with a large documentary photo, copy and one secondary action.
 */
?>
<!-- wp:group {"tagName":"section","className":"pp-home-mission","layout":{"type":"default"}} -->
<section class="wp-block-group pp-home-mission">
	<!-- wp:group {"className":"pp-home-mission__inner","layout":{"type":"default"}} -->
	<div class="wp-block-group pp-home-mission__inner">
		<!-- wp:group {"className":"pp-home-mission__body","layout":{"type":"default"}} -->
		<div class="wp-block-group pp-home-mission__body">
			<!-- wp:heading {"level":2,"className":"pp-home-mission__title"} -->
			<h2 class="wp-block-heading pp-home-mission__title">سرپرستی، یعنی <span>انتخاب آگاهانه</span> و مهربانانه</h2>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"className":"pp-home-mission__lead"} -->
			<p class="pp-home-mission__lead">اینجا جای خرید حیوان نیست؛ جایی است که حیوانات خانگیِ آماده‌ی واگذاری دیده می‌شوند و سرپرست‌ها با اطلاعات روشن تصمیم می‌گیرند.</p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"className":"pp-home-mission__text"} -->
			<p class="pp-home-mission__text">اگر سرپرست حیوانی هستی که دیگر نمی‌توانی از او مراقبت کنی، آگهی واگذاری ثبت کن تا فرد مناسبی او را بشناسد.</p>
			<!-- /wp:paragraph -->
			<!-- wp:buttons -->
			<div class="wp-block-buttons">
				<!-- wp:button {"className":"is-style-secondary"} -->
				<div class="wp-block-button is-style-secondary"><a class="wp-block-button__link wp-element-button" href="/adoption-guide/">راهنمای سرپرستی مسئولانه</a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->
		</div>
		<!-- /wp:group -->
		<!-- wp:image {"sizeSlug":"large","linkDestination":"none","className":"pp-home-mission__media"} -->
		<figure class="wp-block-image size-large pp-home-mission__media"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/mission-pets.jpg' ) ); ?>" alt="سگ قهوه‌ای و سفید و گربه‌ی نارنجی در کنار هم روی مبل خانه استراحت می‌کنند" width="1392" height="752" loading="lazy" decoding="async"/></figure>
		<!-- /wp:image -->
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
