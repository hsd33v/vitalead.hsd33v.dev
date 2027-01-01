<?php

define('TUT_THEME_DIR_URI', get_template_directory_uri());
define('TUT_THEME_DIR', get_template_directory());
// ---- Sidebar de la tienda ----
function sidebar_shop() {
    register_sidebar( array(
        'name'          => __( 'sidebar_shop', 'vitalead_theme' ),
        'id'            => 'sidebar-shop',
        'description'   => __( 'sidebar menu shop', 'vitalead_theme' ),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h2 class="widget-title">',
        'after_title'   => '</h2>',
    ) );
}
add_action( 'widgets_init', 'sidebar_shop' );

function theme_sidebar( $name = '' ) {
    do_action( 'get_sidebar', $name );
    if ( $name ) {
        $name = "-$name";
    }
    locate_template( "sidebar_shop$name.php", true );
}
// ---- Barra de categorías ----
function vitalead_render_category_scroll( $variant = 'sidebar' ) {
    $args = array(
        'taxonomy'     => 'product_cat',
        'orderby'      => 'name',
        'show_count'   => 0,
        'pad_counts'   => 0,
        'hierarchical' => 1,
        'title_li'     => '',
        'hide_empty'   => 0,
        'exclude'      => array( get_option( 'default_product_cat' ) ),
    );

    $all_categories = get_categories( $args );

    if ( empty( $all_categories ) ) {
        return;
    }

    if ( 'product' === $variant ) {
        $track_class = 'scroll-track sidebar-horizontal bg-orange-300';
        $track_attrs = ' data-scroll-always';
        $list_class  = 'scroll-list';
    } else {
        $track_class = 'scroll-track sidebar-horizontal bg-orange-300 xl:bg-transparent ';
        $track_attrs = '';
        $list_class  = 'scroll-list xl:block';
    }

    echo '<div class="' . esc_attr( $track_class ) . '" id="categoryScroll"' . $track_attrs . '>';
    echo '<ul class="' . esc_attr( $list_class ) . '">';

    foreach ( $all_categories as $cat ) {
        echo '<li>';
        echo '<a href="' . esc_url( get_term_link( $cat->term_id, 'product_cat' ) ) . '" class="inline-block whitespace-nowrap  px-2 py-1 text-indigo-500  hover:text-orange-600 active:text-orange-600 transition">' . esc_html( $cat->name ) . '</a>';
        echo '</li>';
    }

    echo '</ul>';
    echo '</div>';
}

