<?php
/**
 * Template Name: In-Patient Services
 *
 * @package pgihematology
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$wards = array(
	array(
		'name' => 'Male Medical Ward',
		'loc'  => '5th Floor C Block',
		'icon' => '<svg class="w-[35px] h-[35px] text-white" viewBox="0 0 448 512" fill="currentColor" aria-hidden="true"><path d="M224 256c70.7 0 128-57.3 128-128S294.7 0 224 0 96 57.3 96 128s57.3 128 128 128zm89.6 32h-11.8c-22.2 10.2-46.9 16-77.8 16s-55.6-5.8-77.8-16h-11.8C60.2 288 0 348.2 0 422.4V464c0 26.5 21.5 48 48 48h352c26.5 0 48-21.5 48-48v-41.6c0-74.2-60.2-134.4-134.4-134.4z"/></svg>',
	),
	array(
		'name' => 'Female Medical Ward',
		'loc'  => '4th level C Block',
		'icon' => '<svg class="w-[35px] h-[35px] text-white" viewBox="0 0 256 512" fill="currentColor" aria-hidden="true"><path d="M128 0c35.346 0 64 28.654 64 64s-28.654 64-64 64c-35.346 0-64-28.654-64-64S92.654 0 128 0m119.283 354.179l-48-192A24 24 0 0 0 176 144h-11.36c-22.711 10.443-49.59 10.894-73.28 0H80a24 24 0 0 0-23.283 18.179l-48 192C4.935 369.305 16.383 384 32 384h56v104c0 13.255 10.745 24 24 24h32c13.255 0 24-10.745 24-24V384h56c15.591 0 27.071-14.671 23.283-29.821z"/></svg>',
	),
	array(
		'name' => 'Hematology HDU',
		'loc'  => '3rd Floor C Block',
		'icon' => '<svg class="w-[35px] h-[35px] text-white" viewBox="0 0 576 512" fill="currentColor" aria-hidden="true"><path d="M159.88 175.82h64v64c0 8.84 7.16 16 16 16h64c8.84 0 16-7.16 16-16v-64h64c8.84 0 16-7.16 16-16v-64c0-8.84-7.16-16-16-16h-64v-64c0-8.84-7.16-16-16-16h-64c-8.84 0-16 7.16-16 16v64h-64c-8.84 0-16 7.16-16 16v64c0 8.84 7.16 16 16 16zm406.99 162.47c-13.25-13.99-35.33-14.59-49.32-1.35l-98.61 93.37c-5.91 5.6-13.73 8.71-21.86 8.71H272c-8.84 0-16-7.16-16-16s7.16-16 16-16h78.3c16.84 0 32.02-11.27 34.81-27.87 3.63-21.57-12.92-40.13-33.83-40.13H220.41c-20.11 0-40.07 4.44-58.2 13.07l-43.76 20.84H16c-8.84 0-16 7.16-16 16v96c0 8.84 7.16 16 16 16h380.66c21.08 0 41.39-8.1 56.67-22.63l112.18-106.72c14-13.26 14.61-35.33 1.36-49.33z"/></svg>',
	),
	array(
		'name' => 'Bone Marrow Transplant',
		'loc'  => '3rd Floor, above AKU',
		'icon' => '<svg class="w-[35px] h-[35px] text-white" viewBox="0 0 640 512" fill="currentColor" aria-hidden="true"><path d="M629.59 175.67c-12.01-13.25-30.29-17.85-46.39-12.9-4.53-16.29-17.07-29.88-35.09-34.56-25.22-6.55-50.94 8.71-57.43 34.08-6.48 25.35 8.63 51.17 33.85 57.71-4.88.53-9.84 1.07-14.87 1.6-17.4 1.85-35.14 3.74-52.71 5.65-67.44 7.36-137.45 14.99-203.26 22.18-50.47 5.51-101.87 11.12-151.16 16.5-5.73.63-11.46 1.25-17.16 1.87-12.01-13.25-30.29-17.85-46.39-12.9-4.53-16.29-17.07-29.88-35.09-34.56-25.22-6.55-50.94 8.71-57.43 34.08-6.48 25.35 8.63 51.17 33.85 57.71-4.88.53-9.84 1.07-14.87 1.6C9.5 316.01-1.93 329.53.36 344.97c2.14 14.37 14.43 24.71 28.48 24.71 1.04 0 2.09-.06 3.15-.18 5.05-.55 10.12-1.1 15.17-1.66-14.12 16.43-17.02 40.38-5.91 60.53 13.79 25 44.71 34.05 69.5 20.17 17.83-9.99 27.6-28.44 27.51-47.55 11.46 4.74 24.85 3.15 35.19-4.78l.11-.09c6.81-5.23 11.55-12.11 14.16-19.74l2.06-.22c49.29-5.38 100.69-10.99 151.16-16.5 65.81-7.19 135.82-14.82 203.26-22.18 17.57-1.91 35.31-3.8 52.71-5.65 5.03-.53 10-1.07 14.87-1.6-14.12 16.43-17.02 40.38-5.91 60.53 13.79 25 44.71 34.05 69.5 20.17 17.83-9.99 27.6-28.44 27.51-47.55 17.02 7.04 37.41-1.01 44.94-18.88 7.53-17.87-.68-38.49-17.68-45.8z"/></svg>',
	),
	array(
		'name' => 'Private Wards',
		'loc'  => '4th and 5th D, 3rd, 4th and 5th A',
		'icon' => '<svg class="w-[35px] h-[35px] text-white" viewBox="0 0 640 512" fill="currentColor" aria-hidden="true"><path d="M176 256c44.11 0 80-35.89 80-80s-35.89-80-80-80-80 35.89-80 80 35.89 80 80 80zm352-128H304c-8.84 0-16 7.16-16 16v144H64V80c0-8.84-7.16-16-16-16H16C7.16 64 0 71.16 0 80v352c0 8.84 7.16 16 16 16h32c8.84 0 16-7.16 16-16v-48h512v48c0 8.84 7.16 16 16 16h32c8.84 0 16-7.16 16-16V240c0-61.86-50.14-112-112-112z"/></svg>',
	),
	array(
		'name' => 'Emergency',
		'loc'  => '24 hours a day',
		'icon' => '<svg class="w-[35px] h-[35px] text-white" viewBox="0 0 640 512" fill="currentColor" aria-hidden="true"><path d="M624 352h-16V243.9c0-12.7-5.1-24.9-14.1-33.9L494 110.1c-9-9-21.2-14.1-33.9-14.1H416V48c0-26.5-21.5-48-48-48H48C21.5 0 0 21.5 0 48v320c0 26.5 21.5 48 48 48h16c0 53 43 96 96 96s96-43 96-96h128c0 53 43 96 96 96s96-43 96-96h48c8.8 0 16-7.2 16-16v-32c0-8.8-7.2-16-16-16zM160 464c-26.5 0-48-21.5-48-48s21.5-48 48-48 48 21.5 48 48-21.5 48-48 48zm144-248c0 4.4-3.6 8-8 8h-56v56c0 4.4-3.6 8-8 8h-48c-4.4 0-8-3.6-8-8v-56h-56c-4.4 0-8-3.6-8-8v-48c0-4.4 3.6-8 8-8h56v-56c0-4.4 3.6-8 8-8h48c4.4 0 8 3.6 8 8v56h56c4.4 0 8 3.6 8 8v48zm176 248c-26.5 0-48-21.5-48-48s21.5-48 48-48 48 21.5 48 48-21.5 48-48 48zm80-208H416V144h44.1l99.9 99.9V256z"/></svg>',
	),
);

while ( have_posts() ) :
	the_post();
	$title = get_the_title() ? get_the_title() : 'In-Patient Services';
	get_template_part( 'template-parts/page-title-band', null, array( 'title' => $title ) );
	?>
	<section class="bg-white py-[50px] px-[8px] lg:py-[80px] lg:px-0">
		<div class="max-w-[1140px] mx-auto">
			<?php if ( pgihematology_has_editor_content() ) : ?>
				<div class="bg-[#FDECEC] rounded-[10px] p-[25px] mb-10 font-nunito text-[#2D2D2D]">
					<?php the_content(); ?>
				</div>
			<?php else : ?>
				<div class="text-center mb-10">
					<h3 class="font-helvetica font-extrabold text-[20px] md:text-[22px] lg:text-[34px] text-black m-0 mb-3">
						Admissions to Nehru Hospital
					</h3>
					<p class="font-nunito font-bold text-[18px] text-[#2D2D2D] leading-[1.7em] m-0">
						The patients are admitted depending upon their health status and availability of beds in the following wards:
					</p>
				</div>

				<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 md:gap-5">
					<?php foreach ( $wards as $ward ) : ?>
						<div class="bg-[#8A0303] rounded-[8px] px-[10px] py-[25px] text-center text-white flex flex-col items-center justify-center shadow-[0_0_4px_rgba(0,0,0,0.06)]">
							<div class="mb-3">
								<?php echo $ward['icon']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</div>
							<h3 class="font-helvetica font-semibold text-[18px] text-white leading-[1.3em] m-0 mb-1">
								<?php echo esc_html( $ward['name'] ); ?>
							</h3>
							<p class="font-nunito text-[15px] text-[#FFE0E0] m-0">
								<?php echo esc_html( $ward['loc'] ); ?>
							</p>
						</div>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>
	</section>
	<?php
endwhile;

get_footer();
