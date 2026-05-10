<?php
/**
 * AutoDiag Pro AI - single.php
 * Template for single blog posts and repair guides
 *
 * @package AutoDiag_Pro
 */

get_header(); ?>

<main id="main-content" class="autodiag-main single-post-page">
<div class="container py-5">
<div class="row">

    <!-- Main Content -->
    <div class="col-lg-8">
        <?php if (have_posts()): while (have_posts()): the_post(); ?>

        <article id="post-<?php the_ID(); ?>" <?php post_class('single-post-card'); ?>>

            <!-- Post Header -->
            <header class="post-header">
                <div class="post-meta-row">
                    <span class="post-category"><?php the_category(', '); ?></span>
                    <span class="post-date"><i class="fas fa-calendar me-1"></i><?php echo esc_html(get_the_date()); ?></span>
                    <span class="post-read-time"><i class="fas fa-clock me-1"></i><?php echo esc_html(ceil(str_word_count(get_the_content()) / 200)); ?> min read</span>
                </div>
                <h1 class="post-title"><?php the_title(); ?></h1>
                <div class="post-author-row">
                    <?php echo get_avatar(get_the_author_meta('ID'), 36); ?>
                    <span><?php the_author(); ?></span>
                </div>
            </header>

            <!-- Featured Image -->
            <?php if (has_post_thumbnail()): ?>
            <div class="post-featured-image">
                <?php the_post_thumbnail('large'); ?>
            </div>
            <?php endif; ?>

            <!-- Content -->
            <div class="post-content">
                <?php the_content(); ?>
            </div>

            <!-- Tags -->
            <?php the_tags('<div class="post-tags"><i class="fas fa-tags me-2"></i>', ' ', '</div>'); ?>

            <!-- Share Bar -->
            <div class="post-share-bar">
                <span>Share:</span>
                <a href="https://wa.me/?text=<?php echo urlencode(get_the_title() . ' ' . get_permalink()); ?>" target="_blank" rel="noopener noreferrer" class="share-btn share-whatsapp">
                    <i class="fab fa-whatsapp"></i>
                </a>
                <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode(get_permalink()); ?>" target="_blank" rel="noopener noreferrer" class="share-btn share-facebook">
                    <i class="fab fa-facebook"></i>
                </a>
                <button class="share-btn share-copy" onclick="navigator.clipboard.writeText('<?php the_permalink(); ?>')">
                    <i class="fas fa-link"></i>
                </button>
            </div>

        </article>

        <!-- Comments -->
        <?php if (comments_open() || get_comments_number()): ?>
        <div class="post-comments">
            <?php comments_template(); ?>
        </div>
        <?php endif; ?>

        <!-- Related Posts -->
        <?php
        $related = new WP_Query([
            'category__in'   => wp_get_post_categories(get_the_ID()),
            'post__not_in'   => [get_the_ID()],
            'posts_per_page' => 3,
            'orderby'        => 'rand',
        ]);
        if ($related->have_posts()):
        ?>
        <div class="related-posts mt-5">
            <h3 class="section-title">Related Articles</h3>
            <div class="related-grid">
                <?php while ($related->have_posts()): $related->the_post(); ?>
                <div class="related-card">
                    <?php if (has_post_thumbnail()): ?>
                    <div class="related-thumb"><?php the_post_thumbnail('thumbnail'); ?></div>
                    <?php endif; ?>
                    <div class="related-info">
                        <h5><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h5>
                        <span class="text-muted small"><?php echo esc_html(get_the_date()); ?></span>
                    </div>
                </div>
                <?php endwhile; wp_reset_postdata(); ?>
            </div>
        </div>
        <?php endif; ?>

        <?php endwhile; endif; ?>
    </div>

    <!-- Sidebar -->
    <div class="col-lg-4">
        <aside class="autodiag-sidebar">

            <!-- DTC Quick Search -->
            <div class="sidebar-widget dtc-search-widget">
                <h4 class="widget-title"><i class="fas fa-search me-2"></i>DTC Quick Search</h4>
                <div class="widget-search-form">
                    <input type="text" class="form-control" id="sidebar-dtc-input" placeholder="Enter code e.g. P0171" maxlength="6">
                    <button class="btn btn-primary w-100 mt-2" onclick="
                        const v = document.getElementById('sidebar-dtc-input').value.trim().toUpperCase();
                        if(v) window.location.href='<?php echo esc_url(home_url('/dtc-search/')); ?>?code='+encodeURIComponent(v);
                    ">Search</button>
                </div>
            </div>

            <!-- Popular DTC -->
            <div class="sidebar-widget">
                <h4 class="widget-title"><i class="fas fa-fire me-2 text-warning"></i>Popular Codes</h4>
                <?php
                $popular = autodiag_get_popular_dtc(6);
                if ($popular):
                    foreach ($popular as $dtc):
                ?>
                <div class="sidebar-dtc-item">
                    <a href="<?php echo esc_url(home_url('/dtc-search/?code=' . $dtc['code'])); ?>" class="dtc-code-link">
                        <span class="dtc-code-badge"><?php echo esc_html($dtc['code']); ?></span>
                        <span class="dtc-short-desc"><?php echo esc_html(wp_trim_words($dtc['description'], 7)); ?></span>
                    </a>
                </div>
                <?php endforeach; endif; ?>
            </div>

            <!-- AI Chat CTA -->
            <div class="sidebar-widget ai-cta-widget">
                <div class="ai-cta-content">
                    <i class="fas fa-robot fa-2x text-warning mb-2"></i>
                    <h4>Need Help?</h4>
                    <p class="text-muted small">Ask our AI diagnostic assistant — available 24/7 in Hindi &amp; English.</p>
                    <button class="btn btn-primary btn-sm w-100" onclick="if(window.ChatbotModule) ChatbotModule.open()">
                        <i class="fas fa-comment-dots me-2"></i>Chat with AI
                    </button>
                </div>
            </div>

            <!-- Recent Posts -->
            <div class="sidebar-widget">
                <h4 class="widget-title"><i class="fas fa-newspaper me-2"></i>Recent Posts</h4>
                <?php
                $recent = new WP_Query(['posts_per_page' => 5, 'post__not_in' => [get_the_ID()]]);
                while ($recent->have_posts()): $recent->the_post(); ?>
                <div class="sidebar-recent-item">
                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                    <span class="text-muted small d-block"><?php echo esc_html(get_the_date()); ?></span>
                </div>
                <?php endwhile; wp_reset_postdata(); ?>
            </div>

        </aside>
    </div>

</div><!-- .row -->
</div><!-- .container -->
</main>

<?php get_footer();
