<?php
/**
 * The Header for our theme.
 *
 * Displays all of the <head> section and everything up till <div id="main">
 *
 * @package _hpb
 */
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title><?php wp_title( '|', true, 'right' ); ?></title>
		<link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/hpbsmtparts.css" type="text/css" id="hpbsmtparts" />
		<link rel="stylesheet" href="<?php bloginfo ( 'stylesheet_url' ); ?>" type="text/css" />
		<link rel="preconnect" href="https://fonts.googleapis.com">
		<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
		<link href="https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@100..900&family=Zen+Kaku+Gothic+New&display=swap" rel="stylesheet">
		<link rel="stylesheet" id="style-hpb18-css" href="<?php echo get_template_directory_uri(); ?>/style-hpb.css" type="text/css" media="all" />
		<link rel="stylesheet" type="text/css" href="<?php echo get_template_directory_uri(); ?>/table.css" id="HPB_TABLE_CSS_ID_" />
		<link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/hpb-gallery2.css" type="text/css" id="hpb-gallery" />
		<link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/Label.min.css" type="text/css" id="hpb-label" />
		<link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/hpb-gallery3.css" type="text/css" id="hpb-gallery" />
		<link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/Label.min.css" type="text/css" id="hpb-label" />
		<link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/new202407.css">
		<style type="text/css">
<!--

h4

.widget-title

-->
</style>
<!--[if lte IE 7]>
<link rel='stylesheet' href="<?php echo get_template_directory_uri(); ?>/style-ie7.css" type='text/css' />
<![endif]-->
<link rel="profile" href="http://gmpg.org/xfn/11" />
<link rel="pingback" href="<?php bloginfo( 'pingback_url' ); ?>" />
<!--[if lt IE 9]>
<script src="<?php echo get_template_directory_uri(); ?>/js/html5.js" type="text/javascript"></script>
<![endif]-->

<?php wp_head(); ?>
		<script type="text/javascript" src="<?php echo get_template_directory_uri(); ?>/jquery.swipebox.js">hpb-gallery-js</script>
		<script><!--
jQuery(function($) { $(".hpb-gallery-item1").swipebox({ useCSS: true, hideBarsDelay: 3000, appStyleName: 'black', appThumbSizeZoom: -1, appThumbAll: true, appWithCaption: true });});
--><!--hpb-gallery1--></script>
</head>

<body id="hpb-wp-21-mp_d001-08" <?php body_class(); ?>>
<div id="page" class="hfeed site">
	<?php do_action( 'before' ); ?>
	<header id="masthead" class="site-header" role="banner">
		<div id="masthead-inner">
			<div class="site-branding">
				<h1 class="site-title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" title="<?php echo esc_attr( get_bloginfo( 'name', 'display' ) ); ?>" id="hpb-site-title" rel="home"><?php bloginfo( 'name' ); ?></a></h1>
				<h2 id="hpb-site-desc" class="site-description"><?php bloginfo( 'description' ); ?></h2>
			</div>

			<div id="hpb-header-extra1"></div>
			
			<nav id="site-navigation" class="navigation-main<?php if ( is_front_page() || ( get_option( 'show_on_front' ) == 'posts' && is_home()) ) : ?> hpb-nav-open<?php endif; ?>" role="navigation">
				<h1 class="menu-toggle"><?php _e( 'Menu', '_hpb' ); ?></h1>
				<div class="screen-reader-text skip-link"><a href="#content" title="<?php esc_attr_e( 'Skip to content', '_hpb' ); ?>"><?php _e( 'Skip to content', '_hpb' ); ?></a></div>
				<?php wp_nav_menu( array(
					'theme_location' => 'main-nav',
					'container' => 'ul',
					'fallback_cb' => '_hpb_page_menu'
				 ) ); ?>
			</nav><!-- #site-navigation -->

			<?php if ( is_front_page() || ( get_option( 'show_on_front' ) == 'posts' && is_home()) ) : ?>
				<div id="hpb-header-image">
    <a href="<?php echo get_page_link(1725); ?>">
      <img src="<?php echo get_template_directory_uri(); ?>/img/new201707/header-main1.png" width="480" height="399" border="0" align="left" alt="激安デザイン製作所デコデザインの画像制作はこちら　ポスター制作　チラシ制作　パンフレット制作　メニュー制作　シール制作　ロゴ制作　名刺制作　ショップカード制作　ポイントカード制作　バナー制作　アイコン制作　LINEスタンプ制作　オリジナルグッズ制作は激安デザイン製作所デコデザインにお任せ下さい" />
    </a>
    <a href="<?php echo get_page_link(1730); ?>">
      <img src="<?php echo get_template_directory_uri(); ?>/img/new201707/header-main2.png" width="480" height="399" border="0" alt="激安デザイン製作所デコデザインの映像制作　結婚式　誕生日　記念日などのムービーを激安価格で制作　企業用PR動画　CM制作　YouTube広告制作　式典オープニング動画制作　デジタルサイネージ動画制作なども製作可能　詳しくはこちら" />
    </a>
    <a href="<?php echo get_page_link(2125); ?>">
      <img src="<?php echo get_template_directory_uri(); ?>/img/new202407/header-main3.png" width="480" height="399" border="0" alt="激安デザイン製作所デコデザインの映像制作　結婚式　誕生日　記念日などのムービーを激安価格で制作　企業用PR動画　CM制作　YouTube広告制作　式典オープニング動画制作　デジタルサイネージ動画制作なども製作可能　詳しくはこちら" />
    </a>
    <a href="<?php echo get_page_link(2799); ?>">
      <img src="<?php echo get_template_directory_uri(); ?>/img/new202407/header-main4.png" width="480" height="399" border="0" alt="激安デザイン製作所デコデザインの映像制作　結婚式　誕生日　記念日などのムービーを激安価格で制作　企業用PR動画　CM制作　YouTube広告制作　式典オープニング動画制作　デジタルサイネージ動画制作なども製作可能　詳しくはこちら" />
    </a>
  </div><!-- #header-image -->
			<?php endif; ?>
		</div><!-- #masthead-inner -->

		<?php if ( !is_front_page() && !( get_option( 'show_on_front' ) == 'posts' && is_home()) ) :
			get_template_part( 'breadcrumb' );
		endif; ?>
	</header><!-- #masthead -->

	<div id="main" class="site-main">
