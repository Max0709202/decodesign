<?php
$post_type = get_post_type();
if ( $post_type && $post_type != 'post' ) {
	$post_type_label = get_post_type_object( $post_type )->label;
	if ( ! $post_type_label ) {
		$post_type_label = $post_type;
	}
} else {
	$post_type_label = 'ブログ';
}
  
$my_year  = get_the_date( 'Y' );
$my_month = get_the_date( 'm' );
$my_day   = get_the_date( 'd' );
?>

<!-- breadcrumb list -->
<div id="breadcrumb-list">
	<div>
		<a href="<?php echo home_url(); ?>"><span>トップ</span></a>
	</div>
	<div>&rsaquo;</div>

	<?php if ( is_year() ) : ?>
		<div><?php echo $my_year; ?>年</div>
	<?php elseif ( is_month() ) : ?>
		<div itemscope itemtype="http://data-vocabulary.org/Breadcrumb">
			<a href="<?php echo get_year_link( $my_year ); ?>" itemprop="url"><span itemprop="title"><?php echo $my_year; ?>年</span></a>
		</div>
		<div>&rsaquo;</div>
		<div><?php echo $my_month; ?>月</div>
	<?php elseif ( is_day() ) : ?>
		<div itemscope itemtype="http://data-vocabulary.org/Breadcrumb">
			<a href="<?php echo get_year_link( $my_year ); ?>" itemprop="url"><span itemprop="title"><?php echo $my_year; ?>年</span></a>
		</div>
		<div>&rsaquo;</div>
		<div itemscope itemtype="http://data-vocabulary.org/Breadcrumb">
			<a href="<?php echo get_month_link( $my_year, $my_month ); ?>" itemprop="url"><span itemprop="title"><?php echo $my_month; ?>月</span></a>
		</div>
		<div>&rsaquo;</div>
		<div><?php echo $my_day ?>日</div>
	<?php elseif ( is_page() ) : ?>
		<?php $allpages = array_reverse( get_post_ancestors( $post->ID ) ); ?>
		<?php foreach ( $allpages as $parid ) : ?>
			<div>
				<a href="<?php echo get_page_link( $parid );?>"><span><?php echo get_page( $parid )->post_title; ?></span></a>
			</div>
			<div>&rsaquo;</div>
		<?php endforeach; ?>
		<div><?php the_title(); ?></div>
    <?php elseif ( is_search() ) : ?>
        <div>"<?php the_search_query(); ?>"の検索結果</div>
	<?php elseif ( $post_type && $post_type != 'post' ) : ?>
		<?php if ( is_tax() || is_single() ) : ?>
			<div itemscope itemtype="http://data-vocabulary.org/Breadcrumb">        
 				<a href="<?php echo get_post_type_archive_link( $post_type ); ?>" itemprop="url"><span itemprop="title"><?php echo $post_type_label; ?></span></a>
			</div>
			<div>&rsaquo;</div>
		<?php endif; ?>
		<?php if ( is_tax() ) : ?>
			<?php 
			$taxonomy = get_query_var( 'taxonomy' );
			$all_term = explode( ",", get_query_var( "$taxonomy" ) );
			$all_terminfo = array();
			foreach( $all_term as $term ) {
				array_push( $all_terminfo, get_term_by( 'slug', $term, $taxonomy ) );
			}
			?>
			<?php if ( count( $all_terminfo ) == 1 ) : ?>
				<?php 
				$terminfo = $all_terminfo[0];
				$allparents = array( $terminfo );
				$catid = $terminfo->parent;
				while ( $catid != 0 ) {
					$parentinfo = get_term( $catid, $taxonomy );
					$catid = $parentinfo->parent;
					array_push( $allparents, $parentinfo );
				}
				$allparents = array_reverse( $allparents );
				array_pop( $allparents );
				?>
				<?php foreach ( $allparents as $myparent ) : ?>
					<div itemscope itemtype="http://data-vocabulary.org/Breadcrumb">
						<a href="<?php echo get_term_link( $myparent->slug, $taxonomy ); ?>" itemprop="url"><?php echo $myparent->name; ?></a>
					</div>
					<div>&rsaquo;</div>
				<?php endforeach; ?>
			<?php endif; ?>
			<div>
				<?php foreach ( $all_terminfo as $terminfo ) : ?>
					<?php if ( $all_terminfo[0] != $terminfo ) : ?>, <?php endif; ?>
					<?php echo $terminfo->name; ?>
				<?php endforeach; ?>
			</div>
		<?php elseif ( is_single() ) : ?>
			<div><?php the_title(); ?></div>
		<?php else : ?>
			<div><?php echo $post_type_label; ?></div>
		<?php endif; ?>
	<?php elseif ( is_tag() ) : ?>
		<div><?php single_tag_title(); ?></div>
    <?php elseif ( is_404() ) : ?>
        <div>404 Not found</div>
	<?php else : ?>
		<?php
		$categoryin = get_query_var( 'category__in' );
		$cat        = get_query_var( 'cat' );
		if ( is_archive() ) :
			if ( count( $categoryin ) > 1 ) :
				$array_catname = array();
				foreach ( $categoryin as $catid ) {
					array_push( $array_catname, get_the_category_by_ID( $catid ) );
				}
				?><div><?php echo implode( ', ', $array_catname ); ?></div><?php
			elseif ( $cat || count( $categoryin ) == 1) :
				if ( $cat ) {
					$catid = $cat;
				} else {
					$catid = $categoryin[0];
				}
				$allcats = array( $catid );
				while ( ! $catid == 0 ) {
					$mycat = get_category( $catid );
					$catid = $mycat->parent;
					array_push( $allcats, $catid );
				}
				array_pop( $allcats );
				$allcats = array_reverse( $allcats );
				?>
				<?php foreach ( $allcats as $catid ) : ?>
					<?php if ( $catid == $categoryin[0] || $catid == $cat ) : ?>
						<div><?php echo get_cat_name( $catid ); ?></div>
					<?php else : ?>
						<div itemscope itemtype="http://data-vocabulary.org/Breadcrumb">
							<a href="<?php echo get_category_link( $catid ); ?>" itemprop="url"><span itemprop="title"><?php echo get_cat_name( $catid ); ?></span></a>
						</div>
						<div>&rsaquo;</div> 
					<?php endif; ?>
				<?php endforeach; ?>
			<?php endif; ?>
		<?php elseif ( is_single() ) :
			$postcat = get_the_category();
			$catid = $postcat[0]->cat_ID;
			$allcats = array( $catid );
			while ( ! $catid == 0 ) {
				$mycat = get_category( $catid );
				$catid = $mycat->parent;
				array_push( $allcats, $catid );
			}
			array_pop( $allcats );
			$allcats = array_reverse( $allcats );
			?>
			<?php foreach ( $allcats as $catid ) : ?>
				<div itemscope itemtype="http://data-vocabulary.org/Breadcrumb">
					<a href="<?php echo get_category_link( $catid ); ?>" itemprop="url"><span itemprop="title"><?php echo get_cat_name( $catid ); ?></span></a>
				</div>
				<div>&rsaquo;</div>
			<?php endforeach; ?>
			<div><?php the_title(); ?></div>
		<?php else : ?>
			<div><?php echo $post_type_label; ?></div>
		<?php endif; ?>
	<?php endif; ?>
</div>
<!-- breadcrumb list end -->