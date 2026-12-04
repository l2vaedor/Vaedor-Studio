<?php
/**
 * Title: Vaedor Base / Services and projects
 * Slug: vaedor-theme/cards
 * Categories: vaedor-base
 * Viewport Width: 1440
 * Description: Eyebrow, heading with link, three service cards and two project cards.
 *
 * @package Vaedor_Base
 */

$vaedor_placeholder = esc_url( get_theme_file_uri( '/assets/images/section-placeholder.svg' ) );
$vaedor_services    = array(
	array( __( 'Design', 'vaedor-theme' ), __( 'Modern, functional design made for your audience.', 'vaedor-theme' ) ),
	array( __( 'Development', 'vaedor-theme' ), __( 'Clean, optimised code and flexible WordPress solutions.', 'vaedor-theme' ) ),
	array( __( 'Management', 'vaedor-theme' ), __( 'Maintenance, updates and peace of mind for the long term.', 'vaedor-theme' ) ),
);
$vaedor_projects    = array(
	array( __( 'Demo project', 'vaedor-theme' ), __( 'Boutique hotel', 'vaedor-theme' ), __( 'Website', 'vaedor-theme' ) ),
	array( __( 'Demo project', 'vaedor-theme' ), __( 'Travel website', 'vaedor-theme' ), __( 'Website', 'vaedor-theme' ) ),
);
?>
<!-- wp:group {"tagName":"section","align":"full","className":"section section--cards"} -->
<section class="wp-block-group alignfull section section--cards"><!-- wp:group {"className":"section__head section__head--split"} -->
<div class="wp-block-group section__head section__head--split"><!-- wp:group -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"section__eyebrow"} -->
<p class="section__eyebrow"><?php esc_html_e( 'What we do', 'vaedor-theme' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"className":"section__title"} -->
<h2 class="wp-block-heading section__title"><?php esc_html_e( 'Services and selected projects.', 'vaedor-theme' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"section__link"} -->
<p class="section__link"><a href="#"><?php esc_html_e( 'See all projects →', 'vaedor-theme' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:vaedor/product-grid {"className":"section__grid","columnsDesktop":3,"columnsTablet":2,"columnsMobile":1} -->
<?php
foreach ( $vaedor_services as $vaedor_service ) :
	?>
	<!-- wp:group {"className":"card card--service"} -->
<div class="wp-block-group card card--service"><!-- wp:group {"className":"card__body"} -->
<div class="wp-block-group card__body"><!-- wp:heading {"level":3,"className":"card__title"} -->
<h3 class="wp-block-heading card__title"><?php echo esc_html( $vaedor_service[0] ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"card__content"} -->
<p class="card__content"><?php echo esc_html( $vaedor_service[1] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><?php endforeach; ?>
<!-- /wp:vaedor/product-grid -->

<!-- wp:vaedor/product-grid {"className":"section__grid section__grid--projects","columnsDesktop":2,"columnsTablet":2,"columnsMobile":1} -->
<?php
foreach ( $vaedor_projects as $vaedor_project ) :
	?>
	<!-- wp:group {"className":"card card--project"} -->
<div class="wp-block-group card card--project"><!-- wp:image {"sizeSlug":"large","linkDestination":"none","className":"card__media"} -->
<figure class="wp-block-image size-large card__media"><img src="<?php echo $vaedor_placeholder; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above. ?>" alt="<?php echo esc_attr( $vaedor_project[1] ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"className":"card__tag"} -->
<p class="card__tag"><?php echo esc_html( $vaedor_project[2] ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"card__overlay"} -->
<div class="wp-block-group card__overlay"><!-- wp:heading {"level":3,"className":"card__title"} -->
<h3 class="wp-block-heading card__title"><?php echo esc_html( $vaedor_project[0] ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"card__content"} -->
<p class="card__content"><?php echo esc_html( $vaedor_project[1] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><?php endforeach; ?>
<!-- /wp:vaedor/product-grid --></section>
<!-- /wp:group -->
