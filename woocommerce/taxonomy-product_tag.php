<?php

defined('ABSPATH') || exit;

get_header('shop');

$current_tag = get_queried_object();
?>
    <?php
    do_action('woocommerce_before_main_content');
    ?>

    <section>
        <h1 class="vitalead-reveal text-indigo-600">
            <?php echo esc_html($current_tag->name); ?>
        </h1>
        <?php if ($current_tag->description) : ?>
            <p class="text-zinc-200 mt-2">
                <?php echo esc_html($current_tag->description); ?>
            </p>
        <?php endif; ?>
    </section>

    <?php if (woocommerce_product_loop()) : ?>

        <?php
        do_action('woocommerce_before_shop_loop');
        ?>

        <?php woocommerce_product_loop_start(); ?>

            <?php while (have_posts()) : the_post(); ?>
                <?php
                do_action('woocommerce_shop_loop');
                wc_get_template_part('content', 'product');
                ?>
            <?php endwhile; ?>

        <?php woocommerce_product_loop_end(); ?>

        <?php
        do_action('woocommerce_after_shop_loop');
        ?>

    <?php else : ?>

        <?php do_action('woocommerce_no_products_found'); ?>

    <?php endif; ?>

    <?php

    do_action('woocommerce_after_main_content');
    ?>

<?php get_footer('shop'); ?>