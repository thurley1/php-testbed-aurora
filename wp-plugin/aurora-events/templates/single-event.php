<?php get_header(); ?>
<main class="aurora-event">
    <h1><?php the_title(); ?></h1>
    <div class="body">
        <?php while (have_posts()) : the_post(); ?>
            <article><?php the_content(); ?></article>
        <?php endwhile; ?>
    </div>
</main>
<?php get_footer(); ?>
