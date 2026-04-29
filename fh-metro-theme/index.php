<?php get_header(); ?>

<main>
<?php if (have_posts()) : ?>
  <?php while (have_posts()) : the_post(); ?>
    <article class="article-card">
      <h2>
        <a href="<?php echo get_permalink(); ?>">
          <?php the_title(); ?>
        </a>
      </h2>

      <p><?php echo get_the_date(); ?></p>

      <?php if (has_post_thumbnail()) : ?>
        <?php the_post_thumbnail('large'); ?>
      <?php endif; ?>

      <?php the_excerpt(); ?>
    </article>
  <?php endwhile; ?>
<?php else : ?>
  <p>No posts found.</p>
<?php endif; ?>
</main>

<?php get_footer(); ?>