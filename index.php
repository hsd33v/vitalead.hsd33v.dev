<?php
get_header();
// Imágenes del hero
$bottle_base   = site_url( '/wp-content/uploads/Nicotinamide-Riboside-v3' );
$bottle_srcset = "{$bottle_base}-512x512.webp 512w, {$bottle_base}-768x768.webp 768w, {$bottle_base}-1024x1024.webp 1024w, {$bottle_base}-1536x1536.webp 1536w";
$bottle_sizes  = '(max-width: 533px) 100vw, 533px';
$hero_base     = site_url( '/wp-content/uploads/fondo-vitalead-escritorio' );
$hero_p_base   = site_url( '/wp-content/uploads/fondo-vitalead-movil' );
$hero_srcset   = "{$hero_base}-768x512.webp 768w, {$hero_base}-1024x683.webp 1024w, {$hero_base}.webp 1536w";
$hero_p_srcset = "{$hero_p_base}-512x910.webp 512w, {$hero_p_base}-576x1024.webp 576w, {$hero_p_base}-768x1365.webp 768w, {$hero_p_base}.webp 864w";
$hero_sizes    = 'max(100vw, 150vh)';
$hero_p_sizes  = 'max(100vw, 56.25vh)';
// El frasco es la única imagen prioritaria
wp_high_priority_element_flag( false );
?>
  <section class="min-h-[100dvh]">
    <div class="grid grid-cols-1  justify-items-center">
      <div class="contenedor-fondo">
        <picture>
          <source media="(min-width:1024px)" srcset="<?php echo esc_attr( $hero_srcset ); ?>" sizes="<?php echo esc_attr( $hero_sizes ); ?>">
          <source srcset="<?php echo esc_attr( $hero_p_srcset ); ?>" sizes="<?php echo esc_attr( $hero_p_sizes ); ?>">
          <img src="<?php echo esc_url( "{$hero_p_base}.webp" ); ?>" srcset="<?php echo esc_attr( $hero_p_srcset ); ?>" sizes="<?php echo esc_attr( $hero_p_sizes ); ?>" alt="Paisaje montañas — Hero Vitalead" class="fondo-zoom w-full">
        </picture>
        <div class="contenido pt-[15rem] md:pt-[27rem] xl:pt-[24rem]">
          <div><img src="<?php echo esc_url( "{$bottle_base}-768x768.webp" ); ?>" srcset="<?php echo esc_attr( $bottle_srcset ); ?>" sizes="<?php echo esc_attr( $bottle_sizes ); ?>" width="768" height="768" class="w-[33.3333rem] imagen-flotante" alt="Frasco de suplemento Nicotinamide Riboside" fetchpriority="high"></div>
          <div class="w-[99dvw] xl:pt-[5rem]"><h1 class="vitalead-reveal hero text-center">VITALEAD</h1></div>
          <div class="contenedor-reflejo">
            <img src="<?php echo esc_url( "{$bottle_base}-768x768.webp" ); ?>" srcset="<?php echo esc_attr( $bottle_srcset ); ?>" sizes="<?php echo esc_attr( $bottle_sizes ); ?>" width="768" height="768" class="w-[33.3333rem] reflejo" alt="" aria-hidden="true">
          </div>  
        </div>

      </div>
    </div>
  </section>
  <?php
    $hero_js = get_template_directory() . '/js/hero-entrance.js';
    if ( file_exists( $hero_js ) ) {
        wp_print_inline_script_tag( file_get_contents( $hero_js ) );
    }
  ?>
