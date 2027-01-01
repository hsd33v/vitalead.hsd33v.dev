<?php
// Carga inc/wc/ en wp, cuando ya funcionan is_shop() e is_product()
function vitalead_wc_modify(){
    $dir = get_template_directory() . '/inc/wc/';
    require $dir . 'layout.php';
    require $dir . 'archive-loop.php';
    require $dir . 'single-product.php';
    require $dir . 'single-sections.php';
    require $dir . 'add-to-cart.php';
}
add_action( 'wp', 'vitalead_wc_modify' );