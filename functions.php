<?php
/**
 * _hpb functions and definitions
 *
 * @package _hpb
 */

/**
 * Set the content width based on the theme's design and stylesheet.
 */
if ( ! isset( $content_width ) )
	$content_width = 640; /* pixels */

/*
 * Load Jetpack compatibility file.
 */
require( get_template_directory() . '/inc/jetpack.php' );

if ( ! function_exists( '_hpb_setup' ) ) :
/**
 * Sets up theme defaults and registers support for various WordPress features.
 *
 * Note that this function is hooked into the after_setup_theme hook, which runs
 * before the init hook. The init hook is too late for some features, such as indicating
 * support post thumbnails.
 */
function _hpb_setup() {

	/**
	 * Custom template tags for this theme.
	 */
	require( get_template_directory() . '/inc/template-tags.php' );

	/**
	 * Custom functions that act independently of the theme templates
	 */
	require( get_template_directory() . '/inc/extras.php' );

	/**
	 * Customizer additions
	 */
	require( get_template_directory() . '/inc/customizer.php' );

	/**
	 * Make theme available for translation
	 * Translations can be filed in the /languages/ directory
	 * If you're building a theme based on underscores, use a find and replace
	 * to change 'underscores' to the name of your theme in all the template files
	 */
	load_theme_textdomain( '_hpb', get_template_directory() . '/languages' );

	/**
	 * Add default posts and comments RSS feed links to head
	 */
	add_theme_support( 'automatic-feed-links' );


	/**
	 * Enable support for Post Thumbnails on posts and pages
	 *
	 * @link http://codex.wordpress.org/Function_Reference/add_theme_support#Post_Thumbnails
	 */
	add_theme_support( 'post-thumbnails' );
	set_post_thumbnail_size( 550, 400, true );

	/**
	 * This theme uses wp_nav_menu() in one location.
	 */
	register_nav_menus( array(
		'main-nav' => __( 'Main navigation', '_hpb' ),
		'sub-nav'  => __( 'Sub navigation', '_hpb' )
	));

	/**
	 * Enable support for Post Formats
	 */
	add_theme_support( 'post-formats', array( 'aside', 'image', 'video', 'quote', 'link' ) );

	/**
	 * Enable support for editor style
	 */
	add_editor_style();
}
endif; // _hpb_setup
add_action( 'after_setup_theme', '_hpb_setup' );

/**
 * Setup the WordPress core custom background feature.
 *
 * Use add_theme_support to register support for WordPress 3.4+
 * as well as provide backward compatibility for WordPress 3.3
 * using feature detection of wp_get_theme() which was introduced
 * in WordPress 3.4.
 *
 * @todo Remove the 3.3 support when WordPress 3.6 is released.
 *
 * Hooks into the after_setup_theme action.
 */
function _hpb_register_custom_background() {
	$args = array(
		'default-color' => 'ffffff',
		'default-image' => '',
	);

	$args = apply_filters( '_hpb_custom_background_args', $args );

	if ( function_exists( 'wp_get_theme' ) ) {
		add_theme_support( 'custom-background', $args );
	} else {
		define( 'BACKGROUND_COLOR', $args['default-color'] );
		if ( ! empty( $args['default-image'] ) )
			define( 'BACKGROUND_IMAGE', $args['default-image'] );
		add_custom_background();
	}
}
add_action( 'after_setup_theme', '_hpb_register_custom_background' );

/**
 * Register widgetized area and update sidebar with default widgets
 */
function _hpb_widgets_init() {
	register_sidebar( array(
		'name'          => __( 'Sidebar', '_hpb' ),
		'id'            => 'sidebar-1',
		'before_widget' => '<aside id="%1$s" class="widget %2$s">',
		'after_widget'  => '</aside>',
		'before_title'  => '<h1 class="widget-title">',
		'after_title'   => '</h1>',
	) );
	register_sidebar( array(
		'name'          => __( 'Footer Area', '_hpb' ),
		'id'            => 'sidebar-2',
		'before_widget' => '<aside id="%1$s" class="widget %2$s">',
		'after_widget'  => '</aside>',
		'before_title'  => '<h1 class="widget-title">',
		'after_title'   => '</h1>',
	) );
}
add_action( 'widgets_init', '_hpb_widgets_init' );