<!-- Best sellers -->
  <section class="min-h-[66dvh]">
    <div class="grid grid-rows-1">
      <div class="grid grid-cols-1 p-2">
        <h2 class="vitalead-section-title xl:px-8 py-5">Best sellers</h2>
        <div class="marquee-productos">
          <div class="marquee-movimiento">
          <?php
            $best_sellers_ids = [ 258, 52, 379, 265, 375, 355, 359, 352, 376, 328, 70, 263, 335, 62, 285, 361, 367, 351, 353, 251, 273, 260 ];
            foreach ( $best_sellers_ids as $id ) {
                echo '<div class="item-producto">';

                vitalead_render_product_card( $id );
                echo '</div>';
            }
          ?>
          </div>
        </div>
      </div>    
    </div>
  </section>  <!-- Fondo: playa -->
  <section class=" my-44 min-h-[97dvh] beach bg-fixed">
    <div class="grid grid-rows-1 min-h-dvh justify-items-center">
      <div class="grid grid-cols-1">
        <div class="grid col-span-1 content-center">
          <p class="vitalead-reveal mx-2 lett1r text-center">A New Era of Supplements</p>
        </div>     
      </div>   
    </div>    
  </section>
  <!-- Destacados -->
  <section class="min-h-[97dvh] xl:mb-20">
    <div class="grid grid-rows-1">
      <div class="grid grid-cols-1 px-4">
        <h2 class="vitalead-section-title text-right  xl:px-11 py-5">Featured</h2>
          <div class="flex flex-row flex-wrap vitalR">
            <?php
              echo do_shortcode( '[productos_tag tag="featured" limit="12" orderby="popularity"]' );
            ?>
          </div>
      </div>        
    </div>
  </section>
  <!-- Fondo: correr -->
  <section class="my-44 xl:min-h-[100dvh]">
    <div class="grid grid-cols-1 content-center min-h-[100dvh] run xl:hidden">
      <p class="vitalead-reveal px-5 lett1r text-right font-sans">Vitalead for longer live</p>
    </div>
    <div class="flex flex-col xl:flex-row">
      <div class="hidden xl:block run xl:w-[50dvw] h-[50dvh] xl:min-h-[100dvh]">
          
        </div>
      <div class="grid content-center xl:w-[50dvw] h-[22dvh] xl:min-h-[100dvh]">
          <p class="vitalead-reveal hidden xl:block px-5 lett1r text-left  font-sans">Vitalead for longer live</p>
        </div>
    </div>
  </section>
  <!-- vitalResearch -->
  <section class="min-h-[97dvh] mt-20" >
    <div class="grid grid-rows-1 ">
      <div class="grid grid-cols-1">
        <h2 class="vitalead-section-title px-5 xl:px-11 py-5">vitalResearch</h2>
      </div>
    </div>
    <div class="grid grid-rows-1 ">
      <div class="grid grid-cols-1">
        <div class="grid grid-cols-[repeat(auto-fill,min(24rem,100%))] justify-center justify-items-center gap-3 min-[1572px]:gap-x-1.5 mx-auto px-2  max-w-[74.5rem] min-[1572px]:max-w-[98.125rem] w-full">
          <?php
            $args = array(
              'category_name' => 'suplement',
              'posts_per_page' => 12
            );
            $query = new WP_Query($args);
            if ($query->have_posts()) :
            while ($query->have_posts()) : $query->the_post();
          ?>
          <article id="post-<?php the_ID(); ?>" <?php post_class( 'vitalResearch vitalead-reveal-card p-2' ); ?>>
            <header class="flex flex-col">
                <?php 
                  if (has_post_thumbnail()) {
                    the_post_thumbnail('medium'); 
                  }
                ?>
                <h2 class="vitalead-reveal text-base"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
            </header>
            <div class="vitalead-reveal entry">
                <?php the_excerpt(); ?>
            </div>
          </article>
            <?php endwhile;
              wp_reset_postdata();
            else :
              echo 'Sorry, no posts matched your criteria.';
            endif;
            ?>
        </div>
      </div>
    </div>   
  </section>
  <!-- Fondo: cápsula -->  
  <section class="my-44 xl:min-h-[100dvh]">
    <div class="grid grid-cols-1 content-center min-h-[100dvh] pill xl:hidden">
      <p class="vitalead-reveal px-5 lett1r text-right font-sans">A New Era <br> of health</p>
    </div>
    <div class="flex flex-col xl:flex-row-reverse">
      <div class="pill hidden xl:block xl:w-[50dvw] h-[50dvh] xl:min-h-[100dvh]">
       
        </div>
      <div class="grid content-center xl:w-[50dvw] h-[22dvh] xl:min-h-[100dvh]">
          <p class="vitalead-reveal hidden xl:block px-5 lett1r text-right font-sans">A New Era <br> of health</p>
        </div>
    </div>
  </section>
<?php get_footer();?>