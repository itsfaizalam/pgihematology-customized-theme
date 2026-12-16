<?php
/**
 * Theme Header matching https://pgihematology.com/
 *
 * @package pgihematology
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$logo_url = pgihematology_get_logo_url();
$line_1   = get_theme_mod( 'pgi_header_line_1', 'Department of Hematology and' );
$line_2   = get_theme_mod( 'pgi_header_line_2', 'Department of Clinical Hematology & Medical Oncology' );
$line_3   = get_theme_mod( 'pgi_header_line_3', 'Postgraduate Institute of Medical Education and Research, Chandigarh' );
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'bg-white text-[#1E1E1E] antialiased' ); ?>>
<?php wp_body_open(); ?>

<a class="sr-only focus:not-sr-only focus:fixed focus:top-2 focus:left-2 focus:z-50 focus:bg-pgi-crimson focus:text-white focus:px-4 focus:py-2 focus:rounded" href="#main-content">
	<?php esc_html_e( 'Skip to content', 'pgihematology' ); ?>
</a>

<header id="masthead" class="relative z-[99] w-full shadow-[0_4px_18px_rgba(0,0,0,0.1)]" itemscope="itemscope" itemtype="https://schema.org/WPHeader" role="banner">
	<!-- Row 1: Brand Banner (#C43131) -->
	<div class="pgi-header-banner bg-[#C43131] py-2.5 md:py-3.5 px-3 sm:px-5">
		<div class="max-w-[1280px] mx-auto flex items-center gap-3 sm:gap-4 md:gap-6">
			<div class="w-[56px] sm:w-[74px] md:w-[88px] lg:w-[98px] shrink-0 flex items-center justify-center">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="inline-block text-center transition-transform duration-200 hover:scale-[1.03]" aria-label="<?php esc_attr_e( 'PGI Hematology Home', 'pgihematology' ); ?>">
					<img
						src="<?php echo esc_url( $logo_url ); ?>"
						alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>"
						class="w-full h-auto mx-auto object-contain block"
					>
				</a>
			</div>
			<div class="flex-1 min-w-0 flex flex-col justify-center">
				<p class="pgi-header-title m-0 p-0 text-white text-left font-helvetica font-extrabold text-[11px] sm:text-[15px] md:text-[18px] lg:text-[23px] leading-[1.35] lg:leading-[1.3] drop-shadow-[0_1px_1px_rgba(0,0,0,0.16)]">
					<?php echo esc_html( $line_1 ); ?><br>
					<?php echo esc_html( $line_2 ); ?><br>
					<?php echo esc_html( $line_3 ); ?>
				</p>
			</div>
		</div>
	</div>

	<!-- Row 2: Navigation Bar (#8A0303) - Menu items render ONLY when user creates & assigns a menu -->
	<div class="pgi-nav-bar bg-[#8A0303] py-1 px-2 sm:px-4">
		<div class="w-full max-w-[1440px] mx-auto">
			<?php if ( has_nav_menu( 'primary' ) ) : ?>
				<div class="pgi-mobile-toggle-bar items-center justify-between py-1 px-1">
					<span class="font-lato text-[13px] font-normal tracking-wide text-white/90">
						<?php esc_html_e( 'Navigation', 'pgihematology' ); ?>
					</span>
					<button
						type="button"
						id="pgi-mobile-menu-btn"
						class="inline-flex items-center gap-2 px-3 py-1.5 rounded-[6px] text-[13px] font-lato font-normal text-white bg-white/10 hover:bg-white/20 border border-white/15 focus:outline-none transition-colors cursor-pointer"
						aria-controls="pgi-primary-nav"
						aria-expanded="false"
						aria-label="<?php esc_attr_e( 'Toggle navigation menu', 'pgihematology' ); ?>"
					>
						<span><?php esc_html_e( 'Menu', 'pgihematology' ); ?></span>
						<svg class="w-4 h-4 fill-current" viewBox="0 0 448 512" aria-hidden="true">
							<path d="M432 416H16a16 16 0 0 0-16 16v32a16 16 0 0 0 16 16h416a16 16 0 0 0 16-16v-32a16 16 0 0 0-16-16zm0-128H16a16 16 0 0 0-16 16v32a16 16 0 0 0 16 16h416a16 16 0 0 0 16-16v-32a16 16 0 0 0-16-16zm0-128H16a16 16 0 0 0-16 16v32a16 16 0 0 0 16 16h416a16 16 0 0 0 16-16v-32a16 16 0 0 0-16-16zm0-128H16A16 16 0 0 0 0 48v32a16 16 0 0 0 16 16h416a16 16 0 0 0 16-16V48a16 16 0 0 0-16-16z" />
						</svg>
					</button>
				</div>
			<?php endif; ?>

			<nav id="pgi-primary-nav" class="pgi-main-nav" itemscope="itemscope" itemtype="http://schema.org/SiteNavigationElement" aria-label="<?php esc_attr_e( 'Primary Navigation', 'pgihematology' ); ?>">
				<?php
				if ( has_nav_menu( 'primary' ) ) {
					wp_nav_menu(
						array(
							'theme_location' => 'primary',
							'container'      => false,
							'menu_class'     => 'pgi-nav-list',
							'fallback_cb'    => false,
							'depth'          => 3,
							'walker'         => new Pgi_Nav_Walker(),
						)
					);
				}
				?>
			</nav>
		</div>
	</div>
</header>

<main id="main-content" class="min-h-[60vh]">
