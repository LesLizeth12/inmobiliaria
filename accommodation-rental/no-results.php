<?php
/**
 * The template part for displaying a message that posts cannot be found.
 *
 * @package Accommodation Rental 
 */
?>

<h2 class="entry-title"><?php echo esc_html(get_theme_mod('accommodation_rental_no_results_page_title',__('Nothing Found','accommodation-rental')));?></h2>

<?php if ( is_home() && current_user_can( 'publish_posts' ) ) : ?>

	<p><?php printf( esc_html__( 'Ready to publish your first post? Get started here.', 'accommodation-rental' ), esc_url( admin_url( 'post-new.php' ) ) ); ?></p>
	<?php elseif ( is_search() ) : ?>
	<p><?php echo esc_html(get_theme_mod('accommodation_rental_no_results_page_content',__('Sorry, but nothing matched your search terms. Please try again with some different keywords.','accommodation-rental')));?></p><br />
		<?php get_search_form(); ?>
	<?php else : ?>
	<p><?php esc_html_e( 'Dont worry&hellip it happens to the best of us.', 'accommodation-rental' ); ?></p><br />
	<div class="error-btn">
		<a class="view-more" href="<?php echo esc_url(home_url() ); ?>"><?php esc_html_e( 'Back to Home Page', 'accommodation-rental' ); ?><span class="screen-reader-text"><?php esc_html_e( 'Back to Home Page','accommodation-rental' );?></span></a>
	</div>
<?php endif; ?>