/**
 * Enqueue scripts and styles
 */
function _hpb_scripts() {
	wp_enqueue_script( '_hpb-navigation', get_template_directory_uri() . '/js/navigation.js', array(), '20120206', true );

	wp_enqueue_script( '_hpb-skip-link-focus-fix', get_template_directory_uri() . '/js/skip-link-focus-fix.js', array(), '20130115', true );

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}

	if ( is_singular() && wp_attachment_is_image() ) {
		wp_enqueue_script( '_hpb-keyboard-image-navigation', get_template_directory_uri() . '/js/keyboard-image-navigation.js', array( 'jquery' ), '20120202' );
	}
}
add_action( 'wp_enqueue_scripts', '_hpb_scripts' );

/**
 * Implement the Custom Header feature
 */
//require( get_template_directory() . '/inc/custom-header.php' );



function regist_posttype_faq(){
	register_post_type(
		'faq',
		array(
		'label'         => 'FAQ',
		'hierarchical'  => false,
		'public'        => true,
		'has_archive'   => true,
		'supports'      => array(
		'title',
		'editor',
		'thumbnail',
		'comments'
		),
		'menu_position' => 5,
		'menu_icon'     => get_template_directory_uri() . '/post-types/menu_faq.png'
		)
	);

	register_taxonomy(
		'faqcat',
		'faq',
		array(
		'label'        => 'FAQのカテゴリー',
		'hierarchical' => true,
		)
	);


}
add_action( 'init', 'regist_posttype_faq' );

function manage_faq_columns( $columns ) {
	$columns['fcategory'] = 'FAQのカテゴリー';
	return $columns;
}

function add_faq_column( $column_name, $post_id ){
	if ( 'fcategory' == $column_name ) {
		$fcategory = get_the_term_list( $post_id, 'faqcat' );
		if ( $fcategory ) {
			echo $fcategory;
		} else {
			echo __( 'None', '_hpb' );
		}
	}
}

add_filter( 'manage_edit-faq_columns', 'manage_faq_columns' );
add_action( 'manage_faq_posts_custom_column',	'add_faq_column', 10, 2 );

add_action('admin_head', 'plugin_header_faq');
function plugin_header_faq() {
	global $post_type;
?>
<style>
	<?php if (($_GET['post_type'] == 'faq') || ($post_type == 'faq')) : ?>
		#icon-edit { background: url('<?php echo get_template_directory_uri() . '/post-types/icon_faq.png';?>') no-repeat transparent; background-size:auto !important; }
	<?php endif; ?>
	@media (max-width: 782px) {
		.fixed .column-fcategory {
			display: none;
		}
	}
</style>
<?php
}
function regist_posttype_product(){
	register_post_type(
		'product',
		array(
		'label'         => '製品',
		'hierarchical'  => false,
		'public'        => true,
		'has_archive'   => true,
		'supports'      => array(
		'title',
		'editor',
		'thumbnail',
		'comments'
		),
		'menu_position' => 5,
		'menu_icon'     => get_template_directory_uri() . '/post-types/menu_product.png'
		)
	);

	register_taxonomy(
		'productcat',
		'product',
		array(
		'label'        => '製品のカテゴリー',
		'hierarchical' => true,
		)
	);


}
add_action( 'init', 'regist_posttype_product' );

function manage_product_columns( $columns ) {
	$columns['fcategory'] = '製品のカテゴリー';
	return $columns;
}

function add_product_column( $column_name, $post_id ){
	if ( 'fcategory' == $column_name ) {
		$fcategory = get_the_term_list( $post_id, 'productcat' );
		if ( $fcategory ) {
			echo $fcategory;
		} else {
			echo __( 'None', '_hpb' );
		}
	}
}

add_filter( 'manage_edit-product_columns', 'manage_product_columns' );
add_action( 'manage_product_posts_custom_column',	'add_product_column', 10, 2 );

