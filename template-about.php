<?php
/**
 * Template Name: PHASM — About page
 *
 * A dedicated About page: a dark intro band, the page's own content in a
 * readable column, then a "Start a conversation" call to action (using the CTA
 * text from Customize › PHASM front page › Start a conversation).
 *
 * @package phasm
 */

get_header();

while ( have_posts() ) :
	the_post();
	?>
<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
	<section class="page-head band-dark">
		<div class="container page-head__inner">
			<nav class="breadcrumb label" aria-label="<?php esc_attr_e( 'Breadcrumb', 'phasm' ); ?>">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'phasm' ); ?></a>
				<span aria-hidden="true">/</span>
				<span><?php the_title(); ?></span>
			</nav>
			<div class="label label--accent"><?php esc_html_e( 'About', 'phasm' ); ?></div>
			<h1 class="heading-1"><?php the_title(); ?></h1>
			<?php if ( has_excerpt() ) : ?>
				<p class="lead"><?php echo esc_html( get_the_excerpt() ); ?></p>
			<?php endif; ?>
		</div>
	</section>

	<?php if ( has_post_thumbnail() ) : ?>
		<div class="container" style="padding-top:var(--space-5)">
			<figure class="entry-figure"><?php the_post_thumbnail( 'phasm-wide' ); ?></figure>
		</div>
	<?php endif; ?>

	<div class="container section">
		<div class="entry-content about-page__body">
			<?php
			the_content();
			wp_link_pages( array( 'before' => '<nav class="page-links">' . __( 'Pages:', 'phasm' ), 'after' => '</nav>' ) );
			?>
		</div>
	</div>

	<section class="section section--inverse band-dark">
		<div class="container cta-band">
			<div class="cta-band__text">
				<h2 class="section-title"><?php echo esc_html( phasm_mod( 'cta_title' ) ); ?></h2>
				<p><?php echo esc_html( phasm_mod( 'cta_text' ) ); ?></p>
			</div>
			<a class="btn btn--primary" href="#contact-form" data-phasm-contact aria-haspopup="dialog"><?php echo esc_html( phasm_mod( 'cta_label' ) ); ?> <?php echo phasm_icon( 'arrow-right' ); // phpcs:ignore ?></a>
		</div>
	</section>
</article>
	<?php
endwhile;

get_footer();
