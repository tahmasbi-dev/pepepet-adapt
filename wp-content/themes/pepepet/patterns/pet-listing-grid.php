<?php
/**
 * Title: Latest pet listings
 * Slug: pepepet/pet-listing-grid
 * Categories: pepepet-home, pepepet-pets
 * Viewport Width: 1400
 * Description: Latest published pets from the pet post type in a responsive card grid.
 */
?>
<!-- wp:group {"className":"pp-section pp-latest-pets","layout":{"type":"default"}} -->
<div class="wp-block-group pp-section pp-latest-pets">
	<!-- wp:group {"className":"pp-container","layout":{"type":"default"}} -->
	<div class="wp-block-group pp-container">
		<!-- wp:group {"className":"pp-section__head","layout":{"type":"default"}} -->
		<div class="wp-block-group pp-section__head">
			<!-- wp:group {"className":"pp-section__head-copy","layout":{"type":"default"}} -->
			<div class="wp-block-group pp-section__head-copy">
				<!-- wp:heading {"level":2,"className":"pp-section__title"} -->
				<h2 class="wp-block-heading pp-section__title">تازه‌ترین آگهی‌های واگذاری</h2>
				<!-- /wp:heading -->
				<!-- wp:paragraph {"className":"pp-section__sub"} -->
				<p class="pp-section__sub">حیواناتی که اخیراً برای سرپرستی ثبت و منتشر شده‌اند.</p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
			<!-- wp:html -->
			<a class="pp-link-more" href="/pets/"><span>مشاهده همه آگهی‌ها</span><span class="pp-mask pp-mask--arrow-left" aria-hidden="true"></span></a>
			<!-- /wp:html -->
		</div>
		<!-- /wp:group -->

		<!-- wp:query {"queryId":10,"query":{"perPage":4,"pages":0,"offset":0,"postType":"pet","order":"desc","orderBy":"date","inherit":false},"className":"pp-listing-query","layout":{"type":"default"}} -->
		<div class="wp-block-query pp-listing-query">
			<!-- wp:post-template {"className":"pp-pet-grid"} -->
				<!-- wp:pepepet/pet-card /-->
			<!-- /wp:post-template -->
			<!-- wp:query-no-results -->
				<!-- wp:html -->
				<div class="pp-empty">
					<div class="pp-empty__icon"><span class="pp-mask pp-mask--paw-print" aria-hidden="true"></span></div>
					<h3 class="pp-empty__title">هنوز آگهی‌ای منتشر نشده است</h3>
					<p class="pp-empty__text">اگر برای حیوانی دنبال خانه‌ی امن هستید، اولین آگهی واگذاری را ثبت کنید.</p>
					<a class="pp-btn pp-btn--primary" href="/submit-listing/">ثبت آگهی واگذاری</a>
				</div>
				<!-- /wp:html -->
			<!-- /wp:query-no-results -->
		</div>
		<!-- /wp:query -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
