<?php
/**
 * Template Name: Publications - Hematology
 *
 * @package pgihematology
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();
	$title = get_the_title() ? get_the_title() : 'Published Papers <br>Department of Hematology';
	get_template_part( 'template-parts/page-title-band', null, array( 'title' => $title ) );
	?>
	<section class="bg-white py-[50px] px-[10px] lg:pt-[50px] lg:pb-[80px] lg:px-0">
		<div class="max-w-[1140px] mx-auto">
			<div class="bg-[#FDECEC] rounded-[10px] p-[10px] md:p-[25px] font-helvetica text-[16px] text-black leading-[1.7em]">
				<?php if ( pgihematology_has_editor_content() ) : ?>
					<?php the_content(); ?>
				<?php else : ?>
					<p class="m-0 font-semibold text-center">
						Coming soon!
					</p>
				<?php endif; ?>
			</div>
		</div>
	</section>
	<?php
endwhile;

get_footer();
