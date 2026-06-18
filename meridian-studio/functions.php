<?php
/**
 * Meridian Studio — GeneratePress child theme bootstrap.
 *
 * Everything here is namespaced with the `meridian_` prefix and wired through
 * GeneratePress hooks/filters only. The parent theme is never edited.
 *
 * @package MeridianStudio
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * A single source of truth for the child-theme version. Used both as the
 * enqueue cache-buster fallback and anywhere else a version is handy.
 */
if ( ! defined( 'MERIDIAN_VERSION' ) ) {
	define( 'MERIDIAN_VERSION', '1.2.0' );
}

/**
 * Resolve an asset version. Prefers the file's mtime during local development
 * (so edits bust the cache instantly) and falls back to MERIDIAN_VERSION.
 *
 * @param string $relative_path Path relative to the child theme root.
 * @return string
 */
function meridian_asset_version( $relative_path ) {
	$absolute = get_stylesheet_directory() . '/' . ltrim( $relative_path, '/' );

	if ( file_exists( $absolute ) ) {
		return (string) filemtime( $absolute );
	}

	return MERIDIAN_VERSION;
}

/**
 * Stylesheets: GeneratePress parent first, then the Meridian token layer, then
 * the Meridian layout/structure layer (which depends on the tokens).
 */
function meridian_enqueue_styles() {
	wp_enqueue_style(
		'generatepress-parent',
		get_template_directory_uri() . '/style.css',
		array(),
		MERIDIAN_VERSION
	);

	wp_enqueue_style(
		'meridian-tokens',
		get_stylesheet_directory_uri() . '/assets/css/tokens.css',
		array( 'generatepress-parent' ),
		meridian_asset_version( 'assets/css/tokens.css' )
	);

	wp_enqueue_style(
		'meridian-layout',
		get_stylesheet_directory_uri() . '/assets/css/meridian.css',
		array( 'meridian-tokens' ),
		meridian_asset_version( 'assets/css/meridian.css' )
	);
}
add_action( 'wp_enqueue_scripts', 'meridian_enqueue_styles', 20 );

/**
 * Google Fonts: Playfair Display (headings) + Inter (body). Loaded as one
 * combined request with a preconnect for the font CDN.
 */
function meridian_enqueue_google_fonts() {
	wp_enqueue_style(
		'meridian-google-fonts',
		'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Playfair+Display:wght@500;600;700&display=swap',
		array(),
		null
	);
}
add_action( 'wp_enqueue_scripts', 'meridian_enqueue_google_fonts', 5 );

/**
 * Add the font CDN preconnect hints to <head>.
 *
 * @param array  $urls           URLs to print for resource hints.
 * @param string $relation_type  The relation type the URLs are printed for.
 * @return array
 */
function meridian_resource_hints( $urls, $relation_type ) {
	if ( 'preconnect' === $relation_type ) {
		$urls[] = 'https://fonts.googleapis.com';
		$urls[] = array(
			'href'        => 'https://fonts.gstatic.com',
			'crossorigin' => 'anonymous',
		);
	}

	return $urls;
}
add_filter( 'wp_resource_hints', 'meridian_resource_hints', 10, 2 );

/* -------------------------------------------------------------------------
 * Header restructure — centered logo on top, primary menu centered below.
 * GeneratePress exposes the nav position through a filter, so we move the
 * menu under the header and let CSS handle the centering.
 * ---------------------------------------------------------------------- */

/**
 * Force the primary navigation to render on its own row below the header.
 *
 * @return string GeneratePress navigation location slug.
 */
function meridian_navigation_below_header() {
	return 'nav-below-header';
}
add_filter( 'generate_navigation_location', 'meridian_navigation_below_header' );

/**
 * Tag the <body> so the stylesheet can scope the centered-masthead layout.
 *
 * @param array $classes Body classes.
 * @return array
 */
function meridian_body_class( $classes ) {
	$classes[] = 'meridian-centered-masthead';
	return $classes;
}
add_filter( 'body_class', 'meridian_body_class' );

/* -------------------------------------------------------------------------
 * Footer restructure — four equal columns + a centered single-line copyright.
 * Columns are injected before the GeneratePress footer; the credit text is
 * replaced through the generate_copyright filter.
 * ---------------------------------------------------------------------- */

/**
 * Render the four-column footer (About / Services / Resources / Contact).
 */
function meridian_render_footer_columns() {
	$columns = array(
		'About'     => array( 'Our story', 'Leadership', 'Careers', 'Press' ),
		'Services'  => array( 'Strategy', 'Brand systems', 'Web & product', 'Advisory' ),
		'Resources' => array( 'Insights', 'Case studies', 'Playbooks', 'Newsletter' ),
		'Contact'   => array( 'Start a project', 'General enquiries', 'Find us', 'Support' ),
	);
	?>
	<div class="meridian-footer-columns" role="contentinfo" aria-label="Site footer">
		<div class="meridian-footer-columns__inner">
			<?php foreach ( $columns as $heading => $links ) : ?>
				<section class="meridian-footer-col">
					<h2 class="meridian-footer-col__title"><?php echo esc_html( $heading ); ?></h2>
					<ul class="meridian-footer-col__list">
						<?php foreach ( $links as $label ) : ?>
							<li><a href="#"><?php echo esc_html( $label ); ?></a></li>
						<?php endforeach; ?>
					</ul>
				</section>
			<?php endforeach; ?>
		</div>
	</div>
	<?php
}
add_action( 'generate_before_footer', 'meridian_render_footer_columns' );

