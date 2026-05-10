<?php
/**
 * Template Name: Homepage
 * Homepage template with hero, DTC quick search, vehicle selector, popular codes, features
 * @package AutoDiagPro
 */

get_header();
?>

<!-- ============================================================
     HERO SECTION
     ============================================================ -->
<section class="hero" id="hero" aria-labelledby="hero-heading">
    <div class="hero-bg" aria-hidden="true">
        <div class="hero-grid"></div>
        <!-- Animated scan line -->
        <div class="scan-line"></div>
    </div>

    <div class="container" style="position:relative;z-index:2;">
        <div class="hero-content">

            <div class="hero-badge">
                <span class="hero-badge-dot" aria-hidden="true"></span>
                v1.0 · AI-Powered OBD2 Diagnostic Platform · India's #1
            </div>

            <h1 class="hero-title" id="hero-heading">
                <span class="line-1">Professional</span>
                <span class="line-2">Auto Diagnosis</span>
                <span class="line-3">Powered by AI</span>
            </h1>

            <p class="hero-desc">
                Instantly decode <strong>1000+ DTC codes</strong> with step-by-step repair guidance.
                AI-powered diagnostic assistant for Toyota, Honda, Hyundai, Tata, Maruti &amp; more.
                Built for mechanics, technicians, and car owners.
            </p>

            <div class="hero-actions">
                <a href="<?php echo esc_url( home_url('/dtc-search/') ); ?>" class="btn btn-primary btn-lg">
                    <i class="fas fa-search" aria-hidden="true"></i>
                    Search DTC Code
                </a>
                <a href="<?php echo esc_url( home_url('/ai-diagnostic/') ); ?>" class="btn btn-secondary btn-lg">
                    <i class="fas fa-robot" aria-hidden="true"></i>
                    AI Diagnosis
                </a>
            </div>

            <!-- Stats -->
            <div class="hero-stats" aria-label="Platform Statistics">
                <div class="hero-stat">
                    <span class="hero-stat-value" data-count="1000">1000+</span>
                    <span class="hero-stat-label">DTC Codes</span>
                </div>
                <div class="hero-stat">
                    <span class="hero-stat-value" data-count="14">14</span>
                    <span class="hero-stat-label">Manufacturers</span>
                </div>
                <div class="hero-stat">
                    <span class="hero-stat-value" data-count="50">50+</span>
                    <span class="hero-stat-label">Repair Guides</span>
                </div>
                <div class="hero-stat">
                    <span class="hero-stat-value" data-count="24">24/7</span>
                    <span class="hero-stat-label">AI Support</span>
                </div>
            </div>

            <!-- Quick Search Bar -->
            <div class="quick-search mt-4" id="quick-search-bar">
                <div class="quick-search-title">
                    <i class="fas fa-bolt" aria-hidden="true"></i>
                    Quick DTC Search
                </div>
                <div class="quick-search-grid">
                    <div class="form-group mb-0">
                        <label class="form-label" for="qs-make">Make</label>
                        <select class="form-select" id="qs-make" name="make">
                            <option value="">Select Make</option>
                            <?php
                            $makes = autodiag_get_makes_list();
                            foreach ( $makes as $make ) {
                                echo '<option value="' . esc_attr($make) . '">' . esc_html($make) . '</option>';
                            }
                            ?>
                        </select>
                    </div>
                    <div class="form-group mb-0">
                        <label class="form-label" for="qs-model">Model</label>
                        <select class="form-select" id="qs-model" name="model" disabled>
                            <option value="">Select Model</option>
                        </select>
                    </div>
                    <div class="form-group mb-0">
                        <label class="form-label" for="qs-code">DTC Code</label>
                        <input
                            type="text"
                            class="form-control dtc-code-input"
                            id="qs-code"
                            name="dtc_code"
                            placeholder="e.g. P0171"
                            maxlength="7"
                            style="text-align:left;font-size:1rem;letter-spacing:0.1em;"
                        >
                    </div>
                    <div>
                        <label class="form-label" style="visibility:hidden;">Go</label>
                        <button type="button" class="btn btn-primary btn-full" id="quick-search-btn">
                            <i class="fas fa-search" aria-hidden="true"></i> Diagnose
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ============================================================
     BRAND LOGOS STRIP
     ============================================================ -->
