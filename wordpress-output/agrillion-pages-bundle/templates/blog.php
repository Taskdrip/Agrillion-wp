<?php defined('ABSPATH') || exit;
$d = fn($k) => APB_Defaults::value('blog', $k);
include APB_DIR . 'templates/_header.php';

// Query posts
$paged = max(1, get_query_var('paged'));
$posts = new WP_Query(['post_type'=>'post','posts_per_page'=>9,'paged'=>$paged,'post_status'=>'publish']);
?>

<!-- HERO -->
<section class="apb-page-hero" style="background-image:linear-gradient(to bottom,rgba(10,15,13,.7),rgba(10,15,13,.95)),url(<?php echo esc_url($d('hero_bg_image')); ?>);background-size:cover;background-position:center;">
    <div class="apb-container apb-text-center">
        <span class="apb-badge apb-badge-accent" style="margin-bottom:20px;">Insights & Analysis</span>
        <h1><?php echo esc_html($d('hero_headline')); ?></h1>
        <p class="apb-hero-sub"><?php echo esc_html($d('hero_subtext')); ?></p>
    </div>
</section>

<!-- POSTS GRID -->
<section class="apb-section">
    <div class="apb-container">
        <?php if ($posts->have_posts()): ?>
            <div class="apb-blog-grid">
                <?php while($posts->have_posts()): $posts->the_post(); ?>
                    <article class="apb-blog-card">
                        <?php if(has_post_thumbnail()): ?>
                            <a href="<?php the_permalink(); ?>" class="apb-blog-img">
                                <?php the_post_thumbnail('medium_large',['loading'=>'lazy']); ?>
                            </a>
                        <?php endif; ?>
                        <div class="apb-blog-body">
                            <div style="display:flex;gap:8px;align-items:center;margin-bottom:10px;flex-wrap:wrap;">
                                <?php the_category('<span class="apb-badge apb-badge-primary" style="font-size:10px;">','','</span>'); ?>
                                <span style="font-size:12px;color:var(--c-muted);"><?php echo get_the_date(); ?></span>
                            </div>
                            <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                            <p><?php echo wp_trim_words(get_the_excerpt(), 24); ?></p>
                            <a href="<?php the_permalink(); ?>" class="apb-read-more">
                                Read Article
                                <svg width="14" height="14" viewBox="0 0 24 24" stroke="currentColor" fill="none" stroke-width="2"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                            </a>
                        </div>
                    </article>
                <?php endwhile; wp_reset_postdata(); ?>
            </div>
            <div style="margin-top:48px;display:flex;justify-content:center;gap:12px;">
                <?php
                echo paginate_links([
                    'total'     => $posts->max_num_pages,
                    'current'   => $paged,
                    'prev_text' => '← Prev',
                    'next_text' => 'Next →',
                    'type'      => 'list',
                ]);
                ?>
            </div>
        <?php else: ?>
            <div class="apb-text-center" style="padding:80px 0;">
                <h3 style="color:var(--c-muted);margin-bottom:16px;">No articles published yet</h3>
                <p style="color:var(--c-muted);">Check back soon for expert agribusiness insights and commodity market analysis.</p>
                <a href="<?php echo esc_url(home_url('/')); ?>" class="apb-btn apb-btn-primary" style="margin-top:24px;">Return Home</a>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include APB_DIR . 'templates/_footer.php'; ?>
