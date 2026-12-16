<?php
/**
 * Template Name: Alumni
 *
 * @package pgihematology
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();
	get_template_part( 'template-parts/page-title-band', null, array( 'title' => get_the_title() ) );
	?>
	<section class="bg-white py-[50px] px-[10px] lg:py-[50px] lg:px-0">
		<div class="max-w-[1140px] mx-auto space-y-6">
			<?php if ( pgihematology_has_editor_content() ) : ?>
				<div class="bg-[#FDECEC] rounded-[10px] p-[25px] font-nunito text-[#2D2D2D] leading-[1.7em]">
					<?php the_content(); ?>
				</div>
			<?php else : ?>
				<div class="bg-[#FDECEC] rounded-[10px] p-[25px] text-center space-y-3">
					<h2 class="font-helvetica font-extrabold text-[22px] text-black m-0">
						<?php esc_html_e( 'Alumni Network — PGIMER Hematology & CHMO', 'pgihematology' ); ?>
					</h2>
					<p class="font-nunito text-[16px] text-[#2D2D2D] max-w-3xl mx-auto m-0 leading-[1.7em]">
						Connecting DM Haematopathology, DM Clinical Hematology, DM Medical Oncology, MD, and Ph.D. alumni of PGIMER Chandigarh serving across India and worldwide.
					</p>
				</div>

				<div class="grid grid-cols-1 md:grid-cols-2 gap-[10px]">
					<div class="pgi-faculty-card space-y-2">
						<h3 class="font-helvetica font-extrabold text-[18px] text-[#8A0303] m-0">
							<?php esc_html_e( 'Alumni of Hematology', 'pgihematology' ); ?>
						</h3>
						<p class="font-nunito text-[15px] text-[#2D2D2D] m-0 leading-[1.7em]">
							Edit this page in WordPress to list DM Haematopathology, MD, and Ph.D. alumni batches, current affiliations, and achievements.
						</p>
					</div>
					<div class="pgi-faculty-card space-y-2">
						<h3 class="font-helvetica font-extrabold text-[18px] text-[#8A0303] m-0">
							<?php esc_html_e( 'Alumni of CHMO', 'pgihematology' ); ?>
						</h3>
						<p class="font-nunito text-[15px] text-[#2D2D2D] m-0 leading-[1.7em]">
							Edit this page in WordPress to showcase DM Clinical Hematology and DM Medical Oncology alumni directory entries.
						</p>
					</div>
				</div>
			<?php endif; ?>
		</div>
	</section>
	<?php
endwhile;

get_footer();
