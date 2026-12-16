<?php
/**
 * Template Name: About - Clinical Hematology & Medical Oncology
 *
 * @package pgihematology
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();
	$title = get_the_title() ? get_the_title() : 'Department of Clinical <br>Hematology and Medical Oncology';
	get_template_part( 'template-parts/page-title-band', null, array( 'title' => $title ) );
	?>
	<!-- Full-width Parallax Hero Band: What's unique about us? -->
	<section
		class="relative w-full py-[50px] px-4 lg:py-[80px] bg-[#8A0303] overflow-hidden pgi-parallax-bg"
		style="background-image: url('https://pgihematology.com/wp-content/uploads/2023/04/IMG_7051-2.png'); background-position: center center; background-size: cover;"
	>
		<div class="absolute inset-0" style="background-image: linear-gradient(128deg, #8A0303 0%, #000000 100%); opacity: 0.83;"></div>
		<div class="relative z-10 max-w-[1140px] mx-auto space-y-5">
			<h2 class="font-helvetica font-extrabold text-[22px] md:text-[28px] lg:text-[34px] text-white text-center m-0">
				<?php esc_html_e( "What's unique about us?", 'pgihematology' ); ?>
			</h2>
			<p class="font-nunito italic font-semibold text-[15px] md:text-[16px] lg:text-[18px] leading-[1.7em] tracking-[0.5px] md:tracking-[1.5px] text-[#FFE0E0] text-left md:text-justify m-0">
				This department brings trained and experienced medical oncologists and hematologists to cancer patients and patients with various hematological disorders under one roof. Anticancer chemotherapy and modern targeted therapies are systemic treatments that can produce life-threatening systemic side effects. The side-effects can range from blood and bone marrow dysfunction, disseminated infections, significant organ dysfunction like liver, kidneys, &amp; heart failure, toxicities to the brain, digestive tracts, and hormonal imbalance. The department has a strong team of trained physicians with decades of experience managing these serious side effects. All the faculty members in the department work in close collaboration to provide the latest medical anticancer treatment to the patients coming to PGI.
			</p>
		</div>
	</section>

	<!-- Full-width #FDECEC Band: Our History -->
	<section class="w-full bg-[#FDECEC] py-[36px] px-4 md:py-[50px] lg:pb-[80px]">
		<div class="max-w-[1140px] mx-auto space-y-5 font-nunito font-bold text-[16px] md:text-[17px] leading-[1.7em] text-[#2D2D2D] text-left md:text-justify">
			<h2 class="font-helvetica font-extrabold text-[20px] md:text-[22px] lg:text-[34px] text-black text-center mb-5 m-0">
				<?php esc_html_e( 'Our History', 'pgihematology' ); ?>
			</h2>
			<?php if ( pgihematology_has_editor_content() ) : ?>
				<?php the_content(); ?>
			<?php else : ?>
				<p class="m-0">
					PGIMER has started a new Department of Clinical Hematology and Medical Oncology from September 2021. The clinical hematology services were previously discharged through the department of internal medicine. The clinical hematology services consist of diagnosis and treatment of benign hematological disorders ranging from causes of anemia, immune thrombocytopenia (platelet disorders), aplastic anemia, hemoglobinopathies (thalassemia, sickle cell anemia), bleeding and clotting disorders (hemophilia, deep venous thrombosis, pulmonary embolism) and treatment of malignant disorders like acute leukemia, lymphoma, myeloma, myelodysplastic syndromes, myeloproliferative neoplasms etc.
				</p>
				<p class="m-0">
					The department also has a robust hematopoietic cell (bone marrow or stem cell) transplant program since 2003 onwards. At present, all major types of transplants like matched sibling donor transplant, matched unrelated donor transplant, haploidentical hematopoietic cell transplant, autologous hematopoietic cell transplants, etc., are being performed regularly. Since the beginning of transplant program, around 500 patients have received hematopoietic stem cell transplant at our center for illnesses like leukemia, aplastic anemia, multiple myeloma, lymphoma, thalassemia and primary immunodeficiency.
				</p>
				<p class="m-0">
					The medical oncology services manage all types of solid cancer patients with complex chemotherapy, immunotherapy, transplant and cellular therapies like Chimeric Antigen Receptor T cell therapies. The department has experienced faculty members trained in diagnosing, evaluating, and treating cancers of all subtypes.
				</p>
			<?php endif; ?>
		</div>
	</section>
	<?php
endwhile;

get_footer();
