<?php
/*
Template Name: custom12
*/

get_header(); ?>

	<div id="primary" class="content-area">
		<div id="content" class="site-content" role="main">

			<?php if ( have_posts() ) : the_post(); ?>

				<?php get_page_title( get_the_title() ); ?>

<?php
/**
 * The template used for displaying page content in page.php
 *
 * @package _hpb
 */
?>

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
	<div id="page-content" class="entry-content">
		<?php
		remove_filter( 'the_content', 'wpautop' );
		the_content();
		add_filter( 'the_content', 'wpautop' );
		?>
		<?php
			wp_link_pages( array(
				'before' => '<div class="page-links">' . __( 'Pages:', '_hpb' ),
				'after'  => '</div>',
			) );
		?>
	</div><!-- .entry-content -->
	<?php edit_post_link( __( 'Edit', '_hpb' ), '<footer class="entry-meta"><span class="edit-link">', '</span></footer>' ); ?>
</article><!-- #post-## -->
			<div class="hpb-viewtype-full hpb-posttype-product">
				<?php
				$paged = isset( $wp_query->query['paged'] ) ? $wp_query->query['paged'] : 0;
				$args = array(
					'post_type' => 'product',
					'posts_per_page' => 0,
					'tax_query' => array(
						'relation' => 'AND',

					),
					'order' => '',
					'orderby' => '',
					'paged' => 1
				);
				$wp_query = new WP_Query( $args );
				if ( $wp_query->have_posts() ) :
					$query_more = array_diff_key( $args, array_flip( array( 'posts_per_page', 'paged', 'tax_query' ) ) );
					$query_tax = ''; ?>
					<h3><a href="<?php echo esc_attr( add_query_arg( $query_more, home_url( '' ) ) . esc_html( $query_tax )); ?>">製品</a></h3>
						<?php while ( $wp_query->have_posts() ) : $wp_query->the_post(); ?>
							<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
								<header class="entry-header">
									<h4><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h4>
								</header><!-- .entry-header -->

								<?php if ( has_post_thumbnail() ) : ?>
									<p class="entry-thumbnail"><?php the_post_thumbnail( 'thumbnail' ); ?></p>
								<?php endif; ?>
								<div class="entry-content">
									<?php
									global $more;
									$more = 0;
									the_content();
									?>
								</div><!-- .entry-content -->
								<footer class="entry-meta">
									<?php hpb_entry_meta( get_post_type(), 'full' ); ?>

									<?php if ( ! post_password_required() && ( comments_open() || '0' != get_comments_number() ) ) : ?>
									<span class="sep"> | </span>
									<span class="comments-link"><?php comments_popup_link( __( 'Leave a comment', '_hpb' ), __( '1 Comment', '_hpb' ), __( '% Comments', '_hpb' ) ); ?></span>
									<?php endif; ?>

									<?php edit_post_link( __( 'Edit', '_hpb' ), '<span class="edit-link">', '</span>' ); ?>
								</footer><!-- .entry-meta -->
							</article><!-- #post-## -->
						<?php endwhile; ?>
						<?php if ( $wp_query->max_num_pages > 1 ) : ?>
							<div class="hpb-more-entry"><a href="<?php echo add_query_arg( $query_more, home_url( '' ) ); ?>"><?php _e( '&rsaquo; more', '_hpb' ); ?></a></div>
						<?php endif; ?>

				<?php endif; ?>
				<?php wp_reset_query(); ?>
			</div>

				<?php
					// If comments are open or we have at least one comment, load up the comment template
					if ( comments_open() || '0' != get_comments_number() )
						comments_template();
				?>

			<?php endif; // end of if have_posts. ?>
		</div><!-- #content -->
	</div><!-- #primary -->

<?php get_sidebar(); ?>
<?php get_footer(); ?>
