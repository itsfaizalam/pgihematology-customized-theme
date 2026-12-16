<?php
/**
 * Template Name: Contact - Main
 *
 * @package pgihematology
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();
	$title = get_the_title() ? get_the_title() : 'Contact Us';
	get_template_part( 'template-parts/page-title-band', null, array( 'title' => $title ) );
	?>
	<div class="bg-white py-[50px] px-[10px] lg:py-[70px] lg:px-0">
		<div class="max-w-[1140px] mx-auto space-y-14">
			<?php if ( pgihematology_has_editor_content() ) : ?>
				<div class="bg-[#FDECEC] rounded-[10px] p-[25px] font-nunito text-[#2D2D2D]">
					<?php the_content(); ?>
				</div>
			<?php endif; ?>

			<!-- Section 1: Department of Hematology -->
			<section class="text-center space-y-6">
				<h2 class="font-helvetica font-extrabold text-[22px] md:text-[26px] text-black m-0">
					Department of Hematology
				</h2>

				<div class="pgi-contact-card max-w-[500px] mx-auto space-y-4">
					<div class="flex justify-center">
						<svg class="w-[45px] h-[45px] text-[#C43131]" viewBox="0 0 448 512" fill="currentColor" aria-hidden="true"><path d="M128 148v-40c0-6.6 5.4-12 12-12h40c6.6 0 12 5.4 12 12v40c0 6.6-5.4 12-12 12h-40c-6.6 0-12-5.4-12-12zm140 12h40c6.6 0 12-5.4 12-12v-40c0-6.6-5.4-12-12-12h-40c-6.6 0-12 5.4-12 12v40c0 6.6 5.4 12 12 12zm-128 96h40c6.6 0 12-5.4 12-12v-40c0-6.6-5.4-12-12-12h-40c-6.6 0-12 5.4-12 12v40c0 6.6 5.4 12 12 12zm128 0h40c6.6 0 12-5.4 12-12v-40c0-6.6-5.4-12-12-12h-40c-6.6 0-12 5.4-12 12v40c0 6.6 5.4 12 12 12zm-76 84v-40c0-6.6-5.4-12-12-12h-40c-6.6 0-12 5.4-12 12v40c0 6.6 5.4 12 12 12h40c6.6 0 12-5.4 12-12zm76 12h40c6.6 0 12-5.4 12-12v-40c0-6.6-5.4-12-12-12h-40c-6.6 0-12 5.4-12 12v40c0 6.6 5.4 12 12 12zm180 124v36H0v-36c0-6.6 5.4-12 12-12h19.5V24c0-13.3 10.7-24 24-24h337c13.3 0 24 10.7 24 24v440H436c6.6 0 12 5.4 12 12zM79.5 463H192v-67c0-6.6 5.4-12 12-12h40c6.6 0 12 5.4 12 12v67h112.5V49L80 48l-.5 415z"/></svg>
					</div>
					<h3 class="font-helvetica font-extrabold text-[18px] text-black m-0">
						Office Address
					</h3>
					<p class="font-nunito font-semibold text-[15px] text-[#2D2D2D] leading-[1.6em] m-0">
						Department of Hematology,<br>
						Room No. H-1, Research Block A, 5th Floor,<br>
						PGIMER, Chandigarh, India, PIN-160012.
					</p>
					<div class="pt-1 flex justify-center">
						<a href="mailto:pgihematology@gmail.com" class="inline-flex items-center gap-2 font-nunito font-semibold text-[15px] text-black hover:text-[#8A0303] transition-colors">
							<svg class="w-[18px] h-[18px] text-[#C43131]" viewBox="0 0 448 512" fill="currentColor" aria-hidden="true"><path d="M400 32H48C21.49 32 0 53.49 0 80v352c0 26.51 21.49 48 48 48h352c26.51 0 48-21.49 48-48V80c0-26.51-21.49-48-48-48zM178.117 262.104C87.429 196.287 88.353 196.121 64 177.167V152c0-13.255 10.745-24 24-24h272c13.255 0 24 10.745 24 24v25.167c-24.371 18.969-23.434 19.124-114.117 84.938-10.5 7.655-31.392 26.12-45.883 25.894-14.503.218-35.367-18.227-45.883-25.895zM384 217.775V360c0 13.255-10.745 24-24 24H88c-13.255 0-24-10.745-24-24V217.775c13.958 10.794 33.329 25.236 95.303 70.214 14.162 10.341 37.975 32.145 64.694 32.01 26.887.134 51.037-22.041 64.72-32.025 61.958-44.965 81.325-59.406 95.283-70.199z"/></svg>
							<span>pgihematology@gmail.com</span>
						</a>
					</div>
				</div>

				<div>
					<a
						href="<?php echo esc_url( home_url( '/contact/contact-department-of-hematology/' ) ); ?>"
						class="inline-block bg-[#8A0303] hover:bg-[#C43131] text-white font-nunito font-semibold text-[15px] px-6 py-3 rounded-[4px] transition-colors"
					>
						Department of Hematology
					</a>
				</div>
			</section>

			<!-- Section 2: Department of Clinical Hematology & Medical Oncology -->
			<section class="text-center space-y-6">
				<h2 class="font-helvetica font-extrabold text-[22px] md:text-[26px] text-black m-0">
					Department of Clinical Hematology &amp; Medical Oncology
				</h2>

				<div class="pgi-contact-card max-w-[1000px] mx-auto space-y-6">
					<div>
						<div class="mb-4 flex justify-center">
							<svg class="w-[45px] h-[45px] text-[#C43131]" viewBox="0 0 448 512" fill="currentColor" aria-hidden="true"><path d="M128 148v-40c0-6.6 5.4-12 12-12h40c6.6 0 12 5.4 12 12v40c0 6.6-5.4 12-12 12h-40c-6.6 0-12-5.4-12-12zm140 12h40c6.6 0 12-5.4 12-12v-40c0-6.6-5.4-12-12-12h-40c-6.6 0-12 5.4-12 12v40c0 6.6 5.4 12 12 12zm-128 96h40c6.6 0 12-5.4 12-12v-40c0-6.6-5.4-12-12-12h-40c-6.6 0-12 5.4-12 12v40c0 6.6 5.4 12 12 12zm128 0h40c6.6 0 12-5.4 12-12v-40c0-6.6-5.4-12-12-12h-40c-6.6 0-12 5.4-12 12v40c0 6.6 5.4 12 12 12zm-76 84v-40c0-6.6-5.4-12-12-12h-40c-6.6 0-12 5.4-12 12v40c0 6.6 5.4 12 12 12h40c6.6 0 12-5.4 12-12zm76 12h40c6.6 0 12-5.4 12-12v-40c0-6.6-5.4-12-12-12h-40c-6.6 0-12 5.4-12 12v40c0 6.6 5.4 12 12 12zm180 124v36H0v-36c0-6.6 5.4-12 12-12h19.5V24c0-13.3 10.7-24 24-24h337c13.3 0 24 10.7 24 24v440H436c6.6 0 12 5.4 12 12zM79.5 463H192v-67c0-6.6 5.4-12 12-12h40c6.6 0 12 5.4 12 12v67h112.5V49L80 48l-.5 415z"/></svg>
						</div>
						<h3 class="font-helvetica font-extrabold text-[18px] text-black mb-2 m-0">
							Office Address
						</h3>
						<p class="font-nunito font-semibold text-[15px] text-[#2D2D2D] leading-[1.6em] m-0">
							Department of Clinical Hematology and Medical Oncology,<br>
							Room No 8, 4th Level, F Block, Nehru Hospital,<br>
							PGIMER, Chandigarh, India. PIN-160012
						</p>
					</div>

					<div class="flex flex-wrap items-center justify-center gap-x-6 gap-y-2 text-[14px] font-nunito font-semibold text-black">
						<a href="tel:+911722756680" class="inline-flex items-center gap-1.5 hover:text-[#8A0303] transition-colors">
							<svg class="w-[16px] h-[16px] text-[#C43131]" viewBox="0 0 448 512" fill="currentColor" aria-hidden="true"><path d="M400 32H48A48 48 0 0 0 0 80v352a48 48 0 0 0 48 48h352a48 48 0 0 0 48-48V80a48 48 0 0 0-48-48zm-16.39 307.37l-15 65A15 15 0 0 1 354 416C194 416 64 286.29 64 126a15.7 15.7 0 0 1 11.63-14.61l65-15A18.23 18.23 0 0 1 144 96a16.27 16.27 0 0 1 13.79 9.09l30 70A17.9 17.9 0 0 1 189 181a17 17 0 0 1-5.5 11.61l-37.89 31a231.91 231.91 0 0 0 110.78 110.78l31-37.89A17 17 0 0 1 299 291a17.85 17.85 0 0 1 5.91 1.21l70 30A16.25 16.25 0 0 1 384 336a17.41 17.41 0 0 1-.39 3.37z"/></svg>
							<span>Tel: +91-172-2756680</span>
						</a>
						<a href="tel:+911722756671" class="inline-flex items-center gap-1.5 hover:text-[#8A0303] transition-colors">
							<svg class="w-[16px] h-[16px] text-[#C43131]" viewBox="0 0 448 512" fill="currentColor" aria-hidden="true"><path d="M400 32H48A48 48 0 0 0 0 80v352a48 48 0 0 0 48 48h352a48 48 0 0 0 48-48V80a48 48 0 0 0-48-48zm-16.39 307.37l-15 65A15 15 0 0 1 354 416C194 416 64 286.29 64 126a15.7 15.7 0 0 1 11.63-14.61l65-15A18.23 18.23 0 0 1 144 96a16.27 16.27 0 0 1 13.79 9.09l30 70A17.9 17.9 0 0 1 189 181a17 17 0 0 1-5.5 11.61l-37.89 31a231.91 231.91 0 0 0 110.78 110.78l31-37.89A17 17 0 0 1 299 291a17.85 17.85 0 0 1 5.91 1.21l70 30A16.25 16.25 0 0 1 384 336a17.41 17.41 0 0 1-.39 3.37z"/></svg>
							<span>Tel: +91-172-2756671</span>
						</a>
						<a href="tel:+911722744401" class="inline-flex items-center gap-1.5 hover:text-[#8A0303] transition-colors">
							<svg class="w-[16px] h-[16px] text-[#C43131]" viewBox="0 0 512 512" fill="currentColor" aria-hidden="true"><path d="M480 160V77.25a32 32 0 0 0-9.38-22.63L425.37 9.37A32 32 0 0 0 402.75 0H160a32 32 0 0 0-32 32v448a32 32 0 0 0 32 32h320a32 32 0 0 0 32-32V192a32 32 0 0 0-32-32zM288 432a16 16 0 0 1-16 16h-32a16 16 0 0 1-16-16v-32a16 16 0 0 1 16-16h32a16 16 0 0 1 16 16zm0-128a16 16 0 0 1-16 16h-32a16 16 0 0 1-16-16v-32a16 16 0 0 1 16-16h32a16 16 0 0 1 16 16zm128 128a16 16 0 0 1-16 16h-32a16 16 0 0 1-16-16v-32a16 16 0 0 1 16-16h32a16 16 0 0 1 16 16zm0-128a16 16 0 0 1-16 16h-32a16 16 0 0 1-16-16v-32a16 16 0 0 1 16-16h32a16 16 0 0 1 16 16zm0-112H192V64h160v48a16 16 0 0 0 16 16h48zM64 128H32a32 32 0 0 0-32 32v320a32 32 0 0 0 32 32h32a32 32 0 0 0 32-32V160a32 32 0 0 0-32-32z"/></svg>
							<span>Fax: +91-172-2744401</span>
						</a>
						<a href="tel:+911722745078" class="inline-flex items-center gap-1.5 hover:text-[#8A0303] transition-colors">
							<svg class="w-[16px] h-[16px] text-[#C43131]" viewBox="0 0 512 512" fill="currentColor" aria-hidden="true"><path d="M480 160V77.25a32 32 0 0 0-9.38-22.63L425.37 9.37A32 32 0 0 0 402.75 0H160a32 32 0 0 0-32 32v448a32 32 0 0 0 32 32h320a32 32 0 0 0 32-32V192a32 32 0 0 0-32-32zM288 432a16 16 0 0 1-16 16h-32a16 16 0 0 1-16-16v-32a16 16 0 0 1 16-16h32a16 16 0 0 1 16 16zm0-128a16 16 0 0 1-16 16h-32a16 16 0 0 1-16-16v-32a16 16 0 0 1 16-16h32a16 16 0 0 1 16 16zm128 128a16 16 0 0 1-16 16h-32a16 16 0 0 1-16-16v-32a16 16 0 0 1 16-16h32a16 16 0 0 1 16 16zm0-128a16 16 0 0 1-16 16h-32a16 16 0 0 1-16-16v-32a16 16 0 0 1 16-16h32a16 16 0 0 1 16 16zm0-112H192V64h160v48a16 16 0 0 0 16 16h48zM64 128H32a32 32 0 0 0-32 32v320a32 32 0 0 0 32 32h32a32 32 0 0 0 32-32V160a32 32 0 0 0-32-32z"/></svg>
							<span>Fax: +91-172-2745078</span>
						</a>
					</div>

					<div class="grid grid-cols-1 md:grid-cols-3 gap-6 pt-4 border-t border-[#8A0303]/20">
						<div>
							<div class="mb-2 flex justify-center">
								<svg class="w-[26px] h-[26px] text-[#C43131]" viewBox="0 0 512 512" fill="currentColor" aria-hidden="true"><path d="M176 216h160c8.84 0 16-7.16 16-16v-16c0-8.84-7.16-16-16-16H176c-8.84 0-16 7.16-16 16v16c0 8.84 7.16 16 16 16zm-16 80c0 8.84 7.16 16 16 16h160c8.84 0 16-7.16 16-16v-16c0-8.84-7.16-16-16-16H176c-8.84 0-16 7.16-16 16v16zm96 121.13c-16.42 0-32.84-5.06-46.86-15.19L0 250.86V464c0 26.51 21.49 48 48 48h416c26.51 0 48-21.49 48-48V250.86L302.86 401.94c-14.02 10.12-30.44 15.19-46.86 15.19zm237.61-254.18c-8.85-6.94-17.24-13.47-29.61-22.81V96c0-26.51-21.49-48-48-48h-77.55c-3.04-2.2-5.87-4.26-9.04-6.56C312.6 29.17 279.2-.35 256 0c-23.2-.35-56.59 29.17-73.41 41.44-3.17 2.3-6 4.36-9.04 6.56H96c-26.51 0-48 21.49-48 48v44.14c-12.37 9.33-20.76 15.87-29.61 22.81A47.995 47.995 0 0 0 0 200.72v10.65l96 69.35V96h320v184.72l96-69.35v-10.65c0-14.74-6.78-28.67-18.39-37.77z"/></svg>
							</div>
							<h4 class="font-helvetica font-bold text-[16px] text-black mb-1 m-0">
								<a href="mailto:pgichemohelp@gmail.com" class="hover:text-[#8A0303]">pgichemohelp@gmail.com</a>
							</h4>
							<p class="font-nunito text-[14px] text-[#2D2D2D] leading-[1.5em] m-0">
								For patients who are getting treatment from the department or any new patients for any treatment query and follow up.
							</p>
						</div>

						<div>
							<div class="mb-2 flex justify-center">
								<svg class="w-[26px] h-[26px] text-[#C43131]" viewBox="0 0 512 512" fill="currentColor" aria-hidden="true"><path d="M176 216h160c8.84 0 16-7.16 16-16v-16c0-8.84-7.16-16-16-16H176c-8.84 0-16 7.16-16 16v16c0 8.84 7.16 16 16 16zm-16 80c0 8.84 7.16 16 16 16h160c8.84 0 16-7.16 16-16v-16c0-8.84-7.16-16-16-16H176c-8.84 0-16 7.16-16 16v16zm96 121.13c-16.42 0-32.84-5.06-46.86-15.19L0 250.86V464c0 26.51 21.49 48 48 48h416c26.51 0 48-21.49 48-48V250.86L302.86 401.94c-14.02 10.12-30.44 15.19-46.86 15.19zm237.61-254.18c-8.85-6.94-17.24-13.47-29.61-22.81V96c0-26.51-21.49-48-48-48h-77.55c-3.04-2.2-5.87-4.26-9.04-6.56C312.6 29.17 279.2-.35 256 0c-23.2-.35-56.59 29.17-73.41 41.44-3.17 2.3-6 4.36-9.04 6.56H96c-26.51 0-48 21.49-48 48v44.14c-12.37 9.33-20.76 15.87-29.61 22.81A47.995 47.995 0 0 0 0 200.72v10.65l96 69.35V96h320v184.72l96-69.35v-10.65c0-14.74-6.78-28.67-18.39-37.77z"/></svg>
							</div>
							<h4 class="font-helvetica font-bold text-[16px] text-black mb-1 m-0">
								<a href="mailto:myeloma.pgihelp@gmail.com" class="hover:text-[#8A0303]">myeloma.pgihelp@gmail.com</a>
							</h4>
							<p class="font-nunito text-[14px] text-[#2D2D2D] leading-[1.5em] m-0">
								This email is specifically for patients suffering from multiple myeloma ( a form of bone cancer)
							</p>
						</div>

						<div>
							<div class="mb-2 flex justify-center">
								<svg class="w-[26px] h-[26px] text-[#C43131]" viewBox="0 0 512 512" fill="currentColor" aria-hidden="true"><path d="M176 216h160c8.84 0 16-7.16 16-16v-16c0-8.84-7.16-16-16-16H176c-8.84 0-16 7.16-16 16v16c0 8.84 7.16 16 16 16zm-16 80c0 8.84 7.16 16 16 16h160c8.84 0 16-7.16 16-16v-16c0-8.84-7.16-16-16-16H176c-8.84 0-16 7.16-16 16v16zm96 121.13c-16.42 0-32.84-5.06-46.86-15.19L0 250.86V464c0 26.51 21.49 48 48 48h416c26.51 0 48-21.49 48-48V250.86L302.86 401.94c-14.02 10.12-30.44 15.19-46.86 15.19zm237.61-254.18c-8.85-6.94-17.24-13.47-29.61-22.81V96c0-26.51-21.49-48-48-48h-77.55c-3.04-2.2-5.87-4.26-9.04-6.56C312.6 29.17 279.2-.35 256 0c-23.2-.35-56.59 29.17-73.41 41.44-3.17 2.3-6 4.36-9.04 6.56H96c-26.51 0-48 21.49-48 48v44.14c-12.37 9.33-20.76 15.87-29.61 22.81A47.995 47.995 0 0 0 0 200.72v10.65l96 69.35V96h320v184.72l96-69.35v-10.65c0-14.74-6.78-28.67-18.39-37.77z"/></svg>
							</div>
							<h4 class="font-helvetica font-bold text-[16px] text-black mb-1 m-0">
								<a href="mailto:bmtpgimer@gmail.com" class="hover:text-[#8A0303]">bmtpgimer@gmail.com</a>
							</h4>
							<p class="font-nunito text-[14px] text-[#2D2D2D] leading-[1.5em] m-0">
								This email is specifically for patients who had their bone marrow transplant or waiting for a transplant
							</p>
						</div>
					</div>
				</div>

				<div>
					<a
						href="<?php echo esc_url( home_url( '/contact/contact-department-of-clinical-hematology-and-medical-oncology/' ) ); ?>"
						class="inline-block bg-[#8A0303] hover:bg-[#C43131] text-white font-nunito font-semibold text-[15px] px-6 py-3 rounded-[4px] transition-colors"
					>
						Department of Clinical Hematology &amp; Medical Oncology
					</a>
				</div>
			</section>
		</div>
	</div>
	<?php
endwhile;

get_footer();