<section class="section-sm" style="background:var(--clr-bg-panel);border-top:1px solid var(--clr-border);border-bottom:1px solid var(--clr-border);" aria-label="Supported Vehicle Brands">
    <div class="container">
        <p class="text-center text-muted font-mono" style="font-size:0.7rem;letter-spacing:0.15em;text-transform:uppercase;margin-bottom:1.5rem;">
            Supporting <?php echo count(autodiag_get_makes_list()); ?>+ vehicle manufacturers
        </p>
        <div class="brands-row">
            <?php
            $brands_with_emoji = [
                'Toyota' => '🚗',
                'Honda' => '🏎',
                'Hyundai' => '🚙',
                'Kia' => '🚘',
                'Maruti Suzuki' => '🛻',
                'Tata' => '🚐',
                'Mahindra' => '🚜',
                'BMW' => '🏁',
                'Mercedes' => '⭐',
                'Ford' => '🔵',
                'Volkswagen' => '⚙️',
                'Renault' => '🔷',
                'Nissan' => '🔩',
                'Audi' => '🔘',
            ];

            foreach ( $brands_with_emoji as $brand => $emoji ) {
                echo '<div class="brand-pill">' . $emoji . ' ' . esc_html($brand) . '</div>';
            }
            ?>
        </div>
    </div>
</section>

<!-- ============================================================
     POPULAR DTC CODES
     ============================================================ -->
<section class="section" id="popular-dtc" aria-labelledby="popular-dtc-heading">
    <div class="container">

        <div class="section-header">
            <span class="section-badge">
                <i class="fas fa-fire" aria-hidden="true"></i>
                Most Searched
            </span>
            <h2 class="section-title" id="popular-dtc-heading">
                Popular <span>DTC Codes</span>
            </h2>
            <div class="divider" aria-hidden="true"></div>
            <p class="section-desc">
                The most commonly diagnosed fault codes. Click any code for full diagnosis guide, sensor values, and repair cost.
            </p>
        </div>

        <!-- Category Filter Tabs -->
        <div class="code-tabs" role="tablist" aria-label="DTC Categories">
            <button class="code-tab active" role="tab" aria-selected="true" data-cat="all">All Codes</button>
            <button class="code-tab" role="tab" aria-selected="false" data-cat="generic">Generic OBD2</button>
            <button class="code-tab" role="tab" aria-selected="false" data-cat="abs">ABS</button>
            <button class="code-tab" role="tab" aria-selected="false" data-cat="airbag">Airbag</button>
            <button class="code-tab" role="tab" aria-selected="false" data-cat="transmission">Transmission</button>
            <button class="code-tab" role="tab" aria-selected="false" data-cat="ecu">ECU / CAN</button>
        </div>

        <!-- DTC Cards Grid -->
        <div class="dtc-grid" id="dtc-cards-grid" aria-live="polite">
            <?php
            $popular = autodiag_get_popular_dtc(8);
            foreach ( $popular as $dtc ) :
            ?>
            <article class="dtc-card" data-code="<?php echo esc_attr($dtc->code); ?>"
                     data-cat="<?php echo esc_attr($dtc->category); ?>"
                     role="button" tabindex="0"
                     aria-label="View details for <?php echo esc_attr($dtc->code); ?>">
                <div class="dtc-card-code"><?php echo esc_html($dtc->code); ?></div>
                <div class="dtc-card-title"><?php echo esc_html($dtc->description); ?></div>
                <div class="dtc-card-desc"><?php echo esc_html( mb_substr($dtc->symptoms ?? '', 0, 80) . '...' ); ?></div>
                <div class="dtc-card-footer">
                    <?php echo autodiag_get_severity_badge( $dtc->severity ); ?>
                    <div class="badge badge-blue">
                        <i class="fas fa-eye" aria-hidden="true"></i>
                        <?php echo number_format($dtc->view_count); ?> views
                    </div>
                </div>
            </article>
            <?php endforeach; ?>

            <!-- Loading skeleton placeholders (hidden, shown during AJAX) -->
            <div class="dtc-card skeleton hidden" style="height:160px;" aria-hidden="true"></div>
            <div class="dtc-card skeleton hidden" style="height:160px;" aria-hidden="true"></div>
        </div>

        <div class="text-center mt-4">
            <a href="<?php echo esc_url( home_url('/dtc-search/') ); ?>" class="btn btn-outline btn-lg">
                <i class="fas fa-database" aria-hidden="true"></i>
                View All 1000+ DTC Codes
            </a>
        </div>

    </div>
