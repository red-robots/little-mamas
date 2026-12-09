<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="profile" href="http://gmpg.org/xfn/11">
<link rel="pingback" href="<?php bloginfo( 'pingback_url' ); ?>">
<link href="https://fonts.googleapis.com/css?family=Playfair+Display:400,400i,500,500i,600,600i,700,700i,800,800i,900,900i|Lora:400,400i,700,700i&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.11.2/css/all.min.css">
<!-- For tracking reservations on the reservations button -->
<script src="https://widgets.resy.com/embed.js"></script>

<?php
wp_head();
$analytics = get_field('analytics', 'option');
if( $analytics ){echo $analytics;}
?>
	
	<meta name="google-site-verification" content="m91Pj-i5YDrJwJr9VP1RD7T7JOXZmVyj8E_11q5A9hM" />
	
</head>
<?php $custom_class = (has_banner()) ? 'hasbanner':'nobanner'; ?>
<body <?php body_class($custom_class); ?>>
<?php
  $on = get_field('turn_on', 'option');
  $graphic = get_field('popup_graphic', 'option');
  $link = get_field('popup_link', 'option');
  // echo '<pre>';
  // print_r($graphic);
  // echo '</pre>';
?>
<?php if( is_array($on) && isset($on[0]) && $on[0] == 'yes' && is_front_page() ) : ?>
  <div style='display:none'>
    <div id='inline_content' class="ajax popup">
      <?php
      $graphic_alt = '';
      if ( is_array( $graphic ) ) {
        foreach ( array( 'alt', 'description', 'caption', 'title' ) as $k ) {
          if ( ! empty( $graphic[ $k ] ) ) { $graphic_alt = $graphic[ $k ]; break; }
        }
      }
      ?>
      <?php if( $link ) { ?><a href="<?php echo $link; ?>" target="_blank" rel="noopener"><?php } ?>
        <img src="<?php echo $graphic['sizes']['medium_large']; ?>" alt="<?php echo esc_attr( $graphic_alt ); ?>">
      <?php if( $link ) { ?><span class="sr new-tab-note"> (opens in a new tab)</span></a><?php } ?>
    </div>
  </div>
<?php endif; ?>
<div style='display:none'>
      <div id='inline_content' style='padding:10px; background:#fff;'>
      <p><strong>This content comes from a hidden element on this page.</strong></p>
      <p>The inline option preserves bound JavaScript events and changes, and it puts the content back where it came from when it is closed.</p>
      <p><a id="click" href="#" style='padding:5px; background:#ccc;'>Click me, it will be preserved!</a></p>

      <p><strong>If you try to open a new Colorbox while it is already open, it will update itself with the new content.</strong></p>
      <p>Updating Content Example:<br />
      <a class="ajax" href="../content/ajax.html">Click here to load new content</a></p>
      </div>
    </div>
<div id="page" class="site cf">
  <div class="topbg"></div>
  <a class="skip-link sr" href="#content"><?php esc_html_e( 'Skip to content', 'bellaworks' ); ?></a>
  <header id="masthead" class="site-header" role="banner">
    <div class="wrapper">

      <?php
      $reservation_title = get_field("reservation_title","option");
      $reservation_link = get_field("reservation_link","option");
      $order_options = get_field('order_options','option');
      ?>

      <?php if ($order_options || $reservation_link) { ?>
      <div class="topmenu">
        <div class="links">
          <button type="button" id="reservationsBtn" class="green" aria-haspopup="dialog" aria-controls="reservations-dialog"><?php echo $reservation_title ?></button>
          <?php if ($order_options) { ?>
            <button type="button" id="orderOption" class="orange" aria-expanded="false" aria-controls="order-options">Order</button>
            <div class="order-options" id="order-options">
              <?php foreach ($order_options as $o) {
                $o_link = $o['link'];
                $o_logo = $o['logo'];
                $o_text = $o['text']; ?>
                <?php if ($o_link && $o_logo) { ?>
                  <div class="orderlink">
                    <a href="<?php echo $o_link ?>" target="_blank" rel="noopener">
                      <img src="<?php echo $o_logo['url'] ?>" alt="<?php echo $o_text ? '' : esc_attr( $o['logo']['title'] ) ?>">
                      <?php if ($o_text) { ?>
                      <span class="text"><?php echo $o_text ?></span>
                      <?php } ?>
                      <span class="sr new-tab-note"> (opens in a new tab)</span>
                    </a>
                  </div>
                <?php } ?>
              <?php } ?>
              <div id="closeOrder" class="closediv clear"><button type="button" id="close-order" class="close-options">Close<span class="sr"> order options</span></button></div>
            </div>
          <?php } ?>
        </div>
      </div>
      <?php } ?>

      <div class="inner">
        <?php if( get_custom_logo() ) { ?>
                <div class="logo">
                  <?php the_custom_logo(); ?>
                </div>
            <?php } else { ?>
                <h1 class="logo">
                  <a href="<?php bloginfo('url'); ?>"><?php bloginfo('name'); ?></a>
                </h1>
            <?php } ?>
        <button type="button" id="toggleMenu" class="menu-toggle" aria-controls="site-navigation" aria-expanded="false"><span class="sr-only">MENU</span><span class="bar"></span></button>
        <nav id="site-navigation" class="main-navigation" role="navigation" aria-label="Main">
          <?php wp_nav_menu( array( 'theme_location' => 'primary', 'menu_id' => 'primary-menu','container_class'=>'main-menu' ) ); ?>
        </nav><!-- #site-navigation -->
      </div>

    </div><!-- wrapper -->
  </header><!-- #masthead -->

  <?php get_template_part("parts/content","banner"); ?>

  <div id="content" class="site-content">