add_action('admin_head', 'plugin_header_product');
function plugin_header_product() {
	global $post_type;
?>
<style>
	<?php if (($_GET['post_type'] == 'product') || ($post_type == 'product')) : ?>
		#icon-edit { background: url('<?php echo get_template_directory_uri() . '/post-types/icon_product.png';?>') no-repeat transparent; background-size:auto !important; }
	<?php endif; ?>
	@media (max-width: 782px) {
		.fixed .column-fcategory {
			display: none;
		}
	}
</style>
<?php
}

if ( ! isset( $content_width ) )
	$content_width = 540;

// カスタムフィールド
add_action( 'admin_menu', 'myplugin_add_custom_box' );
add_action( 'save_post', 'myplugin_save_postdata' );

function myplugin_add_custom_box() {
	if ( function_exists( 'add_meta_box' ) ) {
		add_meta_box( 'myplugin_sectionid', '投稿の要約', 'myplugin_inner_custom_box', 'faq', 'advanced' );
		add_meta_box( 'myplugin_sectionid', '投稿の要約', 'myplugin_inner_custom_box', 'product', 'advanced' );

	}
}

function myplugin_inner_custom_box() {
	$post_id = get_the_ID();
	echo '<input type="hidden" name="myplugin_noncename" id="myplugin_noncename" value="' . wp_create_nonce( plugin_basename( __FILE__ ) ) . '" />';
	echo '<label for="post-summary">' . __( 'Summary', '_hpb' ) . '</label> ';
	wp_editor( get_post_meta( $post_id, 'post-summary', true ), 'post-summary', array( 'dfw' => true, 'tabindex' => 1 ) );
}

function myplugin_save_postdata( $post_id ) {
	if ( !isset( $_POST['myplugin_noncename'] ) )
		return;
	if ( !wp_verify_nonce( $_POST['myplugin_noncename'], plugin_basename( __FILE__ ) ) )
		return $post_id;

	if ( 'page' == $_POST['post_type'] ) {
		if ( ! current_user_can( 'edit_page', $post_id ) ) return $post_id;
	} else {
		if ( ! current_user_can( 'edit_post', $post_id ) ) return $post_id;
	}

	$array_filedtype = array( 'post-summary' );
	foreach ( $array_filedtype as $filedtype ) {
		$mydata = $_POST[$filedtype];
		if ( get_post_meta( $post_id, $filedtype ) == "" ) {
			add_post_meta( $post_id, $filedtype, $mydata, true );
		} elseif ( $mydata !== get_post_meta( $post_id, $filedtype, true ) ) {
			update_post_meta( $post_id, $filedtype, $mydata );
		} elseif ( $mydata === "" ) {
			delete_post_meta( $post_id, $filedtype, get_post_meta( $post_id, $filedtype, true ) );
		}
	}
}

add_action('admin_head', 'plugin_header');
function plugin_header() {
?>
<style>
#menu-posts div.wp-menu-image {
	background: url('<?php echo get_template_directory_uri() .'/post-types/menu_blog.png';?>') center no-repeat !important; background-size:auto !important;
}
.icon32-posts-post {
	background: url('<?php echo get_template_directory_uri() .'/post-types/icon_blog.png';?>') center no-repeat !important; background-size:auto !important;
}
</style>
<?php
}

// 最近の投稿ウィジェット（カスタム投稿対応）

add_action( 'widgets_init', '_hpb_register_widgets' );
function _hpb_register_widgets() {
	register_widget( 'HpbRecentPost' );
}

class HpbRecentPost extends WP_Widget {
	function __construct() {
		$widget_ops = array('classname' => 'widget_hpb_recent_post', 'description' => 'カスタム投稿に対応した最新の投稿' );
		parent::__construct('hpb-recent-post', '最近の投稿（カスタム投稿）', $widget_ops);
		$this->alt_option_name = 'widget_hpb_recent_post';

		add_action( 'save_post', array($this, 'flush_widget_cache') );
		add_action( 'deleted_post', array($this, 'flush_widget_cache') );
		add_action( 'switch_theme', array($this, 'flush_widget_cache') );
	}

