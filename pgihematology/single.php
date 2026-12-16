<?php
/**
 * Single post template.
 *
 * @package pgihematology
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();
	?>
	<section class="bg-pgi-gray py-10 px-4">
		<div class="max-w-5xl mx-auto text-center">
			<p class="font-lato text-xs font-semibold uppercase tracking-wider text-pgi-crimson mb-2">
				<?php echo esc_html( get_the_date() ); ?>
			</p>
			<h1 class="font-helvetica font-extrabold text-2xl md:text-4xl text-black">
				<?php the_title(); ?>
			</h1>
		</div>
	</section>

	<section class="py-12 px-4 md:px-8 bg-white">
		<div class="max-w-4xl mx-auto">
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'bg-pgi-pink rounded-[15px] p-6 md:p-10 shadow-sm' ); ?>>
				<?php if ( has_post_thumbnail() ) : ?>
					<div class="mb-6 overflow-hidden rounded-[10px]">
						<?php the_post_thumbnail( 'large', array( 'class' => 'w-full h-auto object-cover' ) ); ?>
					</div>
				<?php endif; ?>
				<div class="font-nunito text-[#1E1E1E] leading-relaxed space-y-4">
					<?php the_content(); ?>
				</div>
			</article>
		</div>
	</section>
	<?php
endwhile;

get_footer();
