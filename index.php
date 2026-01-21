<?php get_header(); ?>

<main class="container" style="padding-top: 50px; padding-bottom: 50px;">
    <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
        <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
            <header class="entry-header">
                <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
            </header>
            <div class="entry-content">
                <?php the_excerpt(); ?>
            </div>
        </article>
        <hr style="border: 0; border-top: 1px solid var(--color-beige); margin: 30px 0;">
    <?php endwhile; endif; ?>
</main>

<?php get_footer(); ?>
