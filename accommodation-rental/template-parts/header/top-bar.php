<?php
/**
 * The template part for Top Header
 *
 * @package Accommodation Rental 
 * @subpackage accommodation-rental
 * @since accommodation-rental 1.0
 */
?>
<!-- Top Header -->
<div class="topbar <?php if( get_theme_mod( 'accommodation_rental_sticky_header', false) == 1 || get_theme_mod( 'accommodation_rental_stickyheader_hide_show', false) == 1) { ?> header-sticky"<?php } else { ?>close-sticky <?php } ?>">
  <div class="container">
    <div class="row">
      <div class="col-lg-3 col-md-3 col-12 align-self-center text-center text-lg-start text-md-start py-lg-0 py-md-0 py-3">
        <div class="logo">
          <?php if ( has_custom_logo() ) : ?>
            <div class="site-logo"><?php the_custom_logo(); ?></div>
              <?php endif; ?>
              <?php $blog_info = get_bloginfo( 'name' ); ?>
                <?php if ( ! empty( $blog_info ) ) : ?>
                  <?php if ( is_front_page() && is_home() ) : ?>
                    <?php if( get_theme_mod('accommodation_rental_logo_title_hide_show',true) == 1){ ?>
                      <h1 class="site-title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a></h1>
                    <?php } ?>
                  <?php else : ?>
                    <?php if( get_theme_mod('accommodation_rental_logo_title_hide_show',true) == 1){ ?>
                      <p class="site-title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a></p>
                    <?php } ?>
                  <?php endif; ?>
                <?php endif; ?>
                <?php
                  $description = get_bloginfo( 'description', 'display' );
                  if ( $description || is_customize_preview() ) :
                ?>
                <?php if( get_theme_mod('accommodation_rental_tagline_hide_show',false) == 1){ ?>
                  <p class="site-description mb-0">
                    <?php echo esc_html($description); ?>
                  </p>
                <?php } ?>
            <?php endif; ?>
        </div>
      </div>
      <div class="col-lg-7 col-md-7 col-4 align-self-center text-center text-lg-start text-md-start py-lg-0 py-md-0 py-3">
        <div class="menu-section">
          <?php get_template_part('template-parts/header/navigation'); ?>
        </div>
      </div>
      <div class="col-lg-1 col-4 col-md-1 align-self-center text-center text-lg-start text-md-start">
        <?php if( get_theme_mod( 'accommodation_rental_header_search',true) == 1) { ?>
          <div class="search-box">
            <span><a href="#"><i class='<?php echo esc_attr(get_theme_mod('accommodation_rental_openicon_icon','fas fa-search')); ?>'></i></a></span>
          </div>
        <?php }?>
        <div class="serach_outer align-self-center text-center text-lg-start text-md-start py-lg-0 py-md-0 py-3r">
          <div class="closepop"><a href="#maincontent"><i class='<?php echo esc_attr(get_theme_mod('accommodation_rental_closeicon_icon','fa fa-window-close')); ?>'></i></a></div>
          <div class="serach_inner">
            <?php get_search_form(); ?>
          </div>
        </div>
      </div>
      <div class="col-lg-1 col-4 col-md-1 align-self-center text-center text-lg-start text-md-start py-lg-0 py-md-0 py-3 menu-bar-sec">
         <span><a href="#"><i class='fas fa-bars'></i></a></span>
      </div>
    </div>
  </div>
</div>