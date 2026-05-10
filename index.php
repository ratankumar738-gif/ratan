<?php
/**
 * AutoDiag Pro AI - index.php
 * The main template file. WordPress falls back to this for unmatched templates.
 *
 * @package AutoDiag_Pro
 */

get_header(); ?>

<main id="main-content" class="autodiag-main">
    <div class="container py-5">
        <?php if (have_posts()): ?>
            <div class="posts-grid">
                <?php while (have_posts()): the_post(); ?>
                    <article id="post-<?php the_ID(); ?>" <?php post_class('post-card'); ?>>
                        <?php if (has_post_thumbnail()): ?>
                            <div class="post-thumbnail">
                                <a href="<?php the_permalink(); ?>">
                                    <?php the_post_thumbnail('medium_large'); ?>
                                </a>
                            </div>
                        <?php endif; ?>
                        <div class="post-card-body">
                            <div class="post-meta">
                                <span class="post-category"><?php the_category(', '); ?></span>
                                <span class="post-date"><?php echo esc_html(get_the_date()); ?></span>
                            </div>
                            <h2 class="post-card-title">
                                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                            </h2>
                            <p class="post-excerpt"><?php the_excerpt(); ?></p>
                            <a href="<?php the_permalink(); ?>" class="btn btn-outline-primary btn-sm">
                                Read More <i class="fas fa-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </article>
                <?php endwhile; ?>
            </div>

            <?php the_posts_pagination([
                'mid_size'  => 2,
                'prev_text' => '<i class="fas fa-chevron-left"></i> Previous',
                'next_text' => 'Next <i class="fas fa-chevron-right"></i>',
            ]); ?>

        <?php else: ?>
            <div class="no-posts text-center py-5">
                <i class="fas fa-search fa-3x text-muted mb-3"></i>
                <h3>Nothing Found</h3>
                <p class="text-muted">No posts found. Try searching or visiting our DTC database.</p>
                <a href="<?php echo esc_url(home_url('/dtc-search/')); ?>" class="btn btn-primary mt-3">
                    <i class="fas fa-search me-2"></i>Search DTC Codes
                </a>
            </div>
        <?php endif; ?>
    </div>
</main>

<?php get_footer();
