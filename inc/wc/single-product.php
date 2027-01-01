<?php
defined( 'ABSPATH' ) || exit;
// Contenedores de la ficha, galería y miniaturas
// Galería y resumen
add_action( 'woocommerce_before_single_product_summary', 'vitalead_open_before_single_product_summary_container', 11 );
function vitalead_open_before_single_product_summary_container(){
    echo '  <div class="grid grid-rows-1 p-1 ">  ';
    echo '  <div class="grid grid-cols-1 md:px-2 lg:grid-cols-2 border-[.22rem] border-indigo-600"> ';
}
add_action( 'woocommerce_after_single_product_summary', 'vitalead_close_after_single_product_summary_container', 9 );
function vitalead_close_after_single_product_summary_container(){
    echo    '</div></div>';
}
// Galería
add_action( 'woocommerce_before_single_product_summary', 'vitalead_add_product_gallery__wrapper', 12 );
function vitalead_add_product_gallery__wrapper(){
	echo '<div class="grid grid-cols-1 justify-items-stretch mb-6 lg:mb-0 py-2 xl:border-e-[.22rem] border-indigo-600">';
}
add_action( 'woocommerce_before_single_product_summary', 'vitalead_close_product_gallery__wrapper', 21 );
function vitalead_close_product_gallery__wrapper(){
	echo '</div>';
}
// Miniaturas impresas en PHP, sin esperar al slider
add_filter( 'woocommerce_single_product_image_thumbnail_html', 'vitalead_collect_gallery_thumb', 99, 2 );
function vitalead_collect_gallery_thumb( $html, $attachment_id ) {
	$GLOBALS['vitalead_gallery_thumb_ids'][] = (int) $attachment_id;
	return $html;
}
add_filter( 'woocommerce_single_product_video_thumbnail_html', 'vitalead_collect_gallery_video', 99 );
function vitalead_collect_gallery_video( $html ) {
	$GLOBALS['vitalead_gallery_thumb_ids'][] = 0;
	return $html;
}
add_action( 'woocommerce_before_single_product_summary', 'vitalead_render_gallery_thumbs', 20 );
function vitalead_render_gallery_thumbs(): void {
	$ids = $GLOBALS['vitalead_gallery_thumb_ids'] ?? array();
	unset( $GLOBALS['vitalead_gallery_thumb_ids'] );

	if ( count( $ids ) < 2 || in_array( 0, $ids, true ) ) {
		return;
	}

	echo '<ol class="flex-control-nav flex-control-thumbs vitalead-gallery-thumbs">';
	foreach ( $ids as $id ) {
		echo '<li>' . wp_get_attachment_image( $id, 'woocommerce_gallery_thumbnail', false, array( 'loading' => false ) ) . '</li>';
	}
	echo '</ol>';
}

add_filter( 'woocommerce_single_product_carousel_options', 'vitalead_gallery_manual_controls' );
function vitalead_gallery_manual_controls( $options ) {
	$options['manualControls'] = '.vitalead-gallery-thumbs li';
	return $options;
}
// Resumen
add_action( 'woocommerce_single_product_summary', 'vitalead_open_entry_summary_container', 4 );
function vitalead_open_entry_summary_container(){
	echo '<div class="grid grid-cols-1 content-start md:px-2 summary entry-summary  min-h-[75dvh]">';
}
add_action( 'woocommerce_single_product_summary', 'vitalead_close_entry_summary_container',  55 );
function vitalead_close_entry_summary_container(){
	echo '</div>';
}
// Título dentro del contenedor del resumen
remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_title', 5);
add_action('woocommerce_single_product_summary', 'woocommerce_template_single_title', 6);
