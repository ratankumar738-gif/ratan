<?php
/**
 * Template Name: AutoDiag User Dashboard
 * AutoDiag Pro AI — Front-end user dashboard page template.
 *
 * @package AutoDiag_Pro
 */

get_header(); ?>

<main class="adp-page-main adp-page-dashboard">
    <div class="adp-container">
        <?php
        // Include dashboard functions if not already loaded
        if ( ! function_exists( 'autodiag_dashboard_shortcode' ) ) {
            require_once get_template_directory() . '/includes/user-dashboard.php';
        }

        if ( is_user_logged_in() ) {
            autodiag_dashboard_render();
        } else {
            echo autodiag_dashboard_login_prompt();
        }
        ?>
    </div>
</main>

<?php get_footer(); ?>
