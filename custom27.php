<?php
/*
Template Name: custom27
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
			<div class="hpb-viewtype-content hpb-posttype-faq">
				<?php
				$paged = isset( $wp_query->query['paged'] ) ? $wp_query->query['paged'] : 0;
				$args = array(
					'post_type' => 'faq',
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
					<h3><a href="<?php echo esc_attr( add_query_arg( $query_more, home_url( '' ) ) . esc_html( $query_tax )); ?>">FAQ</a></h3>
				<dl>
					<?php while ( $wp_query->have_posts() ) : $wp_query->the_post(); ?>
					<dt><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></dt>
					<dd>
						<div class="entry-content">
						<?php
						$postsummary = get_post_meta( $post->ID, 'post-summary', true );
						if ( $postsummary ) {
							echo apply_filters('the_content', $postsummary);
						} else {
							global $more;
							$more = 0;
							the_content();
						}
						?>
						</div><!-- .entry-content -->
					</dd>
				<?php endwhile; ?>
				</dl>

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
