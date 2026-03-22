<?php get_header(); ?>

<main id="main-content">
    <div class="container" style="padding-top:60px;padding-bottom:80px;">
        <div style="display:grid;grid-template-columns:1fr 320px;gap:48px;align-items:start;">
            <div>
                <?php while ( have_posts() ) : the_post(); ?>
                    <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                        <?php if ( has_post_thumbnail() ) : ?>
                            <div style="margin-bottom:32px;border-radius:var(--radius-lg);overflow:hidden;">
                                <?php the_post_thumbnail( 'full', [ 'style' => 'width:100%;max-height:440px;object-fit:cover;' ] ); ?>
                            </div>
                        <?php endif; ?>
                        <div style="display:flex;gap:12px;align-items:center;margin-bottom:16px;flex-wrap:wrap;">
                            <span class="badge badge-primary"><?php the_category(', '); ?></span>
                            <span style="color:var(--color-muted);font-size:13px;"><?php echo get_the_date(); ?></span>
                            <span style="color:var(--color-muted);font-size:13px;"><?php echo get_the_author(); ?></span>
                        </div>
                        <h1 style="font-size:clamp(24px,3.5vw,40px);margin-bottom:24px;"><?php the_title(); ?></h1>
                        <div class="entry-content" style="color:#cbd5e1;line-height:1.85;font-size:16px;">
                            <?php the_content(); ?>
                        </div>
                        <div style="margin-top:48px;padding-top:32px;border-top:1px solid var(--color-border);">
                            <?php the_tags('<div style="display:flex;gap:8px;flex-wrap:wrap;">','','</div>'); ?>
                        </div>
                    </article>
                <?php endwhile; ?>
            </div>
            <aside>
                <?php if ( is_active_sidebar('blog-sidebar') ) : ?>
                    <?php dynamic_sidebar('blog-sidebar'); ?>
                <?php endif; ?>
            </aside>
        </div>
    </div>
</main>

<?php get_footer();
