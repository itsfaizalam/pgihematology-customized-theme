<?php
/**
 * Template Name: Services Offered - CHMO
 *
 * @package pgihematology
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();
	$title = get_the_title() ? get_the_title() : 'Services Offered<br>Department of Clinical Hematology &amp; Medical Oncology';
	get_template_part( 'template-parts/page-title-band', null, array( 'title' => $title ) );
	?>
	<section class="bg-white py-[50px] px-[10px] lg:pt-[50px] lg:pb-[80px] lg:px-0">
		<div class="max-w-[1140px] mx-auto">
			<div class="bg-[#FDECEC] rounded-[10px] p-[10px] md:p-[25px] font-helvetica text-[16px] text-black leading-[1.7em] space-y-5">
				<?php if ( pgihematology_has_editor_content() ) : ?>
					<?php the_content(); ?>
				<?php else : ?>
					<p class="m-0">
						The department offers one of the best clinical hematology and medical oncology services on various aspects of benign and malignant disorders through the Adult Hematology Clinic,Medical Oncology Clinic ,Bone Marrow Transplant Clinic and Thallassemia clinic.
					</p>

					<div>
						<h3 class="font-helvetica font-semibold text-[16px] text-black mb-2 m-0">
							The Department has expertise in the following fields:
						</h3>
						<p class="m-0">
							Consultative Hematology: Anemias,Thrombocytopenias,thrombosis , coagulation and other hematology related issues
						</p>
					</div>

					<div>
						<h3 class="font-helvetica font-semibold text-[16px] text-black mb-2 m-0">
							Benign Hematologic Disorders
						</h3>
						<ul class="list-disc pl-6 m-0 space-y-1">
							<li>Anemias</li>
							<li>Nutritional Anemias, Thalasemias,Hemoglobinopthies and related disorders</li>
						</ul>
					</div>

					<div>
						<h3 class="font-helvetica font-semibold text-[16px] text-black mb-2 m-0">
							Bleeding and thrombotic disorders
						</h3>
						<ul class="list-disc pl-6 m-0 space-y-1">
							<li>Hemophilia and platelet disorders including ITP, coagulation disorders,acquired and inherited thrombophilias</li>
						</ul>
					</div>

					<div>
						<h3 class="font-helvetica font-semibold text-[16px] text-black mb-2 m-0">
							Aplastic anemia and Marrow failure disorders
						</h3>
						<ul class="list-disc pl-6 m-0 space-y-1">
							<li>Immune hematologic disorders including ITP,AIHA etc.</li>
						</ul>
					</div>

					<div class="space-y-3">
						<p class="m-0"><b><i>Malignant Hematology</i></b></p>
						<p class="m-0">
							Acute and Chronic Leukemias,Myeloproliferative Neoplasmas Lymphomas and Plasma cell disorders such as Myeloma . Amyloidosis etc
						</p>
						<p class="m-0"><b><i>Transplant Hematology</i></b></p>
						<p class="m-0">
							Expert care and facilities for stem cell transplant and cellular therapies for various benign and malignant disorders
						</p>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</section>
	<?php
endwhile;

get_footer();
