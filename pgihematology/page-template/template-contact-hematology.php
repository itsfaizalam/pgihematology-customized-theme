<?php
/**
 * Template Name: Contact - Hematology
 *
 * @package pgihematology
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();
	$title = get_the_title() ? get_the_title() : 'Contact Us<br> Department of Hematology';
	get_template_part( 'template-parts/page-title-band', null, array( 'title' => $title ) );
	?>
	<section class="bg-white py-[50px] px-[10px] lg:py-[80px] lg:px-0">
		<div class="max-w-[1140px] mx-auto">
			<?php if ( pgihematology_has_editor_content() ) : ?>
				<div class="bg-[#FDECEC] rounded-[10px] p-[25px] mb-10 font-nunito text-[#2D2D2D]">
					<?php the_content(); ?>
				</div>
			<?php endif; ?>

			<div class="pgi-contact-card max-w-[500px] mx-auto">
				<div class="mb-4 flex justify-center">
					<svg class="w-[45px] h-[45px] text-[#C43131]" viewBox="0 0 448 512" fill="currentColor" aria-hidden="true"><path d="M128 148v-40c0-6.6 5.4-12 12-12h40c6.6 0 12 5.4 12 12v40c0 6.6-5.4 12-12 12h-40c-6.6 0-12-5.4-12-12zm140 12h40c6.6 0 12-5.4 12-12v-40c0-6.6-5.4-12-12-12h-40c-6.6 0-12 5.4-12 12v40c0 6.6 5.4 12 12 12zm-128 96h40c6.6 0 12-5.4 12-12v-40c0-6.6-5.4-12-12-12h-40c-6.6 0-12 5.4-12 12v40c0 6.6 5.4 12 12 12zm128 0h40c6.6 0 12-5.4 12-12v-40c0-6.6-5.4-12-12-12h-40c-6.6 0-12 5.4-12 12v40c0 6.6 5.4 12 12 12zm-76 84v-40c0-6.6-5.4-12-12-12h-40c-6.6 0-12 5.4-12 12v40c0 6.6 5.4 12 12 12h40c6.6 0 12-5.4 12-12zm76 12h40c6.6 0 12-5.4 12-12v-40c0-6.6-5.4-12-12-12h-40c-6.6 0-12 5.4-12 12v40c0 6.6 5.4 12 12 12zm180 124v36H0v-36c0-6.6 5.4-12 12-12h19.5V24c0-13.3 10.7-24 24-24h337c13.3 0 24 10.7 24 24v440H436c6.6 0 12 5.4 12 12zM79.5 463H192v-67c0-6.6 5.4-12 12-12h40c6.6 0 12 5.4 12 12v67h112.5V49L80 48l-.5 415z"/></svg>
				</div>
				<h3 class="font-helvetica font-extrabold text-[18px] text-black mb-2 m-0">
					Office Address
				</h3>
				<p class="font-nunito font-semibold text-[15px] text-[#2D2D2D] leading-[1.6em] mb-5 m-0">
					Department of Hematology,<br>
					Room No. H-1, Research Block A, 5th Floor,<br>
					PGIMER, Chandigarh, India, PIN-160012.
				</p>

				<div class="flex justify-center pt-2">
					<a href="mailto:pgihematology@gmail.com" class="inline-flex items-center gap-2 font-nunito font-semibold text-[15px] text-black hover:text-[#8A0303] transition-colors">
						<svg class="w-[18px] h-[18px] text-[#C43131]" viewBox="0 0 448 512" fill="currentColor" aria-hidden="true"><path d="M400 32H48C21.49 32 0 53.49 0 80v352c0 26.51 21.49 48 48 48h352c26.51 0 48-21.49 48-48V80c0-26.51-21.49-48-48-48zM178.117 262.104C87.429 196.287 88.353 196.121 64 177.167V152c0-13.255 10.745-24 24-24h272c13.255 0 24 10.745 24 24v25.167c-24.371 18.969-23.434 19.124-114.117 84.938-10.5 7.655-31.392 26.12-45.883 25.894-14.503.218-35.367-18.227-45.883-25.895zM384 217.775V360c0 13.255-10.745 24-24 24H88c-13.255 0-24-10.745-24-24V217.775c13.958 10.794 33.329 25.236 95.303 70.214 14.162 10.341 37.975 32.145 64.694 32.01 26.887.134 51.037-22.041 64.72-32.025 61.958-44.965 81.325-59.406 95.283-70.199z"/></svg>
						<span>pgihematology@gmail.com</span>
					</a>
				</div>
			</div>
		</div>
	</section>
	<?php
endwhile;

get_footer();
