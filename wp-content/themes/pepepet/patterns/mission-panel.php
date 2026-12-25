<?php
/**
 * Title: Mission panel
 * Slug: pepepet/mission-panel
 * Categories: pepepet-home
 * Viewport Width: 1400
 * Description: Quiet mission panel: copy and photo side by side.
 */
?>
<!-- wp:group {"className":"pp-section pp-mission-section","layout":{"type":"default"}} -->
<div class="wp-block-group pp-section pp-mission-section">
	<!-- wp:group {"className":"pp-container","layout":{"type":"default"}} -->
	<div class="wp-block-group pp-container">
		<!-- wp:group {"className":"pp-mission","layout":{"type":"default"}} -->
		<div class="wp-block-group pp-mission">
			<!-- wp:group {"className":"pp-mission__body","layout":{"type":"default"}} -->
			<div class="wp-block-group pp-mission__body">
				<!-- wp:heading {"level":2,"className":"pp-mission__title"} -->
				<h2 class="wp-block-heading pp-mission__title">مأموریت ما: سرپرستی، انتخابی آگاهانه و مهربانانه</h2>
				<!-- /wp:heading -->
				<!-- wp:paragraph {"className":"pp-mission__text"} -->
				<p class="pp-mission__text">PepePet جای خرید حیوان نیست؛ جایی است که حیوانات خانگیِ آماده‌ی واگذاری دیده می‌شوند و سرپرست‌ها با اطلاعات روشن تصمیم می‌گیرند.</p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"className":"pp-mission__text"} -->
				<p class="pp-mission__text">اگر سرپرست حیوانی هستید که دیگر نمی‌توانید از او مراقبت کنید، می‌توانید آگهی واگذاری ثبت کنید تا فرد مناسبی او را بشناسد.</p>
				<!-- /wp:paragraph -->
				<!-- wp:buttons -->
				<div class="wp-block-buttons">
					<!-- wp:button {"className":"is-style-secondary"} -->
					<div class="wp-block-button is-style-secondary"><a class="wp-block-button__link wp-element-button" href="/adoption-guide/">بیشتر بدانید</a></div>
					<!-- /wp:button -->
				</div>
				<!-- /wp:buttons -->
			</div>
			<!-- /wp:group -->
			<!-- wp:group {"className":"pp-mission__media","layout":{"type":"default"}} -->
			<div class="wp-block-group pp-mission__media">
				<!-- wp:image {"sizeSlug":"large","linkDestination":"none"} -->
				<figure class="wp-block-image size-large"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/mission-pets.jpg' ) ); ?>" alt="سگ و گربه‌ای که در کنار هم روی یک پتوی گرم استراحت می‌کنند"/></figure>
				<!-- /wp:image -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
