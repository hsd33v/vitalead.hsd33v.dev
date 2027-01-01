<?php get_header();?>
<?php
    if ( have_posts() ):
    while ( have_posts() ) : the_post();
?>
<div class="container-lg">
    <article>
    <h1><?php the_title();?></h1>
    <div><?php the_content();?></div>
    </article>
</div>
<?php
    endwhile;
    else:
?>
<p>Sorry, no posts matched your criteria.</p>
<?php endif; ?>
<?php get_footer();?>
 