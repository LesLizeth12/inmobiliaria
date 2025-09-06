<?php
/**
 * The template for displaying the footer.
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package tour_travel_package
 */

	/**
	 * Hook - tour_travel_package_action_after_content.
	 *
	 * @hooked tour_travel_package_content_end - 10
	 */
	do_action( 'tour_travel_package_action_after_content' );
?>

	<?php
	/**
	 * Hook - tour_travel_package_action_before_footer.
	 *
	 * @hooked tour_travel_package_add_footer_bottom_widget_area - 5
	 * @hooked tour_travel_package_footer_start - 10
	 */
	do_action( 'tour_travel_package_action_before_footer' );
	?>
    <?php
	  /**
	   * Hook - tour_travel_package_action_footer.
	   *
	   * @hooked tour_travel_package_footer_copyright - 10
	   */
	  do_action( 'tour_travel_package_action_footer' );
	?>
	<?php
	/**
	 * Hook - tour_travel_package_action_after_footer.
	 *
	 * @hooked tour_travel_package_footer_end - 10
	 */
	do_action( 'tour_travel_package_action_after_footer' );
	?>

<?php
	/**
	 * Hook - tour_travel_package_action_after.
	 *
	 * @hooked tour_travel_package_page_end - 10
	 * @hooked tour_travel_package_footer_goto_top - 20
	 */
	do_action( 'tour_travel_package_action_after' );
?>

<?php wp_footer(); ?>
</body>
</html>
