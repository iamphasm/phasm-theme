<?php
/**
 * Front page: hero, then the modules in the order and on/off state
 * chosen in Customize › PHASM front page › Modules.
 * Each module lives in template-parts/front/<id>.php.
 *
 * @package phasm
 */

get_header();

$phasm_hero_img = (int) phasm_mod( 'hero_image' );
$phasm_hero_layout = phasm_hero_layout();
$phasm_slides      = phasm_hero_slides();
$phasm_is_carousel = ( 'carousel' === $phasm_hero_layout && ! empty( $phasm_slides ) );
?>

<section class="band-dark hero-band hero-band--<?php echo $phasm_is_carousel ? 'carousel' : 'text'; ?>">
	<div class="container">
	<?php if ( $phasm_is_carousel ) : ?>
		<div class="hero hero--carousel">
			<div class="hero-carousel" data-autoplay="6000">
				<div class="hero-carousel__track">
					<?php foreach ( $phasm_slides as $phasm_i => $phasm_id ) : ?>
						<figure class="hero-carousel__slide<?php echo 0 === $phasm_i ? ' is-active' : ''; ?>">
							<?php echo wp_get_attachment_image( (int) $phasm_id, 'large', false, array( 'alt' => '', 'loading' => 0 === $phasm_i ? 'eager' : 'lazy' ) ); ?>
						</figure>
					<?php endforeach; ?>
				</div>
				<div class="hero-carousel__overlay">
					<div class="label"><?php echo esc_html( phasm_mod( 'hero_overline' ) ); ?></div>
					<h1 class="display-xl"><?php echo esc_html( phasm_mod( 'hero_title' ) ); ?></h1>
					<p class="lead"><?php echo esc_html( phasm_mod( 'hero_text' ) ); ?></p>
					<div class="hero__actions">
						<a class="btn btn--primary" href="<?php echo esc_url( phasm_mod( 'hero_btn1_url' ) ); ?>"><?php echo esc_html( phasm_mod( 'hero_btn1_label' ) ); ?> <?php echo phasm_icon( 'arrow-right' ); // phpcs:ignore ?></a>
						<a class="btn btn--outline" href="<?php echo esc_url( phasm_mod( 'hero_btn2_url' ) ); ?>"><?php echo esc_html( phasm_mod( 'hero_btn2_label' ) ); ?></a>
					</div>
				</div>
				<?php if ( count( $phasm_slides ) > 1 ) : ?>
					<button type="button" class="hero-carousel__nav hero-carousel__prev" aria-label="<?php esc_attr_e( 'Previous image', 'phasm' ); ?>">&#8249;</button>
					<button type="button" class="hero-carousel__nav hero-carousel__next" aria-label="<?php esc_attr_e( 'Next image', 'phasm' ); ?>">&#8250;</button>
					<div class="hero-carousel__dots">
						<?php foreach ( $phasm_slides as $phasm_i => $phasm_id ) : ?>
							<button type="button" class="hero-carousel__dot<?php echo 0 === $phasm_i ? ' is-active' : ''; ?>" aria-label="<?php echo esc_attr( sprintf( /* translators: %d: image number */ __( 'Go to image %d', 'phasm' ), $phasm_i + 1 ) ); ?>"></button>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>
		</div>
	<?php else : ?>
		<div class="hero">
			<div class="hero__text">
				<div class="label"><?php echo esc_html( phasm_mod( 'hero_overline' ) ); ?></div>
				<h1 class="display-xl"><?php echo esc_html( phasm_mod( 'hero_title' ) ); ?></h1>
				<p class="lead"><?php echo esc_html( phasm_mod( 'hero_text' ) ); ?></p>
				<div class="hero__actions">
					<a class="btn btn--primary" href="<?php echo esc_url( phasm_mod( 'hero_btn1_url' ) ); ?>"><?php echo esc_html( phasm_mod( 'hero_btn1_label' ) ); ?> <?php echo phasm_icon( 'arrow-right' ); // phpcs:ignore ?></a>
					<a class="btn btn--outline" href="<?php echo esc_url( phasm_mod( 'hero_btn2_url' ) ); ?>"><?php echo esc_html( phasm_mod( 'hero_btn2_label' ) ); ?></a>
				</div>
			</div>
			<div class="hero__media">
				<?php if ( $phasm_hero_img ) : ?>
					<?php echo wp_get_attachment_image( $phasm_hero_img, 'large', false, array( 'alt' => '' ) ); ?>
				<?php else : ?>
					<svg viewBox="0 0 480 360" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true" focusable="false">
						<path d="M40 80h120l40 40h80"/><circle cx="40" cy="80" r="5" fill="currentColor"/><circle cx="280" cy="120" r="5" fill="currentColor"/>
						<path d="M440 280H320l-40-40h-64"/><circle cx="440" cy="280" r="5" fill="currentColor"/><circle cx="216" cy="240" r="5" fill="currentColor"/>
						<path d="M240 40v56"/><circle cx="240" cy="40" r="5" fill="currentColor"/>
						<path d="M240 320v-56"/><circle cx="240" cy="320" r="5" fill="currentColor"/>
						<path d="M400 64v48l-24 24"/><circle cx="400" cy="64" r="5" fill="currentColor"/>
						<path d="M80 296v-48l24-24"/><circle cx="80" cy="296" r="5" fill="currentColor"/>
					</svg>
				<?php endif; ?>
			</div>
		</div>
	<?php endif; ?>
	</div>
</section>

<?php
foreach ( phasm_get_modules() as $phasm_module ) {
	if ( ! $phasm_module['on'] ) {
		continue;
	}
	// Render the module first, so a module with nothing to show (no posts, no quotes) leaves no empty band.
	ob_start();
	get_template_part( 'template-parts/front/' . $phasm_module['id'] );
	$phasm_html = trim( ob_get_clean() );
	if ( '' === $phasm_html ) {
		continue;
	}
	$phasm_classes = 'module module--' . $phasm_module['id'] . ' module--' . $phasm_module['scheme'];
	if ( 'dark' === $phasm_module['scheme'] ) {
		$phasm_classes .= ' band-dark';
	}
	echo '<div class="' . esc_attr( $phasm_classes ) . '">';
	if ( $phasm_module['divider'] ) {
		echo '<div class="container module__divider">';
		phasm_trace_divider();
		echo '</div>';
	}
	echo $phasm_html; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in the template parts.
	echo '</div>';
}

get_footer();
