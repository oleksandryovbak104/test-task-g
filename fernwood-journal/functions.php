<?php
/**
 * Fernwood Journal — child theme for GeneratePress.
 *
 * Editorial blog theme. All customizations are layered on top of the parent
 * through hooks/filters; the parent theme stays untouched. Prefix: fwj_.
 *
 * @package FernwoodJournal
 */

defined( 'ABSPATH' ) || exit;

// Pinned version string — bump on release. Reused for every child asset.
const FWJ_VER = '0.9.3';

// ============================================================
//  Stylesheets & fonts
// ============================================================

add_action(
	'wp_enqueue_scripts',
	function () {
		// 1) Parent GeneratePress stylesheet.
		wp_enqueue_style(
			'generatepress-base',
			get_template_directory_uri() . '/style.css',
			[],
			FWJ_VER
		);

		// 2) Child stylesheet (token layer + layout), depends on the parent.
		wp_enqueue_style(
			'fernwood-main',
			get_stylesheet_directory_uri() . '/assets/css/fernwood.css',
			[ 'generatepress-base' ],
			FWJ_VER
		);
	},
	15
);

/**
 * Required Google Fonts for Fernwood: Poppins (display headings) and
 * Source Sans 3 (reading body). Registered separately from the layout sheet
 * so the request is easy to spot and swap.
 */
add_action(
	'wp_enqueue_scripts',
	function () {
		wp_enqueue_style(
			'fernwood-fonts',
			'https://fonts.googleapis.com/css2?family=Poppins:wght@500;600;700&family=Source+Sans+3:ital,wght@0,400;0,600;1,400&display=swap',
			[],
			null
		);
	}
);

// ============================================================
//  Header restructure — logo LEFT, menu inline RIGHT (one row)
// ============================================================

// GeneratePress' float-right navigation keeps the menu on the header row.
add_filter( 'generate_navigation_location', 'fwj_navigation_location' );
function fwj_navigation_location() {
	return 'nav-float-right';
}

// Body flag so the stylesheet can target the single-row, space-between header.
add_filter(
	'body_class',
	function ( $classes ) {
		$classes[] = 'fwj-inline-masthead';
		return $classes;
	}
);

// Drop a small "Journal" tag into the menu bar — a structural extra that
// Theme A does not have, using the generate_menu_bar_items hook.
add_action( 'generate_menu_bar_items', 'fwj_menu_badge' );
function fwj_menu_badge() {
	echo '<span class="fwj-menu-badge">Journal</span>';
}

// ============================================================
//  Footer restructure — 2 asymmetric columns + a social row
// ============================================================

