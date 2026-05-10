<?php
/**
 * AutoDiag Pro AI - functions.php
 * Theme functions, hooks, shortcodes, AJAX handlers
 * @package AutoDiagPro
 * @version 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

/* ============================================================
   CONSTANTS
   ============================================================ */
define( 'AUTODIAG_VERSION',   '1.0.0' );
define( 'AUTODIAG_DIR',       get_template_directory() );
define( 'AUTODIAG_URI',       get_template_directory_uri() );
define( 'AUTODIAG_ASSETS',    AUTODIAG_URI . '/assets' );
define( 'AUTODIAG_INCLUDES',  AUTODIAG_DIR . '/includes' );

/* ============================================================
   THEME SETUP
   ============================================================ */
function autodiag_setup() {
    load_theme_textdomain( 'autodiag-pro', AUTODIAG_DIR . '/languages' );

    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'html5', [
        'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script'
    ] );
    add_theme_support( 'custom-logo', [
        'height'      => 80,
        'width'       => 200,
        'flex-height' => true,
        'flex-width'  => true,
    ] );
    add_theme_support( 'woocommerce' );
    add_theme_support( 'align-wide' );
    add_theme_support( 'responsive-embeds' );

    // Register nav menus
    register_nav_menus( [
        'primary'  => __( 'Primary Menu', 'autodiag-pro' ),
        'footer'   => __( 'Footer Menu', 'autodiag-pro' ),
        'mobile'   => __( 'Mobile Menu', 'autodiag-pro' ),
    ] );

    // Image sizes
    add_image_size( 'dtc-thumb',    400, 300, true );
    add_image_size( 'guide-card',   600, 400, true );
    add_image_size( 'blog-hero',   1200, 600, true );
}
add_action( 'after_setup_theme', 'autodiag_setup' );

/* ============================================================
   ENQUEUE SCRIPTS & STYLES
   ============================================================ */
function autodiag_enqueue_assets() {
    // Google Fonts
    wp_enqueue_style(
        'autodiag-fonts',
        'https://fonts.googleapis.com/css2?family=Rajdhani:wght@400;500;600;700&family=Exo+2:wght@300;400;600;700&family=Share+Tech+Mono&display=swap',
        [],
        null
    );

    // Main stylesheet
    wp_enqueue_style(
        'autodiag-style',
        AUTODIAG_URI . '/style.css',
        ['autodiag-fonts'],
        AUTODIAG_VERSION
    );

    // Font Awesome 6
    wp_enqueue_style(
        'fontawesome',
        'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css',
        [],
        '6.5.1'
    );

    // Animate.css
    wp_enqueue_style(
        'animate-css',
        'https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css',
        [],
        '4.1.1'
    );

    // jQuery (bundled with WP)
    wp_enqueue_script( 'jquery' );

    // Main JS
    wp_enqueue_script(
        'autodiag-main',
        AUTODIAG_ASSETS . '/js/main.js',
        ['jquery'],
        AUTODIAG_VERSION,
        true
    );

    // DTC Search JS
    wp_enqueue_script(
        'autodiag-dtc',
        AUTODIAG_ASSETS . '/js/dtc-search.js',
        ['jquery', 'autodiag-main'],
        AUTODIAG_VERSION,
        true
    );

    // Vehicle Selector JS
    wp_enqueue_script(
        'autodiag-vehicle',
        AUTODIAG_ASSETS . '/js/vehicle-selector.js',
        ['jquery'],
        AUTODIAG_VERSION,
        true
    );

    // AI Chatbot JS
    wp_enqueue_script(
        'autodiag-chatbot',
        AUTODIAG_ASSETS . '/js/chatbot.js',
        ['jquery'],
        AUTODIAG_VERSION,
        true
    );

    // Chart.js (for admin / diagnostic charts)
    if ( is_page_template( 'templates/page-dashboard.php' ) ) {
        wp_enqueue_script(
            'chartjs',
            'https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js',
            [],
            '4.4.0',
            true
        );
    }

    // Localize AJAX URL + nonce for JS
    wp_localize_script( 'autodiag-main', 'AutoDiag', [
        'ajaxUrl'       => admin_url( 'admin-ajax.php' ),
        'nonce'         => wp_create_nonce( 'autodiag_nonce' ),
        'apiKey'        => get_option( 'autodiag_openai_key', '' ),
        'siteUrl'       => get_site_url(),
        'themeUrl'      => AUTODIAG_URI,
        'isLoggedIn'    => is_user_logged_in() ? 'yes' : 'no',
        'currentUser'   => is_user_logged_in() ? wp_get_current_user()->display_name : '',
        'currency'      => get_option( 'autodiag_currency', 'INR' ),
        'strings'       => [
            'searching'     => __( 'Searching...', 'autodiag-pro' ),
            'noResults'     => __( 'No results found', 'autodiag-pro' ),
            'error'         => __( 'Something went wrong. Please try again.', 'autodiag-pro' ),
            'aiThinking'    => __( 'AI is analyzing...', 'autodiag-pro' ),
            'saved'         => __( 'Saved successfully!', 'autodiag-pro' ),
        ],
    ] );
}
add_action( 'wp_enqueue_scripts', 'autodiag_enqueue_assets' );

// Admin styles
function autodiag_admin_styles() {
    wp_enqueue_style(
        'autodiag-admin',
        AUTODIAG_ASSETS . '/css/admin.css',
        [],
        AUTODIAG_VERSION
    );
}
add_action( 'admin_enqueue_scripts', 'autodiag_admin_styles' );

/* ============================================================
   DATABASE SETUP ON ACTIVATION
   ============================================================ */
