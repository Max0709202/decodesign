<?php
/**
 * The front-page template file.
 *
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

<div class="seo-text">
<h2 class="lead"><span>チラシ制作を激安で依頼できるデザイン会社をお探しなら</span></h2>
<p class="text">
<!-- <strong>激安</strong>で<strong>チラシ制作</strong>をお考えなら、新潟の<em>デザイン</em>会社【デコデザイン】へご依頼下さい。<em>ポスティング</em>やイベントなどでご使用頂けるチラシのデザインに対応しており、お客様のイメージを形にするお手伝いをさせて頂きます。サイズによって料金が変わることはありません。ラフ画をご用意して頂いた方にはより安い価格で制作致しますので、激安でチラシのデザイン、制作をご希望の際は是非【デコデザイン】へご相談下さい。<em>見積もり</em>のご依頼も随時承っております。 -->
激安でチラシ制作をお考えなら、新潟のデザイン会社【デコデザイン】へご依頼下さい。ポスティングやイベントなどでご使用頂けるチラシのデザインに対応しており、お客様のイメージを形にするお手伝いをさせて頂きます。サイズによって料金が変わることはありません。ラフ画をご用意して頂いた方にはより安い価格で制作致しますので、激安でチラシのデザイン、制作をご希望の際は是非【デコデザイン】へご相談下さい。見積もりのご依頼も随時承っております。
</p>
<div class="content-link"><a href="http://decodesign.info/?page_id=2358">激安でチラシ制作を承る【デコデザイン】のお役立ちコラム</a></div>
<style type="text/css">

</style>
</div>

	<?php edit_post_link( __( 'Edit', '_hpb' ), '<footer class="entry-meta"><span class="edit-link">', '</span></footer>' ); ?>
</article><!-- #post-## -->


			<?php endif; ?>

		</div><!-- #content -->
	</div><!-- #primary -->

<?php get_sidebar(); ?>
<?php get_footer(); ?>