</section>

<!-- ============================================================
     AI FEATURES SECTION
     ============================================================ -->
<section class="section" style="background:var(--clr-bg-panel);" aria-labelledby="ai-features-heading">
    <div class="container">

        <div class="section-header">
            <span class="section-badge">
                <i class="fas fa-robot" aria-hidden="true"></i>
                AI-Powered
            </span>
            <h2 class="section-title" id="ai-features-heading">
                Diagnostic Tools &amp; <span>Features</span>
            </h2>
            <div class="divider" aria-hidden="true"></div>
            <p class="section-desc">
                Professional-grade diagnostic tools powered by artificial intelligence. From DTC decoding to live wiring diagram lookup.
            </p>
        </div>

        <div class="grid-3">
            <?php
            $features = [
                ['icon' => '🔍', 'blue' => false, 'title' => 'AI DTC Decoder', 'desc' => 'Instant fault code interpretation with manufacturer-specific data, symptoms, causes, and step-by-step repair procedures.'],
                ['icon' => '🤖', 'blue' => true,  'title' => 'AI Chat Assistant', 'desc' => 'Conversational diagnostic guide. Describe your problem in plain language — AI asks the right questions and guides you to the fix.'],
                ['icon' => '🚗', 'blue' => false, 'title' => 'Vehicle Identification', 'desc' => 'Select make, model, year, and engine type to get vehicle-specific common issues, known faults, and recall information.'],
                ['icon' => '📊', 'blue' => true,  'title' => 'Sensor Values Database', 'desc' => 'Comprehensive reference for voltage, resistance, and waveform data for hundreds of sensors across all major vehicles.'],
                ['icon' => '🔌', 'blue' => false, 'title' => 'Wiring Diagrams', 'desc' => 'ECU pinouts, fuse box layouts, and connector diagrams for efficient electrical diagnosis and repair.'],
                ['icon' => '📄', 'blue' => true,  'title' => 'PDF Report Generator', 'desc' => 'Generate professional diagnostic reports to share with customers or for your workshop records.'],
                ['icon' => '🏎', 'blue' => false, 'title' => 'VIN Decoder', 'desc' => 'Decode any VIN number to get complete vehicle specifications, factory options, and manufacturing details.'],
                ['icon' => '🔧', 'blue' => true,  'title' => 'Repair Cost Estimator', 'desc' => 'Get estimated repair costs with parts and labor breakdown based on your location and vehicle type.'],
                ['icon' => '📹', 'blue' => false, 'title' => 'Repair Video Guides', 'desc' => 'Step-by-step video instructions for common repairs. Learn the right way with visual guidance from experts.'],
            ];

            foreach ( $features as $feature ) :
            ?>
            <div class="feature-card">
                <div class="feature-icon <?php echo $feature['blue'] ? 'blue' : ''; ?>" aria-hidden="true">
                    <?php echo $feature['icon']; ?>
                </div>
                <h3 class="feature-title"><?php echo esc_html($feature['title']); ?></h3>
                <p class="feature-desc"><?php echo esc_html($feature['desc']); ?></p>
            </div>
            <?php endforeach; ?>
        </div>

    </div>
</section>

<!-- ============================================================
     HOW IT WORKS
     ============================================================ -->