	function widget( $args, $instance ) {
		$cache = wp_cache_get('HpbRecentPost', 'widget');

		if ( !is_array($cache) )
			$cache = array();

		if ( ! isset( $args['widget_id'] ) )
			$args['widget_id'] = $this->id;

		if ( isset( $cache[ $args['widget_id'] ] ) ) {
			echo $cache[ $args['widget_id'] ];
			return;
		}

		ob_start();
		extract($args);

		$title = apply_filters('widget_title', empty($instance['title']) ? __('最近の投稿') : $instance['title'], $instance, $this->id_base);
		if ( empty( $instance['number'] ) || ! $number = absint( $instance['number'] ) )
 			$number = 5;
		$show_date = isset( $instance['show_date'] ) ? $instance['show_date'] : false;
		$show_eyecatch = isset( $instance['show_eyecatch'] ) ? $instance['show_eyecatch'] : false;

		$arrayCP = array('');
		if($instance['post']){
			array_push($arrayCP, 'post');
		}
		$wp_post_type_names = get_post_types(array('_builtin' => false, 'public' => true), 'objects');
		foreach( $wp_post_type_names as $post_type ) {
			if($instance[$post_type->name]){
				array_push($arrayCP, $post_type->name);
			}
		}
		$r = new WP_Query( array('post_type' => $arrayCP,'posts_per_page' => $number ) );
		if ( $r->have_posts()) :
		echo $before_widget;
		if ( $title )
			echo $before_title . $title . $after_title;
		?>
		<ul>
			<?php while($r->have_posts()) : $r->the_post(); ?>
				<li>
					<a href="<?php the_permalink() ?>"><?php the_title(); ?></a>
					<?php if ( $show_date ) : ?>
						<span class="post-date"><?php echo get_the_date(); ?></span>
				<?php endif; ?>
				<?php if ( $show_eyecatch && has_post_thumbnail() ) : ?>
					<div class="recent-post-eyecatch"><a href="<?php the_permalink() ?>"><?php echo the_post_thumbnail('thumbnail'); ?></a></div>
				<?php endif; ?>
				</li>
			<?php endwhile; ?>
		</ul>
		<?php
		echo $after_widget;
		wp_reset_query();
		endif;
		$cache[$args['widget_id']] = ob_get_flush();
		wp_cache_set('HpbRecentPost', $cache, 'widget');
	}

	function update( $new_instance, $old_instance ) {
		$instance = $old_instance;
		$instance = $old_instance;
		$instance['title'] = strip_tags($new_instance['title']);
		$instance['number'] = (int) $new_instance['number'];
		$instance['show_date'] = (bool) $new_instance['show_date'];
		$instance['show_eyecatch'] = (bool) $new_instance['show_eyecatch'];
		$instance['post'] = $new_instance['post'] ? 1 : 0;
		$wp_post_type_names = get_post_types(array('_builtin' => false, 'public' => true), 'objects');
		foreach( $wp_post_type_names as $post_type ) {
			$instance[$post_type->name] = $new_instance[$post_type->name] ? 1 : 0;
		}

		$this->flush_widget_cache();

		$alloptions = wp_cache_get( 'alloptions', 'options' );
		if ( isset($alloptions['widget_hpb_recent_post']) )
			delete_option('widget_hpb_recent_post');

		return $instance;
	}

	function flush_widget_cache() {
		wp_cache_delete('HpbRecentPost', 'widget');
	}

