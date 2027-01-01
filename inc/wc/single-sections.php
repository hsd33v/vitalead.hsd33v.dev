<?php
defined( 'ABSPATH' ) || exit;
// Best sellers, relacionados, destacados y vitalResearch bajo la ficha
add_action( 'woocommerce_after_single_product_summary', 'vitalead_open_output_related_products_container', 16 );
function vitalead_open_output_related_products_container(){
    // Best sellers
    echo' <div class="grid grid-rows-1  py-12"> ';
    echo' <div class="grid grid-cols-1"> ';
    echo'<h2 class="vitalead-section-title px-4 py-5">Best sellers</h2>';

    echo '<div class="flex flex-row flex-wrap marquee-productos">';

    $best_seller_ids = [ 258, 52, 379, 265, 375, 355, 359, 352, 376, 328, 70, 263, 335, 62, 285, 361, 367, 351, 353, 251, 273, 260 ];
    // La card cambia el producto global: se guarda y se restaura
    $current_product = $GLOBALS['product'] ?? null;
    echo '<div class="marquee-movimiento">';
    foreach ( $best_seller_ids as $id ) {
        echo '<div class="item-producto">';
        vitalead_render_product_card( $id );
        echo '</div>';
    }
    $GLOBALS['product'] = $current_product;
    echo '</div>';

    echo '</div>';

    echo '</div>';
    echo '</div>';

    // Relacionados
    echo '<div class="grid grid-rows-1 my-20">';
    echo '<div class="grid grid-cols-1">';
    echo'<h2 class="vitalead-section-title px-1 xl:px-6 xl:py-5 text-right">Related products</h2>';
    echo '<div class="vitalR">';
}
      add_action( 'woocommerce_after_single_product_summary', 'vitalead_close_output_related_products_container', 21 );
      function vitalead_close_output_related_products_container(){
      echo '<button id="loadMoreRelated" class="load-more-mobile w-full mt-6 py-3 text-center font-mono text-orange-600"> load </button>';


    echo    '</div>';
    echo    '</div>';
    echo    '</div>';

    // Destacados
    echo '<div class="grid grid-rows-1 my-20">';
    echo '<div class="grid grid-cols-1  ">';
    echo '<h2 class="vitalead-section-title px-1 pb-5 xl:px-4 xl:py-5">Featured</h2>';
    echo '<div class="vitalR">';
      echo do_shortcode( '[productos_tag tag="featured" limit="12"]' );
      echo '<button id="loadMoreFeatured" class="load-more-mobile w-full mt-6 py-3  text-center font-mono text-orange-600"> load </button>';

    echo '</div>';
    echo '</div>';
    echo '</div>';

    // vitalResearch
    echo '<div class="grid grid-rows-1 xl:mt-20 ">';
    echo '<div class="grid grid-cols-1">';
    echo'<h2 class="vitalead-section-title px-1 xl:px-4 xl:py-5 text-right">vitalResearch</h2>';
    echo '<div class="flex flex-row flex-wrap marquee-posts">';
    $args = array(
    'category_name' => 'suplement', 
    'posts_per_page' => 12 
    );
      $query = new WP_Query($args);

        if ($query->have_posts()) :
          echo '<div class="marquee-posts-track">';
          while ($query->have_posts()) : $query->the_post(); ?>
            <section class="my-12 w-96 mx-3">
              <article id="post-<?php the_ID(); ?>" <?php post_class( 'vitalResearch mx-3 p-2' ); ?>>
                <header class="flex flex-col">
                  <?php 
                    if (has_post_thumbnail()) {
                        the_post_thumbnail('medium'); 
                    }
                  ?>
                  <h2 class="text-base"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                </header>
                <div class="entry">
                  <?php the_excerpt(); ?>
                </div>
              </article>
            </section>
          <?php endwhile;
          echo '</div>';
          wp_reset_postdata();
          else :
            echo 'Sorry, no posts matched your criteria.';
          endif;
            echo '</div>';

    echo '</div>';
    echo '</div>';

}
