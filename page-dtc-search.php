<?php
/**
 * Template Name: DTC Search
 * Full DTC code search and diagnosis page
 * @package AutoDiagPro
 */

get_header();
?>

<!-- Page Hero -->
<div class="dtc-search-hero">
    <div class="hero-bg" style="opacity:0.4;" aria-hidden="true">
        <div class="hero-grid"></div>
    </div>
    <div class="container" style="position:relative;z-index:2;">
        <span class="section-badge"><i class="fas fa-search" aria-hidden="true"></i> DTC Database</span>
        <h1 class="section-title mt-2">DTC Code <span>Search</span></h1>
        <p class="section-desc">
            Search 1000+ diagnostic trouble codes. Get complete symptoms, causes, step-by-step diagnosis, sensor values and repair costs.
        </p>
    </div>
</div>

<!-- ============================================================
     MAIN SEARCH INTERFACE
     ============================================================ -->
<section class="section-sm">
    <div class="container">

        <div class="dtc-search-box">
            <!-- Category Tabs -->
            <div class="code-tabs" role="tablist" aria-label="Code Categories">
                <button class="code-tab active" role="tab" data-cat="all">🔍 All</button>
                <button class="code-tab" role="tab" data-cat="generic">P — Powertrain</button>
                <button class="code-tab" role="tab" data-cat="abs">C — Chassis / ABS</button>
                <button class="code-tab" role="tab" data-cat="airbag">B — Body / Airbag</button>
                <button class="code-tab" role="tab" data-cat="ecu">U — Network</button>
                <button class="code-tab" role="tab" data-cat="transmission">Transmission</button>
                <button class="code-tab" role="tab" data-cat="diesel">Diesel</button>
                <button class="code-tab" role="tab" data-cat="hybrid">Hybrid</button>
            </div>

            <!-- Search Row -->
            <div class="grid-2 gap-2 mb-3" style="grid-template-columns:2fr 1fr; align-items:end;">
                <div class="form-group mb-0">
                    <label class="form-label" for="dtc-search-input">
                        <i class="fas fa-barcode" aria-hidden="true"></i>
                        Enter DTC Code (e.g. P0171, C0040, B0001)
                    </label>
                    <div class="input-group">
                        <input
                            type="text"
                            class="form-control dtc-code-input"
                            id="dtc-search-input"
                            placeholder="P0___"
                            maxlength="7"
                            autocomplete="off"
                            spellcheck="false"
                            aria-describedby="dtc-search-hint"
                        >
                        <button class="btn btn-primary" id="dtc-search-btn" aria-label="Search DTC Code">
                            <i class="fas fa-search" aria-hidden="true"></i>
                            Search
                        </button>
                    </div>
                    <small id="dtc-search-hint" style="color:var(--clr-text-muted);font-size:0.72rem;margin-top:0.3rem;display:block;">
                        💡 Tip: Enter full code (P0171) for exact match, or partial (P01) for suggestions
                    </small>
                </div>

                <!-- Symptom Search -->
                <div class="form-group mb-0">
                    <label class="form-label" for="symptom-search">
                        <i class="fas fa-stethoscope" aria-hidden="true"></i>
                        Search by Symptom
                    </label>
                    <div class="input-group">
                        <input
                            type="text"
                            class="form-control"
                            id="symptom-search"
                            placeholder="e.g. rough idle, black smoke..."
                        >
                        <button class="btn btn-secondary" id="symptom-search-btn">
                            <i class="fas fa-search" aria-hidden="true"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Filter Row -->
            <div class="flex gap-2 flex-wrap items-center">
                <span class="form-label mb-0" style="flex-shrink:0;">Filter by:</span>
                <select class="form-select" id="filter-manufacturer" style="width:auto;flex:1;min-width:140px;" aria-label="Filter by manufacturer">
                    <option value="">All Manufacturers</option>
                    <?php
                    $makes = ['Toyota','Honda','Hyundai','Kia','BMW','Mercedes','Tata','Mahindra','Maruti Suzuki','Ford','Volkswagen','Audi','Nissan','Renault'];
                    foreach ( $makes as $make ) echo '<option value="' . esc_attr($make) . '">' . esc_html($make) . '</option>';
                    ?>
                </select>
                <select class="form-select" id="filter-severity" style="width:auto;flex:1;min-width:130px;" aria-label="Filter by severity">
                    <option value="">All Severity</option>
                    <option value="critical">Critical</option>
                    <option value="high">High</option>
                    <option value="medium">Medium</option>
                    <option value="low">Low</option>
                </select>
                <select class="form-select" id="filter-system" style="width:auto;flex:1;min-width:140px;" aria-label="Filter by system">
                    <option value="">All Systems</option>
                    <option value="Fuel System">Fuel System</option>
                    <option value="Ignition System">Ignition System</option>
                    <option value="Oxygen Sensors">Oxygen Sensors</option>
                    <option value="EGR System">EGR System</option>
                    <option value="EVAP System">EVAP System</option>
                    <option value="ABS / Brakes">ABS / Brakes</option>
                    <option value="SRS / Airbag">Airbag / SRS</option>
                    <option value="CAN Bus">CAN Bus / Network</option>
                </select>
                <button class="btn btn-outline btn-sm" id="clear-filters">
                    <i class="fas fa-times" aria-hidden="true"></i> Clear
                </button>
            </div>
        </div>

        <!-- ============================================================
             SEARCH RESULTS AREA
             ============================================================ -->
        <div id="dtc-results-area" class="mt-4" aria-live="polite" aria-atomic="true">

            <!-- Loading State (hidden by default) -->
            <div id="results-loading" class="text-center hidden" style="padding:3rem;">
                <div class="loader-spin" style="width:40px;height:40px;border-width:3px;margin:0 auto;"></div>
                <p class="text-muted mt-3 font-mono" style="letter-spacing:0.1em;">SCANNING DATABASE...</p>
            </div>

            <!-- No Results State (hidden) -->
            <div id="results-empty" class="card text-center hidden" style="padding:3rem;">
                <div style="font-size:3rem;margin-bottom:1rem;" aria-hidden="true">🔍</div>
                <h3 style="color:var(--clr-text-secondary);">Code Not Found</h3>
                <p class="text-muted mt-2">
                    This DTC code is not in our database yet. Try our AI Assistant for diagnosis.
                </p>
                <div class="flex gap-2 justify-center mt-3">
                    <button class="btn btn-primary" onclick="document.getElementById('chatbot-toggle').click()">
                        <i class="fas fa-robot" aria-hidden="true"></i> Ask AI Assistant
                    </button>
                    <a href="<?php echo esc_url( home_url('/contact/') ); ?>" class="btn btn-outline">
                        <i class="fas fa-envelope" aria-hidden="true"></i> Request Code
                    </a>
                </div>
            </div>

            <!-- Single DTC Full Result (hidden) -->
            <div id="dtc-single-result" class="dtc-result hidden">
                <div class="dtc-result-header">
                    <div>
                        <div class="dtc-code-display" id="result-code"></div>
                        <div class="text-muted" id="result-system" style="font-size:0.8rem;margin-top:0.25rem;font-family:var(--font-body);letter-spacing:0.05em;"></div>
                    </div>
                    <div class="flex gap-2 items-center flex-wrap">
                        <div id="result-severity"></div>
                        <div id="result-category" class="badge badge-blue"></div>
                        <button class="btn btn-outline btn-sm" id="save-dtc-btn">
                            <i class="fas fa-bookmark" aria-hidden="true"></i> Save
                        </button>
                        <button class="btn btn-secondary btn-sm" id="print-dtc-btn" onclick="window.print()">
                            <i class="fas fa-print" aria-hidden="true"></i> Print
                        </button>
                    </div>
                </div>

                <div class="dtc-result-body">
                    <!-- Description -->
                    <div class="card-panel mb-3">
                        <h3 style="font-size:1rem;margin-bottom:0.5rem;color:var(--clr-orange);">
                            <i class="fas fa-info-circle" aria-hidden="true"></i> Description
                        </h3>
                        <p id="result-description" style="color:var(--clr-text-secondary);line-height:1.7;"></p>
                    </div>

                    <!-- Detail Grid -->
                    <div class="dtc-detail-grid">
                        <div class="dtc-detail-section">
                            <div class="dtc-detail-label">
                                <i class="fas fa-exclamation-triangle" aria-hidden="true"></i> Symptoms
                            </div>
                            <div id="result-symptoms" style="font-size:0.875rem;color:var(--clr-text-secondary);line-height:1.7;"></div>
                        </div>
                        <div class="dtc-detail-section">
                            <div class="dtc-detail-label">
                                <i class="fas fa-search-plus" aria-hidden="true"></i> Possible Causes
                            </div>
                            <div id="result-causes" style="font-size:0.875rem;color:var(--clr-text-secondary);line-height:1.7;"></div>
                        </div>
                        <div class="dtc-detail-section">
                            <div class="dtc-detail-label">
                                <i class="fas fa-bolt" aria-hidden="true"></i> Voltage Values
                            </div>
                            <div id="result-voltage" class="font-mono" style="font-size:0.85rem;color:var(--clr-cyan);"></div>
                        </div>
                        <div class="dtc-detail-section">
                            <div class="dtc-detail-label">
                                <i class="fas fa-wave-square" aria-hidden="true"></i> Resistance Values
                            </div>
                            <div id="result-resistance" class="font-mono" style="font-size:0.85rem;color:var(--clr-cyan);"></div>
                        </div>
                    </div>

                    <!-- Sensor Testing -->
                    <div class="card-panel mb-3">
                        <div class="dtc-detail-label">
                            <i class="fas fa-microchip" aria-hidden="true"></i> Sensor Testing Procedure
                        </div>
                        <p id="result-sensor" style="font-size:0.875rem;color:var(--clr-text-secondary);line-height:1.7;margin-top:0.5rem;"></p>
                    </div>

                    <!-- Diagnosis Steps -->
                    <div>
                        <h3 style="font-size:1rem;margin-bottom:1rem;color:var(--clr-orange);">
                            <i class="fas fa-list-ol" aria-hidden="true"></i>
                            Step-by-Step Diagnosis Guide
                        </h3>
                        <div class="diagnosis-steps" id="result-steps" aria-label="Diagnosis Steps">
                            <!-- Steps injected by JS -->
                        </div>
                    </div>

                    <!-- Cost & Time -->
                    <div class="grid-4 mt-3" style="grid-template-columns:repeat(4,1fr);">
                        <div class="dtc-detail-section text-center">
                            <div class="dtc-detail-label">Repair Cost</div>
                            <div id="result-cost" class="text-orange font-mono" style="font-size:1rem;font-weight:700;"></div>
                        </div>
                        <div class="dtc-detail-section text-center">
                            <div class="dtc-detail-label">Repair Time</div>
                            <div id="result-time" class="font-mono" style="color:var(--clr-text-primary);font-size:0.9rem;font-weight:600;"></div>
                        </div>
                        <div class="dtc-detail-section text-center">
                            <div class="dtc-detail-label">Difficulty</div>
                            <div id="result-difficulty" class="font-mono" style="font-size:0.9rem;font-weight:600;"></div>
                        </div>
                        <div class="dtc-detail-section text-center">
                            <div class="dtc-detail-label">Code Type</div>
                            <div id="result-type" class="font-mono" style="font-size:0.85rem;color:var(--clr-text-secondary);"></div>
                        </div>
                    </div>

                    <!-- AI Diagnosis Button -->
                    <div class="text-center mt-4 border-top">
                        <p class="text-muted mb-3" style="font-size:0.875rem;">
                            Need more help? Get AI-powered diagnosis with vehicle-specific guidance.
                        </p>
                        <div class="flex gap-2 justify-center flex-wrap">
                            <button class="btn btn-primary" id="ai-diagnose-btn">
                                <i class="fas fa-robot" aria-hidden="true"></i> Ask AI About This Code
                            </button>
                            <button class="btn btn-secondary" id="generate-report-btn">
                                <i class="fas fa-file-pdf" aria-hidden="true"></i> Generate PDF Report
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Multiple Results List (hidden) -->
            <div id="dtc-list-results" class="hidden">
                <div class="flex items-center justify-between mb-3">
                    <h3 id="results-count" class="text-muted" style="font-size:0.9rem;"></h3>
                    <div class="badge badge-blue" id="search-term"></div>
                </div>
                <div class="dtc-grid" id="dtc-list-grid">
                    <!-- Results injected by JS -->
                </div>
            </div>

            <!-- Default State / Popular Codes -->
            <div id="dtc-default-state">
                <h2 style="font-size:1rem;color:var(--clr-text-muted);font-family:var(--font-body);letter-spacing:0.08em;text-transform:uppercase;margin-bottom:1.5rem;">
                    <i class="fas fa-fire" aria-hidden="true"></i> Popular Codes Today
                </h2>
                <div class="dtc-grid" id="popular-codes-grid">
                    <?php
                    $popular = autodiag_get_popular_dtc(12);
                    foreach ( $popular as $dtc ) :
                    ?>
                    <div class="dtc-card" data-code="<?php echo esc_attr($dtc->code); ?>" role="button" tabindex="0">
                        <div class="dtc-card-code"><?php echo esc_html($dtc->code); ?></div>
                        <div class="dtc-card-title"><?php echo esc_html($dtc->description); ?></div>
                        <div class="dtc-card-footer">
                            <?php echo autodiag_get_severity_badge($dtc->severity); ?>
                            <span class="badge badge-blue">
                                <i class="fas fa-eye" aria-hidden="true"></i>
                                <?php echo number_format($dtc->view_count); ?>
                            </span>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

    </div>
