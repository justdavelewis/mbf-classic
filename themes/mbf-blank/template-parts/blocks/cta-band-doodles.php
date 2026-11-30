<?php
/**
 * CTA band, "Doodles" look: shadcnblocks cta59 used directly (standards docs/16, 2026-11-30).
 * The source is Syft's copy (syft-suite apps/qualify/components/blocks/cta59/cta59.tsx).
 * Markup and Tailwind classes are copied exactly, with these changes:
 * - The section's own padding and `__inner` container replace cta59's `<section>` and
 *   `container` wrappers (`bg-background py-16 md:py-24`, `container mx-auto px-4 md:px-6`),
 *   so grounds, spacing and the accent guard still apply.
 * - The panel takes `border-border`: shadcn's global base rule supplies it, Tailwind's doesn't.
 * - The buttons are cta-buttons.php (links, the guarded accent, the phone fallback), shaped
 *   like cta59's by dials in cta-band.css; the first one's arrow is drawn there too.
 * - The doodles drift with CSS (cta-band.css), not Motion; still for reduced motion.
 * - cta59's `note` line has no field here. The eyebrow is ours, printed only when set.
 *
 * $args: as cta-band.php.
 *
 * @package mbf-blank
 */

defined( 'ABSPATH' ) || exit;

$mbf_a      = $args;
$mbf_id     = mbf_section_id( $mbf_a['heading'] );
$mbf_filter = wp_unique_id( 'mbf-cta-rough-' );

$mbf_stroke = 'fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"';

// cta59's four doodles: paths, position classes, Motion delay (s) and drift (px).
$mbf_doodles = [
	[
		'class' => 'top-6 left-4 size-20 text-foreground/70 md:top-12 md:left-14 md:size-32',
		'delay' => 0,
		'drift' => 10,
		'paths' => [
			'M14 26c-.6 16 .4 34 1 50 18 1.4 38 .6 57-.4.9-16 .3-33-.8-49.6C52 25 33 25.2 14 26Z',
			'M15 40.5c19-1.2 38-.9 56.5-.2',
			'M29 18.5c.2 4 .1 8.2.5 12M57 18c-.3 4.3 0 8.6.2 12.6',
			'M27 52.5c2.6.4 4.8 0 7 .2M43 52c2.2.2 4.6.3 7 0M58 52.6c1.8 0 3.3-.2 5 .1M27 64c2.4.2 4.6.1 7-.1M42.5 63.5l4 4.2 9-12.4',
		],
	],
	[
		'class' => 'top-8 right-5 size-16 text-foreground/70 md:top-14 md:right-20 md:size-28',
		'delay' => 1.2,
		'drift' => 8,
		'paths' => [
			'M45 12c-17-1-33 11-33.5 30C11 61 25 74 43.5 74.5 62 75 75.5 61 75 42.5 74.4 24 61 11.8 42 13.4',
			[ 'M28.5 44c4 3.4 7.6 7.6 11 11.7C46 45 53.5 35.5 61.5 27', 3 ],
		],
	],
	[
		'class' => 'bottom-6 left-6 size-16 text-foreground/60 md:bottom-14 md:left-24 md:size-24',
		'delay' => 0.6,
		'drift' => 12,
		'paths' => [
			'M43 10.5c3 9 5.6 17.6 9 26.3 9-.3 18.3-.6 27-.1-7 5.8-14.6 11-22 16.5 2.8 9 6 17.8 8.6 26.8C58 74.6 50.6 69 43.2 63.6 35.4 68.8 28 74.4 20.3 80c2.7-9 5.8-17.8 8.8-26.7C21.8 47.6 14.4 42 7 36.6c9.1-.1 18.3.3 27.4.2 3-8.8 5.6-17.6 8.6-26.3Z',
		],
	],
	[
		'class' => 'right-4 bottom-4 size-20 text-foreground/60 md:right-16 md:bottom-12 md:size-32',
		'delay' => 1.8,
		'drift' => 9,
		'paths' => [
			'M10 20c14-6 34-4 44 9 9 11.6 6 28-5 33.5-8 4-16-2-13-9.6 3.5-8.6 18-7 26.5 0 6.5 5.4 9.6 13.6 10.5 21.6',
			'M64.5 68c3.6 3.4 6.8 7.4 9 11.5 3-4.6 6.4-8.4 10.4-12',
		],
	],
];
?>
<section <?php mbf_section_attrs( $mbf_a, $mbf_id, [ 'mbf-cta-band', 'mbf-cta-band--doodles' ] ); ?>>
	<div class="mbf-section__inner">
		<div class="relative overflow-hidden rounded-[2rem] border border-border bg-muted/40 px-6 py-28 md:py-40">
			<svg aria-hidden="true" class="absolute size-0">
				<filter id="<?php echo esc_attr( $mbf_filter ); ?>">
					<feTurbulence type="fractalNoise" baseFrequency="0.035" numOctaves="2" seed="4" />
					<feDisplacementMap in="SourceGraphic" scale="2.5" />
				</filter>
			</svg>

			<?php foreach ( $mbf_doodles as $mbf_doodle ) : ?>
				<div
					aria-hidden="true"
					class="mbf-cta-band__doodle pointer-events-none absolute <?php echo esc_attr( $mbf_doodle['class'] ); ?>"
					style="<?php echo esc_attr( sprintf( '--doodle-delay: %ss; --doodle-drift: %spx;', $mbf_doodle['delay'], $mbf_doodle['drift'] ) ); ?>"
				>
					<svg viewBox="0 0 88 88" class="size-full" filter="url(#<?php echo esc_attr( $mbf_filter ); ?>)">
						<?php foreach ( $mbf_doodle['paths'] as $mbf_path ) : ?>
							<?php [ $mbf_d, $mbf_width ] = is_array( $mbf_path ) ? $mbf_path : [ $mbf_path, null ]; ?>
							<path <?php echo $mbf_stroke; // phpcs:ignore WordPress.Security.EscapeOutput -- fixed attribute string above. ?><?php echo $mbf_width ? ' style="stroke-width: ' . (int) $mbf_width . '"' : ''; ?> d="<?php echo esc_attr( $mbf_d ); ?>" />
						<?php endforeach; ?>
					</svg>
				</div>
			<?php endforeach; ?>

			<div class="relative mx-auto max-w-2xl text-center">
				<?php if ( '' !== (string) $mbf_a['eyebrow'] ) : ?>
					<p class="mbf-eyebrow mb-4"><?php echo esc_html( $mbf_a['eyebrow'] ); ?></p>
				<?php endif; ?>
				<h2 class="text-4xl leading-[1.05] font-semibold tracking-tight text-balance text-foreground md:text-6xl" id="<?php echo esc_attr( $mbf_id ); ?>"><?php echo esc_html( $mbf_a['heading'] ); ?></h2>
				<?php if ( '' !== (string) $mbf_a['text'] ) : ?>
					<p class="mx-auto mt-6 max-w-lg text-base leading-relaxed text-muted-foreground md:text-lg"><?php echo esc_html( $mbf_a['text'] ); ?></p>
				<?php endif; ?>
				<?php get_template_part( 'template-parts/cta-buttons', null, [ 'buttons' => [ $mbf_a['button_1'], $mbf_a['button_2'] ], 'phone_fallback' => true, 'class' => 'mt-10 flex flex-col items-center justify-center gap-3 sm:flex-row' ] ); ?>
			</div>
		</div>
	</div>
</section>