function autodiag_create_tables() {
    global $wpdb;
    $charset = $wpdb->get_charset_collate();

    $tables = [];

    // Vehicle Data
    $tables[] = "CREATE TABLE IF NOT EXISTS {$wpdb->prefix}vehicle_data (
        id          BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
        make        VARCHAR(100) NOT NULL,
        model       VARCHAR(100) NOT NULL,
        year_from   YEAR NOT NULL,
        year_to     YEAR DEFAULT NULL,
        engine_type VARCHAR(100) DEFAULT NULL,
        fuel_type   ENUM('petrol','diesel','electric','hybrid','cng','lpg') DEFAULT 'petrol',
        transmission ENUM('manual','automatic','cvt','amt') DEFAULT 'manual',
        common_issues TEXT DEFAULT NULL,
        known_faults  TEXT DEFAULT NULL,
        created_at  DATETIME DEFAULT CURRENT_TIMESTAMP,
        updated_at  DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        PRIMARY KEY (id),
        KEY idx_make_model (make, model),
        KEY idx_year (year_from)
    ) $charset;";

    // DTC Codes Master Database
    $tables[] = "CREATE TABLE IF NOT EXISTS {$wpdb->prefix}dtc_codes (
        id              BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
        code            VARCHAR(20) NOT NULL,
        category        ENUM('generic','manufacturer','abs','airbag','bcm','hvac','ecu','transmission','diesel','hybrid','body','chassis') DEFAULT 'generic',
        system          VARCHAR(100) DEFAULT NULL,
        description     TEXT NOT NULL,
        severity        ENUM('critical','high','medium','low','informational') DEFAULT 'medium',
        symptoms        TEXT DEFAULT NULL,
        possible_causes TEXT DEFAULT NULL,
        common_failures TEXT DEFAULT NULL,
        diagnosis_steps LONGTEXT DEFAULT NULL,
        voltage_values  TEXT DEFAULT NULL,
        resistance_vals TEXT DEFAULT NULL,
        sensor_testing  TEXT DEFAULT NULL,
        wiring_checks   TEXT DEFAULT NULL,
        repair_cost_min INT DEFAULT NULL COMMENT 'Cost in INR',
        repair_cost_max INT DEFAULT NULL COMMENT 'Cost in INR',
        repair_time     VARCHAR(50) DEFAULT NULL,
        difficulty      ENUM('easy','medium','hard','expert') DEFAULT 'medium',
        applies_to      TEXT DEFAULT NULL COMMENT 'JSON array of makes',
        is_generic      TINYINT(1) DEFAULT 1,
        view_count      INT DEFAULT 0,
        created_at      DATETIME DEFAULT CURRENT_TIMESTAMP,
        updated_at      DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        PRIMARY KEY (id),
        UNIQUE KEY idx_code (code),
        KEY idx_category (category),
        KEY idx_severity (severity)
    ) $charset;";

    // Diagnostic Sessions
    $tables[] = "CREATE TABLE IF NOT EXISTS {$wpdb->prefix}diagnostic_sessions (
        id          BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
        session_id  VARCHAR(64) NOT NULL,
        user_id     BIGINT(20) UNSIGNED DEFAULT NULL,
        vehicle_id  BIGINT(20) UNSIGNED DEFAULT NULL,
        dtc_code    VARCHAR(20) DEFAULT NULL,
        vehicle_info TEXT DEFAULT NULL COMMENT 'JSON snapshot',
        answers     TEXT DEFAULT NULL COMMENT 'JSON diagnostic answers',
        result      LONGTEXT DEFAULT NULL COMMENT 'JSON diagnosis result',
        status      ENUM('in_progress','completed','saved') DEFAULT 'in_progress',
        ip_address  VARCHAR(45) DEFAULT NULL,
        created_at  DATETIME DEFAULT CURRENT_TIMESTAMP,
        updated_at  DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        PRIMARY KEY (id),
        KEY idx_session (session_id),
        KEY idx_user (user_id),
        KEY idx_code (dtc_code)
    ) $charset;";

    // Customer / Vehicle History
    $tables[] = "CREATE TABLE IF NOT EXISTS {$wpdb->prefix}customer_vehicles (
        id              BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
        user_id         BIGINT(20) UNSIGNED NOT NULL,
        nickname        VARCHAR(100) DEFAULT NULL,
        make            VARCHAR(100) NOT NULL,
        model           VARCHAR(100) NOT NULL,
        year            YEAR NOT NULL,
        engine_type     VARCHAR(100) DEFAULT NULL,
        fuel_type       VARCHAR(50) DEFAULT NULL,
        transmission    VARCHAR(50) DEFAULT NULL,
        vin             VARCHAR(17) DEFAULT NULL,
        color           VARCHAR(50) DEFAULT NULL,
        license_plate   VARCHAR(20) DEFAULT NULL,
        mileage         INT DEFAULT 0,
        notes           TEXT DEFAULT NULL,
        is_primary      TINYINT(1) DEFAULT 0,
        created_at      DATETIME DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (id),
        KEY idx_user (user_id),
        KEY idx_vin (vin)
    ) $charset;";

    // Repair Guides
    $tables[] = "CREATE TABLE IF NOT EXISTS {$wpdb->prefix}repair_guides (
        id          BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
        title       VARCHAR(255) NOT NULL,
        slug        VARCHAR(255) NOT NULL,
        dtc_code    VARCHAR(20) DEFAULT NULL,
        vehicle_id  BIGINT(20) UNSIGNED DEFAULT NULL,
        content     LONGTEXT DEFAULT NULL,
        difficulty  ENUM('beginner','intermediate','advanced','expert') DEFAULT 'intermediate',
        time_needed VARCHAR(50) DEFAULT NULL,
        tools_needed TEXT DEFAULT NULL,
        parts_needed TEXT DEFAULT NULL,
        cost_estimate VARCHAR(100) DEFAULT NULL,
        video_url   VARCHAR(500) DEFAULT NULL,
        pdf_file    VARCHAR(500) DEFAULT NULL,
        view_count  INT DEFAULT 0,
        rating      DECIMAL(3,2) DEFAULT 0.00,
        is_published TINYINT(1) DEFAULT 1,
        author_id   BIGINT(20) UNSIGNED DEFAULT NULL,
        created_at  DATETIME DEFAULT CURRENT_TIMESTAMP,
        updated_at  DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        PRIMARY KEY (id),
        UNIQUE KEY idx_slug (slug),
        KEY idx_dtc (dtc_code)
    ) $charset;";

    // AI Chat Logs
    $tables[] = "CREATE TABLE IF NOT EXISTS {$wpdb->prefix}ai_chat_logs (
        id          BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
        session_id  VARCHAR(64) NOT NULL,
        user_id     BIGINT(20) UNSIGNED DEFAULT NULL,
        role        ENUM('user','assistant','system') NOT NULL,
        content     LONGTEXT NOT NULL,
        tokens_used INT DEFAULT 0,
        context     TEXT DEFAULT NULL COMMENT 'Vehicle/DTC context JSON',
        created_at  DATETIME DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (id),
        KEY idx_session (session_id),
        KEY idx_user (user_id),
        KEY idx_created (created_at)
    ) $charset;";

    // Sensor Reference Values
    $tables[] = "CREATE TABLE IF NOT EXISTS {$wpdb->prefix}sensor_values (
        id          BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
        sensor_name VARCHAR(200) NOT NULL,
        sensor_type VARCHAR(100) DEFAULT NULL,
        vehicle_id  BIGINT(20) UNSIGNED DEFAULT NULL,
        min_value   DECIMAL(10,3) DEFAULT NULL,
        max_value   DECIMAL(10,3) DEFAULT NULL,
        unit        VARCHAR(30) DEFAULT NULL,
        test_condition VARCHAR(200) DEFAULT NULL,
        notes       TEXT DEFAULT NULL,
        PRIMARY KEY (id),
        KEY idx_vehicle (vehicle_id),
        KEY idx_sensor (sensor_name)
    ) $charset;";

    // Mechanic Notes
    $tables[] = "CREATE TABLE IF NOT EXISTS {$wpdb->prefix}mechanic_notes (
        id          BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
        user_id     BIGINT(20) UNSIGNED NOT NULL,
        vehicle_id  BIGINT(20) UNSIGNED DEFAULT NULL,
        dtc_code    VARCHAR(20) DEFAULT NULL,
        title       VARCHAR(255) DEFAULT NULL,
        content     LONGTEXT NOT NULL,
        tags        VARCHAR(500) DEFAULT NULL,
        is_private  TINYINT(1) DEFAULT 1,
        created_at  DATETIME DEFAULT CURRENT_TIMESTAMP,
        updated_at  DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        PRIMARY KEY (id),
        KEY idx_user (user_id),
        KEY idx_vehicle (vehicle_id)
    ) $charset;";

    require_once ABSPATH . 'wp-admin/includes/upgrade.php';
    foreach ( $tables as $sql ) {
        dbDelta( $sql );
    }

    // Store DB version
    update_option( 'autodiag_db_version', AUTODIAG_VERSION );

    // Seed sample data
    autodiag_seed_data();
}
add_action( 'after_switch_theme', 'autodiag_create_tables' );

