<?php
/**
 * Template Name: PHASM — Full-width page
 *
 * A page with no heading band and no sidebar: the content runs the full width
 * of the container. Good for landing pages built with blocks (cover, columns…).
 *
 * @package phasm
 */

get_header();

while ( have_posts() ) :
	the_post();
	?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'page-fullwidth' ); ?>>
	<div class="container section">
		<h1 class="heading-1 page-fullwidth__title"><?php the_title(); ?></h1>

		<?php if ( has_post_thumbnail() ) : ?>
			<figure class="entry-figure page-fullwidth__figure"><?php the_post_thumbnail( 'phasm-wide' ); ?></figure>
		<?php endif; ?>

		<div class="entry-content entry-content--wide">
			<?php
			the_content();
			wp_link_pages( array( 'before' => '<nav class="page-links">' . __( 'Pages:', 'phasm' ), 'after' => '</nav>' ) );
			?>
		</div>
	</div>
</article>
	<?php
endwhile;

get_footer();
