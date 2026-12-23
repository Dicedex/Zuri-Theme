<?php
/**
 * Template Name: Elementor Full Width
 *
 * Renders the ZGL Holdings header and footer with a clean full-width
 * content area designed for Elementor drag-and-drop layouts.
 *
 * @package Zuri-Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<div class="zuri-elementor-content zuri-page-enter">
	<?php
	while ( have_posts() ) :
		the_post();
		the_content();
	endwhile;
	?>
</div>

<?php
get_footer();
