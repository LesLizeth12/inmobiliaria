<?php
/**
 * Related posts based on categories and tags.
 * 
 */

$tour_travel_package_related_posts_taxonomy = tour_travel_package_get_option( 'tour_travel_package_related_posts_taxonomy', 'category' );
$tour_travel_package_archive_layout = tour_travel_package_get_option( 'tour_travel_package_archive_layout', 'category' );

$tour_travel_package_post_args = array(
    'posts_per_page'    => 3,
    'orderby'           => 'rand',
    'post__not_in'      => array( get_the_ID() ),
);

$tour_travel_package_tax_terms = wp_get_post_terms( get_the_ID(), 'category' );
$tour_travel_package_terms_ids = array();
foreach( $tour_travel_package_tax_terms as $tax_term ) {
	$tour_travel_package_terms_ids[] = $tax_term->term_id;
}

$tour_travel_package_post_args['category__in'] = $tour_travel_package_terms_ids;

$tour_travel_package_related_posts = new WP_Query( $tour_travel_package_post_args );

if ( $tour_travel_package_related_posts->have_posts() ) : ?>
    <div class="related-post">
        <h3><?php echo esc_html__('Related Post' ,'tour-travel-package' );?></h3>
        <div class="row">
            <?php while ( $tour_travel_package_related_posts->have_posts() ) : $tour_travel_package_related_posts->the_post(); ?>
                <div class="col-xl-4 col-lg-6 col-md-6 col-12">
                  <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                    <?php $tour_travel_package_enable_related_post_image = tour_travel_package_get_option('tour_travel_package_enable_related_post_image');
                    if ($tour_travel_package_enable_related_post_image) { ?>
                      <div class="blog-img mb-2">
                        <?php if ( has_post_thumbnail() ) : ?>
                            <a href="<?php the_permalink(); ?>"><?php the_post_thumbnail(); ?></a>
                        <?php endif; ?>
                      </div>
                    <?php } ?>
                    <div class="entry-content-wrapper">
                      <?php tour_travel_package_entry_meta_date(); ?>
                        <header class="entry-header">
                          <?php the_title( sprintf( '<h2 class="entry-title"><a href="%s" rel="bookmark">', esc_url( get_permalink() ) ), '</a></h2>' ); ?>
                        </header>
                    </div>
                    <div class="text-content">
                      <?php if ( 'full' === $tour_travel_package_archive_layout ) : ?>
                        <?php
                        the_content( sprintf(
                          wp_kses( __( 'Continue reading %s <span class="meta-nav">&rarr;</span>', 'tour-travel-package' ), array( 'span' => array( 'class' => array() ) ) ),
                          the_title( '<span class="screen-reader-text">"', '"</span>', false )
                        ) );
                        ?>
                        <?php else : ?>
                        <?php the_excerpt(); ?>
                        <?php endif; ?>
                    </div>
                  </article>
              </div>
            <?php endwhile; ?>
        </div>
    </div>
<?php endif;
wp_reset_postdata();