	function form($instance) {
		$title = strip_tags($instance['title']);
		$number    = isset( $instance['number'] ) ? absint( $instance['number'] ) : 5;
		$show_date = isset( $instance['show_date'] ) ? (bool) $instance['show_date'] : false;
		$show_eyecatch = isset( $instance['show_eyecatch'] ) ? (bool) $instance['show_eyecatch'] : false;
		$wp_post_type_names = get_post_types(array('_builtin' => false, 'public' => true), 'objects');
		$index = 0;
?>
<p><label for="<?php echo $this->get_field_id('title'); ?>"><?php _e( 'Title:', '_hpb' ); ?></label> <input class="widefat" id="				<?php echo $this->get_field_id('title'); ?>" name="<?php echo $this->get_field_name('title'); ?>" type="text" value="<?php echo esc_attr($title); ?>" /></p><p>表示するカスタム投稿</p>
<?php $checked = $instance['post'] ? 'checked="checked"' : ''; ?>
<p><input class="checkbox" type="checkbox" <?php echo $checked; ?> id="<?php echo $this->get_field_id('post'); ?>"  name="<?php echo $this->get_field_name('post'); ?>" /> <label for="<?php echo $this->get_field_id('post'); ?>">ブログ</label></p>
<?php
		foreach( $wp_post_type_names as $post_type ) {
		$checked = $instance[$post_type->name] ? 'checked="checked"' : '';
?>
<p><input class="checkbox" type="checkbox" <?php echo $checked; ?> id="<?php echo $this->get_field_id($post_type->name); ?>"  name="<?php echo $this->get_field_name($post_type->name); ?>" /> <label for="<?php echo $this->get_field_id($post_type->name); ?>"><?php echo $post_type->label; ?></label></p>
<?php
		}
?>
		<p><label for="<?php echo $this->get_field_id( 'number' ); ?>">表示する投稿数</label>
		<input id="<?php echo $this->get_field_id( 'number' ); ?>" name="<?php echo $this->get_field_name( 'number' ); ?>" type="text" value="<?php echo $number; ?>" size="3" /></p>
		<p><input class="checkbox" type="checkbox" <?php checked( $show_date ); ?> id="<?php echo $this->get_field_id( 'show_date' ); ?>" name="<?php echo $this->get_field_name( 'show_date' ); ?>" />
		<label for="<?php echo $this->get_field_id( 'show_date' ); ?>">投稿日を表示</label></p>
		<p><input class="checkbox" type="checkbox" <?php checked( $show_eyecatch); ?> id="<?php echo $this->get_field_id( 'show_eyecatch' ); ?>" name="<?php echo $this->get_field_name( 'show_eyecatch' ); ?>" />
		<label for="<?php echo $this->get_field_id( 'show_eyecatch' ); ?>">アイキャッチ画像を表示</label></p>
<?php
	}
}

// end 最近の投稿ウィジェット（カスタム投稿対応）

// get tarm slug by term name
// $taxonomy [string] , $terms [string]  catA, catB,...
function get_termslugs_by_name($taxonomy, $termNames) {
	$array_termslug = array();
	foreach ( explode( ",", $termNames ) as $termName ) {
		$term = get_term_by( 'name', $termName, $taxonomy );
		if( $term && $term->slug ) {
 			array_push( $array_termslug, $term->slug );
		}
	}
	return $array_termslug;
}

/**
 * Get our wp_nav_menu() fallback, _hpb_page_menu().
 */
function _hpb_page_menu( $args = array() ) {
	$defaults = array(
		'sort_column' => 'menu_order, post_title',
		'menu_class'  => 'menu',
		'link_before' => '',
		'link_after'  => ''
	);
	$args = wp_parse_args( $args, $defaults );
	$args = apply_filters( '_hpb_page_menu_args', $args );
	$menu = '';

	$list_args = $args;

	$list_args['echo'] = false;
	$list_args['title_li'] = '';

	$menu .= str_replace( array( "\r", "\n", "\t" ), '', wp_list_pages($list_args) );

	if ( $menu )
		$menu = '<ul class="' . esc_attr($args['menu_class']). '">' . $menu . '</ul>';

	$menu = apply_filters( '_hpb_page_menu', $menu, $args );

	// output
	echo $menu;
}

function get_page_title( $title ){
?>
	<header class="entry-header">
		<h1 id="hpb-page-title" class="entry-title"><?php echo $title; ?></h1>
	</header><!-- .page-header -->
<?php
}


/*
 * search_custom_field_query
 */