/* ============================================================
   SEED SAMPLE DTC DATA
   ============================================================ */
function autodiag_seed_data() {
    global $wpdb;
    $table = $wpdb->prefix . 'dtc_codes';

    // Check if already seeded
    if ( $wpdb->get_var( "SELECT COUNT(*) FROM $table" ) > 0 ) {
        return;
    }

    $sample_codes = [
        [
            'code'          => 'P0100',
            'category'      => 'generic',
            'system'        => 'Fuel & Air Metering',
            'description'   => 'Mass or Volume Air Flow Circuit Malfunction',
            'severity'      => 'high',
            'symptoms'      => 'Hard starting, rough idle, black smoke, poor acceleration, high fuel consumption',
            'possible_causes'=> 'Dirty/faulty MAF sensor, air leak before MAF, wiring fault, ECU fault',
            'common_failures'=> 'Contaminated MAF sensor wire, air filter clogged, intake air leak',
            'diagnosis_steps'=> json_encode([
                'Visually inspect MAF sensor and air filter',
                'Check for vacuum leaks in intake system',
                'Clean MAF sensor with MAF cleaner spray',
                'Test MAF sensor output voltage (0.5V at idle, up to 4.5V at WOT)',
                'Check wiring harness for damage or corrosion',
                'Test fuel pressure (should be 3.0-3.5 bar)',
                'Scan for additional codes',
                'Replace MAF sensor if all above checks pass'
            ]),
            'voltage_values' => '0.5V - 1.0V at idle, 4.0V - 4.5V at WOT',
            'resistance_vals'=> 'MAF hot wire: 2-3 ohms at room temperature',
            'sensor_testing' => 'Connect multimeter to signal wire. Start engine. Voltage should rise smoothly with throttle.',
            'repair_cost_min'=> 800,
            'repair_cost_max'=> 4500,
            'repair_time'    => '30-60 minutes',
            'difficulty'     => 'easy',
            'applies_to'     => json_encode(['All']),
            'is_generic'     => 1,
        ],
        [
            'code'          => 'P0171',
            'category'      => 'generic',
            'system'        => 'Fuel System',
            'description'   => 'System Too Lean (Bank 1)',
            'severity'      => 'high',
            'symptoms'      => 'Rough idle, misfires, reduced power, poor fuel economy, hesitation on acceleration',
            'possible_causes'=> 'Vacuum leak, dirty MAF sensor, weak fuel pump, clogged fuel injectors, faulty O2 sensor, PCV hose leak',
            'common_failures'=> 'Cracked intake manifold gasket, dirty MAF sensor, weak fuel pump, clogged fuel filter',
            'diagnosis_steps'=> json_encode([
                'Check fuel trim data (STFT/LTFT) with live scan data',
                'Inspect all vacuum hoses for cracks or disconnections',
                'Clean MAF sensor',
                'Test fuel pressure (min 2.5 bar at idle)',
                'Check O2 sensor readings (should oscillate 0.1-0.9V)',
                'Test fuel injectors for proper spray pattern',
                'Check PCV valve and hose',
                'Smoke test intake system for leaks'
            ]),
            'voltage_values' => 'O2 sensor: 0.1-0.9V oscillating',
            'resistance_vals'=> 'Fuel injector coil: 12-16 ohms',
            'sensor_testing' => 'Monitor LTFT. Values above +10% indicate lean condition from leak or weak fuel delivery.',
            'repair_cost_min'=> 500,
            'repair_cost_max'=> 8000,
            'repair_time'    => '1-3 hours',
            'difficulty'     => 'medium',
            'applies_to'     => json_encode(['Toyota','Honda','Hyundai','Ford','Maruti Suzuki']),
            'is_generic'     => 1,
        ],
        [
            'code'          => 'P0300',
            'category'      => 'generic',
            'system'        => 'Ignition System',
            'description'   => 'Random/Multiple Cylinder Misfire Detected',
            'severity'      => 'critical',
            'symptoms'      => 'Rough running engine, shaking, flashing CEL, loss of power, possible catalyst damage',
            'possible_causes'=> 'Faulty spark plugs, bad ignition coils, injector failure, low compression, timing chain issue, head gasket failure',
            'common_failures'=> 'Worn spark plugs, failed coil pack, fuel delivery issue',
            'diagnosis_steps'=> json_encode([
                'Check for additional cylinder-specific codes (P0301-P0312)',
                'Inspect spark plugs for wear, fouling, or damage',
                'Perform coil swap test - move coils to different cylinders',
                'Test fuel injector spray pattern',
                'Compression test all cylinders (should be >150 PSI)',
                'Check engine timing',
                'Test fuel pressure',
                'Inspect for coolant leaks into cylinders'
            ]),
            'voltage_values' => 'Injector: 12V pulse signal',
            'resistance_vals'=> 'Spark plug gap: 0.7-1.0mm, Coil primary: 0.4-2 ohms',
            'sensor_testing' => 'Use oscilloscope on injector signal. Check for equal pulse width across cylinders.',
            'repair_cost_min'=> 1200,
            'repair_cost_max'=> 25000,
            'repair_time'    => '1-6 hours',
            'difficulty'     => 'medium',
            'applies_to'     => json_encode(['All']),
            'is_generic'     => 1,
        ],
        [
            'code'          => 'P0420',
            'category'      => 'generic',
            'system'        => 'Emission Control',
            'description'   => 'Catalyst System Efficiency Below Threshold (Bank 1)',
            'severity'      => 'medium',
            'symptoms'      => 'Check engine light, reduced fuel efficiency, failed emission test, sulfur smell',
            'possible_causes'=> 'Failed catalytic converter, faulty downstream O2 sensor, exhaust leak, oil burning, coolant leaking into exhaust',
            'common_failures'=> 'Catalytic converter degraded, downstream O2 sensor failed',
            'diagnosis_steps'=> json_encode([
                'Compare upstream vs downstream O2 sensor readings',
                'Check for exhaust leaks before catalytic converter',
                'Test downstream O2 sensor (should show steady voltage ~0.6V)',
                'Check for oil or coolant in exhaust',
                'Verify no misfires (would damage cat)',
                'Temperature test cat inlet vs outlet (inlet should be hotter)',
                'Inspect cat for physical damage or rattling'
            ]),
            'voltage_values' => 'Upstream O2: 0.1-0.9V oscillating. Downstream O2: 0.5-0.7V steady',
            'resistance_vals'=> 'O2 sensor heater: 3-30 ohms',
            'sensor_testing' => 'If downstream O2 mirrors upstream O2 oscillation, catalyst is failed.',
            'repair_cost_min'=> 8000,
            'repair_cost_max'=> 45000,
            'repair_time'    => '1-3 hours',
            'difficulty'     => 'easy',
            'applies_to'     => json_encode(['All']),
            'is_generic'     => 1,
        ],
        [
            'code'          => 'P0401',
            'category'      => 'generic',
            'system'        => 'EGR System',
            'description'   => 'Exhaust Gas Recirculation Flow Insufficient Detected',
            'severity'      => 'medium',
            'symptoms'      => 'Check engine light, rough idle, engine knock on acceleration, failed emissions',
            'possible_causes'=> 'Clogged EGR valve, blocked EGR passages, faulty EGR solenoid, failed DPFE sensor, vacuum leak in EGR circuit',
            'common_failures'=> 'Carbon-clogged EGR valve (especially diesel), faulty EGR solenoid',
            'diagnosis_steps'=> json_encode([
                'Inspect EGR valve for carbon buildup',
                'Test EGR valve operation (should open and close smoothly)',
                'Check DPFE sensor readings',
                'Inspect EGR passages for blockage',
                'Test EGR solenoid resistance and operation',
                'Check vacuum supply to EGR valve',
                'Clean EGR valve and passages if blocked',
                'Replace valve if mechanically failed'
            ]),
            'voltage_values' => 'DPFE sensor: 0.4-4.5V range',
            'resistance_vals'=> 'EGR solenoid: 26-40 ohms',
            'sensor_testing' => 'Apply 12V directly to EGR solenoid. EGR valve should open visibly.',
            'repair_cost_min'=> 2000,
            'repair_cost_max'=> 15000,
            'repair_time'    => '1-2 hours',
            'difficulty'     => 'medium',
            'applies_to'     => json_encode(['All']),
            'is_generic'     => 1,
        ],
        [
            'code'          => 'C0040',
            'category'      => 'abs',
            'system'        => 'ABS / Brakes',
            'description'   => 'Right Front Wheel Speed Sensor Circuit Malfunction',
            'severity'      => 'critical',
            'symptoms'      => 'ABS light on, traction control disabled, ABS not functioning, possible speedometer issues',
            'possible_causes'=> 'Failed wheel speed sensor, damaged reluctor ring, broken sensor wire, corroded connector, air gap too large',
            'common_failures'=> 'Corroded sensor connector, damaged sensor from road debris, broken reluctor ring',
            'diagnosis_steps'=> json_encode([
                'Check ABS sensor resistance (typical 900-2000 ohms for passive sensors)',
                'Inspect reluctor ring for damage or missing teeth',
                'Check wiring harness from sensor to ABS module',
                'Measure AC voltage output while spinning wheel by hand',
                'Inspect connector for corrosion or damage',
                'Verify sensor air gap (0.2-1.5mm typical)',
                'Scan ABS module for live sensor data',
                'Replace sensor if faulty'
            ]),
            'voltage_values' => 'AC voltage: proportional to wheel speed',
            'resistance_vals'=> 'Passive sensor: 900-2000 ohms. Active sensor: check supplier spec',
            'sensor_testing' => 'Spin wheel by hand. Multimeter AC setting should show increasing voltage with speed.',
            'repair_cost_min'=> 1500,
            'repair_cost_max'=> 8000,
            'repair_time'    => '30-90 minutes',
            'difficulty'     => 'easy',
            'applies_to'     => json_encode(['All']),
            'is_generic'     => 0,
        ],
        [
            'code'          => 'B0001',
            'category'      => 'airbag',
            'system'        => 'SRS / Airbag',
            'description'   => 'Driver Frontal Stage 1 Deployment Control',
            'severity'      => 'critical',
            'symptoms'      => 'Airbag warning light, SRS system disabled, airbag will not deploy in collision',
            'possible_causes'=> 'Failed clockspring, faulty airbag module, broken wiring in steering column, previous deployment',
            'common_failures'=> 'Failed clockspring (spiral cable), especially after steering work',
            'diagnosis_steps'=> json_encode([
                'WARNING: Disconnect battery and wait 10 minutes before working on SRS',
                'Connect SRS scan tool to read specific fault',
                'Check clockspring resistance and continuity',
                'Inspect steering column wiring harness',
                'Check airbag module connector',
                'Verify no previous deployment - check for deployed bag',
                'Test SRS module communication on CAN bus',
                'Clockspring replacement requires airbag reset after'
            ]),
            'voltage_values' => 'Clockspring: typically 2-4 ohms',
            'resistance_vals'=> 'Squib circuit: 2-4 ohms',
            'sensor_testing' => 'Use dedicated SRS scanner only. Never probe airbag circuits with regular multimeter.',
            'repair_cost_min'=> 3000,
            'repair_cost_max'=> 20000,
            'repair_time'    => '1-3 hours',
            'difficulty'     => 'expert',
            'applies_to'     => json_encode(['All']),
            'is_generic'     => 0,
        ],
        [
            'code'          => 'P0130',
            'category'      => 'generic',
            'system'        => 'Oxygen Sensors',
            'description'   => 'O2 Sensor Circuit Malfunction (Bank 1, Sensor 1)',
            'severity'      => 'high',
            'symptoms'      => 'Rich running, high fuel consumption, failed emissions, rough idle, black exhaust',
            'possible_causes'=> 'Failed upstream O2 sensor, damaged wiring, exhaust leak before sensor, sensor contamination by silicone or oil',
            'common_failures'=> 'O2 sensor failure due to age (replace every 80,000 km), connector corrosion',
            'diagnosis_steps'=> json_encode([
                'Check O2 sensor live data - should oscillate 0.1-0.9V rapidly',
                'Inspect sensor for oil or silicone contamination',
                'Test sensor heater circuit (should draw 0.5-2A)',
                'Check for exhaust leaks near sensor',
                'Inspect wiring harness from sensor to ECU',
                'Test sensor reference voltage from ECU (0.5V reference)',
                'Replace sensor if slow or stuck reading'
            ]),
            'voltage_values' => '0.1-0.9V oscillating at >0.5 Hz when warm',
            'resistance_vals'=> 'Heater element: 3-15 ohms depending on sensor',
            'sensor_testing' => 'Rich fuel injection should push voltage to 0.9V. Lean should drop to 0.1V. Any deviation indicates fault.',
            'repair_cost_min'=> 1200,
            'repair_cost_max'=> 5000,
            'repair_time'    => '30-45 minutes',
            'difficulty'     => 'easy',
            'applies_to'     => json_encode(['All']),
            'is_generic'     => 1,
        ],
        [
            'code'          => 'P0440',
            'category'      => 'generic',
            'system'        => 'EVAP System',
            'description'   => 'Evaporative Emission Control System Malfunction',
            'severity'      => 'low',
            'symptoms'      => 'Check engine light only, possible fuel smell, no performance issues',
            'possible_causes'=> 'Loose or missing fuel cap, cracked EVAP hose, faulty purge valve, faulty vent valve, charcoal canister fault',
            'common_failures'=> 'Loose fuel cap (most common), cracked purge solenoid hose',
            'diagnosis_steps'=> json_encode([
                'First: tighten fuel cap and drive 2-3 trips to see if light clears',
                'Inspect fuel cap seal for damage',
                'Check EVAP hose routing for cracks',
                'Test purge solenoid (should click when 12V applied)',
                'Test vent valve operation',
                'Perform fuel tank pressure test',
                'Smoke test EVAP system under pressure',
                'Inspect charcoal canister'
            ]),
            'voltage_values' => 'Purge solenoid: 12V when commanded open',
            'resistance_vals'=> 'Purge solenoid: 20-30 ohms',
            'sensor_testing' => 'Apply 12V to purge solenoid. Should hear click and airflow should be present.',
            'repair_cost_min'=> 200,
            'repair_cost_max'=> 6000,
            'repair_time'    => '30 minutes - 2 hours',
            'difficulty'     => 'easy',
            'applies_to'     => json_encode(['All']),
            'is_generic'     => 1,
        ],
        [
            'code'          => 'U0100',
            'category'      => 'ecu',
            'system'        => 'CAN Bus',
            'description'   => 'Lost Communication With ECM/PCM "A"',
            'severity'      => 'critical',
            'symptoms'      => 'Multiple warning lights, no start or stalling, complete loss of engine control, dashboard dead',
            'possible_causes'=> 'ECU failure, CAN bus wiring fault, bad ground, blown fuse, damaged ECU connector, battery voltage issue',
            'common_failures'=> 'ECU internal failure, water damage to ECU, corroded CAN bus wiring',
            'diagnosis_steps'=> json_encode([
                'Check battery voltage (must be >12.4V for communication)',
                'Check all ECU fuses and relays',
                'Inspect ECU connector for corrosion or damage',
                'Measure CAN High and CAN Low voltage (2.5V at rest, 3.5V/1.5V in operation)',
                'Check CAN bus resistance (60 ohm between CAN-H and CAN-L with ignition off)',
                'Test ECU ground connections',
                'Check for water ingress in ECU housing',
                'Try ECU reset procedure',
                'May require ECU replacement or remanufacturing'
            ]),
            'voltage_values' => 'CAN-H: 2.75-4.5V, CAN-L: 0.5-2.25V during communication',
            'resistance_vals'=> 'CAN bus termination: 60 ohms (two 120-ohm resistors in parallel)',
            'sensor_testing' => 'Oscilloscope on CAN bus shows square wave communication. Flat line indicates fault.',
            'repair_cost_min'=> 5000,
            'repair_cost_max'=> 80000,
            'repair_time'    => '2-8 hours',
            'difficulty'     => 'expert',
            'applies_to'     => json_encode(['All']),
            'is_generic'     => 1,
        ],
    ];

    foreach ( $sample_codes as $code ) {
        $wpdb->insert( $table, $code );
    }

    // Sample vehicle data
    $vehicles = [
        ['Toyota', 'Corolla', 2012, 2019, '1.8L 2ZR-FE', 'petrol', 'manual'],
        ['Toyota', 'Innova', 2010, 2015, '2.5L 2KD-FTV', 'diesel', 'manual'],
        ['Toyota', 'Fortuner', 2016, 2022, '2.8L 1GD-FTV', 'diesel', 'automatic'],
        ['Honda', 'City', 2014, 2019, '1.5L i-VTEC', 'petrol', 'manual'],
        ['Honda', 'Amaze', 2018, 2023, '1.5L i-DTEC', 'diesel', 'manual'],
        ['Hyundai', 'i20', 2015, 2021, '1.2L Kappa', 'petrol', 'manual'],
        ['Hyundai', 'Creta', 2015, 2022, '1.6L CRDi', 'diesel', 'automatic'],
        ['Maruti Suzuki', 'Swift', 2011, 2018, '1.2L K12B', 'petrol', 'manual'],
        ['Maruti Suzuki', 'Dzire', 2017, 2022, '1.2L DualJet', 'petrol', 'amt'],
        ['Tata', 'Nexon', 2017, 2022, '1.5L Revotorq', 'diesel', 'manual'],
        ['Mahindra', 'Scorpio', 2014, 2019, '2.2L mHawk', 'diesel', 'manual'],
        ['BMW', '3 Series', 2015, 2020, '2.0L B48', 'petrol', 'automatic'],
        ['Ford', 'EcoSport', 2013, 2019, '1.5L TDCi', 'diesel', 'manual'],
        ['Volkswagen', 'Polo', 2010, 2019, '1.5L TDI', 'diesel', 'manual'],
        ['Renault', 'Kwid', 2015, 2020, '1.0L SCe', 'petrol', 'manual'],
    ];

    $vtable = $wpdb->prefix . 'vehicle_data';
    foreach ( $vehicles as $v ) {
        $wpdb->insert( $vtable, [
            'make'         => $v[0],
            'model'        => $v[1],
            'year_from'    => $v[2],
            'year_to'      => $v[3],
            'engine_type'  => $v[4],
            'fuel_type'    => $v[5],
            'transmission' => $v[6],
        ] );
    }
}

