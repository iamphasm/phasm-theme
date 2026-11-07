<?php
/**
 * Sidebar widget area for pages, blog posts and the blog/archives.
 *
 * Turn it on per template type, and set its width and side, in
 * Appearance › Customize › PHASM sidebar. Add widgets in Appearance › Widgets › Sidebar.
 * The sidebar only shows when it is switched on AND has at least one widget.
 * On narrow screens it moves below the content.
 *
 * @package phasm
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the widget area.
 */
function phasm_sidebar_register() {
	register_sidebar(
		array(
			'name'          => __( 'Sidebar', 'phasm' ),
			'id'            => 'sidebar-1',
			'description'   => __( 'Shown next to pages, posts and the blog, where switched on in Customize › PHASM sidebar.', 'phasm' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title label">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'phasm_sidebar_register' );

/**
 * Customizer: on/off per template type, width and side.
 */
function phasm_sidebar_customize( $wp_customize ) {
	$wp_customize->add_section(
		'phasm_sidebar',
		array(
			'title'       => __( 'PHASM sidebar', 'phasm' ),
			'priority'    => 32,
			'description' => __( 'The sidebar shows its widgets from Appearance › Widgets › Sidebar. With no widgets in it, nothing is shown.', 'phasm' ),
		)
	);

	$toggles = array(
		'sidebar_on_pages'   => __( 'Show on pages', 'phasm' ),
		'sidebar_on_posts'   => __( 'Show on blog posts', 'phasm' ),
		'sidebar_on_archive' => __( 'Show on the blog, categories and search', 'phasm' ),
	);
	$prio    = 10;
	foreach ( $toggles as $id => $label ) {
		$wp_customize->add_setting(
			$id,
			array(
				'default'           => false,
				'sanitize_callback' => 'phasm_sanitize_checkbox',
			)
		);
		$wp_customize->add_control(
			$id,
			array(
				'label'    => $label,
				'type'     => 'checkbox',
				'section'  => 'phasm_sidebar',
				'priority' => $prio,
			)
		);
		$prio += 10;
	}

	$wp_customize->add_setting(
		'sidebar_width',
		array(
			'default'           => 300,
			'sanitize_callback' => 'phasm_sanitize_sidebar_width',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		'sidebar_width',
		array(
			'label'       => __( 'Sidebar width (px)', 'phasm' ),
			'description' => __( 'From 200 to 480 pixels.', 'phasm' ),
			'type'        => 'range',
			'section'     => 'phasm_sidebar',
			'priority'    => 50,
			'input_attrs' => array(
				'min'  => 200,
				'max'  => 480,
				'step' => 10,
			),
		)
	);

	$wp_customize->add_setting(
		'sidebar_position',
		array(
			'default'           => 'right',
			'sanitize_callback' => function ( $v ) {
				return 'left' === $v ? 'left' : 'right';
			},
		)
	);
	$wp_customize->add_control(
		'sidebar_position',
		array(
			'label'    => __( 'Sidebar side', 'phasm' ),
			'type'     => 'radio',
			'choices'  => array(
				'right' => __( 'Right', 'phasm' ),
				'left'  => __( 'Left', 'phasm' ),
			),
			'section'  => 'phasm_sidebar',
			'priority' => 60,
		)
	);
}
add_action( 'customize_register', 'phasm_sidebar_customize', 20 );

function phasm_sanitize_sidebar_width( $v ) {
	return max( 200, min( 480, absint( $v ) ) );
}

/**
 * Live preview of the width while dragging the slider.
 */
add_action(
	'customize_preview_init',
	function () {
		wp_add_inline_script(
			'customize-preview',
			"wp.customize('sidebar_width',function(v){v.bind(function(w){document.querySelectorAll('.layout-sidebar').forEach(function(el){el.style.setProperty('--sidebar-w',parseInt(w,10)+'px');});});});"
		);
	}
);

/**
 * Is the sidebar shown in this context? ( 'page' | 'post' | 'archive' )
 */
function phasm_sidebar_active( $context ) {
	$map = array(
		'page'    => array( 'sidebar_on_pages', false ),
		'post'    => array( 'sidebar_on_posts', false ),
		'archive' => array( 'sidebar_on_archive', false ),
	);
	if ( ! isset( $map[ $context ] ) ) {
		return false;
	}
	return (bool) get_theme_mod( $map[ $context ][0], $map[ $context ][1] ) && is_active_sidebar( 'sidebar-1' );
}

/**
 * Open the two-column layout (prints nothing when the sidebar is off).
 */
function phasm_layout_open( $context ) {
	if ( ! phasm_sidebar_active( $context ) ) {
		return;
	}
	$width = phasm_sanitize_sidebar_width( get_theme_mod( 'sidebar_width', 300 ) );
	$side  = 'left' === get_theme_mod( 'sidebar_position', 'right' ) ? 'left' : 'right';
	printf(
		'<div class="container layout-sidebar layout-sidebar--%1$s" style="--sidebar-w:%2$dpx"><div class="layout-sidebar__main">',
		esc_attr( $side ),
		(int) $width
	);
}

/**
 * Close the layout and print the sidebar.
 */
function phasm_layout_close( $context ) {
	if ( ! phasm_sidebar_active( $context ) ) {
		return;
	}
	echo '</div><aside class="layout-sidebar__aside widget-area" aria-label="' . esc_attr__( 'Sidebar', 'phasm' ) . '">';
	dynamic_sidebar( 'sidebar-1' );
	echo '</aside></div>';
}