function search_custom_field_query( $search, $wp_query ) {
	if ( $wp_query->is_main_query() && $wp_query->is_search() && ! is_admin() ) {
		$q = $wp_query->query_vars;
		$n = !empty($q['exact']) ? '' : '%';

		$add_search = '';
		foreach( (array) $q['search_terms'] as $term ) {
			$term = esc_sql( like_escape( $term ) );
			$add_search = " OR ( pm.meta_key IN ( 'post-summary' ) AND pm.meta_value LIKE '{$n}{$term}{$n}')";
		}
		$search = str_replace( ')))', ')' . $add_search . '))', $search );
	}
	return $search;
}
add_filter( 'posts_search', 'search_custom_field_query', 10, 2 );

/*
 * search_custom_field_join
 */
function search_custom_field_join( $join, $wp_query ) {
	global $wpdb;
	if ( $wp_query->is_main_query() && $wp_query->is_search() && ! is_admin() ) {
		$join .= " LEFT JOIN {$wpdb->postmeta} AS pm ON pm.post_id = {$wpdb->posts}.ID";
	}
	return $join;
}
add_filter( 'posts_join', 'search_custom_field_join', 10, 2 );

/*
 * search_custom_field_groupby
 */
function search_custom_field_groupby( $groupby, $wp_query ) {
	global $wpdb;
	if ( $wp_query->is_main_query() && $wp_query->is_search() && ! is_admin() ) {
		$groupby = "{$wpdb->posts}.ID";
	}
	return $groupby;
}
add_filter( 'posts_groupby', 'search_custom_field_groupby', 10, 2 );

add_filter( 'wpcf7_validate_text',  'custom_text_validation_filter', 20, 2 );
add_filter( 'wpcf7_validate_text*', 'custom_text_validation_filter', 20, 2 );
function custom_text_validation_filter( $result, $tag ) {
    $name = is_array($tag) ? $tag['name'] : (isset($tag->name) ? $tag->name : '');
    if ( $name !== 'your-name' && $name !== 'your-name-furigana' ) {
        return $result;
    }

    $value = isset($_POST[$name]) ? (string) $_POST[$name] : '';

    // スペースのみ（半角/全角問わず）はNG
    if (preg_replace('/[ \x{3000}]+/u', '', $value) === '') {
        $result->invalidate($tag, '全角日本語で入力してください。');
        return $result;
    }

    // ★ここがポイント：半角スペース以外の半角文字が含まれていたらNG
    //   \x21-\x7E は半角ASCII可視文字（空白\x20を除外）
    if (preg_match('/[\x21-\x7E]/u', $value)) {
        $result->invalidate($tag, '半角文字は使用できません（半角スペースのみ可）。');
        return $result;
    }
    // 半角カナや半角句読点など（FF61-FF9F）もNG
    if (preg_match('/[\x{FF61}-\x{FF9F}]/u', $value)) {
        $result->invalidate($tag, '半角ｶﾀｶﾅ等は使用できません。');
        return $result;
    }

    // 許可する文字種 + スペース（半角/全角）
    if ($name === 'your-name') {
        // 漢字・ひらがな・カタカナ・長音・中黒・々・〻・CJK拡張  +  半角/全角スペース
        $pattern = '/^['
            . 'ぁ-ゟ゠-ヿー・々〻'        // かな・カナ・長音・中黒・々・〻
            . '\x{2E80}-\x{2FDF}'        // 部首など
            . '\x{3400}-\x{4DBF}'        // CJK拡張A
            . '\x{4E00}-\x{9FFF}'        // CJK統合漢字
            . '\x{F900}-\x{FAFF}'        // 互換漢字
            . '\x{20000}-\x{3FFFF}'      // 拡張B以降
            . ' \x{3000}'                // 半角スペース / 全角スペース
            . ']+$/u';
    } else { // your-name-furigana
        // ひらがな・カタカナ・長音・中黒  +  半角/全角スペース
        $pattern = '/^['
            . 'ぁ-ゟ゠-ヿー・'
            . ' \x{3000}'
            . ']+$/u';
    }

    if ( ! preg_match($pattern, $value) ) {
        $result->invalidate($tag, '全角日本語で入力してください。');
        return $result;
    }

    return $result;
}

add_action('wp_enqueue_scripts', function () {
    if (function_exists('wpcf7_enqueue_scripts')) {
        wpcf7_enqueue_scripts(); // Contact Form 7 のスクリプトを読み込む
    }
});



