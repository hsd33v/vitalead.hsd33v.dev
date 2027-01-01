<?php
defined( 'ABSPATH' ) || exit;
// Contenedores del listado y de cada card
add_action( 'woocommerce_before_shop_loop', 'vitalead_open_shop_loop_container', 33 );
function vitalead_open_shop_loop_container(){
  echo '<section class="grid content-center vitalP">';
	echo '<div class="grid grid-rows-1 w-full xl:pb-28">';
  echo ' <div class=" grid grid-cols-1">';
  
}
add_action( 'woocommerce_after_shop_loop', 'vitalead_close_shop_loop_container', 9 );
function vitalead_close_shop_loop_container(){

  echo '</div>';
  echo '</div>';
  echo '</section>';
}
add_action( 'woocommerce_before_shop_loop_item', 'vitalead_open_shop_item_container', 9 );
function vitalead_open_shop_item_container(){
	echo ' <div class="grid grid-rows-1 ">';
  echo ' <div class=" grid grid-cols-1">';
  echo ' <div class="product-collection-archive ">';
}
add_action( 'woocommerce_after_shop_loop_item', 'vitalead_close_shop_item_container', 11 );
function vitalead_close_shop_item_container(){
	echo '</div>';
  echo '</div>';
  echo '</div>';
} 
// Solo la foto
add_action( 'woocommerce_before_shop_loop_item_title', 'vitalead_open_thumb_wrapper', 9 );
function vitalead_open_thumb_wrapper(){
    echo '<div class="thumb-wrapper">';
}
add_action( 'woocommerce_before_shop_loop_item_title', 'vitalead_close_thumb_wrapper', 11 );
function vitalead_close_thumb_wrapper(){
    echo '</div>';
}
