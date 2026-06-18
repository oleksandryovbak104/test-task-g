<?php
/**
 * Article Meta template part — Fernwood Journal.
 *
 * Renders the ACF "Article Meta" group after a single post's content:
 * author note, related links (repeater) and an optional newsletter prompt.
 * Reading time is rendered separately, under the title, from functions.php.
 *
 * @package FernwoodJournal
 */

defined( 'ABSPATH' ) || exit;

$pull_quote    = get_field( 'pull_quote' );
$author_note   = get_field( 'author_note' );
$show_news     = get_field( 'show_newsletter' );
$has_related   = function_exists( 'have_rows' ) && have_rows( 'related_links' );

// Nothing to show? Bail before printing an empty wrapper.
if ( ! $pull_quote && ! $author_note && ! $show_news && ! $has_related ) {
	return;
}
?>
<aside class="fwj-article-meta" aria-label="About this article">

	<?php if ( $pull_quote ) : ?>
		<blockquote class="fwj-pull-quote"><?php echo esc_html( $pull_quote ); ?></blockquote>
	<?php endif; ?>

	<?php if ( $author_note ) : ?>
		<div class="fwj-author-note">
			<h2 class="fwj-article-meta__title">From the author</h2>
			<div class="fwj-author-note__body"><?php echo wp_kses_post( $author_note ); ?></div>
		</div>
	<?php endif; ?>

	<?php if ( $has_related ) : ?>
		<div class="fwj-related">
			<h2 class="fwj-article-meta__title">Related reading</h2>
			<ul class="fwj-related__list">
				<?php
				while ( have_rows( 'related_links' ) ) :
					the_row();
					$label = get_sub_field( 'link_label' );
					$url   = get_sub_field( 'link_url' );

					if ( ! $url ) {
						continue;
					}
					?>
					<li>
						<a href="<?php echo esc_url( $url ); ?>">
							<?php echo esc_html( $label ? $label : $url ); ?>
						</a>
					</li>
				<?php endwhile; ?>
			</ul>
		</div>
	<?php endif; ?>

	<?php if ( $show_news ) : ?>
		<div class="fwj-article-newsletter">
			<h2 class="fwj-article-meta__title">Enjoyed this?</h2>
			<p>New essays in your inbox — roughly twice a month, no noise.</p>
			<form class="fwj-newsletter" onsubmit="return false;">
				<label class="screen-reader-text" for="fwj-article-email">Email address</label>
				<input id="fwj-article-email" type="email" placeholder="you@example.com" />
				<button type="submit">Subscribe</button>
			</form>
		</div>
	<?php endif; ?>

</aside>