/* ============================================================
   AJAX HANDLERS
   ============================================================ */

// Search DTC codes
add_action( 'wp_ajax_autodiag_search_dtc',        'autodiag_ajax_search_dtc' );
add_action( 'wp_ajax_nopriv_autodiag_search_dtc', 'autodiag_ajax_search_dtc' );

function autodiag_ajax_search_dtc() {
    check_ajax_referer( 'autodiag_nonce', 'nonce' );

    $code     = strtoupper( sanitize_text_field( $_POST['code'] ?? '' ) );
    $category = sanitize_text_field( $_POST['category'] ?? '' );

    if ( empty( $code ) && empty( $category ) ) {
        wp_send_json_error( ['message' => 'Please enter a DTC code'] );
    }

    global $wpdb;
    $table = $wpdb->prefix . 'dtc_codes';

    if ( ! empty( $code ) ) {
        // Exact or like match
        $result = $wpdb->get_row(
            $wpdb->prepare( "SELECT * FROM $table WHERE code = %s LIMIT 1", $code )
        );

        if ( ! $result ) {
            // Partial search
            $results = $wpdb->get_results(
                $wpdb->prepare( "SELECT * FROM $table WHERE code LIKE %s ORDER BY code LIMIT 10", '%' . $wpdb->esc_like( $code ) . '%' )
            );
            wp_send_json_success( ['type' => 'list', 'results' => $results] );
            return;
        }

        // Increment view count
        $wpdb->query(
            $wpdb->prepare( "UPDATE $table SET view_count = view_count + 1 WHERE id = %d", $result->id )
        );

        // Parse JSON fields
        $result->diagnosis_steps = json_decode( $result->diagnosis_steps ?? '[]', true );
        $result->applies_to      = json_decode( $result->applies_to ?? '[]', true );

        wp_send_json_success( ['type' => 'single', 'result' => $result] );
    } else {
        $results = $wpdb->get_results(
            $wpdb->prepare( "SELECT * FROM $table WHERE category = %s ORDER BY view_count DESC LIMIT 20", $category )
        );
        wp_send_json_success( ['type' => 'list', 'results' => $results] );
    }
}

