<?php
/**
 * Fallback Index Template
 */
get_header();
?>
<section class="page-hero">
  <div class="container">
    <h1>Scott Obinna Architectural Metal Works</h1>
  </div>
</section>
<section class="section">
  <div class="container">
    <?php
    if ( have_posts() ) :
      while ( have_posts() ) :
        the_post();
        ?>
        <article style="margin-bottom:32px;">
          <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
          <?php the_excerpt(); ?>
        </article>
        <?php
      endwhile;
    endif;
    ?>
  </div>
</section>
<?php get_footer(); ?>
