<?php
/**
 * Template Name: About - Department of Hematology
 *
 * @package pgihematology
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();
	$title = get_the_title() ? get_the_title() : 'Department of Hematology';
	get_template_part( 'template-parts/page-title-band', null, array( 'title' => $title ) );
	?>
	<section class="bg-white py-[50px] px-[10px] lg:pt-[50px] lg:pb-[80px] lg:px-0">
		<div class="max-w-[1140px] mx-auto mt-[10px]">
			<div class="bg-[#FDECEC] rounded-[10px] p-[10px] md:p-[25px] font-nunito text-[#2D2D2D] text-[16px] font-normal leading-[1.7em] text-left md:text-justify">
				<?php if ( pgihematology_has_editor_content() ) : ?>
					<?php the_content(); ?>
				<?php else : ?>
					<p class="m-0">
						The Hematology Department of PGIMER, Chandigarh offers cutting-edge diagnostic services for people with haematological disorders, such as assessments of the morphology of the bone marrow, flow cytometric immunophenotyping, cytogenetic and molecular genetic analysis for malignant, pre-malignant, and benign haematological diseases, disorders of hemostasis and thrombosis, inherited and acquired hemolytic and nutritional anaemias, etc. Additionally, it manages the hospital&#8217;s routine and emergency clinical pathology divisions, OPD blood collection, and the high-volume basic haemogram and coagulation laboratories.
					</p>
				<?php endif; ?>
			</div>
		</div>
	</section>
	<?php
endwhile;

get_footer();
