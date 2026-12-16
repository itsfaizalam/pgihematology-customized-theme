<?php
/**
 * Template Name: Laboratory Services - Hematology
 *
 * @package pgihematology
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$lab_groups = array(
	array(
		'title' => 'Blood and Marrow morphology (Room No. H-12)',
		'items' => array(
			'Bone marrow aspiration and trephine biopsy',
			'Bone marrow/ blood cell cytochemistry',
			'Complete blood count (CBC)/(hemogram/smear/reticulocyte count etc.)',
			'Erythrocyte sedimentation rate (ESR)',
			'Immunohistochemistry (per antibody)',
			'Peripheral smear (blood film morphology)',
		),
	),
	array(
		'title' => 'Body fluid analysis (Room No. 125, New OPD and Room No. 24, EMOPD, Nehru Hospital)',
		'items' => array(
			'CSF cell count and microscopic examination',
			'Urine chemistry',
			'Urine microscopy',
		),
	),
	array(
		'title' => 'Coagulation (Room No. H-7)',
		'items' => array(
			'ADAMTS-13 activity assay by CLIA',
			'Anti Beta 2 glycoprotein-1 (GP1)',
			'Anti cardiolipin antibody',
			'Anti-thrombin-III assay',
			'Anti Xa assay for heparin',
			'Coagulation screen-PT APTT fibrinogen',
			'Correction studies in coagulation',
			'D-dimer assay quantitative',
			'Factor ii assay',
			'Factor inhibitor',
			'Factor ix assay',
			'Factor v assay',
			'Factor vii assay',
			'Factor viii assay',
			'Factor x assay',
			'Factor xi assay',
			'Factor xiii antigen assay',
			'Fibrinogen assay',
			'Flow cytometric assay for platelet function disorders',
			'Hemophilia &#8211; DNA diagnosis',
			'Inhibitor screen',
			'INR',
			'Lupus anticoagulant',
			'Platelet function test/ platelet aggregation studies',
			'Platelets associated antibody',
			'Protein C',
			'Protein S',
			'Prothrombin time',
			'PTTK/APTT',
			'Ristocetin cofactor activity (RICOF)',
			'Screening of heparin induced thrombocytopenia antibody (HIT-IGG) assay',
			'Von willebrand antigen assay (VWF antigen)',
			'Von willebrand factor- collagen binding assay',
		),
	),
	array(
		'title' => 'Cytogenetics (Room No. H-9)',
		'items' => array(
			'Chromosomal breakage studies from peripheral blood',
			'FISH panel i for Hematology-single probe',
			'FISH panel ii for Hematology-two/ three probe',
			'FISH panel iii for Hematology- four or more probes or on sorted cells',
		),
	),
	array(
		'title' => 'Flow Cytometry (Room No. H-4)',
		'items' => array(
			'Extended panel per monoclonal instead of flow cytometric immunophenotyping individual monoclonal antibody',
			'Flow cytometric assay for minimal residual disease',
			'Flow cytometric assay for paroxysmal nocturnal hemoglobinuria (PNH)',
			'Flow cytometric ema dye binding assay for hereditary spherocytosis',
			'Flow cytometric enumeration of hematopoietic stem cells',
			'Flow cytometric immunophenotyping for leukemia/lymphoma',
			'Flow cytometric osmotic fragility test',
			'Flow cytometric test for G6PD deficiency',
			'Flow cytometry for DNA index',
			'Flow cytometry for platelet function defect',
		),
	),
	array(
		'title' => 'Hemolytic and Nutritional Anemia (Room No. H-16)',
		'items' => array(
			'Auto haemolysis',
			'Coombs&#8217; test',
			'Foetal haemoglobin',
			'G6PD enzyme activity assay',
			'G6PD screening test',
			'Ham&#8217;s test',
			'Heinz bodies',
			'Hemoglobin electrophoresis and high performance liquid chromatography',
			'Incubated osmotic fragility (RBC)',
			'Iron profile including Ferritin, Serum iron, TIBC',
			'Met-haemoglobin estimation',
			'Nutritional anemia profile: Serum Iron, TIBC, Transferrin saturation, Ferritin, B12 and Folate assay',
			'Osmotic fragility (RBC)',
			'Presumptive test of hemolysis (plasma hemoglobin)',
			'Presumptive test of hemolysis (urine hemoglobin)',
			'Reticulocyte count',
			'Screening for thalassemias &amp; hemoglobinopathies by HPLC',
			'Sickling test',
			'Sucrose lysis test',
			'Unstable hemoglobins',
			'Urine hemosiderin',
		),
	),
	array(
		'title' => 'Molecular Hematology (Room No. H-10/H-14)',
		'items' => array(
			'Antenatal diagnosis of Hemoglobinopathies(e.g. Thalassemia) and inherited bleeding disorders (e.g. Hemophilia )',
			'Chimerism analysis by DNA sequencer',
			'Copy number variation by MLPA',
			'Digital droplet PCR testing',
			'DNA-based mutation detection in thalassemia',
			'DNA-based mutation testing for single gene disorders',
			'DNA-based mutation testing in leukemia (per mutation)',
			'Fragment analysis for single gene mutation',
			'Fragment analysis for two gene mutation',
			'IGHV gene mutation status',
			'Immunoglobulin receptor clonality analysis',
			'Lineage specific chimerism by DNA sequencer',
			'Microarray high sensitivity',
			'Microarray medium sensitivity',
			'Molecular testing by real time quantitative PCR (rq-PCR) in leukemia',
			'Molecular testing by reverse transcriptase PCR (rt-PCR) in leukemia',
			'Next generation sequencing for hematological disorders',
			'Sanger sequencing 2-4 reaction bidirectional',
			'Sanger sequencing 5-10 reaction bidirectional',
			'Sanger sequencing single reaction bidirectional',
			'TCR gene rearrangement',
		),
	),
);

while ( have_posts() ) :
	the_post();
	$title = get_the_title() ? get_the_title() : 'Laboratory Services offered by<br>Department of Hematology ';
	get_template_part( 'template-parts/page-title-band', null, array( 'title' => $title ) );
	?>
	<section class="bg-white py-[50px] px-[10px] lg:py-[50px] lg:px-0">
		<div class="max-w-[1140px] mx-auto">
			<?php if ( pgihematology_has_editor_content() ) : ?>
				<div class="bg-[#FDECEC] rounded-[15px] p-[10px] md:p-[25px] mb-[20px] md:mb-[50px] font-helvetica font-semibold text-[16px] text-black leading-[1.3em]">
					<?php the_content(); ?>
				</div>
			<?php else : ?>
				<h2 class="font-helvetica font-extrabold text-[20px] md:text-[22px] lg:text-[24px] text-black text-center pb-[20px] m-0">
					PGIMER Research A Block (Anand Building), Fifth Floor
				</h2>

				<?php foreach ( $lab_groups as $group ) : ?>
					<div class="bg-[#FDECEC] rounded-[15px] p-[10px] md:p-[25px] mb-[20px] md:mb-[50px] last:mb-0">
						<h3 class="font-helvetica font-extrabold text-[18px] md:text-[22px] lg:text-[18px] text-black text-center pb-[20px] m-0">
							<?php echo esc_html( $group['title'] ); ?>
						</h3>
						<div class="font-helvetica font-semibold text-[16px] text-black leading-[1.3em] space-y-2.5">
							<?php foreach ( $group['items'] as $item ) : ?>
								<p class="m-0"><?php echo wp_kses_post( $item ); ?></p>
							<?php endforeach; ?>
						</div>
					</div>
				<?php endforeach; ?>
			<?php endif; ?>
		</div>
	</section>
	<?php
endwhile;

get_footer();
