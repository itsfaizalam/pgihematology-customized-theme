<?php
/**
 * Search results template.
 *
 * @package pgihematology
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<section class="bg-pgi-gray py-10 px-4">
	<div class="max-w-6xl mx-auto text-center">
		<h1 class="font-helvetica font-extrabold text-3xl md:text-4xl text-black">
			<?php
			/* translators: %s: search query */
			printf( esc_html__( 'Search Results for: %s', 'pgihematology' ), esc_html( get_search_query() ) );
			?>
		</h1>
	</div>
</section>

<section class="py-12 px-4 md:px-8 bg-white">
	<div class="max-w-5xl mx-auto space-y-4">
		<?php if ( have_posts() ) : ?>
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<article class="bg-pgi-pink rounded-[15px] p-6 shadow-sm">
					<h2 class="font-helvetica font-extrabold text-xl text-black mb-2">
						<a href="<?php the_permalink(); ?>" class="hover:text-pgi-crimson transition-colors">
							<?php the_title(); ?>
						</a>
					</h2>
					<div class="font-nunito text-sm text-[#2D2D2D] mb-3">
						<?php the_excerpt(); ?>
					</div>
					<a href="<?php the_permalink(); ?>" class="inline-block bg-pgi-crimson hover:bg-pgi-red text-white font-nunito font-semibold text-xs uppercase px-4 py-2 rounded-[8px] transition-colors">
						<?php esc_html_e( 'View Page', 'pgihematology' ); ?>
					</a>
				</article>
			<?php endwhile; ?>
			<div class="mt-8 flex justify-center font-nunito">
				<?php the_posts_pagination(); ?>
			</div>
		<?php else : ?>
			<div class="bg-pgi-pink rounded-[15px] p-8 text-center font-nunito">
				<p class="mb-4"><?php esc_html_e( 'Sorry, no matching pages or posts were found.', 'pgihematology' ); ?></p>
				<?php get_search_form(); ?>
			</div>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
