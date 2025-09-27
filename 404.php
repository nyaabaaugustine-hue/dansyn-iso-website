<?php

/**
 * The template for displaying 404 pages (not found)
 *
 * @link https://codex.wordpress.org/Creating_an_Error_404_Page
 *
 * @package careox
 */

get_header();


?>

<?php if ('yes' == get_theme_mod('error_custom')) : ?>
	<?php echo do_shortcode(\Elementor\Plugin::$instance->frontend->get_builder_content(get_theme_mod('error_custom_post'))); ?>
<?php else : ?>
	<main id="primary" class="site-main">
		<section class="error-404">
			<div class="container">
				<div class="error-404__numbers">
					<?php echo esc_attr('404', 'careox'); ?>
				</div>
				<h3 class="error-404__title"><?php esc_html_e('Oops! Page Not Found', 'careox'); ?></h3><!-- /.error-404__title -->
				<p class="error-404__text"><?php esc_html_e('Sorry This Page Not found take a look at our most popular', 'careox'); ?></p><!-- /.error-404__text -->
				<form action="<?php echo esc_url(home_url()); ?>" class="error-404__search">
					<input type="text" id="error-search" name="s" placeholder="<?php esc_attr_e('Search Here...', 'careox'); ?>" />
					<button type="submit" class="error-404__search__btn">
						<span><i class="icon-magnifying-glass"></i></span>
					</button>
				</form><!-- /.error-404__search -->
				<div class="error-404__btns">
					<a href="<?php echo esc_url(home_url('/')); ?>" class="careox-btn careox-btn--base error-404__btn"><span><?php esc_html_e('back to home', 'careox'); ?></span></a>
				</div><!-- /.error-404__btns -->
			</div><!-- /.container -->
		</section><!-- /.error-404 -->
	</main><!-- #main -->
<?php endif; ?>

<?php
get_footer();
