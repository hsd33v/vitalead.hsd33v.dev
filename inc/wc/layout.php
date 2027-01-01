<?php
defined( 'ABSPATH' ) || exit;
// Contenedores de la tienda, sidebar y barra de categorías de la ficha
// Contenedor general
add_action( 'woocommerce_before_main_content', 'vitalead_open_container', 1 );
function vitalead_open_container(){
  echo '<div class="grid grid-rows-1 ">';
  $pad_top = is_product() ? 'pt-0 xl:pt-8' : 'pt-8';
  echo '<div class="grid grid-cols-6  mx-2  ' . $pad_top . ' md:px-2 ">';
}
add_action( 'woocommerce_after_main_content', 'vitalead_close_container', 33);
function vitalead_close_container(){
  echo '</div>';
  echo '</div>';
}
// Sidebar antes del contenido
remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar' );

  if( is_shop() || is_product_category() || is_tax('product_tag') ){
    add_action( 'woocommerce_before_main_content', 'vitalead_add_sidebar_tags', 2 );
      function vitalead_add_sidebar_tags(){
        
        echo '<div class="relative">';
        echo '<div class="grid col-span-6 xl:col-span-1 m-0 px-3 py-5 max-xl:py-0 xl:min-w-[15dvw] xl:min-h-[33dvh] fu-nav max-xl:bg-transparent max-xl:backdrop-filter-none fixed top-0 z-50 xl:z-auto xl:mt-[3.7rem] start-0 xl:start-5 end-0 overflow-hidden xl:end-auto xl:overflow-visible sidebar-shop content-start">';
      }
    add_action( 'woocommerce_before_main_content', 'woocommerce_get_sidebar', 3 );
    add_action( 'woocommerce_before_main_content', 'vitalead_close_sidebar_tags', 4 );
      function vitalead_close_sidebar_tags(){
	      echo '</div>';
        echo '</div>';
        
      }
}
// Columna de productos
add_action( 'woocommerce_before_main_content', 'vitalead_add_shop_tags', 5 );
function vitalead_add_shop_tags(){
    if (is_shop() || is_product_category() || is_tax('product_tag')) { echo '<div class="col-span-6 xl:col-span-5 xl:mt-5 min-w-0 pb-28 xl:pb-0">'; }
    else { echo '<div class="col-span-6">'; }
}
add_action( 'woocommerce_after_main_content', 'vitalead_close_shop_tags', 11);
function vitalead_close_shop_tags(){
	echo '</div>';
}
// Barra de categorías en la ficha
add_action( 'woocommerce_before_main_content', 'vitalead_single_product_category_scroll', 0 );
function vitalead_single_product_category_scroll(){
    if ( ! is_product() ) {
        return;
    }
    echo '<div class="sticky top-0 z-50 overflow-hidden single-product-categories xl:fixed xl:inset-x-0 xl:bottom-0 xl:top-auto">';
    vitalead_render_category_scroll( 'product' );
    echo '</div>';
}
