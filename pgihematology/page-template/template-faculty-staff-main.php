<?php
/**
 * Template Name: Faculty & Staff - Main
 *
 * @package pgihematology
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();
	$title = get_the_title() ? get_the_title() : 'Faculty &amp; Staff';
	?>
	<section class="w-full bg-[#F8F8F8] py-[20px] px-[8px] pb-[30px]">
		<div class="max-w-[1140px] mx-auto text-center">
			<h1 class="font-helvetica font-extrabold text-[20px] md:text-[22px] lg:text-[34px] text-[#8A0303] leading-[1.4em] m-0">
				<?php echo wp_kses_post( $title ); ?>
			</h1>
		</div>
	</section>

	<section class="bg-white py-[50px] md:py-[65px] px-[10px] lg:px-0">
		<div class="max-w-[1140px] mx-auto">
			<?php if ( pgihematology_has_editor_content() ) : ?>
				<div class="bg-[#FDECEC] rounded-[10px] p-[25px] mb-10 font-nunito text-[#2D2D2D]">
					<?php the_content(); ?>
				</div>
			<?php endif; ?>

			<div class="flex flex-col sm:flex-row items-center justify-center gap-[18px]">
				<a
					href="<?php echo esc_url( home_url( '/faculty-and-staff-department-of-hematology/' ) ); ?>"
					class="w-full sm:w-auto min-w-[235px] bg-[#8A0303] hover:bg-[#C43131] text-white font-nunito font-semibold text-[15px] px-7 py-3.5 rounded-[4px] text-center transition-colors"
				>
					Department of Hematology
				</a>
				<a
					href="<?php echo esc_url( home_url( '/faculty-and-staff-department-of-clinical-hematology/' ) ); ?>"
					class="w-full sm:w-auto min-w-[235px] bg-[#8A0303] hover:bg-[#C43131] text-white font-nunito font-semibold text-[15px] px-7 py-3.5 rounded-[4px] text-center transition-colors"
				>
					Department of CHMO
				</a>
			</div>
		</div>
	</section>
	<?php
endwhile;

get_footer();
