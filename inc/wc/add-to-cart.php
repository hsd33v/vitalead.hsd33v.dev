<?php
defined( 'ABSPATH' ) || exit;
// Botón de añadir de las cards y campo de cantidad
// Mismas condiciones que WooCommerce
function vitalead_can_ajax_add_to_cart( WC_Product $product ): bool {
    return $product->supports( 'ajax_add_to_cart' )
        && $product->is_purchasable()
        && $product->is_in_stock();
}

add_filter('woocommerce_loop_add_to_cart_link', 'replace_add_to_cart_button', 10, 2);
function replace_add_to_cart_button($button, $product) {
    $ajax_attrs = '';
    if ( vitalead_can_ajax_add_to_cart( $product ) ) {
        $ajax_attrs = ' ajax_add_to_cart product_type_' . esc_attr( $product->get_type() ) . '" data-product_sku="' . esc_attr( $product->get_sku() ) . '" rel="nofollow';
    }

    $icon = '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor" class="size-5 ">
              <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007ZM8.625 10.5a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm7.5 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
            </svg>';
    return '<div class="flex justify-end w-full px-2 ">
                <a class="button add_to_cart_button' . $ajax_attrs . '"
                   href="' . esc_url($product->add_to_cart_url()) . '" 
                   data-quantity="1" 
                   data-product_id="' . esc_attr($product->get_id()) . '"
                   aria-label="' . esc_attr($product->add_to_cart_description()) . '">'
                   . $icon . 
                '</a>
            </div>';
}

// Quita el texto oculto que el botón propio no usa
add_filter( 'woocommerce_loop_add_to_cart_args', 'vitalead_drop_add_to_cart_describedby' );
function vitalead_drop_add_to_cart_describedby( array $args ): array {
    unset( $args['aria-describedby_text'] );
    return $args;
}

// Caja del campo de cantidad
add_action('woocommerce_before_quantity_input_field', 'border_before_input_qty_field');
function border_before_input_qty_field(){
    echo '<div  class="quantity font-mono text-sm text-orange-600 ">';
}
add_action('woocommerce_after_quantity_input_field', 'border_after_input_qty_field');
function border_after_input_qty_field(){
    echo '</div>';
}