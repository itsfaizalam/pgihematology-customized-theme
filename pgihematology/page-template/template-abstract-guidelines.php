<?php
/**
 * Template Name: Abstract Guidelines
 *
 * @package pgihematology
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();
	$title = get_the_title() ? get_the_title() : 'Abstract Guidelines';
	get_template_part( 'template-parts/page-title-band', null, array( 'title' => $title ) );
	?>
	<section class="bg-white py-[30px] px-[8px] md:py-[50px] md:px-[10px] lg:pt-[50px] lg:pb-[80px] lg:px-0">
		<div class="max-w-[1140px] mx-auto mt-0 lg:mt-[10px]">
			<div class="bg-[#FDECEC] rounded-[10px] py-[30px] px-[10px] pb-[50px] md:py-[50px] md:px-[25px] font-nunito text-[16px] text-black leading-[1.3em] lg:leading-[1.7em] space-y-6">
				<?php if ( pgihematology_has_editor_content() ) : ?>
					<?php the_content(); ?>
				<?php else : ?>
					<div class="space-y-3">
						<h4 class="font-nunito font-bold text-[15px] md:text-[16px] lg:text-[18px] text-black m-0">
							General information -
						</h4>
						<ul class="list-disc pl-6 m-0 space-y-2">
							<li>
								The oral/poster session is a forum for presenting research findings and must include at least some original new data not previously presented at a national or international meeting. The final decision will be of the scientific committee to decide on the type of presentation.
							</li>
							<li>
								All Abstracts are to be submitted online.
							</li>
							<li>
								The last date for abstract submission is <b>15<sup>th</sup> September 2023</b>.
							</li>
							<li>
								Accepted abstracts will be listed on the conference website by <b>16<sup>th</sup> September 2023</b>. Abstracts may be withdrawn by written communication via conference email <b>pgihemoncfest2023@gmail.com</b> by <b>15th September 2023.</b>
							</li>
							<li>
								The presenting author of an accepted abstract must register for the conference and is required to be physically present during the designated poster viewing period/oral presentation.
							</li>
							<li>
								The abstract will be reproduced in the conference brochure exactly as submitted and should be proofread before submission.
							</li>
						</ul>
					</div>

					<div class="space-y-3">
						<h4 class="font-nunito font-bold text-[15px] md:text-[16px] lg:text-[18px] text-black m-0">
							Abstract format guidelines -
						</h4>
						<ul class="list-disc pl-6 m-0 space-y-4">
							<li>
								Include one subspecialty from the following list according to the topic of your abstract:
								<ol class="list-decimal pl-6 mt-2 space-y-1">
									<li>Benign hematological disorders- clinical</li>
									<li>Benign hematological disorders- laboratory</li>
									<li>Malignant hematological disorders- clinical</li>
									<li>Malignant hematological disorders- laboratory</li>
								</ol>
							</li>
							<li>
								The abstract is restricted to a maximum of <b>300 words (excluding the title of the abstract, name of the author(s), and affiliation(s)).</b> It should include <b>Objectives, Methods, Results, and Conclusions</b>. The font type should be Arial, and the font size should be 11.
							</li>
							<li>
								Graphs/line art may be submitted with a maximum file size of 10 MB and a minimum of 300 dpi resolution. They are allowed in the following formats: PNG, GIF, and JPG.
								<ol class="list-decimal pl-6 mt-2 space-y-1">
									<li>Tables are allowed with a maximum size of 10 columns x 10 rows. Characters in the table will NOT count towards your 300-word count.</li>
									<li>The abstract may contain two (2) graphics.</li>
								</ol>
							</li>
						</ul>
					</div>

					<h4 class="font-nunito font-bold italic text-[15px] md:text-[16px] lg:text-[18px] text-[#FF0000] m-0">
						Note: Abstract submission has been closed now!
					</h4>
				<?php endif; ?>
			</div>
		</div>
	</section>
	<?php
endwhile;

get_footer();
