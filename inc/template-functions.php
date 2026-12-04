<?php
/**
 * Presentation helpers.
 *
 * @package Vaedor_Base
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Classes for the <main> element.
 *
 * @param bool $has_sidebar Whether the sidebar is shown beside the content.
 * @return string
 */
function vaedor_get_main_classes( $has_sidebar = false ) {
	return $has_sidebar ? 'main main--sidebar' : 'main';
}

/**
 * Numbered pagination for post lists.
 *
 * @return void
 */
function vaedor_posts_pagination() {
	the_posts_pagination(
		array(
			'class'     => 'pagination',
			'mid_size'  => 1,
			'prev_text' => esc_html__( 'Previous', 'vaedor-theme' ),
			'next_text' => esc_html__( 'Next', 'vaedor-theme' ),
		)
	);
}

/**
 * Which post details single posts show, in order: 'date', 'author', 'categories' (in the
 * meta line above the title) and 'tags' (below the content). A child theme or plugin can
 * drop or reorder them, e.g. a one-author site:
 * add_filter( 'vaedor_entry_meta', fn( $parts ) => array_diff( $parts, array( 'author' ) ) ).
 *
 * @return string[]
 */
function vaedor_entry_meta_parts() {
	return (array) apply_filters( 'vaedor_entry_meta', array( 'date', 'author', 'categories', 'tags' ) );
}

/**
 * Whether the post has categories worth showing: not only the default ("Uncategorized").
 *
 * @return bool
 */
function vaedor_has_shown_categories() {
	$categories = get_the_category();
	if ( ! $categories ) {
		return false;
	}
	return ! ( 1 === count( $categories ) && (int) get_option( 'default_category' ) === (int) $categories[0]->term_id );
}

/**
 * Meta line above a single post title: date, author, categories (see vaedor_entry_meta_parts()).
 *
 * @return void
 */
function vaedor_entry_meta() {
	foreach ( vaedor_entry_meta_parts() as $part ) {
		if ( 'date' === $part ) {
			printf(
				'<time class="entry__date" datetime="%1$s">%2$s</time>',
				esc_attr( get_the_date( DATE_W3C ) ),
				esc_html( get_the_date() )
			);
		} elseif ( 'author' === $part ) {
			printf(
				'<span class="entry__author"><span class="screen-reader-text">%1$s </span><a href="%2$s">%3$s</a></span>',
				esc_html__( 'Author:', 'vaedor-theme' ),
				esc_url( get_author_posts_url( (int) get_the_author_meta( 'ID' ) ) ),
				esc_html( get_the_author() )
			);
		} elseif ( 'categories' === $part && vaedor_has_shown_categories() ) {
			printf(
				'<span class="entry__categories"><span class="screen-reader-text">%1$s </span>%2$s</span>',
				esc_html__( 'Categories:', 'vaedor-theme' ),
				wp_kses_post( get_the_category_list( ', ' ) )
			);
		}
	}
}

/**
 * Tag list below a single post's content, when the post has tags.
 *
 * @return void
 */
function vaedor_entry_tags() {
	if ( ! in_array( 'tags', vaedor_entry_meta_parts(), true ) ) {
		return;
	}
	$tags = get_the_tag_list( '<ul class="entry__tags"><li>', '</li><li>', '</li></ul>' );
	if ( ! $tags || is_wp_error( $tags ) ) {
		return;
	}
	printf(
		'<footer class="entry__footer"><h2 class="screen-reader-text">%1$s</h2>%2$s</footer>',
		esc_html__( 'Tags', 'vaedor-theme' ),
		wp_kses_post( $tags )
	);
}
