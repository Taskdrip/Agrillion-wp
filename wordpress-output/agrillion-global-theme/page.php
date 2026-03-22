<?php get_header(); ?>

<main id="main-content">
    <div class="container" style="padding-top:60px;padding-bottom:80px;">
        <?php while ( have_posts() ) : the_post(); ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                <header style="margin-bottom:40px;padding-bottom:32px;border-bottom:1px solid var(--color-border);">
                    <h1 style="font-size:clamp(28px,4vw,48px);"><?php the_title(); ?></h1>
                </header>
                <div class="entry-content" style="color:#cbd5e1;line-height:1.8;max-width:820px;">
                    <?php the_content(); ?>
                </div>
            </article>
        <?php endwhile; ?>
    </div>
</main>

<?php get_footer();
