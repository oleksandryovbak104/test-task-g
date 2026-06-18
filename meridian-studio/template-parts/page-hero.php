<?php
/**
 * Page Hero template part for Meridian Studio.
 *
 * Renders the ACF "Page Hero" group. Loaded from functions.php on the
 * generate_after_header hook, only on Pages that have a hero heading.
 *
 * @package MeridianStudio
 */

defined( 'ABSPATH' ) || exit;

$eyebrow    = get_field( 'hero_eyebrow' );
$heading    = get_field( 'hero_heading' );
$subtext    = get_field( 'hero_subtext' );
$cta_label  = get_field( 'hero_cta_label' );
$cta_url    = get_field( 'hero_cta_url' );
$cta2_label = get_field( 'hero_cta2_label' );
$cta2_url   = get_field( 'hero_cta2_url' );
$align      = get_field( 'hero_align' ) ? get_field( 'hero_align' ) : 'center';
$bg_image   = get_field( 'hero_bg_image' );

$has_bg     = is_array( $bg_image ) && ! empty( $bg_image['url'] );
$hero_style = $has_bg ? sprintf( ' style="background-image:url(%s)"', esc_url( $bg_image['url'] ) ) : '';
$hero_class = 'meridian-hero meridian-hero--align-' . sanitize_html_class( $align );
$hero_class .= $has_bg ? ' meridian-hero--has-image' : '';
?>
<section class="<?php echo esc_attr( $hero_class ); ?>"<?php echo $hero_style; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above. ?>>
	<div class="meridian-hero__inner">
		<?php if ( $eyebrow ) : ?>
			<p class="meridian-hero__eyebrow"><?php echo esc_html( $eyebrow ); ?></p>
		<?php endif; ?>

		<h1 class="meridian-hero__heading"><?php echo esc_html( $heading ); ?></h1>

		<?php if ( $subtext ) : ?>
			<p class="meridian-hero__subtext"><?php echo esc_html( $subtext ); ?></p>
		<?php endif; ?>

		<?php if ( ( $cta_label && $cta_url ) || ( $cta2_label && $cta2_url ) ) : ?>
			<div class="meridian-hero__actions">
				<?php if ( $cta_label && $cta_url ) : ?>
					<a class="meridian-hero__cta" href="<?php echo esc_url( $cta_url ); ?>">
						<?php echo esc_html( $cta_label ); ?>
					</a>
				<?php endif; ?>

				<?php if ( $cta2_label && $cta2_url ) : ?>
					<a class="meridian-hero__cta meridian-hero__cta--ghost" href="<?php echo esc_url( $cta2_url ); ?>">
						<?php echo esc_html( $cta2_label ); ?>
					</a>
				<?php endif; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
