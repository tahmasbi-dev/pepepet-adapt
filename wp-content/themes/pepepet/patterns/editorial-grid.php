<?php
/**
 * Title: Magazine / blog preview
 * Slug: pepepet/editorial-grid
 * Categories: pepepet-home
 * Viewport Width: 1400
 * Description: One featured article and two supporting articles in an asymmetric editorial layout.
 */
?>
<!-- wp:group {"tagName":"section","className":"pp-section pp-home-magazine","layout":{"type":"default"}} -->
<section class="wp-block-group pp-section pp-home-magazine">
	<!-- wp:group {"className":"pp-container","layout":{"type":"default"}} -->
	<div class="wp-block-group pp-container">
		<!-- wp:group {"className":"pp-home-head pp-home-head--split","layout":{"type":"default"}} -->
		<div class="wp-block-group pp-home-head pp-home-head--split">
			<!-- wp:group {"className":"pp-home-head__copy","layout":{"type":"default"}} -->
			<div class="wp-block-group pp-home-head__copy">
				<!-- wp:heading {"level":2,"className":"pp-home-title"} -->
				<h2 class="wp-block-heading pp-home-title">راهنمای نگهداری و سرپرستی</h2>
				<!-- /wp:heading -->
				<!-- wp:paragraph {"className":"pp-home-sub"} -->
				<p class="pp-home-sub">آموزش، رفتارشناسی و نکات مراقبت از حیوانات خانگی.</p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
			<!-- wp:html -->
			<a class="pp-link-more" href="/magazine/"><span>مشاهده همه مقالات</span><span class="pp-mask pp-mask--arrow-left" aria-hidden="true"></span></a>
			<!-- /wp:html -->
		</div>
		<!-- /wp:group -->

		<!-- wp:query {"queryId":11,"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":false},"className":"pp-magazine-query","layout":{"type":"default"}} -->
		<div class="wp-block-query pp-magazine-query">
			<!-- wp:post-template {"className":"pp-magazine-grid"} -->
				<!-- wp:group {"tagName":"article","className":"pp-magazine-card","layout":{"type":"default"}} -->
				<article class="wp-block-group pp-magazine-card">
					<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"4/3","className":"pp-magazine-card__media"} /-->
					<!-- wp:group {"className":"pp-magazine-card__body","layout":{"type":"default"}} -->
					<div class="wp-block-group pp-magazine-card__body">
						<!-- wp:group {"className":"pp-magazine-card__meta","layout":{"type":"default"}} -->
						<div class="wp-block-group pp-magazine-card__meta">
							<!-- wp:post-terms {"term":"category"} /-->
							<!-- wp:post-date /-->
						</div>
						<!-- /wp:group -->
						<!-- wp:post-title {"level":3,"isLink":true,"className":"pp-magazine-card__title"} /-->
						<!-- wp:post-excerpt {"excerptLength":22,"className":"pp-magazine-card__excerpt"} /-->
						<!-- wp:read-more {"content":"خواندن مقاله","className":"pp-magazine-card__more"} /-->
					</div>
					<!-- /wp:group -->
				</article>
				<!-- /wp:group -->
			<!-- /wp:post-template -->
			<!-- wp:query-no-results -->
				<!-- wp:paragraph {"className":"pp-home-sub"} -->
				<p class="pp-home-sub">به‌زودی نخستین مقاله‌های راهنمای نگهداری اینجا منتشر می‌شود.</p>
				<!-- /wp:paragraph -->
			<!-- /wp:query-no-results -->
		</div>
		<!-- /wp:query -->
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
