<?php
/**
 * Template Name: Teaching Materials
 *
 * @package pgihematology
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();
	$title = get_the_title() ? get_the_title() : 'Teaching Materials';
	get_template_part( 'template-parts/page-title-band', null, array( 'title' => $title ) );
	?>
	<section class="bg-white py-[50px] px-[8px] lg:py-[80px] lg:px-0">
		<div class="max-w-[1140px] mx-auto text-center">
			<?php if ( pgihematology_has_editor_content() ) : ?>
				<div class="bg-[#FDECEC] rounded-[10px] p-[25px] text-left font-nunito text-[#2D2D2D] leading-[1.7em]">
					<?php the_content(); ?>
				</div>
			<?php else : ?>
				<div class="font-nunito font-bold text-[18px] text-[#2D2D2D] leading-[1.7em] space-y-4 max-w-[920px] mx-auto mb-10">
					<p class="m-0">
						Here is your chance to share the teaching materials at the Departments of Hematology/Clinical Hematology and Medical Oncology at PGIMER,Chandigarh !
					</p>
					<p class="m-0">
						The seminars presented by the DM fellows of the department and MD residents rotated through the department are available for download.
					</p>
				</div>

				<div class="max-w-[920px] mx-auto mb-10">
					<h3 class="font-helvetica font-extrabold text-[22px] md:text-[34px] text-black mb-4 m-0">
						Disclaimer
					</h3>
					<p class="font-nunito font-bold text-[18px] text-[#2D2D2D] leading-[1.7em] m-0">
						The presentations are meant for your personal viewing. The content of the presentations is the presenting resident&#8217;s own view and interpretation of the literature review presented during the teaching sessions of the department. The slides may contain previously published data and are meant for only personal viewing. The department is not responsible for the validity and correctness of the slides.
					</p>
				</div>

				<div class="max-w-[820px] mx-auto">
					<h3 class="font-helvetica font-extrabold text-[20px] md:text-[26px] text-black mb-8 m-0">
						Click one of the buttons below to continue..
					</h3>

					<div class="grid grid-cols-1 md:grid-cols-2 gap-[20px]">
						<a
							href="#"
							class="block bg-[#8A0303] hover:bg-[#C43131] text-white font-nunito font-semibold text-[18px] leading-[22px] rounded-[8px] py-[25px] px-6 text-center transition-colors duration-200"
						>
							DM seminars<br> Laboratory Hematology
						</a>
						<a
							href="#"
							class="block bg-[#8A0303] hover:bg-[#C43131] text-white font-nunito font-semibold text-[18px] leading-[22px] rounded-[8px] py-[25px] px-6 text-center transition-colors duration-200"
						>
							DM seminars<br> Clinical Hematology
						</a>
					</div>
				</div>
			<?php endif; ?>
		</div>
	</section>
	<?php
endwhile;

get_footer();
