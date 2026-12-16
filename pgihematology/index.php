<?php
/**
 * Main fallback template file.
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
			if ( is_home() && ! is_front_page() ) {
				single_post_title();
			} else {
				esc_html_e( 'Latest Updates', 'pgihematology' );
			}
			?>
		</h1>
	</div>
</section>

<section class="py-12 px-4 md:px-8 bg-white">
	<div class="max-w-6xl mx-auto">
		<?php if ( have_posts() ) : ?>
			<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
				<?php
				while ( have_posts() ) :
					the_post();
					?>
					<article id="post-<?php the_ID(); ?>" <?php post_class( 'bg-pgi-pink rounded-[15px] p-6 flex flex-col justify-between shadow-sm' ); ?>>
						<div>
							<?php if ( has_post_thumbnail() ) : ?>
								<a href="<?php the_permalink(); ?>" class="block mb-4 overflow-hidden rounded-[10px]">
									<?php the_post_thumbnail( 'medium_large', array( 'class' => 'w-full h-48 object-cover' ) ); ?>
								</a>
							<?php endif; ?>
							<p class="text-xs font-lato font-semibold uppercase tracking-wider text-pgi-crimson mb-2">
								<?php echo esc_html( get_the_date() ); ?>
							</p>
							<h2 class="font-helvetica font-extrabold text-lg text-black mb-3">
								<a href="<?php the_permalink(); ?>" class="hover:text-pgi-crimson transition-colors">
									<?php the_title(); ?>
								</a>
							</h2>
							<div class="font-nunito text-sm text-[#2D2D2D] mb-4">
								<?php the_excerpt(); ?>
							</div>
						</div>
						<div>
							<a href="<?php the_permalink(); ?>" class="inline-block bg-pgi-crimson hover:bg-pgi-red text-white font-nunito font-semibold text-xs uppercase px-5 py-2.5 rounded-[8px] transition-colors">
								<?php esc_html_e( 'Read More', 'pgihematology' ); ?>
							</a>
						</div>
					</article>
				<?php endwhile; ?>
			</div>

			<div class="mt-10 flex justify-center font-nunito">
				<?php the_posts_pagination(); ?>
			</div>
		<?php else : ?>
			<div class="bg-pgi-pink rounded-[15px] p-8 text-center font-nunito text-[#2D2D2D]">
				<p><?php esc_html_e( 'No posts found.', 'pgihematology' ); ?></p>
			</div>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
