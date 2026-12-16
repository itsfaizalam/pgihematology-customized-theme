<?php
/**
 * Template Name: Home Page
 *
 * @package pgihematology
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

get_template_part( 'template-parts/home-sections' );

while ( have_posts() ) :
	the_post();
	if ( pgihematology_has_editor_content() ) :
		?>
		<section class="bg-white py-[50px] px-[10px] lg:px-0">
			<div class="max-w-[1140px] mx-auto bg-[#FDECEC] rounded-[10px] p-[10px] md:p-[25px] font-nunito text-[#2D2D2D]">
				<?php the_content(); ?>
			</div>
		</section>
		<?php
	endif;
endwhile;

get_footer();
