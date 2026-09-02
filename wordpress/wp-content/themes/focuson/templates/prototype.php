<?php
/**
 * Template Name: FocusOn Prototype
 */
defined( 'ABSPATH' ) || exit;

get_header();

$slug = get_post_field( 'post_name', get_queried_object_id() );
$file = '';
if ( is_string( $slug ) && preg_match( '/^[a-z0-9-]+$/', $slug ) ) {
    $file = get_theme_file_path( 'template-parts/prototype/' . $slug . '.html' );
}
if ( $file && is_readable( $file ) ) {
    readfile( $file );
} else {
    echo '<main id="main"><div class="container"><p>페이지를 찾을 수 없습니다.</p></div></main>';
}

get_footer();
