<?php
status_header( 404 );
nocache_headers();
get_header();
?>

<main id="error-404" class="min-h-screen flex items-center justify-center">
    <section class="w-full text-center">
    <div class="w-[93dvw] xl:w-[78dvw] mx-auto border-[.22rem] border-slate-800 pt-2"><h1 class="errorPage  text-slate-800 font-bold mb-4">404 ERROR PAGE</h1></div>
    <div class="w-[93dvw] xl:w-[78dvw] border-x-[.22rem] border-slate-800 mx-auto content-center marquee">              
            <h6 class="text-slate-800 marquee__item">the page you are looking for does not exist or has been moved the page you are looking for does not exist or has been moved the page you are looking for does not exist or has been moved</h6>
            <h6 class="text-slate-800 marquee__item">the page you are looking for does not exist or has been moved the page you are looking for does not exist or has been moved the page you are looking for does not exist or has been moved</h6>
    </div>
    <div class="flex flex-row  w-[93dvw] xl:w-[78dvw] mx-auto border-[.22rem] border-slate-800 justify-between">
        <div class=" xl:mx-0 px-3  xl:px-11 bg-slate-800  orange-400"><button class="font-mono text-slate-200 hover:text-orange-600" id="go-back">GO_BACK</button>
        <script>
            document.getElementById('go-back')?.addEventListener('click', () => {
            window.history.back();
            });
        </script>
        </div>
        <div class="xl:mx-0 px-3  xl:px-11 bg-slate-800">
            <a class="text-slate-200 hover:text-orange-600" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>">SHOP</a>
        </div>
        <div class="xl:mx-0 px-3  xl:px-11 bg-slate-800">
            <a class="text-slate-200 hover:text-orange-600" href="<?php echo esc_url( home_url( '/' ) ); ?>">GO_HOME</a>
        </div>
    </div>

</section>

</main>

<?php
get_footer();