<section class="section" aria-labelledby="how-it-works-heading">
    <div class="container">

        <div class="section-header">
            <span class="section-badge">
                <i class="fas fa-route" aria-hidden="true"></i>
                Simple Process
            </span>
            <h2 class="section-title" id="how-it-works-heading">
                How <span>AutoDiag Pro</span> Works
            </h2>
            <div class="divider" aria-hidden="true"></div>
        </div>

        <div class="grid-4">
            <?php
            $steps = [
                ['num' => '01', 'icon' => '🚗', 'title' => 'Select Vehicle',     'desc' => 'Choose your vehicle make, model, year and engine type.'],
                ['num' => '02', 'icon' => '🔍', 'title' => 'Enter DTC Code',     'desc' => 'Type the fault code from your scan tool or OBD2 reader.'],
                ['num' => '03', 'icon' => '🤖', 'title' => 'AI Analysis',        'desc' => 'AI analyzes your vehicle data and fault code instantly.'],
                ['num' => '04', 'icon' => '🔧', 'title' => 'Follow the Steps',   'desc' => 'Get step-by-step diagnosis and repair guidance.'],
            ];
            foreach ( $steps as $step ) :
            ?>
            <div class="card text-center" style="padding:2rem 1.5rem;">
                <div style="font-family:var(--font-body);font-size:0.65rem;letter-spacing:0.2em;color:var(--clr-orange);margin-bottom:0.5rem;text-transform:uppercase;">
                    STEP <?php echo esc_html($step['num']); ?>
                </div>
                <div style="font-size:3rem;margin-bottom:1rem;" aria-hidden="true"><?php echo $step['icon']; ?></div>
                <h3 class="feature-title" style="font-size:1rem;"><?php echo esc_html($step['title']); ?></h3>
                <p style="font-size:0.85rem;color:var(--clr-text-secondary);margin-top:0.5rem;line-height:1.6;">
                    <?php echo esc_html($step['desc']); ?>
                </p>
            </div>
            <?php endforeach; ?>
        </div>

    </div>
</section>

<!-- ============================================================
     CTA SECTION
     ============================================================ -->
<section class="section" style="background:var(--clr-bg-panel);" aria-labelledby="cta-heading">
    <div class="container text-center">
        <div style="max-width:680px;margin:0 auto;">
            <span class="section-badge mb-3" style="display:inline-flex;">
                <i class="fas fa-bolt" aria-hidden="true"></i>
                Start Diagnosing Now
            </span>
            <h2 class="section-title" id="cta-heading">
                Your <span>Workshop-Grade</span> Diagnostic Partner
            </h2>
            <p class="section-desc mb-4">
                Stop guessing. Start diagnosing with precision. Whether you're a seasoned mechanic or a car owner, AutoDiag Pro gives you the data you need.
            </p>
            <div class="flex gap-3 justify-center flex-wrap">
                <a href="<?php echo esc_url( home_url('/vehicle-selection/') ); ?>" class="btn btn-primary btn-xl">
                    <i class="fas fa-car" aria-hidden="true"></i>
                    Start Diagnosis
                </a>
                <a href="<?php echo esc_url( wp_registration_url() ); ?>" class="btn btn-outline btn-xl">
                    <i class="fas fa-user-plus" aria-hidden="true"></i>
                    Free Registration
                </a>
            </div>
        </div>
    </div>
</section>

<!-- ============================================================
     TESTIMONIALS (placeholder)
     ============================================================ -->