// Search by symptoms
add_action( 'wp_ajax_autodiag_search_symptoms',        'autodiag_ajax_search_symptoms' );
add_action( 'wp_ajax_nopriv_autodiag_search_symptoms', 'autodiag_ajax_search_symptoms' );

function autodiag_ajax_search_symptoms() {
    check_ajax_referer( 'autodiag_nonce', 'nonce' );

    $symptom = sanitize_text_field( $_POST['symptom'] ?? '' );

    if ( strlen( $symptom ) < 3 ) {
        wp_send_json_error( ['message' => 'Please enter at least 3 characters'] );
    }

    global $wpdb;
    $table   = $wpdb->prefix . 'dtc_codes';
    $search  = '%' . $wpdb->esc_like( $symptom ) . '%';

    $results = $wpdb->get_results(
        $wpdb->prepare(
            "SELECT code, description, severity, symptoms
             FROM $table
             WHERE symptoms LIKE %s OR description LIKE %s OR possible_causes LIKE %s
             ORDER BY severity DESC, view_count DESC
             LIMIT 15",
            $search, $search, $search
        )
    );

    wp_send_json_success( ['results' => $results] );
}

// Get vehicles for dropdown
add_action( 'wp_ajax_autodiag_get_vehicles',        'autodiag_ajax_get_vehicles' );
add_action( 'wp_ajax_nopriv_autodiag_get_vehicles', 'autodiag_ajax_get_vehicles' );

