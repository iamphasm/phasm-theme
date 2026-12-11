<?php
/**
 * Template Name: PHASM — Contact page
 *
 * A contact page: your contact details beside a contact form. The form saves to
 * Site inbox and e-mails you, exactly like the pop-up form. Set the details in
 * Customize › PHASM contact & footer; configure sending in Site inbox › Email settings.
 *
 * @package phasm
 */

get_header();

$phasm_email   = phasm_mod( 'contact_email' );
$phasm_phone   = phasm_mod( 'contact_phone' );
$phasm_address = phasm_mod( 'contact_address' );
$phasm_has_details = ( $phasm_email || $phasm_phone || $phasm_address );
$phasm_logo    = get_template_directory_uri() . '/assets/images/phasm-logo.png';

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
			<h1 class="heading-1"><?php the_title(); ?></h1>
			<?php if ( has_excerpt() ) : ?>
				<p class="lead"><?php echo esc_html( get_the_excerpt() ); ?></p>
			<?php endif; ?>
		</div>
	</section>

	<div class="container section contact-page">
		<?php if ( '' !== trim( get_the_content() ) ) : ?>
			<div class="entry-content page-intro"><?php the_content(); ?></div>
		<?php endif; ?>

		<div class="contact-page__grid<?php echo $phasm_has_details ? ' contact-page__grid--split' : ''; ?>">
			<?php if ( $phasm_has_details ) : ?>
				<aside class="contact-page__details">
					<div class="label label--accent"><?php esc_html_e( 'Reach us', 'phasm' ); ?></div>
					<?php if ( $phasm_email ) : ?>
						<div class="contact-detail">
							<span class="label"><?php esc_html_e( 'E-mail', 'phasm' ); ?></span>
							<a href="mailto:<?php echo esc_attr( antispambot( $phasm_email ) ); ?>"><?php echo esc_html( antispambot( $phasm_email ) ); ?></a>
						</div>
					<?php endif; ?>
					<?php if ( $phasm_phone ) : ?>
						<div class="contact-detail">
							<span class="label"><?php esc_html_e( 'Phone', 'phasm' ); ?></span>
							<a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $phasm_phone ) ); ?>"><?php echo esc_html( $phasm_phone ); ?></a>
						</div>
					<?php endif; ?>
					<?php if ( $phasm_address ) : ?>
						<div class="contact-detail">
							<span class="label"><?php esc_html_e( 'Address', 'phasm' ); ?></span>
							<span class="muted"><?php echo esc_html( $phasm_address ); ?></span>
						</div>
					<?php endif; ?>
				</aside>
			<?php endif; ?>

			<div class="contact-page__form">
				<form class="contact-form contact-form--inline" novalidate>
					<?php phasm_contact_form_inner( 'page' ); ?>
				</form>
				<div class="contact-form__done" hidden>
					<p class="contact-modal__thanks-text"><?php esc_html_e( 'Thanks for your enquiry, we will be in contact with you shortly.', 'phasm' ); ?></p>
					<img src="<?php echo esc_url( $phasm_logo ); ?>" alt="PHASM" width="765" height="190" class="contact-modal__logo">
				</div>
			</div>
		</div>
	</div>
</article>
	<?php
endwhile;

get_footer();
