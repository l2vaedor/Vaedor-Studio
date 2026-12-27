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
 * Post content with one H1 per page: when the template prints the title as H1, H1 headings
 * inside the content become H2; otherwise the first one stays and the rest become H2.
 *
 * @param bool $has_title Whether the template prints the title as H1.
 * @return string
 */
function vaedor_get_content( $has_title = true ) {
	ob_start();
	the_content();
	$content = (string) ob_get_clean();
	$seen    = $has_title;

	$result = preg_replace_callback(
		'#<h1(?=[\s>])([^>]*)>(.*?)</h1>#is',
		static function ( $heading ) use ( &$seen ) {
			if ( ! $seen ) {
				$seen = true;
				return $heading[0];
			}
			return '<h2' . $heading[1] . '>' . $heading[2] . '</h2>';
		},
		$content
	);
	return $result ?? $content;
}

/**
 * H1 for screen readers and search engines on a page with no visible title and no H1 in its
 * content: the site name on the front page, the page title on the Landing template.
 *
 * @param string $content Content from vaedor_get_content().
 * @return void
 */
function vaedor_hidden_title( $content ) {
	if ( preg_match( '#<h1[\s>]#i', $content ) ) {
		return;
	}
	$title = apply_filters( 'vaedor_hidden_title', is_front_page() ? get_bloginfo( 'name' ) : get_the_title() );
	if ( $title ) {
		printf( '<h1 class="screen-reader-text">%s</h1>', esc_html( wp_strip_all_tags( $title ) ) );
	}
}

// Archive titles without "Category:", "Tag:"… in front: the H1 is the name people search for.
// Priority 5, so a child theme can bring a prefix back.
add_filter( 'get_the_archive_title_prefix', '__return_empty_string', 5 );

/**
 * The logo is small and is not the main image of the page: load a file that fits its box, and keep the
 * high priority for the first large image. Core would give it to the logo, the first image on the page.
 * The width comes from add_theme_support( 'custom-logo' ).
 *
 * @param string[] $attr    Image attributes.
 * @param int      $logo_id Attachment ID.
 * @return string[]
 */
function vaedor_logo_attributes( $attr, $logo_id ) {
	add_filter( 'wp_min_priority_img_pixels', 'vaedor_logo_min_priority_pixels' );

	$width = (int) get_theme_support( 'custom-logo', 'width' );
	if ( $width && wp_get_attachment_image_srcset( $logo_id, 'full' ) ) {
		$attr['sizes'] = $width . 'px';
	}
	return $attr;
}
add_filter( 'get_custom_logo_image_attributes', 'vaedor_logo_attributes', 10, 2 );

/**
 * No image is large enough for the high priority while the logo is printed.
 *
 * @return int
 */
function vaedor_logo_min_priority_pixels() {
	return PHP_INT_MAX;
}

/**
 * The logo is done: other images get their priority as usual.
 *
 * @param string $html Logo HTML.
 * @return string
 */
function vaedor_logo_done( $html ) {
	remove_filter( 'wp_min_priority_img_pixels', 'vaedor_logo_min_priority_pixels' );
	return $html;
}
add_filter( 'get_custom_logo', 'vaedor_logo_done' );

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
		} elseif ( 'author' === $part && get_the_author() ) {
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