function autodiag_ajax_get_vehicles() {
    check_ajax_referer( 'autodiag_nonce', 'nonce' );

    $type  = sanitize_text_field( $_POST['type'] ?? 'makes' );
    $make  = sanitize_text_field( $_POST['make'] ?? '' );
    $model = sanitize_text_field( $_POST['model'] ?? '' );

    global $wpdb;
    $table = $wpdb->prefix . 'vehicle_data';

    switch ( $type ) {
        case 'makes':
            $data = $wpdb->get_col( "SELECT DISTINCT make FROM $table ORDER BY make ASC" );
            break;
        case 'models':
            $data = $wpdb->get_col(
                $wpdb->prepare( "SELECT DISTINCT model FROM $table WHERE make = %s ORDER BY model ASC", $make )
            );
            break;
        case 'years':
            $row = $wpdb->get_row(
                $wpdb->prepare( "SELECT year_from, year_to FROM $table WHERE make = %s AND model = %s LIMIT 1", $make, $model )
            );
            $data = [];
            if ( $row ) {
                $to = $row->year_to ?? date('Y');
                for ( $y = $row->year_from; $y <= $to; $y++ ) {
                    $data[] = $y;
                }
                rsort( $data );
            }
            break;
        case 'details':
            $data = $wpdb->get_row(
                $wpdb->prepare( "SELECT * FROM $table WHERE make = %s AND model = %s LIMIT 1", $make, $model )
            );
            break;
        default:
            $data = [];
    }

    wp_send_json_success( ['data' => $data] );
}

// Save diagnostic session
add_action( 'wp_ajax_autodiag_save_session', 'autodiag_ajax_save_session' );
add_action( 'wp_ajax_nopriv_autodiag_save_session', 'autodiag_ajax_save_session' );

function autodiag_ajax_save_session() {
    check_ajax_referer( 'autodiag_nonce', 'nonce' );

    global $wpdb;
    $table = $wpdb->prefix . 'diagnostic_sessions';

    $data = [
        'session_id'   => sanitize_text_field( $_POST['session_id'] ),
        'user_id'      => get_current_user_id() ?: null,
        'dtc_code'     => sanitize_text_field( $_POST['dtc_code'] ?? '' ),
        'vehicle_info' => wp_kses_post( $_POST['vehicle_info'] ?? '' ),
        'answers'      => wp_kses_post( $_POST['answers'] ?? '' ),
        'result'       => wp_kses_post( $_POST['result'] ?? '' ),
        'status'       => 'saved',
        'ip_address'   => $_SERVER['REMOTE_ADDR'],
    ];

    $exists = $wpdb->get_var(
        $wpdb->prepare( "SELECT id FROM $table WHERE session_id = %s", $data['session_id'] )
    );

    if ( $exists ) {
        $wpdb->update( $table, $data, ['session_id' => $data['session_id']] );
    } else {
        $wpdb->insert( $table, $data );
    }

    wp_send_json_success( ['message' => 'Session saved'] );
}

// Log AI chat message
add_action( 'wp_ajax_autodiag_log_chat',        'autodiag_ajax_log_chat' );
add_action( 'wp_ajax_nopriv_autodiag_log_chat', 'autodiag_ajax_log_chat' );

