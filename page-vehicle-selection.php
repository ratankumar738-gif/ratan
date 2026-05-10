<?php
/**
 * Template Name: Vehicle Selection
 * Multi-step vehicle identification and diagnosis starter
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
        <span class="section-badge"><i class="fas fa-car" aria-hidden="true"></i> Vehicle ID</span>
        <h1 class="section-title mt-2">Select Your <span>Vehicle</span></h1>
        <p class="section-desc">
            Identify your vehicle for accurate, model-specific diagnostics. Select your make, model, year and engine specifications.
        </p>
    </div>
</div>

<section class="section-sm">
    <div class="container">
        <div class="vehicle-selector" id="vehicle-selector" style="max-width:900px;margin:0 auto;">

            <!-- Step Progress Indicator -->
            <div class="step-indicator" id="step-indicator" role="list" aria-label="Form progress">
                <div class="step-item active" data-step="1" role="listitem">
                    <div class="step-circle">1</div>
                    <span class="step-label">Manufacturer</span>
                </div>
                <div class="step-item" data-step="2" role="listitem">
                    <div class="step-circle">2</div>
                    <span class="step-label">Model</span>
                </div>
                <div class="step-item" data-step="3" role="listitem">
                    <div class="step-circle">3</div>
                    <span class="step-label">Year & Engine</span>
                </div>
                <div class="step-item" data-step="4" role="listitem">
                    <div class="step-circle">4</div>
                    <span class="step-label">DTC Code</span>
                </div>
                <div class="step-item" data-step="5" role="listitem">
                    <div class="step-circle">5</div>
                    <span class="step-label">Diagnosis</span>
                </div>
            </div>

            <!-- ========== STEP 1: MANUFACTURER ========== -->
            <div class="vehicle-step active" id="step-1" role="tabpanel" aria-labelledby="step-1-label">
                <h2 id="step-1-label" style="font-size:1.2rem;margin-bottom:0.5rem;">
                    <i class="fas fa-industry" aria-hidden="true"></i>
                    Select Vehicle Manufacturer
                </h2>
                <p class="text-muted mb-3" style="font-size:0.875rem;">
                    Choose your vehicle's manufacturer from the list below.
                </p>

                <div class="manufacturer-grid" id="manufacturer-grid" role="group" aria-label="Select manufacturer">
                    <?php
                    $manufacturers = [
                        ['name' => 'Toyota',        'emoji' => '🚗'],
                        ['name' => 'Honda',         'emoji' => '🏎'],
                        ['name' => 'Hyundai',       'emoji' => '🚙'],
                        ['name' => 'Kia',           'emoji' => '🚘'],
                        ['name' => 'Maruti Suzuki', 'emoji' => '🛻'],
                        ['name' => 'Tata',          'emoji' => '🚐'],
                        ['name' => 'Mahindra',      'emoji' => '🚜'],
                        ['name' => 'BMW',           'emoji' => '🏁'],
                        ['name' => 'Mercedes',      'emoji' => '⭐'],
                        ['name' => 'Ford',          'emoji' => '🔵'],
                        ['name' => 'Volkswagen',    'emoji' => '⚙️'],
                        ['name' => 'Renault',       'emoji' => '🔷'],
                        ['name' => 'Nissan',        'emoji' => '🔩'],
                        ['name' => 'Audi',          'emoji' => '🔘'],
                    ];
                    foreach ( $manufacturers as $mfr ) :
                    ?>
                    <div class="manufacturer-card"
                         data-make="<?php echo esc_attr($mfr['name']); ?>"
                         role="button"
                         tabindex="0"
                         aria-label="Select <?php echo esc_attr($mfr['name']); ?>">
                        <div class="manufacturer-logo" aria-hidden="true"><?php echo $mfr['emoji']; ?></div>
                        <div class="manufacturer-name"><?php echo esc_html($mfr['name']); ?></div>
                    </div>
                    <?php endforeach; ?>

                    <!-- Other -->
                    <div class="manufacturer-card" data-make="other" role="button" tabindex="0" aria-label="Other manufacturer">
                        <div class="manufacturer-logo" aria-hidden="true">🔧</div>
                        <div class="manufacturer-name">Other</div>
                    </div>
                </div>

                <div class="form-group mt-3" style="display:none;" id="other-make-group">
                    <label class="form-label" for="other-make-input">Enter Manufacturer Name</label>
                    <input type="text" class="form-control" id="other-make-input" placeholder="e.g. Skoda, MG, Jeep...">
                </div>
            </div>

            <!-- ========== STEP 2: MODEL ========== -->
            <div class="vehicle-step" id="step-2" role="tabpanel" aria-labelledby="step-2-label">
                <div class="flex items-center gap-2 mb-1">
                    <button class="btn btn-outline btn-sm" id="back-to-step1" aria-label="Go back to manufacturer selection">
                        <i class="fas fa-arrow-left" aria-hidden="true"></i> Back
                    </button>
                    <h2 id="step-2-label" style="font-size:1.2rem;">Select Model</h2>
                </div>
                <p class="text-muted mb-3" style="font-size:0.875rem;">
                    Showing models for: <strong id="selected-make-display" style="color:var(--clr-orange);"></strong>
                </p>

                <!-- Loading Models -->
                <div id="models-loading" class="text-center" style="padding:2rem;">
                    <div class="loader-spin"></div>
                    <p class="text-muted mt-2" style="font-size:0.8rem;">Loading models...</p>
                </div>

                <!-- Model Grid -->
                <div id="model-grid" class="grid-4 hidden" role="group" aria-label="Select model">
                    <!-- Populated by AJAX -->
                </div>

                <!-- Manual model input as fallback -->
                <div class="form-group mt-3">
                    <label class="form-label" for="manual-model">Or Type Model Name</label>
                    <input type="text" class="form-control" id="manual-model" placeholder="e.g. Corolla, City, Creta...">
                    <button class="btn btn-outline btn-sm mt-2" id="use-manual-model">Use This Model</button>
                </div>
            </div>

            <!-- ========== STEP 3: YEAR & ENGINE ========== -->
            <div class="vehicle-step" id="step-3" role="tabpanel" aria-labelledby="step-3-label">
                <div class="flex items-center gap-2 mb-1">
                    <button class="btn btn-outline btn-sm" id="back-to-step2">
                        <i class="fas fa-arrow-left" aria-hidden="true"></i> Back
                    </button>
                    <h2 id="step-3-label" style="font-size:1.2rem;">Year &amp; Engine Details</h2>
                </div>
                <p class="text-muted mb-3" style="font-size:0.875rem;">
                    Vehicle: <strong id="step3-vehicle-display" style="color:var(--clr-orange);"></strong>
                </p>

                <div class="grid-2 gap-3">
                    <div class="form-group">
                        <label class="form-label" for="vehicle-year">
                            <i class="fas fa-calendar" aria-hidden="true"></i> Manufacturing Year *
                        </label>
                        <select class="form-select" id="vehicle-year" required>
                            <option value="">Select Year</option>
                            <?php
                            $current_year = date('Y');
                            for ($y = $current_year; $y >= 1990; $y--) {
                                echo '<option value="' . $y . '">' . $y . '</option>';
                            }
                            ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="engine-type">
                            <i class="fas fa-cogs" aria-hidden="true"></i> Engine Type
                        </label>
                        <select class="form-select" id="engine-type">
                            <option value="">Select Engine</option>
                            <option value="1.0L">1.0L</option>
                            <option value="1.2L">1.2L</option>
                            <option value="1.4L">1.4L</option>
                            <option value="1.5L">1.5L</option>
                            <option value="1.6L">1.6L</option>
                            <option value="1.8L">1.8L</option>
                            <option value="2.0L">2.0L</option>
                            <option value="2.2L">2.2L</option>
                            <option value="2.4L">2.4L</option>
                            <option value="2.5L">2.5L</option>
                            <option value="2.8L">2.8L</option>
                            <option value="3.0L">3.0L</option>
                            <option value="3.5L">3.5L</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="fuel-type">
                            <i class="fas fa-gas-pump" aria-hidden="true"></i> Fuel Type *
                        </label>
                        <select class="form-select" id="fuel-type" required>
                            <option value="">Select Fuel Type</option>
                            <option value="petrol">Petrol / Gasoline</option>
                            <option value="diesel">Diesel</option>
                            <option value="cng">CNG</option>
                            <option value="lpg">LPG</option>
                            <option value="hybrid">Hybrid</option>
                            <option value="electric">Electric (EV)</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="transmission-type">
                            <i class="fas fa-exchange-alt" aria-hidden="true"></i> Transmission
                        </label>
                        <select class="form-select" id="transmission-type">
                            <option value="">Select Transmission</option>
                            <option value="manual">Manual (MT)</option>
                            <option value="automatic">Automatic (AT)</option>
                            <option value="cvt">CVT</option>
                            <option value="amt">AMT / Auto Gear Shift</option>
                            <option value="dct">Dual Clutch (DCT)</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="vehicle-mileage">
                            <i class="fas fa-tachometer-alt" aria-hidden="true"></i> Approximate Mileage (km)
                        </label>
                        <input type="number" class="form-control" id="vehicle-mileage" placeholder="e.g. 85000" min="0" max="1000000">
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="vin-number">
                            <i class="fas fa-barcode" aria-hidden="true"></i> VIN Number <span style="color:var(--clr-text-muted);font-weight:400;">(Optional)</span>
                        </label>
                        <input type="text"
                               class="form-control font-mono"
                               id="vin-number"
                               placeholder="17-character VIN"
                               maxlength="17"
                               style="letter-spacing:0.1em;text-transform:uppercase;">
                        <small style="color:var(--clr-text-muted);font-size:0.72rem;margin-top:0.3rem;display:block;">
                            VIN enables manufacturer-specific fault information
                        </small>
                    </div>
                </div>

                <button class="btn btn-primary btn-lg mt-3" id="confirm-vehicle-btn">
                    <i class="fas fa-check" aria-hidden="true"></i> Confirm Vehicle
                </button>
            </div>

            <!-- ========== STEP 4: DTC CODE ========== -->
            <div class="vehicle-step" id="step-4" role="tabpanel" aria-labelledby="step-4-label">
                <div class="flex items-center gap-2 mb-1">
                    <button class="btn btn-outline btn-sm" id="back-to-step3">
                        <i class="fas fa-arrow-left" aria-hidden="true"></i> Back
                    </button>
                    <h2 id="step-4-label" style="font-size:1.2rem;">Enter Fault Code</h2>
                </div>

                <!-- Vehicle Summary Card -->
                <div class="card-glass mb-4" id="vehicle-summary-card">
                    <div class="flex items-center gap-3">
                        <div style="font-size:2.5rem;" aria-hidden="true">🚗</div>
                        <div>
                            <div style="font-family:var(--font-display);font-size:1.2rem;font-weight:700;" id="summary-vehicle-name">
                                Loading...
                            </div>
                            <div style="font-size:0.8rem;color:var(--clr-text-secondary);font-family:var(--font-body);" id="summary-specs">
                                Loading specs...
                            </div>
                        </div>
                        <div class="flex-1"></div>
                        <button class="btn btn-outline btn-sm" id="change-vehicle-btn">
                            <i class="fas fa-edit" aria-hidden="true"></i> Change
                        </button>
                    </div>
                </div>

                <!-- Common Issues for this Vehicle -->
                <div id="common-issues-panel" class="card-panel mb-4 hidden">
                    <h3 style="font-size:0.9rem;color:var(--clr-orange);margin-bottom:0.75rem;">
                        <i class="fas fa-exclamation-circle" aria-hidden="true"></i>
                        Known Issues for <span id="vehicle-issues-title"></span>
                    </h3>
                    <div id="common-issues-list" style="display:flex;flex-wrap:wrap;gap:0.5rem;">
                        <!-- Common fault badges loaded by JS/PHP -->
                    </div>
                </div>

                <!-- DTC Entry -->
                <div class="card-panel mb-4">
                    <h3 style="font-size:0.95rem;margin-bottom:1rem;color:var(--clr-text-primary);">
                        <i class="fas fa-code" aria-hidden="true"></i> Enter DTC Fault Code
                    </h3>
                    <div class="text-center mb-3">
                        <input
                            type="text"
                            class="form-control dtc-code-input"
                            id="vehicle-dtc-input"
                            placeholder="P0___"
                            maxlength="7"
                            style="max-width:280px;display:inline-block;text-align:center;"
                            autocomplete="off"
                            spellcheck="false"
                            aria-label="Enter DTC fault code"
                        >
                    </div>

                    <!-- Quick symptom selection -->
                    <div style="border-top:1px solid var(--clr-border);padding-top:1rem;margin-top:0.5rem;">
                        <p class="form-label">Or describe your problem:</p>
                        <div style="display:flex;flex-wrap:wrap;gap:0.5rem;">
                            <?php
                            $symptoms = [
                                'Engine won\'t start', 'Rough idle', 'Check engine light', 'Poor acceleration',
                                'High fuel consumption', 'Black smoke', 'White smoke', 'Engine overheating',
                                'ABS light on', 'Airbag light on', 'Car stalling', 'Turbo not working',
                                'AC not cooling', 'Gear shifting hard', 'Car vibrating', 'Engine knocking'
                            ];
                            foreach ( $symptoms as $sym ) :
                            ?>
                            <button class="quick-action symptom-tag" data-symptom="<?php echo esc_attr($sym); ?>" type="button">
                                <?php echo esc_html($sym); ?>
                            </button>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <!-- Diagnostic Questions -->
                <div class="card-panel mb-4" id="diagnostic-questions">
                    <h3 style="font-size:0.9rem;margin-bottom:1rem;color:var(--clr-orange);">
                        <i class="fas fa-question-circle" aria-hidden="true"></i>
                        Quick Assessment Questions
                    </h3>
                    <div class="grid-2">
                        <div class="form-group mb-2">
                            <label class="form-label" for="q-starts">Does the engine start?</label>
                            <select class="form-select" id="q-starts">
                                <option value="">Select</option>
                                <option value="yes">Yes, starts fine</option>
                                <option value="hard">Hard / delayed starting</option>
                                <option value="no">No, won't start</option>
                                <option value="cranks">Cranks but won't fire</option>
                            </select>
                        </div>
                        <div class="form-group mb-2">
                            <label class="form-label" for="q-idle">Idle condition?</label>
                            <select class="form-select" id="q-idle">
                                <option value="">Select</option>
                                <option value="smooth">Smooth idle</option>
                                <option value="rough">Rough / uneven idle</option>
                                <option value="high">High idle (above 1000 RPM)</option>
                                <option value="low">Low / stalling idle</option>
                                <option value="na">N/A - doesn't start</option>
                            </select>
                        </div>
                        <div class="form-group mb-2">
                            <label class="form-label" for="q-smoke">Smoke from exhaust?</label>
                            <select class="form-select" id="q-smoke">
                                <option value="">Select</option>
                                <option value="none">No smoke</option>
                                <option value="black">Black smoke</option>
                                <option value="white">White / steam smoke</option>
                                <option value="blue">Blue / grey smoke</option>
                                <option value="little">Light smoke only</option>
                            </select>
                        </div>
                        <div class="form-group mb-2">
                            <label class="form-label" for="q-cel">Check engine light?</label>
                            <select class="form-select" id="q-cel">
                                <option value="">Select</option>
                                <option value="solid">Solid / steady</option>
                                <option value="flashing">Flashing / blinking</option>
                                <option value="off">Light is OFF</option>
                                <option value="multiple">Multiple warning lights</option>
                            </select>
                        </div>
                        <div class="form-group mb-2">
                            <label class="form-label" for="q-fuel">Fuel consumption?</label>
                            <select class="form-select" id="q-fuel">
                                <option value="">Select</option>
                                <option value="normal">Normal</option>
                                <option value="high">Higher than normal</option>
                                <option value="much-higher">Much higher (30%+)</option>
                                <option value="low">Lower than normal</option>
                            </select>
                        </div>
                        <div class="form-group mb-2">
                            <label class="form-label" for="q-recent">Recent repairs?</label>
                            <select class="form-select" id="q-recent">
                                <option value="">Select</option>
                                <option value="none">No recent repairs</option>
                                <option value="service">Regular service done</option>
                                <option value="engine-work">Engine work done</option>
                                <option value="electrical">Electrical work done</option>
                                <option value="sensors">Sensors replaced</option>
                            </select>
                        </div>
                    </div>
                </div>

                <button class="btn btn-primary btn-xl btn-full" id="start-diagnosis-btn">
                    <i class="fas fa-robot" aria-hidden="true"></i>
                    Start AI Diagnosis
                </button>
            </div>

            <!-- ========== STEP 5: RESULTS ========== -->
            <div class="vehicle-step" id="step-5" role="tabpanel" aria-labelledby="step-5-label">
                <h2 id="step-5-label" style="font-size:1.2rem;margin-bottom:1rem;">
                    <i class="fas fa-clipboard-list" aria-hidden="true"></i>
                    Diagnostic Results
                </h2>

                <!-- Results Loading -->
                <div id="diagnosis-loading" class="text-center" style="padding:3rem;">
                    <div class="loader-spin" style="width:48px;height:48px;border-width:3px;margin:0 auto;"></div>
                    <p class="text-orange mt-3 font-mono" style="letter-spacing:0.1em;">AI ANALYZING FAULT DATA...</p>
                    <p class="text-muted" style="font-size:0.8rem;margin-top:0.5rem;">Checking manufacturer database, sensor data, and known failures...</p>
                </div>

                <!-- Results Panel (shown after loading) -->
                <div id="diagnosis-results" class="hidden">

                    <!-- Priority Alert -->
                    <div id="priority-alert" class="card mb-3" style="border-left:4px solid var(--clr-danger);">
                        <div style="display:flex;align-items:center;gap:1rem;">
                            <span style="font-size:2rem;" aria-hidden="true">⚠️</span>
                            <div>
                                <div style="font-weight:700;color:var(--clr-danger);margin-bottom:0.25rem;" id="alert-title"></div>
                                <div style="font-size:0.875rem;color:var(--clr-text-secondary);" id="alert-desc"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Most Likely Cause -->
                    <div class="card-panel mb-3">
                        <h3 style="font-size:0.9rem;color:var(--clr-orange);margin-bottom:0.75rem;">
                            <i class="fas fa-bullseye" aria-hidden="true"></i> Most Likely Cause
                        </h3>
                        <div id="likely-cause" style="font-size:1rem;color:var(--clr-text-primary);line-height:1.7;"></div>
                    </div>

                    <!-- Diagnosis Steps -->
                    <div class="card-panel mb-3">
                        <h3 style="font-size:0.9rem;color:var(--clr-orange);margin-bottom:1rem;">
                            <i class="fas fa-list-ol" aria-hidden="true"></i> Recommended Diagnosis Steps
                        </h3>
                        <div class="diagnosis-steps" id="vehicle-diag-steps"></div>
                    </div>

                    <!-- Cost & Time Estimate -->
                    <div class="grid-3 mb-3">
                        <div class="card text-center" style="padding:1.25rem;">
                            <div class="dtc-detail-label">Estimated Parts Cost</div>
                            <div id="res-parts-cost" class="text-orange font-mono" style="font-size:1.2rem;font-weight:700;margin-top:0.25rem;"></div>
                        </div>
                        <div class="card text-center" style="padding:1.25rem;">
                            <div class="dtc-detail-label">Labour Estimate</div>
                            <div id="res-labour" class="font-mono" style="font-size:1.1rem;font-weight:600;margin-top:0.25rem;color:var(--clr-text-primary);"></div>
                        </div>
                        <div class="card text-center" style="padding:1.25rem;">
                            <div class="dtc-detail-label">Workshop Time</div>
                            <div id="res-time" class="font-mono" style="font-size:1.1rem;font-weight:600;margin-top:0.25rem;color:var(--clr-blue-light);"></div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex gap-2 flex-wrap">
                        <button class="btn btn-primary" id="ask-ai-more-btn">
                            <i class="fas fa-robot" aria-hidden="true"></i> Ask AI More Questions
                        </button>
                        <button class="btn btn-secondary" id="save-diagnosis-btn">
                            <i class="fas fa-save" aria-hidden="true"></i> Save Report
                        </button>
                        <button class="btn btn-outline" id="print-report-btn" onclick="window.print()">
                            <i class="fas fa-print" aria-hidden="true"></i> Print
                        </button>
                        <button class="btn btn-outline" id="new-diagnosis-btn">
                            <i class="fas fa-redo" aria-hidden="true"></i> New Diagnosis
                        </button>
                    </div>

                </div>
            </div>

        </div><!-- .vehicle-selector -->
    </div>
</section>

<!-- Hidden form for vehicle data persistence -->
<form id="vehicle-form" class="hidden" aria-hidden="true">
    <input type="hidden" id="hf-make" name="make">
    <input type="hidden" id="hf-model" name="model">
    <input type="hidden" id="hf-year" name="year">
    <input type="hidden" id="hf-engine" name="engine">
    <input type="hidden" id="hf-fuel" name="fuel">
    <input type="hidden" id="hf-transmission" name="transmission">
    <input type="hidden" id="hf-vin" name="vin">
    <input type="hidden" id="hf-dtc" name="dtc">
    <input type="hidden" id="hf-session" name="session_id" value="<?php echo wp_create_nonce('session_' . uniqid()); ?>">
    <?php wp_nonce_field('autodiag_nonce', 'vehicle_nonce'); ?>
</form>

<?php get_footer(); ?>