add_action( 'generate_before_footer', 'fwj_footer_blocks' );
function fwj_footer_blocks() {
	$nav_links = [ 'Latest essays', 'Archive', 'Topics', 'About the author', 'Contact' ];
	$socials   = [ 'Mastodon', 'RSS', 'Instagram', 'Newsletter' ];
	?>
	<div class="fwj-footer">
		<div class="fwj-footer__grid">
			<div class="fwj-footer__lead">
				<h2 class="fwj-footer__title">Fernwood Journal</h2>
				<p class="fwj-footer__blurb">
					Slow writing about craft, place, and the things worth
					paying attention to. New essays roughly twice a month —
					no noise, no tracking, just words.
				</p>
				<form class="fwj-newsletter" onsubmit="return false;">
					<label class="screen-reader-text" for="fwj-email">Email address</label>
					<input id="fwj-email" type="email" placeholder="you@example.com" />
					<button type="submit">Subscribe</button>
				</form>
			</div>
			<nav class="fwj-footer__links" aria-label="Footer">
				<h2 class="fwj-footer__subtitle">Read</h2>
				<ul>
					<?php foreach ( $nav_links as $item ) : ?>
						<li><a href="#"><?php echo esc_html( $item ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			</nav>
		</div>
		<ul class="fwj-social" aria-label="Social links">
			<?php foreach ( $socials as $social ) : ?>
				<li><a href="#"><?php echo esc_html( $social ); ?></a></li>
			<?php endforeach; ?>
		</ul>
	</div>
	<?php
}

// Custom copyright line for the GeneratePress credit bar.
add_filter(
	'generate_copyright',
	function () {
		$year = wp_date( 'Y' );
		return '<span class="fwj-copyright">Fernwood Journal &mdash; words worth keeping &middot; ' . esc_html( $year ) . '</span>';
	}
);

// ============================================================
//  Secure Custom Fields / ACF — "Article Meta" group (Posts)
//  Intentionally different shape from Theme A: 4 fields incl. a
//  repeater and a true/false toggle, scoped to Posts not Pages.
// ============================================================

add_action( 'acf/init', 'fwj_register_article_meta' );
function fwj_register_article_meta() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	acf_add_local_field_group(
		[
			'key'      => 'group_fwj_article_meta',
			'title'    => 'Article Meta',
			'fields'   => [
				[
					'key'           => 'field_fwj_reading_time',
					'label'         => 'Reading Time (minutes)',
					'name'          => 'reading_time',
					'type'          => 'number',
					'min'           => 1,
					'append'        => 'min',
					'default_value' => 5,
				],
				[
					'key'           => 'field_fwj_updated_date',
					'label'         => 'Last Updated',
					'name'          => 'updated_date',
					'type'          => 'date_picker',
					'display_format' => 'j F Y',
					'return_format'  => 'j F Y',
					'first_day'      => 1,
				],
				[
					'key'   => 'field_fwj_author_note',
					'label' => 'Author Note',
					'name'  => 'author_note',
					'type'  => 'wysiwyg',
					'tabs'  => 'all',
				],
				[
					'key'          => 'field_fwj_pull_quote',
					'label'        => 'Pull Quote',
					'name'         => 'pull_quote',
					'type'         => 'textarea',
					'rows'         => 2,
					'instructions' => 'Optional highlighted quote shown above the author note.',
				],
				[
					'key'          => 'field_fwj_related_links',
					'label'        => 'Related Links',
					'name'         => 'related_links',
					'type'         => 'repeater',
					'layout'       => 'table',
					'button_label' => 'Add related link',
					'sub_fields'   => [
						[
							'key'   => 'field_fwj_link_label',
							'label' => 'Link Label',
							'name'  => 'link_label',
							'type'  => 'text',
						],
						[
							'key'   => 'field_fwj_link_url',
							'label' => 'Link URL',
							'name'  => 'link_url',
							'type'  => 'url',
						],
					],
				],
				[
					'key'           => 'field_fwj_show_newsletter',
					'label'         => 'Show Newsletter Signup',
					'name'          => 'show_newsletter',
					'type'          => 'true_false',
					'ui'            => 1,
					'default_value' => 0,
				],
			],
			'location' => [
				[
					[
						'param'    => 'post_type',
						'operator' => '==',
						'value'    => 'post',
					],
				],
			],
			'menu_order' => 5,
			'position'   => 'side',
		]
	);
}

// ============================================================
//  Render "Article Meta" on single posts
//  Output is appended after the post content via the
//  generate_after_entry_content hook. Restricted to single posts.
// ============================================================

add_action( 'generate_after_entry_content', 'fwj_render_article_meta' );
function fwj_render_article_meta() {
	if ( ! is_singular( 'post' ) || ! in_the_loop() || ! is_main_query() ) {
		return;
	}

	if ( ! function_exists( 'get_field' ) ) {
		return;
	}

	get_template_part( 'template-parts/article-meta' );
}

// Show the reading-time estimate just under the post title too.
add_action( 'generate_after_entry_title', 'fwj_render_reading_time' );
function fwj_render_reading_time() {
	if ( ! is_singular( 'post' ) || ! function_exists( 'get_field' ) ) {
		return;
	}

	$minutes = (int) get_field( 'reading_time' );
	$updated = get_field( 'updated_date' );

	$bits = array();

	if ( $minutes >= 1 ) {
		$bits[] = esc_html( sprintf( _n( '%d minute read', '%d minute read', $minutes, 'fernwood-journal' ), $minutes ) );
	}

	if ( $updated ) {
		$bits[] = esc_html( sprintf( 'Updated %s', $updated ) );
	}

	if ( ! $bits ) {
		return;
	}

	printf(
		'<p class="fwj-reading-time">%s</p>',
		implode( ' <span class="fwj-dot">&middot;</span> ', $bits ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- parts escaped above.
	);
}
