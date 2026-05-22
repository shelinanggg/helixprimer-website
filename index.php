<?php
/**
 * HelixPrimer — index.php (fallback template)
 */
get_header();
?>
<main style="padding-top:90px; min-height:60vh;">
  <div class="hp-container" style="padding-top:60px; padding-bottom:60px;">
    <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
      <h1><?php the_title(); ?></h1>
      <div style="margin-top:20px;"><?php the_content(); ?></div>
    <?php endwhile; else: ?>
      <p>Tidak ada konten.</p>
    <?php endif; ?>
  </div>
</main>
<?php get_footer(); ?>