function vitalead_theme_setup() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'wc-product-gallery-slider' );
    add_theme_support( 'wc-product-gallery-zoom' );
    add_theme_support( 'wc-product-gallery-lightbox' );

    add_filter( 'show_admin_bar', '__return_false' );
}
add_action( 'after_setup_theme', 'vitalead_theme_setup' );

    function vitalead_config(){
    add_filter('woocommerce_enqueue_styles', '__return_empty_array');
    // Menús
    register_nav_menus(
        array(
            'vitalead_main_menu'=>'vitalead main menu',
            'vitalead_menu_shop'=>'vitalead menu shop',
            'vitalead_sidebar'=>'vitalead sidebar menu',
            'vitalead_footer_menu'=>'vitalead footer menu',
        )
    );
    add_theme_support( 'woocommerce', array(
        'thumbnail_image_width' => 256,
        'single_image_width'  => 512,
        'woocommerce_show_product_images'  => 512,
        
        'product_grid'  => array(
            'default_rows'  =>9,
            'min_rows'  => 1,
            'max_rows'  => 10,
            'default_columns' => 5,
            'min_columns'  => 1,
            'max_columns'  => 6,
        )
    ));

    // Familias de letra antes de que llegue style.css
    add_action('wp_head' , function () {
    ?>
    <style>
        html, body { font-family: 'IBMPlexSans' , sans-serif; }
        h1, h2, h3, h4, h5, h6 { font-family: 'IBMPlexSans' , sans-serif; }
        p { font-family: 'IBMPlexSans' , sans-serif; }
        a { font-family: 'IBMPlexMono' , monospace; }
    </style>
    <?php
    }, 1);
// ---- Pestañas de la ficha ----
function get_custom_tabs_settings() {
    return array(
        'science' => array(
            'title'    => 'Science',
            'priority' => 11
        ),
        'nature' => array(
            'title'    => 'Nature',
            'priority' => 12
        ),
        'wellness' => array(
            'title'    => 'Wellness',
            'priority' => 13
        ),
        'who' => array(
            'title'    => 'Who,how,when',
            'priority' => 14
        ),
        'precautions' => array(
            'title'    => 'Precautions',
            'priority' => 15
        ),
        'shipping' => array(
            'title'    => 'Shipping policy',
            'priority' => 60
        )
    );
}
add_filter( 'woocommerce_product_tabs', 'add_all_custom_tabs' );
function add_all_custom_tabs( $tabs ) {
    $custom_tabs = get_custom_tabs_settings();
    foreach ($custom_tabs as $slug => $tab) {
        $tabs[$slug] = array(
            'title'    => $tab['title'],
            'priority' => $tab['priority'],
            'callback' => 'custom_tab_content_display',
            'args'     => array('slug' => $slug)
        );
    }
    return $tabs;
}
// Contenido de la pestaña
function custom_tab_content_display( $slug, $tab ) {
    global $post;
    $slug = $tab['args']['slug'];
    $content = get_post_meta( $post->ID, "_custom_tab_{$slug}_content", true );
    if (!empty($content)) {
        echo apply_filters( 'the_content', $content );
    }
}
// Editor de cada pestaña en el producto
add_action( 'add_meta_boxes', 'add_all_custom_metaboxes' );
function add_all_custom_metaboxes() {
    $custom_tabs = get_custom_tabs_settings();
    foreach ($custom_tabs as $slug => $tab) {
        add_meta_box(
            "custom_tab_{$slug}_editor",
            $tab['title'] . ' Content',
            'custom_tab_metabox_callback',
            'product',
            'normal',
            'high',
            array('slug' => $slug)
        );
    }
}
function custom_tab_metabox_callback( $post, $metabox ) {
    $slug = $metabox['args']['slug'];
    $content = get_post_meta( $post->ID, "_custom_tab_{$slug}_content", true );
    wp_nonce_field( "save_custom_tab_{$slug}_content", "custom_tab_{$slug}_nonce" );
    wp_editor(
        $content,
        "custom_tab_{$slug}_content",
        array(
            'textarea_name' => "custom_tab_{$slug}_content",
            'media_buttons' => true
        )
    );
}
 
add_action( 'save_post', 'save_all_custom_tabs_content', 999 );
// Guarda solo con permiso y nonce válido
function save_all_custom_tabs_content( $post_id ) {
    if (!current_user_can('edit_post', $post_id) || wp_is_post_autosave($post_id)) {
        return;
    }
    $custom_tabs = get_custom_tabs_settings();
    foreach ($custom_tabs as $slug => $tab) {
        $field_name = "custom_tab_{$slug}_content";
        $nonce_name = "custom_tab_{$slug}_nonce";

        if (!isset($_POST[$nonce_name]) || !wp_verify_nonce($_POST[$nonce_name], "save_custom_tab_{$slug}_content")) {
            continue;
        }

        if (isset($_POST[$field_name])) {
            update_post_meta(
                $post_id,
                "_custom_tab_{$slug}_content",
                wp_kses_post($_POST[$field_name]) 
            );
        }
    }
}
    // ---- Productos relacionados ----
    function woocommerce_output_related_products() {
        $args = array(
            'posts_per_page' => 12,
            'min_columns'  => 1,
            'max_columns'  => 6,
            );
        woocommerce_related_products( apply_filters( 'woocommerce_output_related_products_args', $args ) );
    }
    add_filter( 'woocommerce_product_related_products_heading', '__return_false' ); // sin título por defecto

    // ---- Buscador en vivo: [woo_search] ----
    add_shortcode('woo_search', 'woo_search_func');

    function woo_search_func($atts) {
        $atts = shortcode_atts([
            'num' => '5',
            'sku' => 'on',
            'description' => 'on',
            'price' => 'on',
            'image' => 'true'
        ]   , $atts, 'woo_search');
    
        static $woo_search_first_call = 1;
        $num = $atts['num'];
        $sku = $atts['sku'];
        $description = $atts['description'];
        $price = $atts['price'];
        $image_show = $atts['image'];
    
        $form = '
            <div class="woo_search_bar text-orange-400">
                <form class="woo_search " id="woo_search_' . $woo_search_first_call . '" action="/" method="get" autocomplete="off">
                    <input type="search" name="s" placeholder="search_products" id="keyword_' . $woo_search_first_call . '" class="input_search " onkeyup="searchFetch(this)">
                    <button class="search_btn"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor" class="size-5 text-indigo-600 hover:text-orange-600">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                    </svg></button>
                    <input type="hidden" name="post_type" value="product">
                    <input type="hidden" name="search_id" value="' . $woo_search_first_call . '">
                    <input type="hidden" name="num" value="' . $num . '">
                </form>
                <div class="search_result" id="datafetch_' . $woo_search_first_call . '" style="display: none;">
                    <ul><li>Esperando...</li></ul>
                </div>
            </div>';
    
    $script = '
    <script>
    function searchFetch(e) {
        const form = e.closest("form");
        const results = form.parentElement.querySelector(".search_result");
        const loading = form.querySelector(".loading") || "";
        
        if (e.value.trim().length > 2) {
            results.style.display = "block";
            let formdata = new FormData(form);
            formdata.append("action", "woo_search_ajax");
            
            fetch("' . admin_url('admin-ajax.php') . '", {
                method: "POST",
                body: formdata
            })
            .then(response => response.text())
            .then(data => {
                results.innerHTML = data;
            });
        } else {
            results.style.display = "none";
        }
    }
    </script>';
    
    $css = '
    <style>
    .woo_search_bar { margin: 0; position: relative; width: 100%; max-width: 300px; }
    .woo_search { display: flex;   border: none; }
    .woo_search input { flex: 1;  border: none; outline: none; }
    .woo_search button { margin-right: 38px;  border: none; cursor: pointer; }
    .input_search { width: 138px; background: transparent; color: #FF5C00; }
    .search_result { 
        position: absolute; top: 100%; left: 0; right: 0; 
        background: #c7d2fe; border: none; border-radius: 5px;
        min-width: 338px; 
        max-height: 450px; overflow-y: auto; z-index: 9999;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        margin-top: 38px
    }
    .search_result ul { list-style: none; margin: 0; padding: 10px; }
    .search_result li { padding: 10px; border-bottom: 1px solid #4f46e5; }
    .search_result li:last-child { border-bottom: none; }
    .search_result a { text-decoration: none; color: #333; display: block; }
    .search_result img { width: 50px; height: 50px; object-fit: cover; float: left; margin-right: 10px; }
    .search_result h4 { margin: 0 0 5px 0; font-size: 14px; }
    .search_result .price { color: #4f46e5; font-weight: regular; }
    </style>';
    
    if ($woo_search_first_call == 1) {
        $woo_search_first_call++;
        return $form . $script . $css;
    }
    $woo_search_first_call++;
    return $form;
}

add_action('wp_ajax_woo_search_ajax', 'woo_search_ajax');
add_action('wp_ajax_nopriv_woo_search_ajax', 'woo_search_ajax');

function woo_search_ajax() {
    $search_term = sanitize_text_field($_POST['s']);
    $num = intval($_POST['num']);
    
    $query = new WP_Query([
        'post_type' => 'product',
        'posts_per_page' => $num,
        's' => $search_term,
        'post_status' => 'publish'
    ]);
    
    if (!$query->have_posts()) {
        echo '<ul><li>No se encontraron productos</li></ul>';
        wp_die();
    }
    
    echo '<ul>';
    while ($query->have_posts()) {
        $query->the_post();
        $product = wc_get_product(get_the_ID());
        
        echo '<li>';
        echo '<a href="' . get_permalink() . '">';
        if (has_post_thumbnail()) {
            echo get_the_post_thumbnail(get_the_ID(), 'thumbnail');
        }
        echo '<div>';
        echo '<h4>' . esc_html( get_the_title() ) . '</h4>';
        if ( isset( $_POST['sku'] ) && $_POST['sku'] === 'on' && $product->get_sku() ) {
            echo '<small>SKU: ' . esc_html( $product->get_sku() ) . '</small>';
        }
        echo '<div class="price">' . $product->get_price_html() . '</div>';
        echo '</div>';
        echo '<div style="clear:both;"></div>';
        echo '</a>';
        echo '</li>';
    }
    echo '</ul>';
    
    wp_reset_postdata();
    wp_die();
    }
    // La 404 no se indexa
    add_action( 'wp_head', function () {
        if ( is_404() ) {
            echo '<meta name="robots" content="noindex, follow">';
        }
    });
    // ---- Shortcode [marquee_productos] ----
    function mostrar_marquee_productos_woocommerce() {
    $args = array(
        'post_type'      => 'product',
        'posts_per_page' => 12,
        'tax_query'      => array(
            array(
                'taxonomy' => 'product_visibility',
                'field'    => 'name',
                'terms'    => 'featured',
            ),
        ),
    );
    $loop = new WP_Query($args);
    $output = '';
    if ($loop->have_posts()) {
        $output .= '<div class="marquee-productos">';
        while ($loop->have_posts()) : $loop->the_post();
            global $product;
            $output .= '<div class="item-producto">';
            $output .= '<a href="' . get_the_permalink() . '">';
            $output .= get_the_post_thumbnail( get_the_ID(), 'woocommerce_thumbnail' );
            $output .= '<span class="titulo-producto">' . get_the_title() . '</span>';
            $output .= '</a>';
            $output .= '</div>';
        endwhile;
        $output .= '</div>';
    }
    wp_reset_postdata();
    return $output;
}
add_shortcode('marquee_productos', 'mostrar_marquee_productos_woocommerce');
// ---- Shortcode [productos_tag] ----
function productos_tag_shortcode($atts) {
    $atts = shortcode_atts(array(
        'tag' => '',
        'limit' => 8,
    ), $atts);

    $args = array(
        'post_type' => 'product',
        'posts_per_page' => $atts['limit'],
        'tax_query' => array(
            array(
                'taxonomy' => 'product_tag',
                'field'    => 'slug',
                'terms'    => $atts['tag'],
            ),
        ),
    );

    $query = new WP_Query($args);
    ob_start();
    if ($query->have_posts()) {
        echo '<ul class="products productos-tag ">';
        while ($query->have_posts()) {
            $query->the_post();
            wc_get_template_part('content', 'product');
        }
        echo '</ul>';
    }
    wp_reset_postdata();
    return ob_get_clean();
}
add_shortcode('productos_tag', 'productos_tag_shortcode');
// ---- Card de producto ----
function vitalead_render_product_card( int $id ): void {
    $product = wc_get_product( $id );
    if ( ! $product ) return;
    echo '<div class="product-collection-archive">';
    echo '<a href="' . esc_url( get_permalink( $id ) ) . '">';
    echo '<div class="thumb-wrapper">' . $product->get_image() . '</div>';
    echo '<span class="titulo-producto text-indigo-600">' . wp_kses_post( get_the_title( $id ) ) . '</span>';
    echo '</a>';
    echo '<div class="precio-producto">' . $product->get_price_html() . '</div>';
    if ( $product->is_type( 'simple' ) ) {
        $GLOBALS['product'] = $product;
        woocommerce_template_loop_add_to_cart();
    }
    echo '</div>';
}

// Columnas del bloque de productos nuevos
add_filter('render_block_data', 'edit_new_product_block_columns', 10, 2);
function edit_new_product_block_columns($parsed_block, $source_block) {
    if (isset($parsed_block['blockName']) && $parsed_block['blockName'] === 'woocommerce/product-new') {
        $parsed_block['attrs']['columns'] = 3;
    }
    return $parsed_block;
}
// ---- CSS y JavaScript ----
function enqueue_style(){
    wp_enqueue_style('vitalead', get_stylesheet_uri(), [], filemtime(get_stylesheet_directory() . '/style.css'));
}
add_action('wp_enqueue_scripts', 'enqueue_style', 9999);
// filemtime como versión: cambia al editar el archivo
function vitalead_enqueue_scripts() {

    $base = get_template_directory();
    $base_uri = get_template_directory_uri();

    if ( file_exists( $base . '/js/categoryScroll.js' ) ) {
        wp_enqueue_script(
            'vitalead-category-scroll',
            $base_uri . '/js/categoryScroll.js',
            array(),
            filemtime( $base . '/js/categoryScroll.js' ),
            true
        );
    }

    if ( file_exists( $base . '/js/index.js' ) ) {
        wp_enqueue_script(
            'vitalead-index',
            $base_uri . '/js/index.js',
            array(),
            filemtime( $base . '/js/index.js' ),
            true
        );
    }

    if ( file_exists( $base . '/js/marquee-products.js' ) ) {
        wp_enqueue_script(
            'vitalead-marquee-products',
            $base_uri . '/js/marquee-products.js',
            array(),
            filemtime( $base . '/js/marquee-products.js' ),
            true
        );
    }

    if ( file_exists( $base . '/js/search-modal.js' ) ) {
        wp_enqueue_script(
            'vitalead-search-modal',
            $base_uri . '/js/search-modal.js',
            array(),
            filemtime( $base . '/js/search-modal.js' ),
            true
        );
    }

    if ( file_exists( $base . '/js/vertical-tabs.js' ) ) {
        wp_enqueue_script(
            'vitalead-vertical-tabs',
            $base_uri . '/js/vertical-tabs.js',
            array(),
            filemtime( $base . '/js/vertical-tabs.js' ),
            true
        );
    }

    if ( file_exists( $base . '/js/vitalResearch.js' ) ) {
        wp_enqueue_script(
            'vitalead-vital-research',
            $base_uri . '/js/vitalResearch.js',
            array(),
            filemtime( $base . '/js/vitalResearch.js' ),
            true
        );
    }

    if ( file_exists( $base . '/js/product-card-reveal.js' ) ) {
        wp_enqueue_script(
            'vitalead-product-card-reveal',
            $base_uri . '/js/product-card-reveal.js',
            array(),
            filemtime( $base . '/js/product-card-reveal.js' ),
            true
        );
    }

    // Solo en los listados de producto
    if ( function_exists( 'is_shop' )
        && ( is_shop() || is_product_category() || is_tax( 'product_tag' ) )
        && file_exists( $base . '/js/infinite-scroll.js' ) ) {
        wp_enqueue_script(
            'vitalead-infinite-scroll',
            $base_uri . '/js/infinite-scroll.js',
            array( 'vitalead-product-card-reveal' ),
            filemtime( $base . '/js/infinite-scroll.js' ),
            true
        );
    }
}
add_action( 'wp_enqueue_scripts', 'vitalead_enqueue_scripts' );
function vitalead_load_featured_js() {

    $rel_path = '/js/load-more-featured.js';
    $abs_path = get_template_directory() . $rel_path;

    if ( file_exists( $abs_path ) ) {
        wp_enqueue_script(
            'vitalead-load-more-featured',
            get_template_directory_uri() . $rel_path,
            array(),
            filemtime( $abs_path ),
            true 
        );
    }
}
add_action( 'wp_enqueue_scripts', 'vitalead_load_featured_js' );

// jQuery y WooCommerce al pie, salvo en carrito y pago
function vitalead_jquery_to_footer() {
    if ( function_exists( 'is_cart' ) && ( is_cart() || is_checkout() ) ) {
        return;
    }
    $handles = array( 'jquery', 'jquery-core', 'jquery-migrate', 'wc-jquery-blockui', 'wc-add-to-cart', 'wc-js-cookie', 'woocommerce', 'wc-zoom', 'wc-flexslider', 'wc-photoswipe', 'wc-photoswipe-ui-default', 'wc-single-product' );
    foreach ( $handles as $handle ) {
        wp_scripts()->add_data( $handle, 'group', 1 );
    }
}
add_action( 'wp_enqueue_scripts', 'vitalead_jquery_to_footer', 100 );

// Sin jquery-migrate, salvo en carrito y pago
function vitalead_remove_jquery_migrate() {
    if ( function_exists( 'is_cart' ) && ( is_cart() || is_checkout() ) ) {
        return;
    }
    $jquery = wp_scripts()->query( 'jquery', 'registered' );
    if ( ! $jquery ) {
        return;
    }
    $jquery->deps = array_diff( $jquery->deps, array( 'jquery-migrate' ) );
}
add_action( 'wp_enqueue_scripts', 'vitalead_remove_jquery_migrate', 100 );

// ---- Emoji de WordPress ----
function vitalead_disable_emojis() {
    remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
    remove_action( 'wp_enqueue_scripts', 'wp_enqueue_emoji_styles' );
    remove_action( 'wp_print_styles', 'print_emoji_styles' );
    add_filter( 'emoji_svg_url', '__return_false' );
}
add_action( 'init', 'vitalead_disable_emojis' );
}
add_action('after_setup_theme','vitalead_config',0);

require get_template_directory() . '/wc-modifications.php';