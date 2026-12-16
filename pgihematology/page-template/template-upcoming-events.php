<?php
/**
 * Template Name: Upcoming Events
 *
 * @package pgihematology
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$event_bg = get_theme_mod( 'pgi_event_banner_bg' ) ? get_theme_mod( 'pgi_event_banner_bg' ) : 'https://pgihematology.com/wp-content/uploads/2023/05/event-banner-raw.webp';
$pgi_logo = get_theme_mod( 'pgi_custom_logo_url' ) ? get_theme_mod( 'pgi_custom_logo_url' ) : 'https://pgihematology.com/wp-content/uploads/2023/05/mod-PGI-1.png';
$chd_logo = get_theme_mod( 'pgi_chandigarh_logo' ) ? get_theme_mod( 'pgi_chandigarh_logo' ) : 'https://pgihematology.com/wp-content/uploads/2023/05/chandigarh-logo.png';

$faqs = array(
	array(
		'q' => 'What is Abstract submission?',
		'a' => '<p class="m-0">Abstract submission is the process of submitting a summary or brief overview of a research study, project, or paper to a conference, journal, or academic event. The abstract typically includes the main objectives, methods, results, and conclusions of the work. It allows researchers to present their findings and ideas to a broader audience and enables conference organizers or journal editors to evaluate and select the most relevant and high-quality contributions for presentation or publication.</p>',
	),
	array(
		'q' => 'How can we submit our Abstract',
		'a' => '<p class="m-0 mb-2">Go to this <a href="' . esc_url( home_url( '/abstract-guidelines/' ) ) . '" class="text-[#8A0303] underline">URL</a> to access all the details and guidelines for submitting the abstract.</p><p class="m-0"><em><strong>Note:</strong> Abstract submission has been closed now!</em></p>',
	),
	array(
		'q' => 'Where do we find the Information and Guideline to submit our Abstract form?',
		'a' => '<p class="m-0">Here is the <a href="' . esc_url( home_url( '/abstract-guidelines/' ) ) . '" class="text-[#8A0303] underline">URL</a> for all details and guideline to submit the Abstract</p>',
	),
	array(
		'q' => 'How can we register for upcoming event PGI-HEM-ONC FEST 2023?',
		'a' => '<p class="m-0">You can easily register for our upcoming event, PGI-HEM-ONC FEST 2023, by clicking <a href="#reg-form" class="text-[#8A0303] underline">here</a> and scrolling to the section called <strong>&#8216;Conference Registration Form&#8217;</strong>.</p>',
	),
	array(
		'q' => 'How much amount we have to pay for event registration?',
		'a' => '<ul class="list-disc pl-5 m-0 mb-2 space-y-1"><li>Workshop &#8211; Rs.3000/-</li><li>Before 31st august 2023: Conference &#8211; Rs.1000/- for students, and Rs. 2000 for other delegates.</li><li>After 31st August 2023: Conference &#8211; Rs.1500/- for students, and Rs.3000/- for other delegates.</li></ul><p class="m-0">If you want to know more about upcoming event <a href="https://pgihematology.com/wp-content/uploads/2023/04/PGI-HemOncFest-2023.pdf" target="_blank" rel="noopener" class="text-[#8A0303] underline">click here</a>.</p>',
	),
	array(
		'q' => 'How can we do payment for this upcoming event?',
		'a' => '<p class="m-0">You can do payment through direct transaction to the given account number or can send with scan and pay option with UPI QR code which is motioned <a href="#payment" class="text-[#8A0303] underline">above</a>.</p>',
	),
);

get_header();

while ( have_posts() ) :
	the_post();
	?>
	<!-- Section 1: Event Hero Banner -->
	<section
		class="relative w-full py-[50px] px-[15px] md:py-[70px] overflow-hidden bg-[#1e0303]"
		style="background-image: url('<?php echo esc_url( $event_bg ); ?>'); background-size: cover; background-position: center;"
	>
		<div class="absolute inset-0 bg-black/[0.46]"></div>
		<div class="relative z-10 max-w-[1140px] mx-auto space-y-6">
			<!-- Top row: Event title + PGI Logo -->
			<div class="flex flex-col-reverse md:flex-row items-center justify-between gap-6">
				<div class="w-full md:w-3/4 text-center md:text-left space-y-2">
					<h1 class="font-goldman font-bold text-[26px] sm:text-[34px] md:text-[40px] text-white leading-[1.2] m-0">
						PGI-HEM-ONC FEST 2023 CHANDIGARH
					</h1>
					<h2 class="font-goldman font-bold text-[20px] md:text-[28px] text-[#FFB8B8] leading-[1.3] m-0">
						Celebrating Hematology Learning
					</h2>
				</div>
				<div class="w-full md:w-1/4 flex justify-center md:justify-end">
					<img src="<?php echo esc_url( $pgi_logo ); ?>" alt="PGIMER Logo" class="w-[100px] h-[100px] md:w-[145px] md:h-[145px] object-contain">
				</div>
			</div>

			<!-- Bottom row: Organised by + Chandigarh Logo -->
			<div class="flex flex-col-reverse md:flex-row items-center justify-between gap-6">
				<div class="w-full md:w-3/4 text-center md:text-left space-y-1">
					<p class="font-nunito text-[15px] text-white m-0">Organised by -</p>
					<h3 class="font-helvetica font-extrabold text-[18px] md:text-[24px] text-white leading-[1.35] m-0">
						Department of Hematology<br>
						and<br>
						Department of Clinical Hematology &amp; Medical Oncology
					</h3>
				</div>
				<div class="w-full md:w-1/4 flex justify-center md:justify-end">
					<img src="<?php echo esc_url( $chd_logo ); ?>" alt="Chandigarh Emblem" class="w-[100px] h-[100px] md:w-[145px] md:h-[145px] object-contain">
				</div>
			</div>

			<p class="font-nunito font-semibold text-[16px] text-[#FFB8B8] text-center md:text-left m-0">
				22nd - 24th September 2023, Venue - PGIMER, Chandigarh
			</p>
		</div>
	</section>

	<!-- Section 2: 6-Column Gradient Strip -->
	<section class="bg-white px-[10px] py-[30px] lg:py-[40px] lg:px-0">
		<div
			class="max-w-[1140px] mx-auto rounded-[15px] p-[20px] md:p-[25px] text-white"
			style="background-image: linear-gradient(171deg, #C43131 0%, #8A0303 100%);"
		>
			<div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 xl:grid-cols-6 gap-3">
				<div class="border border-white/80 rounded-[8px] p-4 text-center flex flex-col items-center justify-start">
					<svg class="w-[26px] h-[26px] text-white mb-2" viewBox="0 0 512 512" fill="currentColor" aria-hidden="true"><path d="M383.88,287.82l64-192H338.47a70.2,70.2,0,0,1-66.59-48,70.21,70.21,0,0,0-66.6-48H63.88l64,288Zm-384,192a32,32,0,0,0,32,32h448a32,32,0,0,0,32-32v-64H-.12Zm480-256H438.94l-21.33,64h14.27a16,16,0,0,1,0,32h-352a16,16,0,1,1,0-32H95.09l-14.22-64h-49a32,32,0,0,0-32,32v128h512v-128A32,32,0,0,0,479.88,223.82Z"/></svg>
					<h3 class="font-helvetica font-bold text-[15px] text-white mb-1 m-0">Abstract Submission</h3>
					<p class="font-nunito text-[13px] text-white/95 leading-[1.4em] m-0">
						Last Date for Abstract Submission 15th September 2023
					</p>
				</div>

				<div class="border border-white/80 rounded-[8px] p-4 text-center flex flex-col items-center justify-start">
					<svg class="w-[26px] h-[26px] text-white mb-2" viewBox="0 0 448 512" fill="currentColor" aria-hidden="true"><path d="M400 64h-48V12c0-6.627-5.373-12-12-12h-40c-6.627 0-12 5.373-12 12v52H160V12c0-6.627-5.373-12-12-12h-40c-6.627 0-12 5.373-12 12v52H48C21.49 64 0 85.49 0 112v352c0 26.51 21.49 48 48 48h352c26.51 0 48-21.49 48-48V112c0-26.51-21.49-48-48-48zm-6 400H54a6 6 0 0 1-6-6V160h352v298a6 6 0 0 1-6 6zm-52.849-200.65L198.842 404.519c-4.705 4.667-12.303 4.637-16.971-.068l-75.091-75.699c-4.667-4.705-4.637-12.303.068-16.971l22.719-22.536c4.705-4.667 12.303-4.637 16.97.069l44.104 44.461 111.072-110.181c4.705-4.667 12.303-4.637 16.971.068l22.536 22.718c4.667 4.705 4.636 12.303-.069 16.97z"/></svg>
					<h3 class="font-helvetica font-bold text-[15px] text-white mb-1 m-0">Scientific Program</h3>
					<p class="font-nunito text-[13px] text-white/95 leading-[1.4em] m-0">
						<a href="https://pgihematology.com/wp-content/uploads/2023/09/Scientific-Program.pdf" target="_blank" rel="noopener" class="text-white underline hover:text-[#FFB8B8]">
							PGI-HEM-ONC FEST 2023
						</a>
					</p>
				</div>

				<div class="border border-white/80 rounded-[8px] p-4 text-center flex flex-col items-center justify-start">
					<svg class="w-[26px] h-[26px] text-white mb-2" viewBox="0 0 384 512" fill="currentColor" aria-hidden="true"><path d="M288 256H96v64h192v-64zm89-151L279.1 7c-4.5-4.5-10.6-7-17-7H256v128h128v-6.1c0-6.3-2.5-12.4-7-16.9zm-153 31V0H24C10.7 0 0 10.7 0 24v464c0 13.3 10.7 24 24 24h336c13.3 0 24-10.7 24-24V160H248c-13.2 0-24-10.8-24-24zM64 72c0-4.42 3.58-8 8-8h80c4.42 0 8 3.58 8 8v16c0 4.42-3.58 8-8 8H72c-4.42 0-8-3.58-8-8V72zm0 64c0-4.42 3.58-8 8-8h80c4.42 0 8 3.58 8 8v16c0 4.42-3.58 8-8 8H72c-4.42 0-8-3.58-8-8v-16zm256 304c0 4.42-3.58 8-8 8h-80c-4.42 0-8-3.58-8-8v-16c0-4.42 3.58-8 8-8h80c4.42 0 8 3.58 8 8v16zm0-200v96c0 8.84-7.16 16-16 16H80c-8.84 0-16-7.16-16-16v-96c0-8.84 7.16-16 16-16h224c8.84 0 16 7.16 16 16z"/></svg>
					<h3 class="font-helvetica font-bold text-[15px] text-white mb-1 m-0">Nursing Workshop in Hematologic-oncology care</h3>
					<p class="font-nunito text-[13px] text-white/95 leading-[1.4em] m-0">
						<a href="https://pgihematology.com/wp-content/uploads/2023/08/PHF-Brochure.pdf" target="_blank" rel="noopener" class="text-white underline hover:text-[#FFB8B8]">
							Download Brochure
						</a>
					</p>
				</div>

				<div class="border border-white/80 rounded-[8px] p-4 text-center flex flex-col items-center justify-start">
					<svg class="w-[26px] h-[26px] text-white mb-2" viewBox="0 0 448 512" fill="currentColor" aria-hidden="true"><path d="M148 288h-40c-6.6 0-12-5.4-12-12v-40c0-6.6 5.4-12 12-12h40c6.6 0 12 5.4 12 12v40c0 6.6-5.4 12-12 12zm108-12v-40c0-6.6-5.4-12-12-12h-40c-6.6 0-12 5.4-12 12v40c0 6.6 5.4 12 12 12h40c6.6 0 12-5.4 12-12zm96 0v-40c0-6.6-5.4-12-12-12h-40c-6.6 0-12 5.4-12 12v40c0 6.6 5.4 12 12 12h40c6.6 0 12-5.4 12-12zm-96 96v-40c0-6.6-5.4-12-12-12h-40c-6.6 0-12 5.4-12 12v40c0 6.6 5.4 12 12 12h40c6.6 0 12-5.4 12-12zm-96 0v-40c0-6.6-5.4-12-12-12h-40c-6.6 0-12 5.4-12 12v40c0 6.6 5.4 12 12 12h40c6.6 0 12-5.4 12-12zm192 0v-40c0-6.6-5.4-12-12-12h-40c-6.6 0-12 5.4-12 12v40c0 6.6 5.4 12 12 12h40c6.6 0 12-5.4 12-12zm96-260v352c0 26.5-21.5 48-48 48H48c-26.5 0-48-21.5-48-48V112c0-26.5 21.5-48 48-48h48V12c0-6.6 5.4-12 12-12h40c6.6 0 12 5.4 12 12v52h128V12c0-6.6 5.4-12 12-12h40c6.6 0 12 5.4 12 12v52h48c26.5 0 48 21.5 48 48zm-48 346V160H48v298c0 3.3 2.7 6 6 6h340c3.3 0 6-2.7 6-6z"/></svg>
					<h3 class="font-helvetica font-bold text-[15px] text-white mb-1 m-0">Event Date</h3>
					<p class="font-nunito text-[13px] text-white/95 leading-[1.4em] m-0">
						Preconference workshops- 21st September 2023<br>
						22nd - 24th September 2023
					</p>
				</div>

				<div class="border border-white/80 rounded-[8px] p-4 text-center flex flex-col items-center justify-start">
					<svg class="w-[26px] h-[26px] text-white mb-2" viewBox="0 0 384 512" fill="currentColor" aria-hidden="true"><path d="M288 248v28c0 6.6-5.4 12-12 12H108c-6.6 0-12-5.4-12-12v-28c0-6.6 5.4-12 12-12h168c6.6 0 12 5.4 12 12zm-12 72H108c-6.6 0-12 5.4-12 12v28c0 6.6 5.4 12 12 12h168c6.6 0 12-5.4 12-12v-28c0-6.6-5.4-12-12-12zm108-188.1V464c0 26.5-21.5 48-48 48H48c-26.5 0-48-21.5-48-48V48C0 21.5 21.5 0 48 0h204.1C264.8 0 277 5.1 286 14.1L369.9 98c9 8.9 14.1 21.2 14.1 33.9zm-128-80V128h76.1L256 51.9zM336 464V176H232c-13.3 0-24-10.7-24-24V48H48v416h288z"/></svg>
					<h3 class="font-helvetica font-bold text-[15px] text-white mb-1 m-0">Trade Brochure</h3>
					<p class="font-nunito text-[13px] text-white/95 leading-[1.4em] m-0">
						<a href="https://pgihematology.com/wp-content/uploads/2023/06/Trade-Brochure-1to7-Page.pdf" target="_blank" rel="noopener" class="text-white underline hover:text-[#FFB8B8]">
							Click here to download Trade Brochure
						</a>
					</p>
				</div>

				<div class="border border-white/80 rounded-[8px] p-4 text-center flex flex-col items-center justify-start">
					<svg class="w-[26px] h-[26px] text-white mb-2" viewBox="0 0 384 512" fill="currentColor" aria-hidden="true"><path d="M172.268 501.67C26.97 291.031 0 269.413 0 192 0 85.961 85.961 0 192 0s192 85.961 192 192c0 77.413-26.97 99.031-172.268 309.67-9.535 13.774-29.93 13.773-39.464 0zM192 272c44.183 0 80-35.817 80-80s-35.817-80-80-80-80 35.817-80 80 35.817 80 80 80z"/></svg>
					<h3 class="font-helvetica font-bold text-[15px] text-white mb-1 m-0">Venue</h3>
					<p class="font-nunito text-[13px] text-white/95 leading-[1.4em] m-0">
						Postgraduate Institute of Medical Education and Research, Chandigarh
					</p>
				</div>
			</div>
		</div>
	</section>

	<!-- Section 3: 3 Feature Cards -->
	<section class="bg-[#F8F8F8] py-[40px] px-[10px] lg:px-0">
		<div class="max-w-[1140px] mx-auto grid grid-cols-1 md:grid-cols-3 gap-[20px]">
			<div class="pgi-event-card flex flex-col justify-between bg-white">
				<div>
					<img src="https://pgihematology.com/wp-content/uploads/2023/05/Abstract-Submission-2.png" alt="Abstract Submission" class="w-full h-auto rounded-[6px] mb-4" loading="lazy">
					<h3 class="font-helvetica font-extrabold text-[20px] text-black mb-2 m-0">Abstract Submission</h3>
					<p class="font-nunito text-[15px] text-[#2D2D2D] leading-[1.6em] mb-3 m-0">
						Last date for Abstract Submission is 15th September 2023. To know other General information and guidelines click below.
					</p>
					<h4 class="font-nunito italic font-bold text-[15px] text-[#8A0303] mb-4 m-0">
						Abstract submission has been closed now!
					</h4>
				</div>
				<div>
					<a href="<?php echo esc_url( home_url( '/abstract-guidelines/' ) ); ?>" class="inline-flex items-center gap-2 bg-[#8A0303] hover:bg-[#C43131] text-white font-nunito font-semibold text-[15px] px-5 py-2.5 rounded-[4px] transition-colors">
						<span>Click Here</span>
						<span aria-hidden="true">&rarr;</span>
					</a>
				</div>
			</div>

			<div class="pgi-event-card flex flex-col justify-between bg-white">
				<div>
					<img src="https://pgihematology.com/wp-content/uploads/2023/05/Registration.png" alt="Registration" class="w-full h-auto rounded-[6px] mb-4" loading="lazy">
					<h3 class="font-helvetica font-extrabold text-[20px] text-black mb-2 m-0">Registration</h3>
					<p class="font-nunito text-[15px] text-[#2D2D2D] leading-[1.6em] mb-3 m-0">
						Registration for Upcoming event PG-HEM-ONC FEST 2023. To know details about event just <a href="#event-details" class="text-[#8A0303] underline">click here</a>.
					</p>
					<h4 class="font-nunito italic font-bold text-[15px] text-[#8A0303] mb-4 m-0">
						Registrations for Nursing Workshop are closed now!
					</h4>
				</div>
				<div>
					<a href="#reg-form" class="inline-flex items-center gap-2 bg-[#8A0303] hover:bg-[#C43131] text-white font-nunito font-semibold text-[15px] px-5 py-2.5 rounded-[4px] transition-colors">
						<span>Register Now</span>
						<span aria-hidden="true">&rarr;</span>
					</a>
				</div>
			</div>

			<div class="pgi-event-card flex flex-col justify-between bg-white">
				<div>
					<img src="https://pgihematology.com/wp-content/uploads/2023/05/FAQs.png" alt="FAQ's" class="w-full h-auto rounded-[6px] mb-4" loading="lazy">
					<h3 class="font-helvetica font-extrabold text-[20px] text-black mb-2 m-0">FAQ&#8217;s</h3>
					<p class="font-nunito text-[15px] text-[#2D2D2D] leading-[1.6em] mb-4 m-0">
						Frequently Ask Questions for Abstract submission and Registration for upcoming event.
					</p>
				</div>
				<div>
					<a href="#faqs" class="inline-flex items-center gap-2 bg-[#8A0303] hover:bg-[#C43131] text-white font-nunito font-semibold text-[15px] px-5 py-2.5 rounded-[4px] transition-colors">
						<span>Explore FAQ&#8217;s</span>
						<span aria-hidden="true">&rarr;</span>
					</a>
				</div>
			</div>
		</div>
	</section>

	<!-- Section 4: Upcoming Event Details -->
	<section id="event-details" class="bg-[#FDECEC] py-[50px] md:py-[80px] px-[10px] lg:px-0">
		<div class="max-w-[1140px] mx-auto text-center space-y-4">
			<p class="font-nunito font-bold text-[16px] text-[#8A0303] uppercase tracking-wider m-0">
				Upcoming Event Details
			</p>
			<h2 class="font-goldman font-bold text-[26px] md:text-[36px] text-black m-0">
				PGI-HEM-ONC FEST 2023
			</h2>
			<h3 class="font-helvetica font-bold text-[18px] md:text-[22px] text-[#2D2D2D] leading-[1.5em] m-0">
				International Meeting of Hematologists<br>
				and<br>
				PGI Hematology Book Release
			</h3>
			<h3 class="font-nunito font-semibold text-[16px] md:text-[18px] text-[#2D2D2D] leading-[1.7em] m-0 pt-2">
				Pre-Conference Laboratory Hematology Workshops : 21st September 2023<br>
				Nursing Workshop on Hemato-Oncology care :22nd September<br>
				Conference : 22nd to 24th September 2023<br>
				Postgraduate Institute of Medical Education &amp; Research (PGIMER)<br>
				Chandigarh, India
			</h3>
			<div class="flex flex-col sm:flex-row items-center justify-center gap-4 pt-4">
				<a
					href="https://pgihematology.com/wp-content/uploads/2023/04/PGI-HemOncFest-2023.pdf"
					target="_blank"
					rel="noopener"
					class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-[#8A0303] hover:bg-[#C43131] text-white font-nunito font-semibold text-[15px] px-6 py-3 rounded-[4px] transition-colors"
				>
					<span>Flyer of The Conference</span>
				</a>
				<a
					href="#reg-form"
					class="w-full sm:w-auto inline-flex items-center justify-center bg-[#8A0303] hover:bg-[#C43131] text-white font-nunito font-semibold text-[15px] px-6 py-3 rounded-[4px] transition-colors"
				>
					Register For Conference
				</a>
			</div>
		</div>
	</section>

	<!-- Section 5: Payment & Account Details -->
	<section id="payment" class="bg-white py-[50px] px-[10px] lg:px-0">
		<div class="max-w-[1140px] mx-auto flex flex-col-reverse lg:flex-row items-stretch rounded-[12px] overflow-hidden shadow-[0_0_8px_rgba(0,0,0,0.08)]">
			<div class="w-full lg:w-[67.629%] bg-[#DDF8FF] p-[25px] md:p-[40px] flex flex-col justify-center space-y-4">
				<h2 class="font-helvetica font-extrabold text-[22px] md:text-[26px] text-[#1C384D] m-0">
					Account Details -
				</h2>
				<p class="font-nunito text-[16px] text-[#1C384D] leading-[1.8em] m-0">
					&#10625; Account Name: <strong>C HEART C (Charitable Hematology Education And Research, Chandigarh)</strong><br>
					&#10625; A/c Number: <strong>31687488733</strong><br>
					&#10625; Bank Name: <strong>State Bank of India</strong><br>
					&#10625; Branch Name: <strong>Medical Institute Branch ,Chandigarh</strong><br>
					&#10625; IFSC Code: <strong>SBIN0001524</strong>
				</p>
				<div class="pt-2">
					<a href="#reg-form" class="inline-block bg-[#1C384D] hover:bg-[#2a5170] text-white font-nunito font-semibold text-[15px] px-6 py-3 rounded-[4px] transition-colors">
						Register For Conference Now!
					</a>
				</div>
			</div>
			<div
				class="w-full lg:w-[32.284%] p-[25px] flex items-center justify-center"
				style="background-image: linear-gradient(239deg, #4C9FB4 1%, #85D2E5 100%);"
			>
				<a
					href="https://pgihematology.com/wp-content/uploads/2023/05/scanpay.png"
					data-pgi-lightbox="payment"
					data-pgi-caption="Scan and Pay UPI QR Code"
					class="block bg-white p-2 rounded-[8px] shadow-md hover:scale-[1.02] transition-transform"
				>
					<img
						src="https://pgihematology.com/wp-content/uploads/2023/05/scanpay-216x300.png"
						alt="Scan and Pay UPI QR Code"
						width="216"
						height="300"
						class="w-[216px] h-auto block"
						loading="lazy"
					>
				</a>
			</div>
		</div>
	</section>

	<!-- Section 6: Conference Registration Form -->
	<section id="reg-form" class="bg-white py-[30px] px-[10px] lg:px-0">
		<div class="max-w-[1140px] mx-auto">
			<h2 class="font-helvetica font-extrabold text-[22px] md:text-[28px] text-black text-center mb-6 m-0">
				Conference Registration Form
			</h2>

			<div class="pgi-reg-box max-w-[900px] mx-auto p-[15px] md:p-[25px]">
				<?php
				if ( shortcode_exists( 'wpforms' ) ) {
					echo do_shortcode( '[wpforms id="102"]' );
				} else {
					echo do_shortcode( '[wpforms id="102"]' );
					echo '<p class="font-nunito text-[14px] text-[#8A0303] mt-3 mb-0">' . esc_html__( 'Please install and activate the WPForms plugin so Form #480 renders here.', 'pgihematology' ) . '</p>';
				}
				?>
			</div>
		</div>
	</section>

	<!-- Section 7: FAQs Accordion -->
	<section id="faqs" class="bg-white py-[50px] px-[10px] lg:pb-[80px] lg:px-0">
		<div class="max-w-[1140px] mx-auto">
			<h2 class="font-helvetica font-extrabold text-[22px] md:text-[28px] text-black text-center mb-6 m-0">
				FAQ&#8217;s
			</h2>
			<div class="bg-[#F8F8F8] rounded-[10px] p-[15px] md:p-[25px] max-w-[900px] mx-auto">
				<?php foreach ( $faqs as $faq ) : ?>
					<div class="pgi-faq-item border-b border-[#d5d8dc] last:border-b-0">
						<button
							type="button"
							class="pgi-faq-btn w-full flex items-center gap-3 py-3 text-left font-nunito font-bold text-[16px] text-[#C43131] bg-transparent border-0 cursor-pointer"
							aria-expanded="false"
						>
							<span class="pgi-faq-icon text-[13px] flex-shrink-0" aria-hidden="true">&#9656;</span>
							<span><?php echo esc_html( $faq['q'] ); ?></span>
						</button>
						<div class="pgi-faq-answer hidden pl-6 pb-4 font-nunito text-[15px] text-[#2D2D2D] leading-[1.6em]">
							<?php echo wp_kses_post( $faq['a'] ); ?>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
	<?php
endwhile;

get_footer();