function autodiag_ajax_log_chat() {
    check_ajax_referer( 'autodiag_nonce', 'nonce' );

    global $wpdb;
    $wpdb->insert(
        $wpdb->prefix . 'ai_chat_logs',
        [
            'session_id'  => sanitize_text_field( $_POST['session_id'] ),
            'user_id'     => get_current_user_id() ?: null,
            'role'        => sanitize_text_field( $_POST['role'] ),
            'content'     => sanitize_textarea_field( $_POST['content'] ),
            'tokens_used' => intval( $_POST['tokens'] ?? 0 ),
            'context'     => sanitize_textarea_field( $_POST['context'] ?? '' ),
        ]
    );

    wp_send_json_success();
}

// Popular DTC codes
add_action( 'wp_ajax_autodiag_popular_dtc',        'autodiag_ajax_popular' );
add_action( 'wp_ajax_nopriv_autodiag_popular_dtc', 'autodiag_ajax_popular' );

function autodiag_ajax_popular() {
    global $wpdb;
    $table = $wpdb->prefix . 'dtc_codes';
    $results = $wpdb->get_results(
        "SELECT code, description, severity, view_count FROM $table ORDER BY view_count DESC LIMIT 12"
    );
    wp_send_json_success( ['results' => $results] );
}

/* ============================================================
   CUSTOM POST TYPES
   ============================================================ */
function autodiag_register_cpts() {
    // Repair Guide CPT
    register_post_type( 'repair_guide', [
        'labels' => [
            'name'          => __( 'Repair Guides', 'autodiag-pro' ),
            'singular_name' => __( 'Repair Guide', 'autodiag-pro' ),
            'add_new_item'  => __( 'Add New Guide', 'autodiag-pro' ),
            'edit_item'     => __( 'Edit Guide', 'autodiag-pro' ),
        ],
        'public'       => true,
        'has_archive'  => true,
        'rewrite'      => ['slug' => 'repair-guides'],
        'supports'     => ['title', 'editor', 'thumbnail', 'excerpt', 'author', 'comments'],
        'menu_icon'    => 'dashicons-car',
        'show_in_rest' => true,
    ] );

    // Vehicle Profile CPT
    register_post_type( 'vehicle_profile', [
        'labels' => [
            'name'          => __( 'Vehicle Profiles', 'autodiag-pro' ),
            'singular_name' => __( 'Vehicle Profile', 'autodiag-pro' ),
        ],
        'public'       => true,
        'has_archive'  => true,
        'rewrite'      => ['slug' => 'vehicles'],
        'supports'     => ['title', 'editor', 'thumbnail'],
        'menu_icon'    => 'dashicons-dashboard',
        'show_in_rest' => true,
    ] );

    // DTC Article CPT
    register_post_type( 'dtc_article', [
        'labels' => [
            'name'          => __( 'DTC Articles', 'autodiag-pro' ),
            'singular_name' => __( 'DTC Article', 'autodiag-pro' ),
        ],
        'public'       => true,
        'has_archive'  => true,
        'rewrite'      => ['slug' => 'dtc'],
        'supports'     => ['title', 'editor', 'thumbnail', 'excerpt'],
        'menu_icon'    => 'dashicons-search',
        'show_in_rest' => true,
    ] );
}
add_action( 'init', 'autodiag_register_cpts' );

// Taxonomies
function autodiag_register_taxonomies() {
    // Vehicle Make taxonomy
    register_taxonomy( 'vehicle_make', ['repair_guide', 'dtc_article'], [
        'label'        => __( 'Vehicle Makes', 'autodiag-pro' ),
        'hierarchical' => true,
        'rewrite'      => ['slug' => 'make'],
        'show_in_rest' => true,
    ] );

    // System taxonomy (Engine, Transmission, etc.)
    register_taxonomy( 'system_category', ['repair_guide', 'dtc_article'], [
        'label'        => __( 'System Category', 'autodiag-pro' ),
        'hierarchical' => true,
        'rewrite'      => ['slug' => 'system'],
        'show_in_rest' => true,
    ] );
}
add_action( 'init', 'autodiag_register_taxonomies' );

/* ============================================================
   THEME OPTIONS (Admin Menu)
   ============================================================ */
function autodiag_admin_menu() {
    add_menu_page(
        'AutoDiag Pro',
        'AutoDiag Pro',
        'manage_options',
        'autodiag-settings',
        'autodiag_settings_page',
        'dashicons-car',
        30
    );

    add_submenu_page( 'autodiag-settings', 'Settings',     'Settings',     'manage_options', 'autodiag-settings',  'autodiag_settings_page' );
    add_submenu_page( 'autodiag-settings', 'DTC Codes',    'DTC Database', 'manage_options', 'autodiag-dtc',       'autodiag_dtc_admin_page' );
    add_submenu_page( 'autodiag-settings', 'AI Logs',      'AI Logs',      'manage_options', 'autodiag-ai-logs',   'autodiag_ailogs_page' );
    add_submenu_page( 'autodiag-settings', 'Diagnostics',  'Diagnostics',  'manage_options', 'autodiag-sessions',  'autodiag_sessions_page' );
}
add_action( 'admin_menu', 'autodiag_admin_menu' );

function autodiag_settings_page() {
    include AUTODIAG_INCLUDES . '/admin/settings.php';
}

function autodiag_dtc_admin_page() {
    include AUTODIAG_INCLUDES . '/admin/dtc-manager.php';
}

function autodiag_ailogs_page() {
    include AUTODIAG_INCLUDES . '/admin/ai-logs.php';
}

function autodiag_sessions_page() {
    include AUTODIAG_INCLUDES . '/admin/sessions.php';
}

// Register settings
function autodiag_register_settings() {
    register_setting( 'autodiag_options', 'autodiag_openai_key' );
    register_setting( 'autodiag_options', 'autodiag_openai_model' );
    register_setting( 'autodiag_options', 'autodiag_currency' );
    register_setting( 'autodiag_options', 'autodiag_chatbot_enabled' );
    register_setting( 'autodiag_options', 'autodiag_max_tokens' );
    register_setting( 'autodiag_options', 'autodiag_system_prompt' );
    register_setting( 'autodiag_options', 'autodiag_contact_email' );
    register_setting( 'autodiag_options', 'autodiag_whatsapp_number' );
}
add_action( 'admin_init', 'autodiag_register_settings' );

/* ============================================================
   SHORTCODES
   ============================================================ */
// [autodiag_search] - DTC search widget
function autodiag_shortcode_search( $atts ) {
    ob_start();
    include AUTODIAG_DIR . '/templates/shortcode-search.php';
    return ob_get_clean();
}
add_shortcode( 'autodiag_search', 'autodiag_shortcode_search' );

