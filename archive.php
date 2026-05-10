<?php
/**
 * AutoDiag Pro AI - archive.php
 * Category, tag, and date archive template
 *
 * @package AutoDiag_Pro
 */

get_header(); ?>

<main id="main-content" class="autodiag-main archive-page">
<div class="container py-5">

    <!-- Archive Header -->
    <div class="archive-header mb-5">
        <div class="archive-label text-warning small text-uppercase fw-bold">
            <i class="fas fa-folder me-2"></i><?php echo esc_html(get_archive_type_label()); ?>
        </div>
        <h1 class="archive-title"><?php the_archive_title(); ?></h1>
        <?php the_archive_description('<p class="archive-description text-muted">', '</p>'); ?>
    </div>

    <?php if (have_posts()): ?>
    <div class="posts-grid">
        <?php while (have_posts()): the_post(); ?>
        <article id="post-<?php the_ID(); ?>" <?php post_class('post-card'); ?>>
            <?php if (has_post_thumbnail()): ?>
            <div class="post-thumbnail">
                <a href="<?php the_permalink(); ?>"><?php the_post_thumbnail('medium'); ?></a>
            </div>
            <?php endif; ?>
            <div class="post-card-body">
                <div class="post-meta">
                    <span class="post-date"><i class="fas fa-calendar me-1"></i><?php echo esc_html(get_the_date()); ?></span>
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
        'prev_text' => '<i class="fas fa-chevron-left"></i>',
        'next_text' => '<i class="fas fa-chevron-right"></i>',
    ]); ?>

    <?php else: ?>
    <div class="no-posts text-center py-5">
        <i class="fas fa-folder-open fa-3x text-muted mb-3"></i>
        <h3>No Posts Found</h3>
        <p class="text-muted">This archive is empty.</p>
        <a href="<?php echo esc_url(home_url('/')); ?>" class="btn btn-primary mt-3">Go Home</a>
    </div>
    <?php endif; ?>

</div>
</main>

<?php get_footer();

function get_archive_type_label() {
    if (is_category())     return 'Category';
    if (is_tag())          return 'Tag';
    if (is_author())       return 'Author';
    if (is_year())         return 'Year';
    if (is_month())        return 'Month';
    if (is_post_type_archive()) return 'Archive';
    return 'Archive';
}
