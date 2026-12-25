<?php
/**
 * Title: Editorial / blog preview
 * Slug: pepepet/editorial-grid
 * Categories: pepepet-home
 * Viewport Width: 1400
 * Description: Three latest articles with a distinct editorial layout.
 */
?>
<!-- wp:group {"className":"pp-section pp-editorial","layout":{"type":"default"}} -->
<div class="wp-block-group pp-section pp-editorial">
	<!-- wp:group {"className":"pp-container","layout":{"type":"default"}} -->
	<div class="wp-block-group pp-container">
		<!-- wp:group {"className":"pp-section__head","layout":{"type":"default"}} -->
		<div class="wp-block-group pp-section__head">
			<!-- wp:group {"className":"pp-section__head-copy","layout":{"type":"default"}} -->
			<div class="wp-block-group pp-section__head-copy">
				<!-- wp:heading {"level":2,"className":"pp-section__title"} -->
				<h2 class="wp-block-heading pp-section__title">راهنمای نگهداری و سرپرستی</h2>
				<!-- /wp:heading -->
				<!-- wp:paragraph {"className":"pp-section__sub"} -->
				<p class="pp-section__sub">آموزش، رفتارشناسی و نکات مراقبت از حیوانات خانگی.</p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
			<!-- wp:html -->
			<a class="pp-link-more" href="/magazine/"><span>مشاهده همه مقالات</span><span class="pp-mask pp-mask--arrow-left" aria-hidden="true"></span></a>
			<!-- /wp:html -->
		</div>
		<!-- /wp:group -->

		<!-- wp:query {"queryId":11,"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":false},"className":"pp-article-query","layout":{"type":"default"}} -->
		<div class="wp-block-query pp-article-query">
			<!-- wp:post-template {"className":"pp-article-grid"} -->
				<!-- wp:group {"tagName":"article","className":"pp-article-card","layout":{"type":"default"}} -->
				<article class="wp-block-group pp-article-card">
					<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"16/9","className":"pp-article-card__media"} /-->
					<!-- wp:group {"className":"pp-article-card__meta","layout":{"type":"default"}} -->
					<div class="wp-block-group pp-article-card__meta">
						<!-- wp:post-terms {"term":"category"} /-->
						<!-- wp:post-date /-->
					</div>
					<!-- /wp:group -->
					<!-- wp:post-title {"level":3,"isLink":true,"className":"pp-article-card__title"} /-->
					<!-- wp:post-excerpt {"excerptLength":22,"className":"pp-article-card__excerpt"} /-->
				</article>
				<!-- /wp:group -->
			<!-- /wp:post-template -->
			<!-- wp:query-no-results -->
				<!-- wp:paragraph {"className":"pp-section__sub"} -->
				<p class="pp-section__sub">به‌زودی نخستین مقاله‌های راهنمای نگهداری اینجا منتشر می‌شود.</p>
				<!-- /wp:paragraph -->
			<!-- /wp:query-no-results -->
		</div>
		<!-- /wp:query -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