// [autodiag_vehicle_selector] - Vehicle selection form
function autodiag_shortcode_vehicle( $atts ) {
    ob_start();
    include AUTODIAG_DIR . '/templates/shortcode-vehicle.php';
    return ob_get_clean();
}
add_shortcode( 'autodiag_vehicle_selector', 'autodiag_shortcode_vehicle' );

// [autodiag_dtc_list category="abs"] - List DTC codes
function autodiag_shortcode_dtc_list( $atts ) {
    $atts = shortcode_atts( ['category' => 'generic', 'limit' => 10], $atts );
    global $wpdb;
    $table   = $wpdb->prefix . 'dtc_codes';
    $results = $wpdb->get_results(
        $wpdb->prepare(
            "SELECT code, description, severity FROM $table WHERE category = %s ORDER BY code LIMIT %d",
            $atts['category'], intval($atts['limit'])
        )
    );

    ob_start();
    include AUTODIAG_DIR . '/templates/shortcode-dtc-list.php';
    return ob_get_clean();
}
add_shortcode( 'autodiag_dtc_list', 'autodiag_shortcode_dtc_list' );

/* ============================================================
   HELPER FUNCTIONS
   ============================================================ */
function autodiag_get_severity_badge( $severity ) {
    $map = [
        'critical'      => 'badge-red',
        'high'          => 'badge-yellow',
        'medium'        => 'badge-orange',
        'low'           => 'badge-blue',
        'informational' => 'badge-blue',
    ];
    $label_map = [
        'critical'      => '⚠ CRITICAL',
        'high'          => '▲ HIGH',
        'medium'        => '● MEDIUM',
        'low'           => '▼ LOW',
        'informational' => 'ℹ INFO',
    ];
    $class = $map[ $severity ] ?? 'badge-blue';
    $label = $label_map[ $severity ] ?? strtoupper( $severity );
    return "<span class='badge $class'>$label</span>";
}

function autodiag_format_cost( $min, $max, $currency = 'INR' ) {
    $symbol = $currency === 'INR' ? '₹' : '$';
    if ( $min && $max ) {
        return $symbol . number_format($min) . ' - ' . $symbol . number_format($max);
    } elseif ( $min ) {
        return 'From ' . $symbol . number_format($min);
    }
    return 'Variable';
}

function autodiag_get_makes_list() {
    global $wpdb;
    return $wpdb->get_col(
        "SELECT DISTINCT make FROM {$wpdb->prefix}vehicle_data ORDER BY make ASC"
    );
}

function autodiag_get_popular_dtc( $limit = 8 ) {
    global $wpdb;
    return $wpdb->get_results(
        $wpdb->prepare(
            "SELECT * FROM {$wpdb->prefix}dtc_codes ORDER BY view_count DESC LIMIT %d",
            $limit
        )
    );
}

// Breadcrumb function
function autodiag_breadcrumb() {
    echo '<nav class="breadcrumb" aria-label="Breadcrumb">';
    echo '<ol class="breadcrumb-list">';
    echo '<li><a href="' . home_url('/') . '"><i class="fas fa-home"></i></a></li>';

    if ( is_page() ) {
        global $post;
        if ( $post->post_parent ) {
            $ancestors = get_post_ancestors( $post->ID );
            foreach ( array_reverse( $ancestors ) as $ancestor ) {
                echo '<li><a href="' . get_permalink($ancestor) . '">' . get_the_title($ancestor) . '</a></li>';
            }
        }
        echo '<li aria-current="page">' . get_the_title() . '</li>';
    } elseif ( is_single() ) {
        the_category( ' › ' );
        echo '<li aria-current="page">' . get_the_title() . '</li>';
    } elseif ( is_archive() ) {
        echo '<li aria-current="page">' . get_the_archive_title() . '</li>';
    } elseif ( is_search() ) {
        echo '<li aria-current="page">Search: ' . get_search_query() . '</li>';
    } elseif ( is_404() ) {
        echo '<li aria-current="page">404 Not Found</li>';
    }

    echo '</ol></nav>';
}

/* ============================================================
   SEO / JSON-LD SCHEMA
   ============================================================ */
function autodiag_schema_markup() {
    $schema = [
        '@context' => 'https://schema.org',
        '@type'    => 'AutoRepair',
        'name'     => get_bloginfo('name'),
        'url'      => get_site_url(),
        'description' => get_bloginfo('description'),
    ];

    echo '<script type="application/ld+json">' . json_encode($schema, JSON_UNESCAPED_SLASHES) . '</script>';
}
add_action( 'wp_head', 'autodiag_schema_markup' );

/* ============================================================
   EXCERPT LENGTH
   ============================================================ */
function autodiag_excerpt_length( $length ) { return 25; }
add_filter( 'excerpt_length', 'autodiag_excerpt_length' );

/* ============================================================
   WIDGETS
   ============================================================ */
function autodiag_register_sidebars() {
    register_sidebar( [
        'name'          => 'Blog Sidebar',
        'id'            => 'blog-sidebar',
        'before_widget' => '<div class="card mb-3">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="sidebar-title">',
        'after_title'   => '</h4>',
    ] );

    register_sidebar( [
        'name'          => 'DTC Sidebar',
        'id'            => 'dtc-sidebar',
        'before_widget' => '<div class="card mb-3">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="sidebar-title">',
        'after_title'   => '</h4>',
    ] );
}
add_action( 'widgets_init', 'autodiag_register_sidebars' );

/* ============================================================
   LOAD INCLUDES
   ============================================================ */
$includes = [
    '/includes/dtc-functions.php',
    '/includes/vehicle-functions.php',
    '/includes/ai-chatbot.php',
    '/includes/user-dashboard.php',
    '/includes/pdf-report.php',
    '/includes/vin-decoder.php',
];

foreach ( $includes as $file ) {
    $path = AUTODIAG_DIR . $file;
    if ( file_exists( $path ) ) {
        require_once $path;
    }
}

/* ============================================================
   SECURITY
   ============================================================ */
// Remove version from scripts/styles
add_filter( 'style_loader_src',  function($src){ return remove_query_arg('ver', $src); } );
add_filter( 'script_loader_src', function($src){ return remove_query_arg('ver', $src); } );

// Disable XML-RPC
add_filter( 'xmlrpc_enabled', '__return_false' );

// Disable REST API user enumeration
add_filter( 'rest_endpoints', function( $endpoints ) {
    if ( isset( $endpoints['/wp/v2/users'] ) ) {
        unset( $endpoints['/wp/v2/users'] );
    }
    if ( isset( $endpoints['/wp/v2/users/(?P<id>[\d]+)'] ) ) {
        unset( $endpoints['/wp/v2/users/(?P<id>[\d]+)'] );
    }
    return $endpoints;
} );
