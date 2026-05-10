<?php
/**
 * AutoDiag Pro AI - page.php
 * Default page template
 *
 * @package AutoDiag_Pro
 */

get_header(); ?>

<main id="main-content" class="autodiag-main default-page">
<div class="container py-5">
<div class="row">
    <div class="col-lg-8 offset-lg-2">
        <?php if (have_posts()): while (have_posts()): the_post(); ?>
        <article id="page-<?php the_ID(); ?>" <?php post_class('page-content-card'); ?>>
            <h1 class="page-title"><?php the_title(); ?></h1>
            <div class="page-content">
                <?php the_content(); ?>
            </div>
        </article>
        <?php endwhile; endif; ?>
    </div>
</div>
</div>
</main>

<?php get_footer();
