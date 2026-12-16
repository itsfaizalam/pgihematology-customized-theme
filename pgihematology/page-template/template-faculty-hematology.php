<?php
/**
 * Template Name: Faculty & Staff - Hematology
 *
 * @package pgihematology
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();
	$title = get_the_title() ? get_the_title() : 'Faculty &amp; Staff<br> Department of Hematology';
	get_template_part( 'template-parts/page-title-band', null, array( 'title' => $title ) );
	?>
	<section class="bg-white py-[28px] px-4 lg:py-[50px]">
		<div class="max-w-[1140px] mx-auto">
			<?php if ( pgihematology_has_editor_content() ) : ?>
				<div class="bg-[#FDECEC] rounded-[10px] p-[25px] mb-10 font-nunito text-[#2D2D2D]">
					<?php the_content(); ?>
				</div>
			<?php endif; ?>

			<?php
			$default_faculty = array(
				array(
					'name'     => 'Dr. Reena Das',
					'degrees'  => 'MD, DNB',
					'position' => 'Professor and Head',
					'photo'    => 'https://pgihematology.com/wp-content/uploads/2023/08/Dr-Reena-Das.png',
				),
				array(
					'name'     => 'Dr. Jasmina Ahluwalia',
					'degrees'  => 'MD',
					'position' => 'Professor',
					'photo'    => 'https://pgihematology.com/wp-content/uploads/2023/05/doctor-female-2.png',
				),
				array(
					'name'     => 'Dr. Man Updesh Singh Sachdeva',
					'degrees'  => 'MD, DNB',
					'position' => 'Professor',
					'photo'    => 'https://pgihematology.com/wp-content/uploads/2023/04/doctor-2.png',
				),
				array(
					'name'     => 'Dr. Shano Naseem',
					'degrees'  => 'MD',
					'position' => 'Professor',
					'photo'    => 'https://pgihematology.com/wp-content/uploads/2023/05/doctor-female-2.png',
				),
				array(
					'name'     => 'Dr. Prashant Sharma',
					'degrees'  => 'MD, DNB, DM (Hematopath), Dip RCPath',
					'position' => 'Professor',
					'photo'    => 'https://pgihematology.com/wp-content/uploads/2023/08/Dr-Prashant-Sharma.png',
				),
				array(
					'name'     => 'Dr. Narender Kumar',
					'degrees'  => 'MD',
					'position' => 'Professor',
					'photo'    => 'https://pgihematology.com/wp-content/uploads/2023/08/Dr-Narender-Kumar.png',
				),
				array(
					'name'     => 'Dr. Sreejesh S.',
					'degrees'  => 'MD, DNB, DM (Hematopath)',
					'position' => 'Associate Professor',
					'photo'    => 'https://pgihematology.com/wp-content/uploads/2023/08/Dr-Sreejesh-S.png',
				),
				array(
					'name'     => 'Dr. Nabhajit Mallik',
					'degrees'  => 'MD, DM (Hematopath)',
					'position' => 'Assistant Professor',
					'photo'    => 'https://pgihematology.com/wp-content/uploads/2023/08/Dr-Nabhajit-Mallik.png',
				),
				array(
					'name'     => 'Dr. Pulkit Rastogi',
					'degrees'  => 'MD, DNB, DM (Hematopath)',
					'position' => 'Assistant Professor',
					'photo'    => 'https://pgihematology.com/wp-content/uploads/2023/05/Dr-Pulkit-Rastogi.png',
				),
				array(
					'name'     => 'Dr. Praveen Sharma',
					'degrees'  => 'MD, DNB, DM (Hematopath), ISCYM(ASCP)',
					'position' => 'Assistant Professor',
					'photo'    => 'https://pgihematology.com/wp-content/uploads/2023/08/Dr.-Praveen-Sharma.png',
				),
			);
			$faculty_cards   = apply_filters( 'pgihematology_faculty_hematology_list', $default_faculty );
			$top_eight       = array_slice( $faculty_cards, 0, 8 );
			$bottom_two      = array_slice( $faculty_cards, 8 );
			?>

			<!-- Rows 1 & 2: 4-column grid -->
			<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 md:gap-5 mb-5">
				<?php foreach ( $top_eight as $member ) : ?>
					<article class="pgi-faculty-card">
						<div class="mb-[15px]">
							<img
								src="<?php echo esc_url( $member['photo'] ); ?>"
								alt="<?php echo esc_attr( $member['name'] ); ?>"
								class="w-[84px] sm:w-[92px] h-auto rounded-[10px] object-contain mb-[15px]"
							>
							<h3 class="font-helvetica font-extrabold text-[16px] text-black capitalize m-0 mb-[10px]">
								<?php echo esc_html( $member['name'] ); ?>
							</h3>
						</div>
						<ul class="list-none m-0 p-0 space-y-1.5 font-lato text-[14px] font-medium text-black">
							<li class="flex items-start gap-2">
								<span class="text-[#C43131] mt-0.5 shrink-0" aria-hidden="true">
									<svg class="w-[14px] h-[14px] fill-current" viewBox="0 0 448 512"><path d="M319.4 320.6L224 416l-95.4-95.4C57.1 323.7 0 382.2 0 454.4v9.6c0 26.5 21.5 48 48 48h352c26.5 0 48-21.5 48-48v-9.6c0-72.2-57.1-130.7-128.6-133.8zM13.6 79.8l6.4 1.5v58.4c-7 4.2-12 11.5-12 20.3 0 8.4 4.6 15.4 11.1 19.7L3.5 242c-1.7 6.9 2.1 14 7.6 14h41.8c5.5 0 9.3-7.1 7.6-14l-15.6-62.3C51.4 175.4 56 168.4 56 160c0-8.8-5-16.1-12-20.3V87.1l66 15.9c-8.6 17.2-14 36.4-14 57 0 70.7 57.3 128 128 128s128-57.3 128-128c0-20.6-5.3-39.8-14-57l96.3-23.2c18.2-4.4 18.2-27.1 0-31.5l-190.4-46c-13-3.1-26.7-3.1-39.7 0L13.6 48.2c-18.1 4.4-18.1 27.2 0 31.6z"/></svg>
								</span>
								<span><b><?php esc_html_e( 'Degrees :', 'pgihematology' ); ?></b> <?php echo esc_html( $member['degrees'] ); ?></span>
							</li>
							<li class="flex items-start gap-2">
								<span class="text-[#C43131] mt-0.5 shrink-0" aria-hidden="true">
									<svg class="w-[14px] h-[14px] fill-current" viewBox="0 0 640 512"><path d="M96 224c35.3 0 64-28.7 64-64s-28.7-64-64-64-64 28.7-64 64 28.7 64 64 64zm448 0c35.3 0 64-28.7 64-64s-28.7-64-64-64-64 28.7-64 64 28.7 64 64 64zm32 32h-64c-17.6 0-33.5 7.1-45.1 18.6 40.3 22.1 68.9 62 75.1 109.4h66c17.7 0 32-14.3 32-32v-32c0-35.3-28.7-64-64-64zm-256 0c61.9 0 112-50.1 112-112S381.9 32 320 32 208 82.1 208 144s50.1 112 112 112zm76.8 32h-8.3c-20.8 10-43.9 16-68.5 16s-47.6-6-68.5-16h-8.3C179.6 288 128 339.6 128 403.2V432c0 26.5 21.5 48 48 48h288c26.5 0 48-21.5 48-48v-28.8c0-63.6-51.6-115.2-115.2-115.2zm-223.7-13.4C161.5 263.1 145.6 256 128 256H64c-35.3 0-64 28.7-64 64v32c0 17.7 14.3 32 32 32h65.9c6.3-47.4 34.9-87.3 75.2-109.4z"/></svg>
								</span>
								<span><b><?php esc_html_e( 'Position :', 'pgihematology' ); ?></b> <?php echo esc_html( $member['position'] ); ?></span>
							</li>
						</ul>
					</article>
				<?php endforeach; ?>
			</div>

			<?php if ( ! empty( $bottom_two ) ) : ?>
				<!-- Row 3: 2-column centered (max-width: 785px matching live site) -->
				<div class="max-w-[785px] mx-auto grid grid-cols-1 sm:grid-cols-2 gap-4 md:gap-5">
					<?php foreach ( $bottom_two as $member ) : ?>
						<article class="pgi-faculty-card">
							<div class="mb-[15px]">
								<img
									src="<?php echo esc_url( $member['photo'] ); ?>"
									alt="<?php echo esc_attr( $member['name'] ); ?>"
									class="w-[84px] sm:w-[92px] h-auto rounded-[10px] object-contain mb-[15px]"
								>
								<h3 class="font-helvetica font-extrabold text-[16px] text-black capitalize m-0 mb-[10px]">
									<?php echo esc_html( $member['name'] ); ?>
								</h3>
							</div>
							<ul class="list-none m-0 p-0 space-y-1.5 font-lato text-[14px] font-medium text-black">
								<li class="flex items-start gap-2">
									<span class="text-[#C43131] mt-0.5 shrink-0" aria-hidden="true">
										<svg class="w-[14px] h-[14px] fill-current" viewBox="0 0 448 512"><path d="M319.4 320.6L224 416l-95.4-95.4C57.1 323.7 0 382.2 0 454.4v9.6c0 26.5 21.5 48 48 48h352c26.5 0 48-21.5 48-48v-9.6c0-72.2-57.1-130.7-128.6-133.8zM13.6 79.8l6.4 1.5v58.4c-7 4.2-12 11.5-12 20.3 0 8.4 4.6 15.4 11.1 19.7L3.5 242c-1.7 6.9 2.1 14 7.6 14h41.8c5.5 0 9.3-7.1 7.6-14l-15.6-62.3C51.4 175.4 56 168.4 56 160c0-8.8-5-16.1-12-20.3V87.1l66 15.9c-8.6 17.2-14 36.4-14 57 0 70.7 57.3 128 128 128s128-57.3 128-128c0-20.6-5.3-39.8-14-57l96.3-23.2c18.2-4.4 18.2-27.1 0-31.5l-190.4-46c-13-3.1-26.7-3.1-39.7 0L13.6 48.2c-18.1 4.4-18.1 27.2 0 31.6z"/></svg>
									</span>
									<span><b><?php esc_html_e( 'Degrees :', 'pgihematology' ); ?></b> <?php echo esc_html( $member['degrees'] ); ?></span>
								</li>
								<li class="flex items-start gap-2">
									<span class="text-[#C43131] mt-0.5 shrink-0" aria-hidden="true">
										<svg class="w-[14px] h-[14px] fill-current" viewBox="0 0 640 512"><path d="M96 224c35.3 0 64-28.7 64-64s-28.7-64-64-64-64 28.7-64 64 28.7 64 64 64zm448 0c35.3 0 64-28.7 64-64s-28.7-64-64-64-64 28.7-64 64 28.7 64 64 64zm32 32h-64c-17.6 0-33.5 7.1-45.1 18.6 40.3 22.1 68.9 62 75.1 109.4h66c17.7 0 32-14.3 32-32v-32c0-35.3-28.7-64-64-64zm-256 0c61.9 0 112-50.1 112-112S381.9 32 320 32 208 82.1 208 144s50.1 112 112 112zm76.8 32h-8.3c-20.8 10-43.9 16-68.5 16s-47.6-6-68.5-16h-8.3C179.6 288 128 339.6 128 403.2V432c0 26.5 21.5 48 48 48h288c26.5 0 48-21.5 48-48v-28.8c0-63.6-51.6-115.2-115.2-115.2zm-223.7-13.4C161.5 263.1 145.6 256 128 256H64c-35.3 0-64 28.7-64 64v32c0 17.7 14.3 32 32 32h65.9c6.3-47.4 34.9-87.3 75.2-109.4z"/></svg>
									</span>
									<span><b><?php esc_html_e( 'Position :', 'pgihematology' ); ?></b> <?php echo esc_html( $member['position'] ); ?></span>
								</li>
							</ul>
						</article>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>
	</section>
	<?php
endwhile;

get_footer();
