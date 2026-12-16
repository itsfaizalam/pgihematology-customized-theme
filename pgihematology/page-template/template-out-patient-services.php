<?php
/**
 * Template Name: Out-Patient Services
 *
 * @package pgihematology
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();
	$title = get_the_title() ? get_the_title() : 'Out-Patient Services';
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
			<!-- Card 1 -->
			<section class="pt-[50px] px-[10px] lg:px-0">
				<div class="max-w-[1140px] mx-auto bg-[#FDECEC] rounded-[10px] p-[10px] md:p-[25px] font-helvetica text-[16px] text-black leading-[1.7em] space-y-4">
					<p class="m-0">
						The department offers one of the best inpatient clinical hematology and medical oncology services on various aspects of benign and malignant disorders through the Adult Hematology Clinic,Medical Oncology Clinic ,Bone Marrow Transplant Clinic and Thallassemia clinic.
					</p>
					<h4 class="font-helvetica font-bold text-[18px] text-black m-0">
						The department runs the following outpatient clinics
					</h4>
				</div>
			</section>

			<!-- Card 2 -->
			<section class="pt-[50px] px-[10px] lg:px-0">
				<div class="max-w-[1140px] mx-auto bg-[#FDECEC] rounded-[10px] p-[10px] md:p-[25px] font-helvetica text-[16px] text-black leading-[1.7em]">
					<h4 class="font-helvetica font-bold text-[18px] text-black mb-4 m-0">
						Clinical Hematology &amp; BMT Clinic
					</h4>
					<div class="overflow-x-auto">
						<table class="pgi-table">
							<tbody>
								<tr>
									<td><b>Days</b></td>
									<td><b>Registration Timings</b></td>
									<td><b>Room No</b></td>
								</tr>
								<tr>
									<td><b>Monday</b></td>
									<td><b>8-10 AM</b></td>
									<td><b>3027-3040</b></td>
								</tr>
								<tr>
									<td><b>Tuesday</b></td>
									<td><b>12-1.30 PM</b></td>
									<td><b>3001-3014</b></td>
								</tr>
								<tr>
									<td><b>Thursday</b></td>
									<td><b>8-10 AM</b></td>
									<td><b>3001-3014</b></td>
								</tr>
							</tbody>
						</table>
					</div>
				</div>
			</section>

			<!-- Card 3 -->
			<section class="pt-[50px] px-[10px] lg:px-0">
				<div class="max-w-[1140px] mx-auto bg-[#FDECEC] rounded-[10px] p-[10px] md:p-[25px] font-helvetica text-[16px] text-black leading-[1.7em]">
					<h4 class="font-helvetica font-bold text-[18px] text-black mb-3 m-0">
						Registration of new patient
					</h4>
					<p class="m-0">
						If you are coming to PGI for the first time, you must make internal medicine OPD card. This card is made daily (except Sundays and National Holidays). The doctor in Internal Medicine OPD can refer you directly to Dept of Clinical Hematology if you have a referral slip from your family physician or any other doctor who has examined you before and feels that you need to be reviewed by a Hematologist. If you do not carry referral slip or otherwise also, the physician in internal medicine OPD may examine you and prescribe a few blood tests to be done from PGI laboratory. Once you are referred on the medicine card, you need to register for a hematology referral at the registration desk on the days and timings as mentioned.
					</p>
				</div>
			</section>

			<!-- Card 4 -->
			<section class="pt-[50px] px-[10px] lg:px-0">
				<div class="max-w-[1140px] mx-auto bg-[#FDECEC] rounded-[10px] p-[10px] md:p-[25px] font-helvetica text-[16px] text-black leading-[1.7em] space-y-4">
					<h4 class="font-helvetica font-bold text-[18px] text-black m-0">
						Registration of patient who is referred from other depts of PGI:
					</h4>
					<p class="m-0">
						You need to register your card for hematology referral from the registration desk on the given days and registration timings.
					</p>
					<p class="m-0">
						In an emergency, you can report to emergency medical OPD 24 hours a day in Nehru Hospital. However, the emergency is generally overcrowded, so register to emergency only if it is a true emergency.
					</p>
				</div>
			</section>

			<!-- Card 5 -->
			<section class="pt-[50px] pb-[80px] px-[10px] lg:px-0">
				<div class="max-w-[1140px] mx-auto bg-[#FDECEC] rounded-[10px] p-[10px] md:p-[25px] font-helvetica text-[16px] text-black leading-[1.7em] space-y-4">
					<h4 class="font-helvetica font-bold text-[18px] text-black m-0">
						Medical Oncology Clinic
					</h4>
					<div class="overflow-x-auto">
						<table class="pgi-table">
							<tbody>
								<tr>
									<td><b>Days</b></td>
									<td><b>Registration</b></td>
									<td><b>Room No</b></td>
								</tr>
								<tr>
									<td><b>Monday</b></td>
									<td><b>8-11 AM</b></td>
									<td><b>5024A</b></td>
								</tr>
								<tr>
									<td><b>Tuesday</b></td>
									<td><b>8-11 AM</b></td>
									<td><b>5024A</b></td>
								</tr>
								<tr>
									<td><b>Thursday</b></td>
									<td><b>8-11 AM</b></td>
									<td><b>502A</b></td>
								</tr>
								<tr>
									<td><b>Friday</b></td>
									<td><b>8-11 AM</b></td>
									<td><b>&nbsp;</b></td>
								</tr>
							</tbody>
						</table>
					</div>
					<p class="m-0 font-bold">
						Contact Room No 5024A for making medical oncology card directly with records
					</p>
				</div>
			</section>
		<?php endif; ?>
	</div>
	<?php
endwhile;

get_footer();
