<?php
/**
 * 404 Not Found template.
 *
 * @package pgihematology
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<section class="bg-pgi-gray py-10 px-4">
	<div class="max-w-5xl mx-auto text-center">
		<h1 class="font-helvetica font-extrabold text-3xl md:text-4xl text-black">
			<?php esc_html_e( 'Page Not Found', 'pgihematology' ); ?>
		</h1>
	</div>
</section>

<section class="py-16 px-4 bg-white">
	<div class="max-w-2xl mx-auto bg-pgi-pink rounded-[15px] p-8 md:p-12 text-center shadow-sm">
		<p class="font-helvetica font-extrabold text-6xl text-pgi-crimson mb-4">404</p>
		<p class="font-nunito text-base text-[#2D2D2D] mb-6">
			<?php esc_html_e( 'The page you are looking for could not be found or has not been created yet.', 'pgihematology' ); ?>
		</p>
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="inline-block bg-pgi-crimson hover:bg-pgi-red text-white font-nunito font-semibold text-sm uppercase px-6 py-3 rounded-[8px] transition-colors">
			<?php esc_html_e( 'Back to Home', 'pgihematology' ); ?>
		</a>
	</div>
</section>
<?php
get_footer();
