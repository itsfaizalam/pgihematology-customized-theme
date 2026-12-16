<?php
/**
 * Default page template.
 *
 * @package pgihematology
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();
	get_template_part( 'template-parts/page-title-band' );
	?>
	<section class="py-[30px] md:py-[50px] px-4 lg:px-0 bg-white">
		<div class="max-w-[1140px] mx-auto">
			<div class="bg-[#FDECEC] rounded-[12px] p-5 md:p-8 text-[#1E1E1E] font-nunito leading-[1.7em] prose max-w-none">
				<?php the_content(); ?>
			</div>
		</div>
	</section>
	<?php
endwhile;

get_footer();
