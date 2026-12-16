<?php
/**
 * Homepage sections matching https://pgihematology.com/
 *
 * @package pgihematology
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$hero_img_1 = get_theme_mod( 'pgi_hero_image_1' ) ? get_theme_mod( 'pgi_hero_image_1' ) : 'https://pgihematology.com/wp-content/uploads/2023/05/pgihematology-dna-blood-virus-1.webp';
$hero_img_2 = get_theme_mod( 'pgi_hero_image_2' ) ? get_theme_mod( 'pgi_hero_image_2' ) : 'https://pgihematology.com/wp-content/uploads/2023/05/pgihematology-hero-section-1.webp';
$hero_img_3 = get_theme_mod( 'pgi_hero_image_3' ) ? get_theme_mod( 'pgi_hero_image_3' ) : 'https://pgihematology.com/wp-content/uploads/2023/05/event-banner-raw.webp';

$team_img_1 = get_theme_mod( 'pgi_team_hematology' ) ? get_theme_mod( 'pgi_team_hematology' ) : 'https://pgihematology.com/wp-content/uploads/2023/05/group-Hematology-1024x1024.webp';
$team_img_2 = get_theme_mod( 'pgi_team_chmo' ) ? get_theme_mod( 'pgi_team_chmo' ) : 'https://pgihematology.com/wp-content/uploads/2023/05/group-CHMO-1024x1024.webp';

$event_bg   = get_theme_mod( 'pgi_event_banner_bg' ) ? get_theme_mod( 'pgi_event_banner_bg' ) : 'https://pgihematology.com/wp-content/uploads/2023/05/event-banner-raw.webp';
$pgi_logo   = 'https://pgihematology.com/wp-content/uploads/2023/05/mod-PGI-1.png';
$chd_logo   = get_theme_mod( 'pgi_chandigarh_logo' ) ? get_theme_mod( 'pgi_chandigarh_logo' ) : 'https://pgihematology.com/wp-content/uploads/2023/05/chandigarh-logo.png';

$slides = array(
	array(
		'image'   => $hero_img_1,
		'kicker'  => 'Explore',
		'title'   => 'Department of Hematology PGIMER',
		'excerpt' => 'The Hematology Department of PGIMER, Chandigarh offers cutting-edge diagnostic services for people with haematological disorders, such as assessments of the morphology of the bone marrow, flow cytometric immunophenotyping',
		'url'     => home_url( '/about-us/about-department-of-hematology/' ),
	),
	array(
		'image'   => $hero_img_2,
		'kicker'  => 'Explore',
		'title'   => 'Department of Clinical Hematology and Medical Oncology',
		'excerpt' => 'PGIMER has started a new Department of Clinical Hematology and Medical Oncology from September 2021. The clinical hematology services were previously discharged through the dept of internal medicine.',
		'url'     => home_url( '/about-us/about-department-of-clinical-hematology-and-medical-oncology/' ),
	),
	array(
		'image'   => $hero_img_3,
		'kicker'  => 'Explore',
		'title'   => 'Upcoming Events',
		'excerpt' => "PGI-HEM-ONC FEST 2023 CHANDIGARH, Celebrating Hematology Learning\nOrganised by -\nDepartment of Hematology and\nDepartment of Clinical Hematology & Medical Oncology",
		'url'     => home_url( '/upcoming-events/' ),
	),
);
?>

<!-- Section 1: Full-Width Hero Carousel (Prime Slider General layout) -->
<section id="pgi-hero-carousel" class="relative w-full overflow-hidden bg-[#1a0505]">
	<?php foreach ( $slides as $index => $slide ) : ?>
		<div
			class="pgi-hero-slide w-full <?php echo 0 === $index ? 'is-active' : ''; ?>"
			style="background-image: url('<?php echo esc_url( $slide['image'] ); ?>'); background-size: cover; background-position: center;"
		>
			<!-- Dark Overlay (#000000AD) -->
			<div class="absolute inset-0" style="background: linear-gradient(105deg, rgba(18, 2, 2, 0.84) 0%, rgba(0, 0, 0, 0.62) 55%, rgba(0, 0, 0, 0.45) 100%);"></div>

			<div class="relative z-10 w-full max-w-[1140px] mx-auto px-5 sm:px-8 md:px-14 pt-10 pb-20 md:py-16 flex flex-col justify-center">
				<h4 class="font-nunito font-semibold text-[14px] sm:text-[16px] md:text-[18px] text-[#FFB8B8] tracking-[4.2px] mb-2.5 m-0 uppercase">
					<?php echo esc_html( $slide['kicker'] ); ?>
				</h4>
				<h1 class="font-helvetica font-black text-[21px] sm:text-[26px] md:text-[32px] text-white uppercase tracking-[1.8px] md:tracking-[2.4px] leading-[1.35] max-w-[330px] sm:max-w-[540px] lg:max-w-[900px] mb-4 md:mb-5">
					<?php echo esc_html( $slide['title'] ); ?>
				</h1>
				<div class="mb-5">
					<a
						href="<?php echo esc_url( $slide['url'] ); ?>"
						class="group inline-flex items-center gap-3 border-2 border-[#FFB8B8] text-[#FFB8B8] hover:bg-[#8A0303] hover:border-[#C43131] hover:text-white font-nunito font-semibold text-[14px] md:text-[15px] uppercase px-5 py-2 rounded-[6px] transition-all duration-200 shadow-sm"
					>
						<span><?php esc_html_e( 'Read more', 'pgihematology' ); ?></span>
						<span class="w-7 h-7 rounded-full bg-[#8A0303] group-hover:bg-white text-white group-hover:text-[#8A0303] inline-flex items-center justify-center transition-colors">
							<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 20 20" aria-hidden="true">
								<polyline points="10 5 15 9.5 10 14"></polyline>
								<line x1="4" y1="9.5" x2="15" y2="9.5"></line>
							</svg>
						</span>
					</a>
				</div>
				<p class="font-nunito font-semibold text-[14px] sm:text-[16px] md:text-[18px] text-[#EAEAEA] leading-[1.55] max-w-[780px] whitespace-pre-line m-0">
					<?php echo esc_html( $slide['excerpt'] ); ?>
				</p>
			</div>
		</div>
	<?php endforeach; ?>

	<!-- Bottom-Left Dot Navigation -->
	<div class="absolute bottom-5 left-6 md:left-[50px] z-20 flex items-center gap-[10px]" aria-label="<?php esc_attr_e( 'Slide indicators', 'pgihematology' ); ?>">
		<?php foreach ( $slides as $index => $slide ) : ?>
			<button
				type="button"
				class="pgi-hero-dot <?php echo 0 === $index ? 'is-active' : ''; ?>"
				aria-label="<?php echo esc_attr( sprintf( __( 'Go to slide %d', 'pgihematology' ), $index + 1 ) ); ?>"
			></button>
		<?php endforeach; ?>
	</div>

	<!-- Bottom-Right Controls + Scroll Down -->
	<div class="absolute bottom-5 right-4 md:right-[50px] z-20 flex items-center gap-3">
		<a
			href="#pgi-our-team"
			class="hidden sm:inline-flex items-center gap-1.5 text-xs font-nunito font-semibold uppercase tracking-widest text-[#FFB8B8] hover:text-white transition-colors mr-2"
		>
			<span><?php esc_html_e( 'Scroll Down', 'pgihematology' ); ?></span>
			<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
				<path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
			</svg>
		</a>
		<button
			type="button"
			id="pgi-hero-prev"
			class="w-10 h-10 rounded-full bg-[#8A0303] hover:bg-[#C43131] text-white border border-[#FFB8B8] inline-flex items-center justify-center transition-colors"
			aria-label="<?php esc_attr_e( 'Previous slide', 'pgihematology' ); ?>"
		>
			<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true">
				<path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
			</svg>
		</button>
		<button
			type="button"
			id="pgi-hero-next"
			class="w-10 h-10 rounded-full bg-[#8A0303] hover:bg-[#C43131] text-white border border-[#FFB8B8] inline-flex items-center justify-center transition-colors"
			aria-label="<?php esc_attr_e( 'Next slide', 'pgihematology' ); ?>"
		>
			<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true">
				<path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
			</svg>
		</button>
	</div>
</section>

<!-- Section 2: Our Team Two-Column Card Grid -->
<section id="pgi-our-team" class="bg-white py-[36px] px-4 lg:py-[56px]">
	<div class="max-w-[1140px] mx-auto">
		<h2 class="font-helvetica font-extrabold text-[26px] lg:text-[34px] text-black text-center pb-[24px] m-0">
			<?php esc_html_e( 'Our Team', 'pgihematology' ); ?>
		</h2>

		<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
			<!-- Card 1: Department of Hematology -->
			<div class="group bg-[#FDECEC] rounded-[16px] p-4 sm:p-5 border border-[#F3D2D2] shadow-[0_8px_24px_rgba(138,3,3,0.05)] hover:shadow-[0_14px_32px_rgba(138,3,3,0.1)] transition-all duration-300 flex flex-col justify-between">
				<div>
					<div class="overflow-hidden rounded-[12px] mb-5">
						<img
							src="<?php echo esc_url( $team_img_1 ); ?>"
							alt="<?php esc_attr_e( 'Department of Hematology', 'pgihematology' ); ?>"
							class="w-full aspect-square object-cover rounded-[12px] transition-transform duration-500 group-hover:scale-[1.03]"
						>
					</div>
					<h3 class="font-helvetica font-extrabold text-[19px] md:text-[21px] text-black text-left mb-4 leading-[1.3em]">
						<?php esc_html_e( 'Department of Hematology', 'pgihematology' ); ?>
					</h3>
				</div>
				<div class="text-left pb-1">
					<a
						href="<?php echo esc_url( home_url( '/about-us/about-department-of-hematology/' ) ); ?>"
						class="inline-block bg-[#8A0303] hover:bg-[#C43131] text-white font-nunito font-semibold text-[13px] uppercase px-6 py-3 rounded-[8px] transition-colors shadow-sm"
					>
						<?php esc_html_e( 'READ MORE', 'pgihematology' ); ?>
					</a>
				</div>
			</div>

			<!-- Card 2: Department of Clinical Hematology and Medical Oncology -->
			<div class="group bg-[#FDECEC] rounded-[16px] p-4 sm:p-5 border border-[#F3D2D2] shadow-[0_8px_24px_rgba(138,3,3,0.05)] hover:shadow-[0_14px_32px_rgba(138,3,3,0.1)] transition-all duration-300 flex flex-col justify-between">
				<div>
					<div class="overflow-hidden rounded-[12px] mb-5">
						<img
							src="<?php echo esc_url( $team_img_2 ); ?>"
							alt="<?php esc_attr_e( 'Department of Clinical Hematology and Medical Oncology', 'pgihematology' ); ?>"
							class="w-full aspect-square object-cover rounded-[12px] transition-transform duration-500 group-hover:scale-[1.03]"
						>
					</div>
					<h3 class="font-helvetica font-extrabold text-[19px] md:text-[21px] text-black text-left mb-4 leading-[1.3em]">
						<?php esc_html_e( 'Department of Clinical', 'pgihematology' ); ?><br>
						<?php esc_html_e( 'Hematology and Medical Oncology', 'pgihematology' ); ?>
					</h3>
				</div>
				<div class="text-left pb-1">
					<a
						href="<?php echo esc_url( home_url( '/about-us/about-department-of-clinical-hematology-and-medical-oncology/' ) ); ?>"
						class="inline-block bg-[#8A0303] hover:bg-[#C43131] text-white font-nunito font-semibold text-[13px] uppercase px-6 py-3 rounded-[8px] transition-colors shadow-sm"
					>
						<?php esc_html_e( 'READ MORE', 'pgihematology' ); ?>
					</a>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- Section 3: Conference / Event Promo Banner -->
<section
	class="relative w-full py-[36px] px-4 md:py-[48px] md:px-6 lg:pt-[76px] lg:pb-[56px] overflow-hidden bg-[#1e0303]"
	style="background-image: url('<?php echo esc_url( $event_bg ); ?>'); background-size: cover; background-position: center center;"
>
	<div class="absolute inset-0" style="background-image: linear-gradient(28deg, #000000 0%, #000000 100%); opacity: 0.48;"></div>

	<div class="relative z-10 max-w-[1140px] mx-auto">
		<!-- Inner Row 1 -->
		<div class="flex flex-col-reverse md:flex-row items-center pb-4 md:pb-[30px] gap-4 md:gap-6">
			<div class="w-full md:w-[86%] text-white text-center md:text-left">
				<h2 class="font-goldman font-extrabold text-[24px] sm:text-[30px] lg:text-[40px] leading-[1.25] text-white m-0 mb-2">
					PGI-HEM-ONC FEST 2023 CHANDIGARH
				</h2>
				<h3 class="font-goldman font-extrabold text-[19px] sm:text-[24px] lg:text-[30px] leading-[1.25] text-white m-0">
					Celebrating Hematology Learning
				</h3>
			</div>
			<div class="w-full md:w-[14%] flex items-center justify-center">
				<img
					src="<?php echo esc_url( $pgi_logo ); ?>"
					alt="<?php esc_attr_e( 'PGIMER Logo', 'pgihematology' ); ?>"
					class="w-[96px] sm:w-[115px] md:w-full max-w-[136px] h-auto object-contain"
				>
			</div>
		</div>

		<!-- Inner Row 2 -->
		<div class="flex flex-col-reverse md:flex-row items-center pb-4 md:pb-[30px] gap-4 md:gap-6">
			<div class="w-full md:w-[86%] text-white text-center md:text-left">
				<p class="font-nunito font-semibold text-[15px] lg:text-[18px] text-white m-0 mb-1">
					Organised by -
				</p>
				<h4 class="font-helvetica font-extrabold text-[17px] sm:text-[20px] lg:text-[28px] leading-[1.5] lg:leading-[42px] tracking-[0.5px] text-white m-0">
					Department of Hematology and<br>
					Department of Clinical Hematology &amp; Medical Oncology
				</h4>
			</div>
			<div class="w-full md:w-[14%] flex items-center justify-center">
				<img
					src="<?php echo esc_url( $chd_logo ); ?>"
					alt="<?php esc_attr_e( 'Chandigarh Emblem', 'pgihematology' ); ?>"
					class="w-[92px] sm:w-[110px] md:w-full max-w-[136px] h-auto object-contain"
				>
			</div>
		</div>

		<!-- Register CTA + Venue Strip -->
		<div class="text-center space-y-5 pt-4 md:pt-2">
			<div>
				<a
					href="<?php echo esc_url( home_url( '/upcoming-events/' ) ); ?>"
					class="inline-block bg-white hover:bg-[#C43131] text-[#8A0303] hover:text-white font-nunito font-semibold text-[14px] px-7 py-3 rounded-[8px] shadow-md transition-colors"
				>
					<?php esc_html_e( 'Register For Conference', 'pgihematology' ); ?>
				</a>
			</div>
			<div class="max-w-3xl mx-auto">
				<p class="bg-[#00000080] backdrop-blur-sm text-white font-nunito font-medium text-[13px] sm:text-[16px] lg:text-[19px] px-4 py-2.5 rounded-[8px] m-0">
					22nd - 24th September 2023, Venue - PGIMER, Chandigarh
				</p>
			</div>
		</div>
	</div>
</section>
