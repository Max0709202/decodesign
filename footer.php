<?php
/**
 * The template for displaying the footer.
 *
 * Contains the closing of the id=main div and all content after
 *
 * @package _hpb
 */
?>

	</div><!-- #main -->

	<footer id="colophon" class="site-footer" role="contentinfo">
		<nav id="site-sub-navigation" class="navigation-main" role="navigation">
			<h1 class="menu-toggle"><?php _e( 'sub menu', '_hpb' ); ?></h1>
			<?php wp_nav_menu( array(
				'theme_location' => 'sub-nav',
				'container' => 'ul',
				'fallback_cb' => '_hpb_page_menu',
				'depth' => 1
			) ); ?>
		</nav><!-- #site-navigation -->
		<?php if ( is_active_sidebar( 'sidebar-2' ) ) : ?>
		<div class="footer-widgets widget-area" role="complementary">
			<?php dynamic_sidebar( 'sidebar-2' ); ?>
		</div><!-- .footer-widgets -->
		<?php endif; ?>
		<div id="hpb-footer-main">
    <p><small class="hpb-copyright">Copyright c decodesign, All rights reserved.</small></p>
  </div>
		<div class="site-info">
			<?php do_action( '_hpb_credits' ); ?>
		</div><!-- .site-info -->
	</footer><!-- #colophon -->
</div><!-- #page -->

<?php wp_footer(); ?>

<!-- Yahoo Code for your Target List -->
<script type="text/javascript" language="javascript">
/* <![CDATA[ */
var yahoo_retargeting_id = 'RBU6FPINYO';
var yahoo_retargeting_label = '';
var yahoo_retargeting_page_type = '';
var yahoo_retargeting_items = [{item_id: '', category_id: '', price: '', quantity: ''}];
/* ]]> */
</script>
<script type="text/javascript" language="javascript" src="//b92.yahoo.co.jp/js/s_retargeting.js"></script>
</body>
</html>