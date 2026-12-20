<?php
/**
 * Header Template — Scott Obinna Architectural Metal Works
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$img_uri = get_template_directory_uri() . '/assets/images';
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo( 'charset' ); ?>" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

  <!-- Title Bar: Brand Name & Logo -->
  <div class="title-bar">
    <div class="container title-bar-inner">
      <a href="<?php echo esc_url( scott_obinna_page_url( 'home' ) ); ?>" class="brand">
        <img src="<?php echo esc_url( $img_uri . '/logo.svg' ); ?>" alt="Scott Obinna Logo" class="brand-logo" />
        <div class="brand-text">
          <strong>SCOTT OBINNA</strong>
          <span>Architectural Metal Works</span>
        </div>
      </a>
      <span class="title-bar-tagline">Stainless Steel &middot; Wrought Iron &middot; Carports &middot; Frameless Glass</span>
    </div>
  </div>

  <!-- Sticky Menu Bar & Booking Button -->
  <header class="navbar">
    <div class="container navbar-inner">
      <div class="nav-left">
        <button type="button" class="hamburger" id="hamburgerBtn" aria-label="Toggle Menu" aria-expanded="false">
          <span></span><span></span><span></span>
        </button>
        <span class="mobile-nav-label">Menu</span>
        <?php
        if ( has_nav_menu( 'primary' ) ) {
          wp_nav_menu(
            array(
              'theme_location' => 'primary',
              'container'      => false,
              'menu_class'     => 'nav-links',
              'depth'          => 1,
            )
          );
        } else {
          ?>
          <ul class="nav-links">
            <li><a href="<?php echo esc_url( scott_obinna_page_url( 'home' ) ); ?>" class="<?php echo is_front_page() ? 'active' : ''; ?>">Home</a></li>
            <li><a href="<?php echo esc_url( scott_obinna_page_url( 'services' ) ); ?>" class="<?php echo is_page( 'services' ) ? 'active' : ''; ?>">Services</a></li>
            <li><a href="<?php echo esc_url( scott_obinna_page_url( 'gallery' ) ); ?>" class="<?php echo is_page( 'gallery' ) ? 'active' : ''; ?>">Gallery</a></li>
            <li><a href="<?php echo esc_url( scott_obinna_page_url( 'about' ) ); ?>" class="<?php echo is_page( 'about' ) ? 'active' : ''; ?>">About</a></li>
            <li><a href="<?php echo esc_url( scott_obinna_page_url( 'contact' ) ); ?>" class="<?php echo is_page( 'contact' ) ? 'active' : ''; ?>">Contact</a></li>
          </ul>
          <?php
        }
        ?>
      </div>

      <div class="nav-actions">
        <button type="button" class="btn btn-primary btn-sm" data-open-booking>Book Inspection</button>
      </div>
    </div>
  </header>

  <!-- Mobile Drawer -->
  <nav class="mobile-menu" id="mobileMenu" aria-label="Mobile Navigation">
    <a href="<?php echo esc_url( scott_obinna_page_url( 'home' ) ); ?>">Home</a>
    <a href="<?php echo esc_url( scott_obinna_page_url( 'services' ) ); ?>">Services &amp; Products</a>
    <a href="<?php echo esc_url( scott_obinna_page_url( 'gallery' ) ); ?>">Project Gallery</a>
    <a href="<?php echo esc_url( scott_obinna_page_url( 'about' ) ); ?>">About Us</a>
    <a href="<?php echo esc_url( scott_obinna_page_url( 'contact' ) ); ?>">Contact &amp; Quote</a>
    <button type="button" class="btn btn-primary" data-open-booking>Book Free Site Inspection</button>
  </nav>
