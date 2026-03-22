<?php
/**
 * Main template - used as fallback for all pages
 * @package AgrillionGlobal
 */
get_header(); ?>

    <main id="main-content">
        <div class="container" style="padding-top:60px; padding-bottom:60px;">
            <?php if ( have_posts() ) : ?>
                <div class="grid-3" style="gap:28px;">
                    <?php while ( have_posts() ) : the_post(); ?>
                        <article id="post-<?php the_ID(); ?>" <?php post_class('card'); ?>>
                            <?php if ( has_post_thumbnail() ) : ?>
                                <a href="<?php the_permalink(); ?>">
                                    <?php the_post_thumbnail( 'commodity-card', [ 'style' => 'width:100%;height:200px;object-fit:cover;' ] ); ?>
                                </a>
                            <?php endif; ?>
                            <div class="card-body">
                                <h3><a href="<?php the_permalink(); ?>" style="color:var(--color-text);"><?php the_title(); ?></a></h3>
                                <p style="margin-top:10px;"><?php the_excerpt(); ?></p>
                                <a href="<?php the_permalink(); ?>" class="btn btn-outline btn-sm" style="margin-top:16px;">Read More</a>
                            </div>
                        </article>
                    <?php endwhile; ?>
                </div>
                <div style="margin-top:40px;">
                    <?php the_posts_pagination(); ?>
                </div>
            <?php else : ?>
                <p class="text-muted">No content found.</p>
            <?php endif; ?>
        </div>
    </main>

<?php get_footer();
