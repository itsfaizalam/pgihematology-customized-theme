<?php
/**
 * Template Name: Gallery
 *
 * @package pgihematology
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$albums = array(
	array(
		'name'   => "Dr Sayan's farewell",
		'photos' => array(
			'https://pgihematology.com/wp-content/uploads/2023/07/Dr-Sayan-s-farewell.jpg',
		),
	),
	array(
		'name'   => 'Department 1 year celebration',
		'photos' => array(
			'https://pgihematology.com/wp-content/uploads/2023/04/PHOTO-2022-09-28-17-34-18.jpg',
			'https://pgihematology.com/wp-content/uploads/2023/04/PHOTO-2022-09-27-15-32-58.jpg',
		),
	),
	array(
		'name'   => 'Diwali Party 2022',
		'photos' => array(
			'https://pgihematology.com/wp-content/uploads/2023/04/PHOTO-2022-10-19-13-52-48.jpg',
			'https://pgihematology.com/wp-content/uploads/2023/04/PHOTO-2022-10-19-13-52-47.jpg',
			'https://pgihematology.com/wp-content/uploads/2023/04/PHOTO-2022-10-19-13-52-47-1.jpg',
		),
	),
	array(
		'name'   => 'Quiz July 2022',
		'photos' => array(
			'https://pgihematology.com/wp-content/uploads/2023/04/Hemat-quiz-prelims-july-2022-15.jpg',
			'https://pgihematology.com/wp-content/uploads/2023/04/Hemat-quiz-prelims-july-2022-13.jpg',
			'https://pgihematology.com/wp-content/uploads/2023/04/Hemat-quiz-prelims-july-2022-10.jpg',
			'https://pgihematology.com/wp-content/uploads/2023/04/Hemat-quiz-prelims-july-2022-5.jpg',
			'https://pgihematology.com/wp-content/uploads/2023/04/Hemat-quiz-prelims-july-2022-1.jpg',
		),
	),
	array(
		'name'   => 'Visitng faculty 2022-2023',
		'photos' => array(
			'https://pgihematology.com/wp-content/uploads/2023/04/PHOTO-2022-06-21-12-55-40-jaswinder-pamba-visit-.jpg',
			'https://pgihematology.com/wp-content/uploads/2023/04/Dr-Rintu-visit-12-april-2023.jpg',
		),
	),
	array(
		'name'   => 'Album Name',
		'photos' => array(
			'https://pgihematology.com/wp-content/uploads/2023/04/First-poster-award-dr-arun-vellore-April-2022.jpg',
			'https://pgihematology.com/wp-content/uploads/2023/04/IMG_7051-2.png',
		),
	),
);

while ( have_posts() ) :
	the_post();
	$title = get_the_title() ? get_the_title() : 'Gallery<br> Department of Clinical Hematology and Medical Oncology';
	get_template_part( 'template-parts/page-title-band', null, array( 'title' => $title ) );
	?>
	<div class="bg-white">
		<?php if ( pgihematology_has_editor_content() ) : ?>
			<section class="py-[40px] pb-[50px] px-[10px] lg:px-0">
				<div class="max-w-[1140px] mx-auto">
					<?php the_content(); ?>
				</div>
			</section>
		<?php else : ?>
			<?php
			$album_count = count( $albums );
			foreach ( $albums as $index => $album ) :
				$is_last = ( $index === $album_count - 1 );
				?>
				<section class="pt-[40px] <?php echo $is_last ? 'pb-[50px]' : ''; ?> px-[10px] lg:px-0">
					<div class="max-w-[1140px] mx-auto">
						<h3 class="font-helvetica font-semibold text-[18px] text-black mb-4 m-0">
							<?php echo esc_html( $album['name'] ); ?>
						</h3>
						<div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4">
							<?php foreach ( $album['photos'] as $photo_index => $photo_url ) : ?>
								<a
									href="<?php echo esc_url( $photo_url ); ?>"
									class="pgi-gallery-thumb"
									data-pgi-lightbox="gallery"
									data-pgi-caption="<?php echo esc_attr( $album['name'] . ' #' . ( $photo_index + 1 ) ); ?>"
								>
									<img
										src="<?php echo esc_url( $photo_url ); ?>"
										alt="<?php echo esc_attr( $album['name'] . ' photo ' . ( $photo_index + 1 ) ); ?>"
										loading="lazy"
									>
								</a>
							<?php endforeach; ?>
						</div>
					</div>
				</section>
			<?php endforeach; ?>
		<?php endif; ?>
	</div>
	<?php
endwhile;

get_footer();
