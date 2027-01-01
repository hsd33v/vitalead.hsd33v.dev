<?php
// Pie de la ficha de producto
?>
    <div id="mobile-search-modal" class="mobile-search-modal hidden">
      <div class="mobile-search-content">
        <button id="close-mobile-search" class="close-btn" type="button" aria-label="Cerrar búsqueda">✕</button>
        <?php echo do_shortcode('[woo_search num="8" sku="on" description="on" price="on"]'); ?>
      </div>
    </div>

<footer id="colophon" class="site-footer z-50 xl:mt-5" role="contentinfo">
<section class=" grid content-between 2xl:min-h-[99.9dvh]">
  <div class="grid grid-rows-1 px-4">
    <div class="grid grid-cols-1">
      <div class=" w-fit h-fit xl:py-11">
        <p class="vitalead-reveal vtl text-indigo-600">VITALEAD</p>
      </div>
    </div>
  </div>

  <div class="grid grid-rows-1 px-4 pb-5">
    <div class="grid grid-cols-1">
      <div class="px-4  xl:w-[44dvw]">
        <p class="vitalead-reveal pb-5">We specialize in offering high-quality natural supplements formulated to support health, well-being, and overall balance. Our product range is designed for those seeking effective, safe, and scientifically backed solutions without compromising on the power of naturally derived ingredients.</p>
        <p class="vitalead-reveal">We work with standardized botanical extracts, vitamins, minerals, and bioactive compounds carefully selected for their purity, bioavailability, and efficacy. Each formula combines tradition and scientific evidence, prioritizing natural raw materials, responsible manufacturing processes, and rigorous quality controls.</p>
      </div>
    </div>
  </div>

  <div class="grid grid-rows-1 px-4">
    <div class="grid grid-cols-1 justify-items-end">
      <div>
        <h3 class="vitalead-reveal">A New Era of</h3>
        <h3 class="vitalead-reveal">Supplements</h3>
      </div>
    </div>
  </div>

  <div class="grid grid-rows-1 px-4 xl:py-5">
    <div class="grid grid-cols-1 justify-items-end">
      <div class="w-full xl:w-fit" >
        <form class="vitalead-reveal" action="<?php echo esc_url( admin_url('admin-post.php') ); ?>" method="POST">
                <input type="hidden" name="action" value="newsletter_subscribe">
                <?php wp_nonce_field('newsletter_subscribe'); ?>
                <div class="flex flex-col md:flex-row xl:ps-2 xl:pb-8 xl:pe-96">
                  <label for="mail" class="sr-only">Email</label>
                  <input type="email" name="email" class=" ps-2 form-control  sm:w-11/12 md:w-96 border-b-2  border-indigo-600 justify-center bg-transparent text-indigo-600 hover:text-indigo-300" id="mail" placeholder="Email">
                  <button class="py-2 min-w-32 min-h-12  font-mono text-sm border-b-2 border-indigo-600   justify-center bg-transparent text-indigo-600  hover:text-orange-400" type="submit">send</button>
                </div>
        </form>        
      </div>
      <div class="vitalead-reveal grid grid-cols-1 px-2 bg-orange-300  xl:w-fit"> 
              
                <p class="text-2xl text-indigo-500">All wellness in your email</p>
              
            </div>
    </div>
  </div>
  <div class="vitalead-reveal grid grid-rows-1 h-fit mb-11 lg:mb-8  border-t-2 border-indigo-600  site-info">
        <div class="grid grid-cols-2 lg:grid-cols-3 xl:grid-cols-8">
          <a class="py-3 inline-flex justify-center border-s-2  border-b-2 xl:border-b-2  border-e-2 border-indigo-600" href="<?php echo esc_url( $privacy_url ); ?>">privacy policy</a>
          <a class="py-3 inline-flex justify-center border-s-0 md:border-s-0 border-b-2 xl:border-b-2  border-e-2 border-indigo-600" href="<?php echo esc_url( $refund_url ); ?>">refund &amp; returns</a>
          <a class="py-3 inline-flex justify-center border-s-2 md:border-s-0 border-b-2 xl:border-b-2  border-e-2 border-indigo-600" href="https://github.com/hsd33v" aria-label="GitHub profile" rel="noopener noreferrer" target="_blank">github</a>
          <a class="py-3 inline-flex justify-center border-e-2 md:border-e-0 border-b-2 xl:border-b-2 lg:border-e-2 border-indigo-600" href="https://discord.com/" aria-label="Discord community" rel="noopener noreferrer" target="_blank">discord</a>
          <a class="py-3 inline-flex justify-center border-s-2 md:border-s-0 border-b-2 xl:border-b-2 border-e-2 border-indigo-600" href="https://www.twitch.tv/" aria-label="Twitch channel" rel="noopener noreferrer" target="_blank">twitch</a>
          <a class="py-3 inline-flex justify-center border-e-2 md:border-e-0 border-b-2 xl:border-b-2 lg:border-e-2 border-indigo-600" href="https://www.instagram.com/" aria-label="Instagram profile" rel="noopener noreferrer" target="_blank">instagram</a>
          <?php do_action( 'vitalead_credits' ); ?>
	        <a class="col-span-1 py-3 inline-flex justify-center border-s-2 md:border-s-0 border-b-2 xl:border-b-2 border-e-2 border-indigo-600 text-indigo-600 hover:text-orange-600" href="https://hsd33v.dev">concept web x hS3</a>
          <p class="col-span-1 py-3 inline-flex  justify-center font-mono text-indigo-600 hover:text-orange-600  border-e-2 md:border-e-0 border-b-2 xl:border-b-2 lg:border-e-2 border-indigo-600 "><?php echo antispambot( 'mail@hsd33v.dev' ); ?></p>
        </div>
      </div>
</section>  
</footer>
</div><!-- #page -->
<?php wp_footer(); ?>
</body>
</html>