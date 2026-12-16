<?php
/**
 * Theme Footer matching https://pgihematology.com/
 *
 * @package pgihematology
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$logo_url       = pgihematology_get_logo_url();
$blood_icon_url = get_theme_mod( 'pgi_footer_blood_icon', '' );
if ( empty( $blood_icon_url ) ) {
	$blood_icon_url = 'https://pgihematology.com/wp-content/uploads/2023/05/blood.png';
}

$footer_title   = get_theme_mod( 'pgi_footer_title', 'PGI HEMATOLOGY & CHMO' );
$footer_desc    = get_theme_mod( 'pgi_footer_desc', "Department of Hematology and\nDepartment of Clinical Hematology & Medical Oncology PGIMER, Chandigarh" );
$links_heading  = get_theme_mod( 'pgi_footer_links_heading', 'Quick Links' );
$copyright_text = get_theme_mod( 'pgi_footer_copyright', 'Copyright © ' . gmdate( 'Y' ) . ' | PGI HEMATOLOGY & CHMO' );

$social_facebook  = get_theme_mod( 'pgi_social_facebook', '' );
$social_instagram = get_theme_mod( 'pgi_social_instagram', '' );
$social_twitter   = get_theme_mod( 'pgi_social_twitter', 'https://twitter.com/pgi_hematonc?s=11&t=9XBi4b28Mjkdp13c8-Mu9g' );
$social_youtube   = get_theme_mod( 'pgi_social_youtube', '' );
?>
</main>

<footer id="colophon" class="w-full bg-white border-t border-[#ECECEC]" itemscope="itemscope" itemtype="https://schema.org/WPFooter" role="contentinfo">
	<!-- Main Footer Section (#F8F8F8) -->
	<div class="bg-gradient-to-b from-[#F8F8F8] to-[#F3F3F3] py-[36px] px-4 md:py-[52px] md:px-6 lg:pt-[64px] lg:pb-[48px]">
		<div class="max-w-[1140px] mx-auto grid grid-cols-1 md:grid-cols-12 gap-8 lg:gap-10 items-start">
			<!-- Column 1: Logo, Title, Description, Blood Drop Icon -->
			<div class="md:col-span-5 space-y-4 text-left">
				<div class="flex items-center gap-4">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="inline-block shrink-0 transition-transform duration-200 hover:scale-[1.03]">
						<img
							src="<?php echo esc_url( $logo_url ); ?>"
							alt="<?php echo esc_attr( $footer_title ); ?>"
							class="w-[74px] md:w-[86px] h-auto object-contain"
						>
					</a>
					<div>
						<p class="font-nunito font-extrabold text-[16px] md:text-[17px] text-[#8A0303] tracking-normal m-0">
							<?php echo esc_html( $footer_title ); ?>
						</p>
						<div class="mt-2 inline-flex items-center gap-2">
							<img
								src="<?php echo esc_url( $blood_icon_url ); ?>"
								alt="<?php esc_attr_e( 'Hematology Emblem', 'pgihematology' ); ?>"
								class="w-[34px] md:w-[38px] h-auto object-contain"
							>
						</div>
					</div>
				</div>
				<p class="font-nunito font-normal text-[14px] text-[#374151] leading-[1.7em] whitespace-pre-line m-0 max-w-md">
					<?php echo esc_html( $footer_desc ); ?>
				</p>
			</div>

			<!-- Column 2: Quick Links Accordion (rendered ONLY when user assigns Footer Quick Links menu) -->
			<div class="md:col-span-4 text-left">
				<p class="font-nunito font-extrabold text-[16px] text-[#111827] mb-3 m-0">
					<?php echo esc_html( $links_heading ); ?>
				</p>
				<div class="bg-white rounded-[12px] border border-[#E6E6E6] shadow-[0_2px_12px_rgba(0,0,0,0.03)] px-3 py-1">
					<?php
					if ( has_nav_menu( 'footer_quick_links' ) ) {
						wp_nav_menu(
							array(
								'theme_location' => 'footer_quick_links',
								'container'      => false,
								'menu_class'     => 'pgi-footer-accordion list-none m-0 p-0',
								'fallback_cb'    => false,
								'depth'          => 2,
								'walker'         => new Pgi_Footer_Walker(),
							)
						);
					} else {
						?>
						<p class="font-nunito text-[13px] text-[#666666] py-2 m-0">
							<?php
							if ( current_user_can( 'edit_theme_options' ) ) {
								printf(
									wp_kses(
										/* translators: %s: link to WP Menus screen */
										__( 'Assign a menu to <strong>Footer Quick Links Menu</strong> in <a href="%s" class="text-[#8A0303] underline">Appearance &rarr; Menus</a>.', 'pgihematology' ),
										array(
											'strong' => array(),
											'a'      => array(
												'href'  => array(),
												'class' => array(),
											),
										)
									),
									esc_url( admin_url( 'nav-menus.php' ) )
								);
							}
							?>
						</p>
						<?php
					}
					?>
				</div>
			</div>

			<!-- Column 3: Social Links -->
			<div class="md:col-span-3 text-left">
				<p class="font-nunito font-extrabold text-[16px] text-[#111827] mb-3 m-0">
					<?php esc_html_e( 'Social Links', 'pgihematology' ); ?>
				</p>
				<div class="flex flex-wrap items-center gap-2.5">
					<!-- Facebook -->
					<a
						href="<?php echo esc_url( $social_facebook ? $social_facebook : '#' ); ?>"
						<?php echo $social_facebook ? 'target="_blank" rel="noopener noreferrer"' : 'aria-disabled="true"'; ?>
						class="w-[38px] h-[38px] rounded-full bg-[#3b5998] hover:-translate-y-0.5 hover:shadow-md text-white inline-flex items-center justify-center transition-all duration-200"
						aria-label="Facebook"
					>
						<svg class="w-[17px] h-[17px] fill-current" viewBox="0 0 512 512" aria-hidden="true"><path d="M504 256C504 119 393 8 256 8S8 119 8 256c0 123.78 90.69 226.38 209.25 245V327.69h-63V256h63v-54.64c0-62.15 37-96.48 93.67-96.48 27.14 0 55.52 4.84 55.52 4.84v61h-31.28c-30.8 0-40.41 19.12-40.41 38.73V256h68.78l-11 71.69h-57.78V501C413.31 482.38 504 379.78 504 256z"/></svg>
					</a>
					<!-- Instagram -->
					<a
						href="<?php echo esc_url( $social_instagram ? $social_instagram : '#' ); ?>"
						<?php echo $social_instagram ? 'target="_blank" rel="noopener noreferrer"' : 'aria-disabled="true"'; ?>
						class="w-[38px] h-[38px] rounded-full bg-[#262626] hover:-translate-y-0.5 hover:shadow-md text-white inline-flex items-center justify-center transition-all duration-200"
						aria-label="Instagram"
					>
						<svg class="w-[17px] h-[17px] fill-current" viewBox="0 0 448 512" aria-hidden="true"><path d="M224.1 141c-63.6 0-114.9 51.3-114.9 114.9s51.3 114.9 114.9 114.9S339 319.5 339 255.9 287.7 141 224.1 141zm0 189.6c-41.1 0-74.7-33.5-74.7-74.7s33.5-74.7 74.7-74.7 74.7 33.5 74.7 74.7-33.6 74.7-74.7 74.7zm146.4-194.3c0 14.9-12 26.8-26.8 26.8-14.9 0-26.8-12-26.8-26.8s12-26.8 26.8-26.8 26.8 12 26.8 26.8zm76.1 27.2c-1.7-35.9-9.9-67.7-36.2-93.9-26.2-26.2-58-34.4-93.9-36.2-37-2.1-147.9-2.1-184.9 0-35.8 1.7-67.6 9.9-93.9 36.1s-34.4 58-36.2 93.9c-2.1 37-2.1 147.9 0 184.9 1.7 35.9 9.9 67.7 36.2 93.9s58 34.4 93.9 36.2c37 2.1 147.9 2.1 184.9 0 35.9-1.7 67.7-9.9 93.9-36.2 26.2-26.2 34.4-58 36.2-93.9 2.1-37 2.1-147.8 0-184.8zM398.8 388c-7.8 19.6-22.9 34.7-42.6 42.6-29.5 11.7-99.5 9-132.1 9s-102.7 2.6-132.1-9c-19.6-7.8-34.7-22.9-42.6-42.6-11.7-29.5-9-99.5-9-132.1s-2.6-102.7 9-132.1c7.8-19.6 22.9-34.7 42.6-42.6 29.5-11.7 99.5-9 132.1-9s102.7-2.6 132.1 9c19.6 7.8 34.7 22.9 42.6 42.6 11.7 29.5 9 99.5 9 132.1s2.7 102.7-9 132.1z"/></svg>
					</a>
					<!-- Twitter -->
					<a
						href="<?php echo esc_url( $social_twitter ? $social_twitter : '#' ); ?>"
						<?php echo $social_twitter ? 'target="_blank" rel="noopener noreferrer"' : 'aria-disabled="true"'; ?>
						class="w-[38px] h-[38px] rounded-full bg-[#1da1f2] hover:-translate-y-0.5 hover:shadow-md text-white inline-flex items-center justify-center transition-all duration-200"
						aria-label="Twitter"
					>
						<svg class="w-[17px] h-[17px] fill-current" viewBox="0 0 512 512" aria-hidden="true"><path d="M459.37 151.716c.325 4.548.325 9.097.325 13.645 0 138.72-105.583 298.558-298.558 298.558-59.452 0-114.68-17.219-161.137-47.106 8.447.974 16.568 1.299 25.34 1.299 49.055 0 94.213-16.568 130.274-44.832-46.132-.975-84.792-31.188-98.112-72.772 6.498.974 12.995 1.624 19.818 1.624 9.421 0 18.843-1.3 27.614-3.573-48.081-9.747-84.143-51.98-84.143-102.985v-1.299c13.969 7.797 30.214 12.67 47.431 13.319-28.264-18.843-46.781-51.005-46.781-87.391 0-19.492 5.197-37.36 14.294-52.954 51.655 63.675 129.3 105.258 216.365 109.807-1.624-7.797-2.599-15.918-2.599-24.04 0-57.828 46.782-104.934 104.934-104.934 30.213 0 57.502 12.67 76.67 33.137 23.715-4.548 46.456-13.32 66.599-25.34-7.798 24.366-24.366 44.833-46.132 57.827 21.117-2.273 41.584-8.122 60.426-16.243-14.292 20.791-32.161 39.308-52.628 54.253z"/></svg>
					</a>
					<!-- YouTube -->
					<a
						href="<?php echo esc_url( $social_youtube ? $social_youtube : '#' ); ?>"
						<?php echo $social_youtube ? 'target="_blank" rel="noopener noreferrer"' : 'aria-disabled="true"'; ?>
						class="w-[38px] h-[38px] rounded-full bg-[#cd201f] hover:-translate-y-0.5 hover:shadow-md text-white inline-flex items-center justify-center transition-all duration-200"
						aria-label="YouTube"
					>
						<svg class="w-[17px] h-[17px] fill-current" viewBox="0 0 576 512" aria-hidden="true"><path d="M549.655 124.083c-6.281-23.65-24.787-42.276-48.284-48.597C458.781 64 288 64 288 64S117.22 64 74.629 75.486c-23.497 6.322-42.003 24.947-48.284 48.597-11.412 42.867-11.412 132.305-11.412 132.305s0 89.438 11.412 132.305c6.281 23.65 24.787 41.5 48.284 47.821C117.22 448 288 448 288 448s170.78 0 213.371-11.486c23.497-6.321 42.003-24.171 48.284-47.821 11.412-42.867 11.412-132.305 11.412-132.305s0-89.438-11.412-132.305zm-317.51 213.508V175.185l142.739 81.205-142.739 81.201z"/></svg>
					</a>
				</div>
			</div>
		</div>
	</div>

	<!-- Bottom Copyright Bar (#E0E0E0) -->
	<div class="bg-[#E0E0E0] border-t border-[#D4D4D4] py-5 px-4 text-center">
		<p class="font-nunito font-semibold text-[13px] md:text-[14px] text-[#4B5563] leading-[1.6em] m-0">
			<?php echo esc_html( $copyright_text ); ?>
		</p>
	</div>
</footer>

<!-- Scroll to Top Button (#C43131 -> #FFB8B8 hover) -->
<button
	type="button"
	id="pgi-scroll-top"
	aria-label="<?php esc_attr_e( 'Scroll to top', 'pgihematology' ); ?>"
	class="fixed bottom-5 right-5 z-50 w-[44px] h-[44px] rounded-full bg-[#C43131] hover:bg-[#8A0303] text-white shadow-[0_6px_18px_rgba(138,3,3,0.3)] flex items-center justify-center opacity-0 pointer-events-none transition-all duration-300 hover:-translate-y-0.5"
>
	<svg class="w-4 h-4 fill-current" viewBox="0 0 384 512" aria-hidden="true">
		<path d="M214.6 41.4c-12.5-12.5-32.8-12.5-45.3 0l-160 160c-12.5 12.5-12.5 32.8 0 45.3s32.8 12.5 45.3 0L160 141.2V448c0 17.7 14.3 32 32 32s32-14.3 32-32V141.2L329.4 246.6c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3l-160-160z"/>
	</svg>
</button>

<?php wp_footer(); ?>
</body>
</html>
