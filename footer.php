  </div><!-- #content -->

  <?php
    $reservation_title = get_field('reservation_title','option');
    $reservation_link = get_field('reservation_link','option');

    $social[] = array('facebook','fab fa-facebook-square');
    $social[] = array('instagram','fab fa-instagram');
    $social[] = array('twitter','fab fa-twitter-square');
    $social_links = array();
    foreach($social as $s) {
      $field = $s[0];
      $val = get_field($field,'option');
      $icon = $s[1];
      if($val) {
        $social_links[$field] = array($val,$icon);
      }
    }

    $footer_text = get_field('partners_text','option');
    $partners = get_field('partners_list','option');

    $address = get_field('address','option');
    $phone = get_field('phone','option');
    $hours = get_field('hours','option');
  ?>
  <footer id="colophon" class="site-footer" role="contentinfo">
    
    <div class="footbottom clear">
      <div class="wrapper">

        <div class="foot-contact-info">
          <div class="midwrap">
            <?php if ($social_links) { ?>
            <div class="social-media-col col3 clear">
              <div class="vertical-middle">
                <span class="sp span1">FOLLOW US</span>
                <span class="sp span2">
                  <?php foreach ($social_links as $k=>$e) { ?>
                    <a class="<?php echo $k ?>" href="<?php echo $e[0] ?>" target="_blank" rel="noopener"><i class="<?php echo $e[1] ?>" aria-hidden="true"></i><span class="sr-only">Little Mama's on <?php echo ucfirst( $k ) ?> (opens in a new tab)</span></a>
                  <?php } ?>
                </span>
              </div>
            </div>  
            <?php } ?>
          </div>
        </div>
        

        <?php if ($footer_text) { ?>
        <div class="footer-text text-center clear"><?php echo $footer_text ?></div>
        <?php } ?>

        <?php if ($partners) { ?>
        <div class="section-partners fullwrap">
          <div class="flexrow">
            <?php foreach ($partners as $p) { 
            $a_id = $p['ID'];
            $attachment_link = get_field("attachment_link",$a_id); 
            ?>
            <div class="info">
              <?php if ($attachment_link) { ?>
                <a href="<?php echo $attachment_link ?>" target="_blank" rel="noopener"><img src="<?php echo $p['url'] ?>" alt="<?php echo esc_attr( $p['title'] ) ?>" /><span class="sr new-tab-note"> (opens in a new tab)</span></a>
              <?php } else { ?>
                <img src="<?php echo $p['url'] ?>" alt="<?php echo esc_attr( $p['title'] ) ?>" />
              <?php } ?>
            </div>  
            <?php } ?>
          </div>
        </div>
        <?php } ?>
        
        <?php if(has_nav_menu('footer')) { ?>
        <nav id="footer-navigation" class="footer-navigation" role="navigation">
          <?php wp_nav_menu( array( 'theme_location' => 'footer', 'menu_id' => 'footer-menu','container_class'=>'footer-menu' ) ); ?>
        </nav>
        <?php } ?>
        
      </div>
      <div class="siteby">Designed by <a href="https://bellaworksweb.com" target="_blank" rel="noopener">BW<span class="sr new-tab-note"> (opens in a new tab)</span></a></div>
    </div>

  </footer><!-- #colophon -->
</div><!-- #page -->

<?php 
$on = get_field('turn_on', 'option');
if( is_array($on) && isset($on[0]) && $on[0] == 'yes' && is_front_page() ) : ?>
<script type="text/javascript">
  window.onload = function() {
    // Accessibility: name the dialog, mark it modal, and put focus
    // somewhere sensible after it closes (it opens on load, so there
    // is no earlier focus to return to). No visual change.
    $.colorbox({
      inline: true,
      href: ".ajax",
      returnFocus: false,
      onComplete: function () {
        $('#colorbox').attr({ 'aria-modal': 'true', 'aria-label': 'Special offer' });
      },
      onClosed: function () {
        var page = document.getElementById('page');
        if (page) {
          page.setAttribute('tabindex', '-1');
          page.focus({ preventScroll: true });
        }
      }
    });
  }
</script>
<?php endif; ?>

<?php  $store_locations = get_field('store_locations','option');
if($store_locations) { ?>
<div class="reservationPopUpBox animated" id="reservations-dialog" role="dialog" aria-modal="true" aria-labelledby="reservations-dialog-title" aria-describedby="reservations-dialog-desc">
  <span class="focus-guard" tabindex="0"></span>
  <div class="popupContent">
      <button type="button" class="popupClose" aria-label="Close reservations"></button>
    <div class="popTitle">
      <h3 id="reservations-dialog-title">RESERVATIONS</h3>
      <p id="reservations-dialog-desc">Select a location.</p>
    </div>
    <div class="locationList">
<!-- OpenTable Widget -->
   <script type='text/javascript' src='//www.opentable.com/widget/reservation/loader?rid=1530748&rid=1143589&rid=1376470&type=multi&theme=standard&color=1&dark=false&iframe=true&domain=com&lang=en-US&newtab=false&ot_source=Restaurant%20website&cfe=true'></script>
    </div>  
  </div>
  <span class="focus-guard" tabindex="0"></span>
</div>
<?php } ?>
<?php /* Reservations dialog open/close/focus handling: assets/js/a11y.js */ ?>
<?php wp_footer(); ?>

</body>
</html>
