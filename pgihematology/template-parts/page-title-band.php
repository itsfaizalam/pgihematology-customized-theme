<?php
/**
 * Shared Page Title Band (#F8F8F8 background, centered bold H1) matching https://pgihematology.com/.
 *
 * @package pgihematology
 * @param array $args Optional custom title override (supports <br> for multi-line headings).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$page_title = ! empty( $args['title'] ) ? $args['title'] : get_the_title();
?>
<section class="w-full bg-gradient-to-b from-[#F8F8F8] to-[#F2F2F2] border-b border-[#E7E7E7] py-[24px] md:py-[32px] px-4">
	<div class="max-w-[1140px] mx-auto text-center">
		<h1 class="font-helvetica font-extrabold text-[22px] sm:text-[26px] md:text-[32px] lg:text-[34px] text-black leading-[1.3] m-0">
			<?php echo wp_kses_post( $page_title ); ?>
		</h1>
	</div>
</section>