/**
 * Replace the GeneratePress credit line with Meridian's single-line copyright.
 *
 * @return string
 */
function meridian_copyright() {
	return sprintf(
		'<span class="meridian-copyright">&copy; %s Meridian Studio. Crafted with precision.</span>',
		esc_html( wp_date( 'Y' ) )
	);
}
add_filter( 'generate_copyright', 'meridian_copyright' );

/* -------------------------------------------------------------------------
 * ACF / Secure Custom Fields — "Page Hero" field group, scoped to Pages.
 * ---------------------------------------------------------------------- */

/**
 * Register the Page Hero field group when ACF/SCF is active.
 */
function meridian_register_acf_fields() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	acf_add_local_field_group(
		array(
			'key'      => 'group_meridian_page_hero',
			'title'    => 'Page Hero',
			'fields'   => array(
				array(
					'key'   => 'field_meridian_hero_eyebrow',
					'label' => 'Hero Eyebrow',
					'name'  => 'hero_eyebrow',
					'type'  => 'text',
				),
				array(
					'key'   => 'field_meridian_hero_heading',
					'label' => 'Hero Heading',
					'name'  => 'hero_heading',
					'type'  => 'text',
				),
				array(
					'key'   => 'field_meridian_hero_subtext',
					'label' => 'Hero Subtext',
					'name'  => 'hero_subtext',
					'type'  => 'textarea',
					'rows'  => 3,
				),
				array(
					'key'   => 'field_meridian_hero_cta_label',
					'label' => 'Hero CTA Label',
					'name'  => 'hero_cta_label',
					'type'  => 'text',
				),
				array(
					'key'   => 'field_meridian_hero_cta_url',
					'label' => 'Hero CTA URL',
					'name'  => 'hero_cta_url',
					'type'  => 'url',
				),
				array(
					'key'          => 'field_meridian_hero_cta2_label',
					'label'        => 'Secondary CTA Label',
					'name'         => 'hero_cta2_label',
					'type'         => 'text',
					'instructions' => 'Optional ghost button shown next to the primary CTA.',
				),
				array(
					'key'   => 'field_meridian_hero_cta2_url',
					'label' => 'Secondary CTA URL',
					'name'  => 'hero_cta2_url',
					'type'  => 'url',
				),
				array(
					'key'           => 'field_meridian_hero_align',
					'label'         => 'Hero Alignment',
					'name'          => 'hero_align',
					'type'          => 'button_group',
					'choices'       => array(
						'center' => 'Centered',
						'left'   => 'Left',
					),
					'default_value' => 'center',
					'return_format' => 'value',
				),
				array(
					'key'           => 'field_meridian_hero_bg_image',
					'label'         => 'Hero Background Image',
					'name'          => 'hero_bg_image',
					'type'          => 'image',
					'return_format' => 'array',
					'preview_size'  => 'medium',
				),
			),
			'location' => array(
				array(
					array(
						'param'    => 'post_type',
						'operator' => '==',
						'value'    => 'page',
					),
				),
			),
			'menu_order' => 0,
			'position'   => 'acf_after_title',
		)
	);
}
add_action( 'acf/init', 'meridian_register_acf_fields' );

/* -------------------------------------------------------------------------
 * Render the Page Hero on the front end. The hero is printed right after the
 * centered masthead (generate_after_header) on any Page that has a heading
 * set. When a hero is shown we also suppress GeneratePress' default page title
 * so the hero heading is the single H1.
 * ---------------------------------------------------------------------- */

/**
 * Does the current Page have a populated hero?
 *
 * @return bool
 */
function meridian_has_page_hero() {
	return is_page() && function_exists( 'get_field' ) && (bool) get_field( 'hero_heading' );
}

/**
 * Output the hero template part after the header.
 */
function meridian_render_page_hero() {
	if ( ! meridian_has_page_hero() ) {
		return;
	}

	get_template_part( 'template-parts/page-hero' );
}
add_action( 'generate_after_header', 'meridian_render_page_hero' );

/**
 * Hide the default entry title when the hero is rendering its own heading.
 *
 * @param bool $show Whether to show the title.
 * @return bool
 */
function meridian_suppress_title_for_hero( $show ) {
	if ( meridian_has_page_hero() ) {
		return false;
	}

	return $show;
}
add_filter( 'generate_show_title', 'meridian_suppress_title_for_hero' );
