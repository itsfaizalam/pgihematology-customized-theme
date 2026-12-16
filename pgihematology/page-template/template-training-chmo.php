<?php
/**
 * Template Name: Training & Courses - CHMO
 *
 * @package pgihematology
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();
	$title = get_the_title() ? get_the_title() : 'Courses Offered';
	get_template_part( 'template-parts/page-title-band', null, array( 'title' => $title ) );
	?>
	<div class="bg-white">
		<?php if ( pgihematology_has_editor_content() ) : ?>
			<section class="pt-[50px] pb-[80px] px-[10px] lg:px-0">
				<div class="max-w-[1140px] mx-auto bg-[#FDECEC] rounded-[10px] p-[10px] md:p-[25px] font-helvetica text-[16px] text-black leading-[1.7em]">
					<?php the_content(); ?>
				</div>
			</section>
		<?php else : ?>
			<!-- D.M. in Clinical Hematology -->
			<section class="pt-[50px] px-[10px] lg:px-0">
				<div class="max-w-[1140px] mx-auto bg-[#FDECEC] rounded-[10px] p-[10px] md:p-[25px] font-helvetica text-[16px] text-black leading-[1.7em] space-y-4">
					<h4 class="font-helvetica font-bold text-[18px] text-black m-0">
						D.M. in Clinical Hematology
					</h4>
					<p class="m-0">
						The department has been running one of the most popular and prestigious DM training programs in Clinical Haematology in the country since 2011. During this 3 year training the fellows are exposed to the entire spectrum of various hematologic disorders.
					</p>
					<p class="m-0">
						During the training period, the fellows are rotated in various hematology wards/out patient units of the department, are trained in the consultative hematology services, and also get training in the stem cell transplant and cellular therapy services for both benign and malignant disorders. In addition they are also rotated in the various Hematology laboratories of the institute in the department of hematology, department of pediatric hematology, department of radiotherapy, department of transfusion medicine and nuclear medicine and emergency and outpatient general medicine.
					</p>
					<p class="m-0">
						The program also offers a two month national/international externship for the residents where they get an opportunity to train at an institute of their choice nationally or internationally. Through a robust training module that includes group case discussions, journal clubs,seminars, tumor board meetings, marrow rounds, clinicopathologic meets and case conferences, the candidates get an opportunity to train as well as teach at numerous and departmental and inter-departmental platforms.
					</p>
					<p class="m-0">
						The candidates have to undertake a compulsory DM Dissertation in the guidance of the experienced mentors/guides. The candidates get ample of opportunities to conduct research work in the field of hemato-oncology. The department provides a congenial platform for the candidates conduct, present and publish their research work at various national and international meetings and conferences.
					</p>
					<p class="m-0">
						Admission to the D.M courses is done twice a year for January and July session. The Entrance Examination is conducted through Computer Based Test (CBT) in the month of May/June &amp; November/December the sessions commence from first July and first January respectively each year.The required qualification to compete for the entrance exam is MD Medicine or equivalent
					</p>
				</div>
			</section>

			<!-- DM in Medical Oncology -->
			<section class="pt-[50px] px-[10px] lg:px-0">
				<div class="max-w-[1140px] mx-auto bg-[#FDECEC] rounded-[10px] p-[10px] md:p-[25px] font-helvetica text-[16px] text-black leading-[1.7em] space-y-4">
					<h4 class="font-helvetica font-bold text-[18px] text-black m-0">
						DM in Medical Oncology
					</h4>
					<p class="m-0">
						The department has started a 3 year DM course in Medical Oncology. Currently the program is open for sponsored and foreign candidates and soon, open seats will also be started.
					</p>
					<p class="m-0">
						The candidates will be trained in evaluation, diagnosis, and treatment of various malignancies. The department is involved in multidisciplinary tumor boards with various other partnering departments to provide best care to the patients and best exposure to the trainee candidates.
					</p>
					<p class="m-0">
						Apart from management of solid tumors, the candidates doing DM Medical Oncology will also get rotation in bone-marrow transplant and Cellular therapy units where they have an opportunity to learn to perform various types of hematopoietic stem cell transplants including Haploidentical transplant, Matched unrelated/related donor transplant, Autologous transplants for various disorders. The department is also active in providing CART cell therapy to eligible patients and the candidates can learn about this evolving field of medicine during their training in the department.
					</p>
					<p class="m-0">
						The department has a large research program where a large number of clinical trials and investigator initiated trials are being performed. During the DM course, the trainee will get a first hand experience to be involved in day to day functioning of research work. It will give them a great insight into research methodology and they shall gather sufficient experience to do medical research on their own after completion of the DM program.
					</p>
				</div>
			</section>

			<!-- Ph.D in Clinical Hematology/Medical Oncology -->
			<section class="pt-[50px] px-[10px] lg:px-0">
				<div class="max-w-[1140px] mx-auto bg-[#FDECEC] rounded-[10px] p-[10px] md:p-[25px] font-helvetica text-[16px] text-black leading-[1.7em] space-y-4">
					<h4 class="font-helvetica font-bold text-[18px] text-black m-0">
						Ph.D in Clinical Hematology/Medical Oncology
					</h4>
					<div class="overflow-x-auto">
						<table class="pgi-table">
							<tbody>
								<tr>
									<td><b>Course</b></td>
									<td><b>Subject</b></td>
									<td><b>Session</b></td>
									<td><b>Duration</b></td>
									<td><b>Qualification</b></td>
								</tr>
								<tr>
									<td><b>Ph.D.</b></td>
									<td>All Medical Discipline All Non-medical Discipline</td>
									<td>January &amp; July Every Year</td>
									<td>Three Years</td>
									<td>Details from the Dean&#8217;s Office</td>
								</tr>
							</tbody>
						</table>
					</div>
				</div>
			</section>

			<!-- Short Term Training -->
			<section class="pt-[50px] pb-[80px] px-[10px] lg:px-0">
				<div class="max-w-[1140px] mx-auto bg-[#FDECEC] rounded-[10px] p-[10px] md:p-[25px] font-helvetica text-[16px] text-black leading-[1.7em] space-y-4">
					<h4 class="font-helvetica font-bold text-[18px] text-black m-0">
						Short Term Training in Clinical Hematology/Medical Oncology
					</h4>
					<p class="m-0">
						Candidates are accepted for short-term attachment for varying periods (maximum up to 6 months). They can only act as observers. The Institute also accepts candidates deputed by W.H.O. for training in various specialties.
					</p>
					<p class="m-0">
						Application for short term training
					</p>
					<p class="m-0">
						Charges for Private Doctors Rs 10000/-per month
					</p>
					<p class="m-0">
						Charges for State Government sponsored Doctors Rs 2000/- per month
					</p>
				</div>
			</section>
		<?php endif; ?>
	</div>
	<?php
endwhile;

get_footer();
