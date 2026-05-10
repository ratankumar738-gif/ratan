<!DOCTYPE html>
<html <?php language_attributes(); ?> class="no-js">
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="theme-color" content="#080c14">

    <?php wp_head(); ?>

    <!-- Preconnect for performance -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <!-- Inline critical CSS for above-fold -->
    <style>
        /* Prevent FOUC */
        body { visibility: hidden; }
        body.loaded { visibility: visible; }
    </style>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<!-- Remove no-JS class, mark loaded -->
<script>
    document.documentElement.classList.remove('no-js');
    document.documentElement.classList.add('js');
    document.addEventListener('DOMContentLoaded', function() {
        document.body.classList.add('loaded');
    });
</script>

<!-- Toast Notification Container -->
<div class="toast-container" id="toast-container" aria-live="polite"></div>

<!-- ============================================================
     HEADER
     ============================================================ -->
<header class="site-header" id="site-header" role="banner">
    <div class="header-inner">

        <!-- LOGO -->
        <a href="<?php echo esc_url( home_url('/') ); ?>" class="site-logo" aria-label="<?php bloginfo('name'); ?> - Home">
            <div class="logo-icon" aria-hidden="true">🔧</div>
            <div>
                <span class="logo-text">Auto<span>Diag</span> Pro</span>
                <span class="logo-sub">AI Diagnostic Platform</span>
            </div>
        </a>

        <!-- DESKTOP NAVIGATION -->
        <nav class="main-nav" role="navigation" aria-label="Main Navigation">
            <a href="<?php echo esc_url( home_url('/') ); ?>" class="nav-link <?php echo is_home() || is_front_page() ? 'active' : ''; ?>">
                <i class="fas fa-home" aria-hidden="true"></i> Home
            </a>
            <a href="<?php echo esc_url( home_url('/dtc-search/') ); ?>" class="nav-link <?php echo is_page('dtc-search') ? 'active' : ''; ?>">
                <i class="fas fa-search" aria-hidden="true"></i> DTC Search
            </a>
            <a href="<?php echo esc_url( home_url('/vehicle-selection/') ); ?>" class="nav-link <?php echo is_page('vehicle-selection') ? 'active' : ''; ?>">
                <i class="fas fa-car" aria-hidden="true"></i> Vehicles
            </a>
            <a href="<?php echo esc_url( home_url('/ai-diagnostic/') ); ?>" class="nav-link <?php echo is_page('ai-diagnostic') ? 'active' : ''; ?>">
                <i class="fas fa-robot" aria-hidden="true"></i> AI Diagnosis
            </a>
            <a href="<?php echo esc_url( home_url('/repair-guides/') ); ?>" class="nav-link <?php echo is_page('repair-guides') ? 'active' : ''; ?>">
                <i class="fas fa-book" aria-hidden="true"></i> Guides
            </a>
            <a href="<?php echo esc_url( home_url('/blog/') ); ?>" class="nav-link <?php echo is_home() && ! is_front_page() ? 'active' : ''; ?>">
                <i class="fas fa-rss" aria-hidden="true"></i> Blog
            </a>
        </nav>

        <!-- HEADER ACTIONS -->
        <div class="header-cta">
            <?php if ( is_user_logged_in() ) : ?>
                <a href="<?php echo esc_url( home_url('/dashboard/') ); ?>" class="btn btn-secondary btn-sm">
                    <i class="fas fa-tachometer-alt" aria-hidden="true"></i>
                    <span>Dashboard</span>
                </a>
                <a href="<?php echo wp_logout_url( home_url() ); ?>" class="btn btn-outline btn-sm">
                    <i class="fas fa-sign-out-alt" aria-hidden="true"></i>
                </a>
            <?php else : ?>
                <a href="<?php echo esc_url( wp_login_url() ); ?>" class="btn btn-secondary btn-sm">
                    <i class="fas fa-sign-in-alt" aria-hidden="true"></i> Login
                </a>
                <a href="<?php echo esc_url( wp_registration_url() ); ?>" class="btn btn-primary btn-sm">
                    <i class="fas fa-user-plus" aria-hidden="true"></i> Register
                </a>
            <?php endif; ?>

            <!-- Mobile Menu Toggle -->
            <button class="menu-toggle" id="menu-toggle" aria-label="Toggle Mobile Menu" aria-expanded="false" aria-controls="mobile-nav">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>

    </div><!-- .header-inner -->

    <!-- MOBILE NAVIGATION -->
    <nav class="mobile-nav" id="mobile-nav" aria-label="Mobile Navigation" role="navigation">
        <a href="<?php echo esc_url( home_url('/') ); ?>" class="nav-link">
            <i class="fas fa-home" aria-hidden="true"></i> Home
        </a>
        <a href="<?php echo esc_url( home_url('/dtc-search/') ); ?>" class="nav-link">
            <i class="fas fa-search" aria-hidden="true"></i> DTC Search
        </a>
        <a href="<?php echo esc_url( home_url('/vehicle-selection/') ); ?>" class="nav-link">
            <i class="fas fa-car" aria-hidden="true"></i> Vehicle Selection
        </a>
        <a href="<?php echo esc_url( home_url('/ai-diagnostic/') ); ?>" class="nav-link">
            <i class="fas fa-robot" aria-hidden="true"></i> AI Diagnostic
        </a>
        <a href="<?php echo esc_url( home_url('/repair-guides/') ); ?>" class="nav-link">
            <i class="fas fa-book" aria-hidden="true"></i> Repair Guides
        </a>
        <a href="<?php echo esc_url( home_url('/blog/') ); ?>" class="nav-link">
            <i class="fas fa-rss" aria-hidden="true"></i> Blog
        </a>
        <a href="<?php echo esc_url( home_url('/contact/') ); ?>" class="nav-link">
            <i class="fas fa-envelope" aria-hidden="true"></i> Contact
        </a>

        <?php if ( is_user_logged_in() ) : ?>
            <div class="border-top mt-2">
                <a href="<?php echo esc_url( home_url('/dashboard/') ); ?>" class="nav-link">
                    <i class="fas fa-tachometer-alt"></i> My Dashboard
                </a>
                <a href="<?php echo wp_logout_url( home_url() ); ?>" class="nav-link">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        <?php else : ?>
            <div class="border-top mt-2 flex gap-2">
                <a href="<?php echo esc_url( wp_login_url() ); ?>" class="btn btn-secondary btn-full">Login</a>
                <a href="<?php echo esc_url( wp_registration_url() ); ?>" class="btn btn-primary btn-full">Register</a>
            </div>
        <?php endif; ?>
    </nav>

</header><!-- .site-header -->

<!-- Page content wrapper starts here -->
<div id="page" class="site-wrapper">
