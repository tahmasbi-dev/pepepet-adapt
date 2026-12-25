<?php
/**
 * Title: Latest pet listings
 * Slug: pepepet/latest-pets
 * Categories: pepepet-home, pepepet-pets
 * Viewport Width: 1400
 * Description: Recent published listings, excluding pets already shown in the featured section where others exist.
 */
?>
<!-- wp:group {"tagName":"section","className":"pp-section pp-home-latest","layout":{"type":"default"}} -->
<section class="wp-block-group pp-section pp-home-latest">
	<!-- wp:group {"className":"pp-container","layout":{"type":"default"}} -->
	<div class="wp-block-group pp-container">
		<!-- wp:group {"className":"pp-home-head pp-home-head--split","layout":{"type":"default"}} -->
		<div class="wp-block-group pp-home-head pp-home-head--split">
			<!-- wp:group {"className":"pp-home-head__copy","layout":{"type":"default"}} -->
			<div class="wp-block-group pp-home-head__copy">
				<!-- wp:heading {"level":2,"className":"pp-home-title"} -->
				<h2 class="wp-block-heading pp-home-title">تازه‌ترین آگهی‌های واگذاری</h2>
				<!-- /wp:heading -->
				<!-- wp:paragraph {"className":"pp-home-sub"} -->
				<p class="pp-home-sub">حیواناتی که اخیراً برای سرپرستی ثبت شده‌اند.</p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
			<!-- wp:html -->
			<a class="pp-link-more" href="/pets/"><span>مشاهده همه آگهی‌ها</span><span class="pp-mask pp-mask--arrow-left" aria-hidden="true"></span></a>
			<!-- /wp:html -->
		</div>
		<!-- /wp:group -->
		<!-- wp:pepepet/latest-pets /-->
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