<section class="section" aria-labelledby="testimonials-heading">
    <div class="container">
        <div class="section-header">
            <span class="section-badge"><i class="fas fa-star" aria-hidden="true"></i> Reviews</span>
            <h2 class="section-title" id="testimonials-heading">What <span>Mechanics Say</span></h2>
            <div class="divider" aria-hidden="true"></div>
        </div>
        <div class="grid-3">
            <?php
            $testimonials = [
                ['name' => 'Rajesh Kumar', 'role' => 'Senior Mechanic, Delhi', 'rating' => 5, 'text' => 'AutoDiag Pro has completely transformed how I diagnose vehicles. The AI assistant suggested the exact fault in a Toyota Innova that two other workshops missed.'],
                ['name' => 'Priya Sharma',  'role' => 'Auto Workshop Owner, Mumbai', 'rating' => 5, 'text' => 'The DTC database is incredibly detailed. Having sensor values and wiring check steps right there saves hours of workshop time. My team loves it.'],
                ['name' => 'Arun Mehta',   'role' => 'Car Enthusiast, Bangalore', 'rating' => 5, 'text' => 'As a car owner, I can now understand what the mechanic is telling me. The repair cost estimator helped me negotiate fairly. Brilliant platform!'],
            ];
            foreach ( $testimonials as $t ) :
            ?>
            <div class="card">
                <div class="flex gap-1 mb-3" aria-label="<?php echo $t['rating']; ?> out of 5 stars">
                    <?php for ($i=0; $i<$t['rating']; $i++) echo '<span aria-hidden="true" style="color:var(--clr-warning);">★</span>'; ?>
                </div>
                <p style="font-size:0.9rem;color:var(--clr-text-secondary);line-height:1.7;margin-bottom:1.25rem;">
                    "<?php echo esc_html($t['text']); ?>"
                </p>
                <div style="border-top:1px solid var(--clr-border);padding-top:1rem;">
                    <div style="font-weight:700;color:var(--clr-text-primary);"><?php echo esc_html($t['name']); ?></div>
                    <div style="font-size:0.8rem;color:var(--clr-text-muted);"><?php echo esc_html($t['role']); ?></div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ============================================================
     LATEST BLOG POSTS
     ============================================================ -->
<?php
$recent_posts = new WP_Query(['posts_per_page' => 3, 'post_status' => 'publish']);
if ( $recent_posts->have_posts() ) :
?>
<section class="section" style="background:var(--clr-bg-panel);" aria-labelledby="blog-heading">
    <div class="container">
        <div class="section-header">
            <span class="section-badge"><i class="fas fa-rss" aria-hidden="true"></i> Latest</span>
            <h2 class="section-title" id="blog-heading">From Our <span>Blog</span></h2>
            <div class="divider" aria-hidden="true"></div>
        </div>
        <div class="grid-3">
            <?php while ( $recent_posts->have_posts() ) : $recent_posts->the_post(); ?>
            <article class="card">
                <?php if ( has_post_thumbnail() ) : ?>
                    <div style="margin:-1.5rem -1.5rem 1rem;border-radius:var(--radius-lg) var(--radius-lg) 0 0;overflow:hidden;height:160px;">
                        <?php the_post_thumbnail('guide-card', ['style' => 'width:100%;height:100%;object-fit:cover;']); ?>
                    </div>
                <?php endif; ?>
                <div class="badge badge-blue mb-2"><?php the_date(); ?></div>
                <h3 style="font-size:1rem;margin-bottom:0.5rem;">
                    <a href="<?php the_permalink(); ?>" style="color:var(--clr-text-primary);"><?php the_title(); ?></a>
                </h3>
                <p style="font-size:0.85rem;color:var(--clr-text-secondary);line-height:1.6;">
                    <?php echo wp_trim_words( get_the_excerpt(), 20 ); ?>
                </p>
                <a href="<?php the_permalink(); ?>" class="btn btn-outline btn-sm mt-3">
                    Read More <i class="fas fa-arrow-right" aria-hidden="true"></i>
                </a>
            </article>
            <?php endwhile; wp_reset_postdata(); ?>
        </div>
        <div class="text-center mt-4">
            <a href="<?php echo esc_url( home_url('/blog/') ); ?>" class="btn btn-secondary">
                <i class="fas fa-rss" aria-hidden="true"></i> View All Posts
            </a>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- DTC Detail Modal -->
<div class="modal-overlay" id="dtc-modal" role="dialog" aria-modal="true" aria-labelledby="dtc-modal-title">
    <div class="modal" id="dtc-modal-content">
        <div id="dtc-modal-body">
            <div style="text-align:center;padding:2rem;">
                <div class="loader-spin"></div>
                <p class="text-muted mt-2">Loading diagnostic data...</p>
            </div>
        </div>
    </div>
</div>

<?php get_footer(); ?>
