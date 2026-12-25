<?php
/**
 * Breadcrumbs above the title of pages, posts, archives and search results.
 *
 * On or off: Customizer → Header → Show breadcrumbs. On by default in the base theme, off under a
 * child theme, which may already have its own. With Yoast SEO breadcrumbs enabled, Yoast prints the trail.
 *
 * @package Vaedor_Base
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Print the breadcrumbs of the current view.
 *
 * @return void
 */
function vaedor_breadcrumbs() {
	if ( ! vaedor_option( 'breadcrumbs' ) || is_front_page() || is_404() ) {
		return;
	}

	// Yoast's own trail follows its settings (separator, primary category) and matches its schema.
	if ( function_exists( 'yoast_breadcrumb' ) && class_exists( 'WPSEO_Options' ) && WPSEO_Options::get( 'breadcrumbs-enable' ) ) {
		$trail = (string) yoast_breadcrumb( '', '', false );
	} else {
		$trail = vaedor_breadcrumbs_list( (array) apply_filters( 'vaedor_breadcrumbs', vaedor_breadcrumbs_items() ) );
	}
	if ( $trail ) {
		printf( '<nav class="breadcrumbs" aria-label="%1$s">%2$s</nav>', esc_attr__( 'Breadcrumbs', 'vaedor-theme' ), wp_kses_post( $trail ) );
	}
}

/**
 * Trail of the current view, from the home page to the current one.
 *
 * @return array<int, array{label: string, url: string}> The last item has an empty url.
 */
function vaedor_breadcrumbs_items() {
	$items  = array( vaedor_breadcrumbs_item( __( 'Home', 'vaedor-theme' ), home_url( '/' ) ) );
	$object = get_queried_object();
	$blog   = (int) get_option( 'page_for_posts' );

	if ( is_singular() && $object instanceof WP_Post ) {
		if ( 'post' === $object->post_type ) {
			if ( $blog ) {
				$items[] = vaedor_breadcrumbs_item( get_the_title( $blog ), get_permalink( $blog ) );
			}
			if ( vaedor_has_shown_categories() ) {
				$category = get_the_category( $object->ID )[0];
				$items    = array_merge( $items, vaedor_breadcrumbs_terms( $category ) );
				$items[]  = vaedor_breadcrumbs_item( $category->name, get_term_link( $category ) );
			}
		} elseif ( get_post_type_archive_link( $object->post_type ) ) {
			$items[] = vaedor_breadcrumbs_item( get_post_type_object( $object->post_type )->labels->name, get_post_type_archive_link( $object->post_type ) );
		}
		foreach ( array_reverse( get_post_ancestors( $object ) ) as $parent ) {
			$items[] = vaedor_breadcrumbs_item( get_the_title( $parent ), get_permalink( $parent ) );
		}
		$items[] = vaedor_breadcrumbs_item( get_the_title( $object ) );
	} elseif ( is_home() ) {
		$items[] = vaedor_breadcrumbs_item( get_the_title( $blog ) );
	} elseif ( is_search() ) {
		$items[] = vaedor_breadcrumbs_item( __( 'Search results', 'vaedor-theme' ) );
	} elseif ( is_archive() ) {
		if ( $blog && ( is_category() || is_tag() || is_author() || is_date() ) ) {
			$items[] = vaedor_breadcrumbs_item( get_the_title( $blog ), get_permalink( $blog ) );
		}
		if ( $object instanceof WP_Term ) {
			$items = array_merge( $items, vaedor_breadcrumbs_terms( $object ) );
		}
		$items[] = vaedor_breadcrumbs_item( get_the_archive_title() );
	}

	return $items;
}

/**
 * One step of the trail.
 *
 * @param string $label Text; HTML is removed.
 * @param mixed  $url   Address; empty for the current page.
 * @return array{label: string, url: string}
 */
function vaedor_breadcrumbs_item( $label, $url = '' ) {
	return array(
		'label' => wp_strip_all_tags( $label ),
		'url'   => is_string( $url ) ? $url : '',
	);
}

/**
 * Steps for the parents of a term, the top one first.
 *
 * @param WP_Term $term Term.
 * @return array<int, array{label: string, url: string}>
 */
function vaedor_breadcrumbs_terms( $term ) {
	$items = array();
	foreach ( array_reverse( get_ancestors( $term->term_id, $term->taxonomy, 'taxonomy' ) ) as $id ) {
		$parent = get_term( $id, $term->taxonomy );
		if ( $parent instanceof WP_Term ) {
			$items[] = vaedor_breadcrumbs_item( $parent->name, get_term_link( $parent ) );
		}
	}
	return $items;
}

/**
 * Trail as a list; the last item is the current page.
 *
 * @param array<int, array{label: string, url: string}> $items Steps.
 * @return string Empty when there is nothing above the current page.
 */
function vaedor_breadcrumbs_list( $items ) {
	$items = array_values( array_filter( $items, static fn( $item ) => '' !== trim( $item['label'] ?? '' ) ) );
	$last  = count( $items ) - 1;
	if ( $last < 1 ) {
		return '';
	}

	$html = '';
	foreach ( $items as $index => $item ) {
		if ( $index === $last ) {
			$html .= sprintf( '<li class="breadcrumbs__item breadcrumbs__item--current" aria-current="page">%s</li>', esc_html( $item['label'] ) );
		} elseif ( ! empty( $item['url'] ) ) {
			$html .= sprintf( '<li class="breadcrumbs__item"><a class="breadcrumbs__link" href="%1$s">%2$s</a></li>', esc_url( $item['url'] ), esc_html( $item['label'] ) );
		} else {
			$html .= sprintf( '<li class="breadcrumbs__item">%s</li>', esc_html( $item['label'] ) );
		}
	}
	return '<ol class="breadcrumbs__list">' . $html . '</ol>';
}
