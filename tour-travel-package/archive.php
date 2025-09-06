<?php
/**
 * The template for displaying archive pages.
 *
 * @link https://codex.wordpress.org/Template_Hierarchy
 *
 * @package tour_travel_package
 */

get_header(); ?>

	<div id="primary" class="content-area">
		<main id="main" class="site-main" role="main">
			<?php if ( have_posts() ) : ?>
				<header class="page-header">
					<?php
						the_archive_title( '<h1 class="page-title">', '</h1>' );
						the_archive_description( '<div class="taxonomy-description">', '</div>' );
					?>
				</header>
				<?php  ?>
				<?php while ( have_posts() ) : the_post(); ?>
					<?php get_template_part( 'template-parts/content' ); ?>
				<?php endwhile; ?>
				<div class="navigation">
		            <?php
			            the_posts_pagination( array(
			                'prev_text'          => __( 'Previous page', 'tour-travel-package' ),
			                'next_text'          => __( 'Next page', 'tour-travel-package' ),
			                'before_page_number' => '<span class="meta-nav screen-reader-text">' . __( 'Page', 'tour-travel-package' ) . ' </span>',
			            ) );
			            ?>
			            <div class="clearfix"></div>
			    </div>
			<?php
			/**
			 * Hook - tour_travel_package_action_posts_navigation.
			 *
			 * @hooked: tour_travel_package_custom_posts_navigation - 10
			 */
			do_action( 'tour_travel_package_action_posts_navigation' ); ?>
			<?php else : ?>
				<?php get_template_part( 'template-parts/content', 'none' ); ?>
			<?php endif; ?>
		</main>
	</div>
	<?php
		/**
		 * Hook - tour_travel_package_action_sidebar.
		 *
		 * @hooked: tour_travel_package_add_sidebar - 10
		 */
		do_action( 'tour_travel_package_action_sidebar' );
	?>
<?php get_footer(); ?>