</section>

<!-- ============================================================
     WIRING & SENSOR SECTION
     ============================================================ -->
<section class="section" style="background:var(--clr-bg-panel);">
    <div class="container">
        <div class="grid-2">
            <div class="card-panel">
                <h3 class="text-orange mb-3">
                    <i class="fas fa-project-diagram" aria-hidden="true"></i>
                    Wiring Diagram Lookup
                </h3>
                <p class="text-muted mb-3" style="font-size:0.9rem;line-height:1.7;">
                    Access ECU pinouts, connector diagrams, and wiring schematics for all major systems.
                </p>
                <div class="form-group">
                    <label class="form-label" for="wiring-make">Vehicle Make</label>
                    <select class="form-select" id="wiring-make">
                        <option value="">Select Make</option>
                        <?php foreach ( autodiag_get_makes_list() as $make ) : ?>
                            <option value="<?php echo esc_attr($make); ?>"><?php echo esc_html($make); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label" for="wiring-system">System</label>
                    <select class="form-select" id="wiring-system">
                        <option value="">Select System</option>
                        <option value="ecu">ECU / Engine Control</option>
                        <option value="abs">ABS / Brakes</option>
                        <option value="airbag">Airbag / SRS</option>
                        <option value="body">Body Electrics</option>
                        <option value="fuel">Fuel System</option>
                        <option value="ignition">Ignition System</option>
                        <option value="hvac">HVAC / AC System</option>
                    </select>
                </div>
                <button class="btn btn-primary btn-full">
                    <i class="fas fa-search" aria-hidden="true"></i> Find Diagram
                </button>
            </div>

            <div class="card-panel">
                <h3 class="text-orange mb-3">
                    <i class="fas fa-microchip" aria-hidden="true"></i>
                    Sensor Reference Values
                </h3>
                <p class="text-muted mb-3" style="font-size:0.9rem;line-height:1.7;">
                    Quick reference for sensor voltages, resistance values, and operating parameters.
                </p>
                <div class="form-group">
                    <label class="form-label" for="sensor-type">Sensor Type</label>
                    <select class="form-select" id="sensor-type">
                        <option value="">Select Sensor</option>
                        <option value="maf">MAF Sensor</option>
                        <option value="map">MAP Sensor</option>
                        <option value="tps">Throttle Position Sensor</option>
                        <option value="cts">Coolant Temperature Sensor</option>
                        <option value="iat">Intake Air Temperature</option>
                        <option value="o2">Oxygen Sensor</option>
                        <option value="crank">Crankshaft Position Sensor</option>
                        <option value="cam">Camshaft Position Sensor</option>
                        <option value="abs">ABS Wheel Speed Sensor</option>
                    </select>
                </div>
                <button class="btn btn-secondary btn-full" id="get-sensor-values">
                    <i class="fas fa-bolt" aria-hidden="true"></i> Get Values
                </button>

                <!-- Sensor Values Display -->
                <div id="sensor-values-display" class="hidden mt-3">
                    <div class="card-glass">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Parameter</th>
                                    <th>Value</th>
                                    <th>Unit</th>
                                </tr>
                            </thead>
                            <tbody id="sensor-values-table">
                                <!-- Populated by JS -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>
