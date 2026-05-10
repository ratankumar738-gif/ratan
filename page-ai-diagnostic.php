<?php
/**
 * Template Name: AutoDiag AI Diagnostic
 * AutoDiag Pro AI — Full AI diagnostic page with smart guided flow.
 *
 * Features:
 *  - Vehicle context panel
 *  - DTC entry with instant lookup
 *  - Smart question flow (start condition, smoke, idle, etc.)
 *  - Real-time AI streaming response
 *  - Step-by-step diagnosis output
 *  - Save session, generate PDF
 *
 * @package AutoDiag_Pro
 */

get_header();

$vehicle_id   = (int) ( $_GET['vehicle_id'] ?? 0 );
$preset_dtc   = strtoupper( sanitize_text_field( $_GET['dtc'] ?? '' ) );
$vehicle_data = null;

// Load vehicle if provided
if ( $vehicle_id && is_user_logged_in() ) {
    global $wpdb;
    $vehicle_data = $wpdb->get_row( $wpdb->prepare(
        "SELECT * FROM {$wpdb->prefix}customer_vehicles WHERE id = %d AND user_id = %d",
        $vehicle_id, get_current_user_id()
    ) );
}
?>

<main class="adp-page-main adp-page-ai-diag">
<div class="adp-container adp-ai-diag-wrap">

    <!-- ============ PAGE HEADER ============ -->
    <div class="adp-ai-diag-header">
        <div class="adp-ai-diag-title">
            <div class="adp-ai-badge"><span class="adp-pulse-dot"></span> AI LIVE</div>
            <h1><?php esc_html_e( 'AI Diagnostic Assistant', 'autodiag-pro' ); ?></h1>
            <p><?php esc_html_e( 'Professional step-by-step diagnosis powered by artificial intelligence.', 'autodiag-pro' ); ?></p>
        </div>
        <div class="adp-ai-diag-actions">
            <button class="adp-btn adp-btn-outline adp-btn-sm" id="adp-save-session" style="display:none">
                <i class="dashicons dashicons-saved"></i> <?php esc_html_e( 'Save Session', 'autodiag-pro' ); ?>
            </button>
            <button class="adp-btn adp-btn-outline adp-btn-sm" id="adp-gen-report" style="display:none">
                <i class="dashicons dashicons-media-document"></i> <?php esc_html_e( 'PDF Report', 'autodiag-pro' ); ?>
            </button>
            <button class="adp-btn adp-btn-ghost adp-btn-sm" id="adp-reset-diag">
                <i class="dashicons dashicons-update"></i> <?php esc_html_e( 'Reset', 'autodiag-pro' ); ?>
            </button>
        </div>
    </div>

    <div class="adp-ai-diag-layout">

        <!-- ============ LEFT — INPUTS ============ -->
        <aside class="adp-ai-diag-sidebar">

            <!-- Vehicle Panel -->
            <div class="adp-ai-panel" id="adp-vehicle-panel">
                <div class="adp-ai-panel-header">
                    <i class="dashicons dashicons-car"></i>
                    <h3><?php esc_html_e( 'Vehicle', 'autodiag-pro' ); ?></h3>
                    <button class="adp-panel-toggle" id="adp-vehicle-toggle">
                        <i class="dashicons dashicons-edit"></i>
                    </button>
                </div>
                <?php if ( $vehicle_data ) : ?>
                <div class="adp-vehicle-summary" id="adp-vehicle-summary">
                    <div class="adp-vs-main">
                        <span class="adp-vs-emoji"><?php echo esc_html( autodiag_make_emoji( $vehicle_data->make ) ); ?></span>
                        <div>
                            <strong><?php echo esc_html( "{$vehicle_data->year} {$vehicle_data->make} {$vehicle_data->model}" ); ?></strong>
                            <span><?php echo esc_html( implode( ' · ', array_filter( [ $vehicle_data->fuel_type, $vehicle_data->engine_type ] ) ) ); ?></span>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
                <div class="adp-vehicle-form <?php echo $vehicle_data ? 'adp-collapsed' : ''; ?>" id="adp-vehicle-form">
                    <div class="adp-form-row">
                        <select id="ai-make" class="adp-select adp-select-sm">
                            <option value=""><?php esc_html_e( '— Make —', 'autodiag-pro' ); ?></option>
                            <?php foreach ( autodiag_get_makes() as $make ) : ?>
                            <option value="<?php echo esc_attr( $make ); ?>" <?php selected( $vehicle_data->make ?? '', $make ); ?>>
                                <?php echo esc_html( $make ); ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="adp-form-row">
                        <select id="ai-model" class="adp-select adp-select-sm">
                            <option value=""><?php esc_html_e( '— Model —', 'autodiag-pro' ); ?></option>
                            <?php if ( $vehicle_data && $vehicle_data->model ) : ?>
                            <option value="<?php echo esc_attr( $vehicle_data->model ); ?>" selected>
                                <?php echo esc_html( $vehicle_data->model ); ?>
                            </option>
                            <?php endif; ?>
                        </select>
                    </div>
                    <div class="adp-form-row">
                        <select id="ai-year" class="adp-select adp-select-sm">
                            <option value=""><?php esc_html_e( '— Year —', 'autodiag-pro' ); ?></option>
                            <?php for ( $y = date('Y'); $y >= 1990; $y-- ) : ?>
                            <option value="<?php echo $y; ?>" <?php selected( $vehicle_data->year ?? '', $y ); ?>>
                                <?php echo $y; ?>
                            </option>
                            <?php endfor; ?>
                        </select>
                    </div>
                    <div class="adp-form-row">
                        <select id="ai-fuel" class="adp-select adp-select-sm">
                            <option value=""><?php esc_html_e( '— Fuel Type —', 'autodiag-pro' ); ?></option>
                            <?php foreach ( [ 'petrol', 'diesel', 'cng', 'electric', 'hybrid' ] as $f ) : ?>
                            <option value="<?php echo $f; ?>" <?php selected( $vehicle_data->fuel_type ?? '', $f ); ?>>
                                <?php echo esc_html( ucfirst( $f ) ); ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="adp-form-row">
                        <input type="text" id="ai-engine" class="adp-input adp-input-sm"
                               placeholder="<?php esc_attr_e( 'Engine (e.g. 1.5L Turbo)', 'autodiag-pro' ); ?>"
                               value="<?php echo esc_attr( $vehicle_data->engine_type ?? '' ); ?>">
                    </div>
                    <div class="adp-form-row">
                        <input type="text" id="ai-vin" class="adp-input adp-input-sm"
                               placeholder="<?php esc_attr_e( 'VIN (optional)', 'autodiag-pro' ); ?>"
                               value="<?php echo esc_attr( $vehicle_data->vin_number ?? '' ); ?>"
                               maxlength="17">
                    </div>
                    <button class="adp-btn adp-btn-primary adp-btn-sm adp-btn-block" id="adp-set-vehicle">
                        <?php esc_html_e( 'Set Vehicle', 'autodiag-pro' ); ?>
                    </button>
                </div>
            </div>

            <!-- DTC Entry -->
            <div class="adp-ai-panel">
                <div class="adp-ai-panel-header">
                    <i class="dashicons dashicons-search"></i>
                    <h3><?php esc_html_e( 'DTC / Fault Code', 'autodiag-pro' ); ?></h3>
                </div>
                <div class="adp-dtc-entry">
                    <div class="adp-dtc-input-wrap">
                        <input type="text" id="ai-dtc-input" class="adp-input adp-input-sm adp-dtc-field"
                               placeholder="<?php esc_attr_e( 'e.g. P0171, P0300', 'autodiag-pro' ); ?>"
                               value="<?php echo esc_attr( $preset_dtc ); ?>">
                        <button class="adp-btn adp-btn-icon" id="adp-add-dtc" title="<?php esc_attr_e( 'Add DTC', 'autodiag-pro' ); ?>">+</button>
                    </div>
                    <div class="adp-dtc-tags" id="adp-dtc-tags"></div>
                    <p class="adp-hint"><?php esc_html_e( 'Add multiple codes separated by commas or one at a time.', 'autodiag-pro' ); ?></p>
                </div>
            </div>

            <!-- Symptom Checklist -->
            <div class="adp-ai-panel">
                <div class="adp-ai-panel-header">
                    <i class="dashicons dashicons-clipboard"></i>
                    <h3><?php esc_html_e( 'Symptoms', 'autodiag-pro' ); ?></h3>
                </div>
                <div class="adp-symptom-list" id="adp-symptom-list">
                    <?php
                    $symptoms = [
                        'no_start'      => __( "Won't start / No crank", 'autodiag-pro' ),
                        'hard_start'    => __( 'Hard / Slow start',      'autodiag-pro' ),
                        'rough_idle'    => __( 'Rough / Unstable idle',  'autodiag-pro' ),
                        'stalling'      => __( 'Stalling',               'autodiag-pro' ),
                        'misfire'       => __( 'Misfire / Shaking',      'autodiag-pro' ),
                        'power_loss'    => __( 'Loss of power',          'autodiag-pro' ),
                        'high_fuel'     => __( 'High fuel consumption',  'autodiag-pro' ),
                        'smoke_black'   => __( 'Black smoke',            'autodiag-pro' ),
                        'smoke_white'   => __( 'White / Blue smoke',     'autodiag-pro' ),
                        'overheating'   => __( 'Overheating',            'autodiag-pro' ),
                        'noise_engine'  => __( 'Engine knock / Noise',   'autodiag-pro' ),
                        'check_engine'  => __( 'Check engine light on',  'autodiag-pro' ),
                        'abs_light'     => __( 'ABS light on',           'autodiag-pro' ),
                        'transmission' => __( 'Transmission slipping',   'autodiag-pro' ),
                        'ac_issue'      => __( 'AC not cooling',         'autodiag-pro' ),
                    ];
                    foreach ( $symptoms as $key => $label ) : ?>
                    <label class="adp-symptom-item">
                        <input type="checkbox" name="symptom" value="<?php echo esc_attr( $key ); ?>">
                        <span><?php echo esc_html( $label ); ?></span>
                    </label>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Quick Questions -->
            <div class="adp-ai-panel" id="adp-quick-q">
                <div class="adp-ai-panel-header">
                    <i class="dashicons dashicons-editor-help"></i>
                    <h3><?php esc_html_e( 'Quick Info', 'autodiag-pro' ); ?></h3>
                </div>
                <div class="adp-quick-q-list">
                    <div class="adp-qq-item">
                        <label><?php esc_html_e( 'Engine Starts?', 'autodiag-pro' ); ?></label>
                        <div class="adp-radio-group">
                            <label><input type="radio" name="qq_starts" value="yes"> <?php esc_html_e( 'Yes', 'autodiag-pro' ); ?></label>
                            <label><input type="radio" name="qq_starts" value="no">  <?php esc_html_e( 'No', 'autodiag-pro' ); ?></label>
                            <label><input type="radio" name="qq_starts" value="intermittent"> <?php esc_html_e( 'Intermittent', 'autodiag-pro' ); ?></label>
                        </div>
                    </div>
                    <div class="adp-qq-item">
                        <label><?php esc_html_e( 'Recent Repairs?', 'autodiag-pro' ); ?></label>
                        <textarea id="qq-recent-repairs" class="adp-textarea-sm" rows="2"
                            placeholder="<?php esc_attr_e( 'List any recent work done...', 'autodiag-pro' ); ?>"></textarea>
                    </div>
                    <div class="adp-qq-item">
                        <label><?php esc_html_e( 'Mileage (km)', 'autodiag-pro' ); ?></label>
                        <input type="number" id="qq-mileage" class="adp-input adp-input-sm" placeholder="e.g. 85000">
                    </div>
                </div>
            </div>

            <!-- Start Button -->
            <button class="adp-btn adp-btn-primary adp-btn-lg adp-btn-block adp-btn-glow" id="adp-start-diagnosis">
                <i class="dashicons dashicons-controls-play"></i>
                <?php esc_html_e( 'Start AI Diagnosis', 'autodiag-pro' ); ?>
            </button>
        </aside>

        <!-- ============ RIGHT — RESULTS ============ -->
        <section class="adp-ai-diag-output">

            <!-- Idle state -->
            <div class="adp-diag-idle" id="adp-diag-idle">
                <div class="adp-idle-graphic">
                    <div class="adp-idle-scanner">
                        <div class="adp-scanner-ring adp-ring-1"></div>
                        <div class="adp-scanner-ring adp-ring-2"></div>
                        <div class="adp-scanner-ring adp-ring-3"></div>
                        <div class="adp-scanner-core">AI</div>
                    </div>
                </div>
                <h2><?php esc_html_e( 'Ready to Diagnose', 'autodiag-pro' ); ?></h2>
                <p><?php esc_html_e( 'Set your vehicle, enter the fault code, select symptoms — then hit "Start AI Diagnosis".', 'autodiag-pro' ); ?></p>
                <div class="adp-idle-tips">
                    <div class="adp-idle-tip"><i class="dashicons dashicons-car"></i> <?php esc_html_e( 'Vehicle info improves accuracy', 'autodiag-pro' ); ?></div>
                    <div class="adp-idle-tip"><i class="dashicons dashicons-search"></i> <?php esc_html_e( 'Add all active DTC codes', 'autodiag-pro' ); ?></div>
                    <div class="adp-idle-tip"><i class="dashicons dashicons-clipboard"></i> <?php esc_html_e( 'Check all relevant symptoms', 'autodiag-pro' ); ?></div>
                </div>
            </div>

            <!-- Processing state -->
            <div class="adp-diag-processing" id="adp-diag-processing" style="display:none">
                <div class="adp-processing-bar"></div>
                <div class="adp-processing-steps" id="adp-processing-steps">
                    <div class="adp-proc-step active"><i class="dashicons dashicons-update adp-spin"></i> <?php esc_html_e( 'Analysing DTC codes...', 'autodiag-pro' ); ?></div>
                </div>
            </div>

            <!-- Result state -->
            <div class="adp-diag-result" id="adp-diag-result" style="display:none">

                <!-- Summary bar -->
                <div class="adp-result-summary" id="adp-result-summary"></div>

                <!-- AI Response -->
                <div class="adp-result-body" id="adp-result-body">
                    <div class="adp-ai-stream" id="adp-ai-stream">
                        <div class="adp-ai-stream-header">
                            <div class="adp-ai-avatar"><i class="dashicons dashicons-format-chat"></i></div>
                            <div>
                                <strong>AutoDiag AI</strong>
                                <span><?php esc_html_e( 'Diagnostic Analysis', 'autodiag-pro' ); ?></span>
                            </div>
                        </div>
                        <div class="adp-ai-stream-content" id="adp-ai-content">
                            <span class="adp-typing-cursor">|</span>
                        </div>
                    </div>

                    <!-- DTC Cards from DB -->
                    <div class="adp-dtc-db-results" id="adp-dtc-db-results"></div>

                    <!-- Action Plan -->
                    <div class="adp-action-plan" id="adp-action-plan" style="display:none">
                        <h3><?php esc_html_e( '🔧 Recommended Action Plan', 'autodiag-pro' ); ?></h3>
                        <ol class="adp-action-steps" id="adp-action-steps"></ol>
                    </div>

                    <!-- Wiring / Sensor Panel -->
                    <div class="adp-sensor-panel" id="adp-sensor-panel" style="display:none">
                        <h3><?php esc_html_e( '⚡ Sensor & Wiring Tests', 'autodiag-pro' ); ?></h3>
                        <div class="adp-sensor-tests" id="adp-sensor-tests"></div>
                    </div>

                    <!-- Parts estimate -->
                    <div class="adp-cost-estimate" id="adp-cost-estimate" style="display:none">
                        <h3><?php esc_html_e( '💰 Estimated Repair Cost', 'autodiag-pro' ); ?></h3>
                        <div class="adp-cost-table" id="adp-cost-table"></div>
                    </div>
                </div>

                <!-- Follow-up chat -->
                <div class="adp-followup-chat">
                    <h3><?php esc_html_e( 'Ask Follow-up Questions', 'autodiag-pro' ); ?></h3>
                    <div class="adp-followup-messages" id="adp-followup-messages"></div>
                    <div class="adp-followup-input-wrap">
                        <input type="text" id="adp-followup-input" class="adp-input"
                               placeholder="<?php esc_attr_e( 'E.g. How do I test the MAF sensor with a multimeter?', 'autodiag-pro' ); ?>">
                        <button class="adp-btn adp-btn-primary" id="adp-followup-send">
                            <i class="dashicons dashicons-arrow-right-alt2"></i>
                        </button>
                    </div>
                    <div class="adp-followup-suggestions" id="adp-followup-suggestions">
                        <span><?php esc_html_e( 'Quick ask:', 'autodiag-pro' ); ?></span>
                        <button class="adp-chip" data-q="<?php esc_attr_e( 'What is the most likely cause?', 'autodiag-pro' ); ?>"><?php esc_html_e( 'Likely cause?', 'autodiag-pro' ); ?></button>
                        <button class="adp-chip" data-q="<?php esc_attr_e( 'How to test the sensor with a multimeter?', 'autodiag-pro' ); ?>"><?php esc_html_e( 'Sensor test?', 'autodiag-pro' ); ?></button>
                        <button class="adp-chip" data-q="<?php esc_attr_e( 'What is the estimated repair cost?', 'autodiag-pro' ); ?>"><?php esc_html_e( 'Repair cost?', 'autodiag-pro' ); ?></button>
                        <button class="adp-chip" data-q="<?php esc_attr_e( 'Is it safe to drive?', 'autodiag-pro' ); ?>"><?php esc_html_e( 'Safe to drive?', 'autodiag-pro' ); ?></button>
                        <button class="adp-chip" data-q="<?php esc_attr_e( 'List parts needed for repair', 'autodiag-pro' ); ?>"><?php esc_html_e( 'Parts list?', 'autodiag-pro' ); ?></button>
                    </div>
                </div>
            </div>

        </section>
    </div><!-- /.adp-ai-diag-layout -->
</div><!-- /.adp-container -->
</main>

<?php
// ============================================================
// INLINE JS
// ============================================================
$currency = get_option( 'autodiag_currency', 'INR' );
?>
<script>
(function() {
'use strict';

/* ---------- State ---------- */
const STATE = {
    vehicle: {
        make:   <?php echo wp_json_encode( $vehicle_data->make ?? '' ); ?>,
        model:  <?php echo wp_json_encode( $vehicle_data->model ?? '' ); ?>,
        year:   <?php echo wp_json_encode( (string)( $vehicle_data->year ?? '' ) ); ?>,
        fuel:   <?php echo wp_json_encode( $vehicle_data->fuel_type ?? '' ); ?>,
        engine: <?php echo wp_json_encode( $vehicle_data->engine_type ?? '' ); ?>,
        vin:    <?php echo wp_json_encode( $vehicle_data->vin_number ?? '' ); ?>,
    },
    dtcCodes:  <?php echo wp_json_encode( $preset_dtc ? [ $preset_dtc ] : [] ); ?>,
    symptoms:  [],
    sessionId: null,
    followHistory: [],
    currency: <?php echo wp_json_encode( $currency ); ?>,
};

/* ---------- DOM refs ---------- */
const $ = id => document.getElementById( id );
const idle       = $('adp-diag-idle');
const processing = $('adp-diag-processing');
const result     = $('adp-diag-result');
const aiContent  = $('adp-ai-content');
const tagsEl     = $('adp-dtc-tags');

/* ---------- Vehicle toggle ---------- */
document.getElementById('adp-vehicle-toggle').addEventListener('click', () => {
    const form = $('adp-vehicle-form');
    form.classList.toggle('adp-collapsed');
});

document.getElementById('adp-set-vehicle').addEventListener('click', () => {
    STATE.vehicle.make   = document.getElementById('ai-make').value;
    STATE.vehicle.model  = document.getElementById('ai-model').value;
    STATE.vehicle.year   = document.getElementById('ai-year').value;
    STATE.vehicle.fuel   = document.getElementById('ai-fuel').value;
    STATE.vehicle.engine = document.getElementById('ai-engine').value;
    STATE.vehicle.vin    = document.getElementById('ai-vin').value;

    // Update summary
    const summary = $('adp-vehicle-summary');
    if ( summary && STATE.vehicle.make ) {
        summary.querySelector('.adp-vs-main div strong').textContent =
            [STATE.vehicle.year, STATE.vehicle.make, STATE.vehicle.model].filter(Boolean).join(' ');
        summary.querySelector('.adp-vs-main div span').textContent =
            [STATE.vehicle.fuel, STATE.vehicle.engine].filter(Boolean).join(' · ');
    }
    $('adp-vehicle-form').classList.add('adp-collapsed');
    autodiagToast('Vehicle set: ' + [STATE.vehicle.year, STATE.vehicle.make, STATE.vehicle.model].join(' '), 'success');
});

/* ---------- Model lazy load ---------- */
document.getElementById('ai-make').addEventListener('change', function() {
    const modelSel = document.getElementById('ai-model');
    modelSel.innerHTML = '<option value="">Loading...</option>';
    fetch(AutoDiag.ajaxUrl + '?action=autodiag_get_vehicles&type=models&make=' + encodeURIComponent(this.value) + '&nonce=' + AutoDiag.nonce)
        .then(r => r.json()).then(data => {
            if (data.success && data.data.models) {
                modelSel.innerHTML = '<option value="">— Model —</option>' +
                    data.data.models.map(m => `<option value="${m}">${m}</option>`).join('');
            } else {
                modelSel.innerHTML = '<option value="">— Model —</option>';
            }
        });
});

/* ---------- DTC tags ---------- */
function renderDtcTags() {
    tagsEl.innerHTML = STATE.dtcCodes.map(code =>
        `<span class="adp-dtc-tag">${code}<button data-code="${code}" class="adp-dtc-remove">×</button></span>`
    ).join('');
    tagsEl.querySelectorAll('.adp-dtc-remove').forEach(btn => {
        btn.addEventListener('click', () => {
            STATE.dtcCodes = STATE.dtcCodes.filter(c => c !== btn.dataset.code);
            renderDtcTags();
        });
    });
}

document.getElementById('adp-add-dtc').addEventListener('click', addDtc);
document.getElementById('ai-dtc-input').addEventListener('keydown', e => {
    if (e.key === 'Enter' || e.key === ',') { e.preventDefault(); addDtc(); }
});
function addDtc() {
    const input = document.getElementById('ai-dtc-input');
    const raw   = input.value.trim().toUpperCase();
    if (!raw) return;
    raw.split(',').map(c => c.trim()).filter(Boolean).forEach(code => {
        if (!STATE.dtcCodes.includes(code)) STATE.dtcCodes.push(code);
    });
    input.value = '';
    renderDtcTags();
}

/* ---------- Start Diagnosis ---------- */
document.getElementById('adp-start-diagnosis').addEventListener('click', startDiagnosis);

async function startDiagnosis() {
    if (!STATE.dtcCodes.length && !getSelectedSymptoms().length) {
        autodiagToast('Please enter at least one DTC code or select symptoms.', 'error');
        return;
    }

    // Collect symptoms & quick info
    STATE.symptoms = getSelectedSymptoms();
    const starts = document.querySelector('[name="qq_starts"]:checked')?.value || 'unknown';
    const repairs = document.getElementById('qq-recent-repairs').value;
    const mileage = document.getElementById('qq-mileage').value;

    idle.style.display = 'none';
    result.style.display = 'none';
    processing.style.display = 'block';

    // Step animation
    const steps = [
        'Analysing DTC codes…',
        'Checking manufacturer database…',
        'Reviewing symptom patterns…',
        'Cross-referencing known failures…',
        'Building diagnostic report…',
    ];
    let si = 0;
    const stepEl = document.getElementById('adp-processing-steps');
    const stepInterval = setInterval(() => {
        si = Math.min(si + 1, steps.length - 1);
        stepEl.innerHTML = `<div class="adp-proc-step active"><i class="dashicons dashicons-update adp-spin"></i> ${steps[si]}</div>`;
    }, 900);

    // Fetch DB results for codes
    let dbResults = [];
    if (STATE.dtcCodes.length) {
        try {
            const fd = new FormData();
            fd.append('action', 'autodiag_search_dtc');
            fd.append('nonce', AutoDiag.nonce);
            fd.append('dtc_code', STATE.dtcCodes[0]);
            if (STATE.vehicle.make) fd.append('make', STATE.vehicle.make);
            const resp = await fetch(AutoDiag.ajaxUrl, { method:'POST', body:fd });
            const data = await resp.json();
            if (data.success) dbResults = Array.isArray(data.data) ? data.data : [data.data];
        } catch (e) {}
    }

    // Build AI prompt
    const vehicleStr = [STATE.vehicle.year, STATE.vehicle.make, STATE.vehicle.model, STATE.vehicle.fuel, STATE.vehicle.engine]
        .filter(Boolean).join(' ') || 'Unknown vehicle';
    const dtcStr     = STATE.dtcCodes.join(', ') || 'No specific code';
    const symptomStr = STATE.symptoms.map(s => s.replace(/_/g,' ')).join(', ') || 'None specified';

    const prompt = `You are AutoDiag AI, a professional automotive diagnostic assistant.

Vehicle: ${vehicleStr}
DTC Fault Codes: ${dtcStr}
Symptoms reported: ${symptomStr}
Engine starts: ${starts}
Recent repairs: ${repairs || 'None mentioned'}
Mileage: ${mileage ? mileage + ' km' : 'Not provided'}

Provide a detailed, structured diagnostic report in this format:

## 🔍 Initial Assessment
Brief summary of what the codes/symptoms indicate.

## 🎯 Most Likely Causes
Ranked list of probable causes (most likely first) with brief explanation.

## ⚠️ Severity & Safety
Is it safe to drive? Urgency level?

## 🔧 Step-by-Step Diagnosis
Numbered steps for testing and diagnosis using common workshop tools.

## ⚡ Sensor/Wiring Tests
Specific voltage/resistance values to test at relevant sensors.

## 💰 Estimated Repair Cost (INR)
Parts and labour estimates for India.

## ✅ Recommended Fix
Final recommendation with parts to replace.

Be specific, professional, and concise. Use technical but clear language.`;

    // AI call
    let aiText = '';
    try {
        const aiResp = await fetch(AutoDiag.ajaxUrl, {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: new URLSearchParams({
                action: 'autodiag_chat',
                nonce:  AutoDiag.nonce,
                message: prompt,
                session_id: 'diag_' + Date.now(),
                vehicle_context: vehicleStr,
            })
        });
        const aiData = await aiResp.json();
        if (aiData.success && aiData.data?.response) {
            aiText = aiData.data.response;
        } else {
            aiText = '**AI service unavailable.** Please check your API key in settings.\n\nDatabase results are shown below.';
        }
    } catch (e) {
        aiText = '**Connection error.** Could not reach AI service.';
    }

    clearInterval(stepInterval);
    processing.style.display = 'none';
    result.style.display = 'block';

    // Stream AI text
    aiContent.innerHTML = '';
    STATE.followHistory = [{ role:'user', content: prompt }, { role:'assistant', content: aiText }];
    await streamText(aiContent, aiText);

    // Render DB results
    renderDbResults(dbResults);

    // Show action buttons
    $('adp-save-session').style.display = 'inline-flex';
    $('adp-gen-report').style.display = 'inline-flex';

    // Extract & render action plan from AI text
    renderActionPlan(aiText);
}

/* --- Stream text word-by-word --- */
async function streamText(el, text) {
    el.innerHTML = '';
    const formatted = formatMarkdown(text);
    el.innerHTML = formatted;
    el.querySelectorAll('li, p, h2, h3').forEach((node, i) => {
        node.style.opacity = '0';
        node.style.transform = 'translateY(8px)';
        setTimeout(() => {
            node.style.transition = 'opacity .3s, transform .3s';
            node.style.opacity = '1';
            node.style.transform = 'translateY(0)';
        }, i * 60);
    });
}

function formatMarkdown(text) {
    return text
        .replace(/^## (.+)$/gm, '<h2>$1</h2>')
        .replace(/^### (.+)$/gm, '<h3>$1</h3>')
        .replace(/\*\*(.+?)\*\*/g, '<strong>$1</strong>')
        .replace(/\*(.+?)\*/g, '<em>$1</em>')
        .replace(/`(.+?)`/g, '<code>$1</code>')
        .replace(/^\d+\. (.+)$/gm, '<li>$1</li>')
        .replace(/^- (.+)$/gm, '<li>$1</li>')
        .replace(/(<li>.*<\/li>\n?)+/g, '<ul>$&</ul>')
        .replace(/\n{2,}/g, '</p><p>')
        .replace(/^(?!<[hupco])(.+)$/gm, '<p>$1</p>');
}

/* --- Render DB results --- */
function renderDbResults(results) {
    const el = $('adp-dtc-db-results');
    if (!results || !results.length) { el.innerHTML = ''; return; }
    el.innerHTML = '<h3>📋 Database Records</h3>' +
        results.map(d => `
        <div class="adp-db-result-card">
            <div class="adp-db-card-header">
                <span class="adp-dtc-badge adp-sev-${d.severity || 'medium'}">${d.dtc_code || ''}</span>
                <strong>${d.description || ''}</strong>
                <span class="adp-sev-badge adp-sev-${d.severity}">${(d.severity||'').toUpperCase()}</span>
            </div>
            ${d.symptoms ? `<div class="adp-db-field"><span>Symptoms:</span><p>${d.symptoms}</p></div>` : ''}
            ${d.possible_causes ? `<div class="adp-db-field"><span>Causes:</span><p>${d.possible_causes}</p></div>` : ''}
            ${d.repair_cost_min ? `<div class="adp-db-field"><span>Estimated Cost:</span><p>${STATE.currency} ${d.repair_cost_min}–${d.repair_cost_max}</p></div>` : ''}
        </div>`).join('');
}

/* --- Extract action plan from AI text --- */
function renderActionPlan(text) {
    const stepSection = text.match(/Step-by-Step Diagnosis[\s\S]*?(?=##|$)/i);
    if (stepSection) {
        const steps = [...stepSection[0].matchAll(/\d+\.\s+(.+)/g)].map(m => m[1]);
        if (steps.length) {
            const planEl = $('adp-action-plan');
            const stepsEl = $('adp-action-steps');
            stepsEl.innerHTML = steps.map(s => `<li>${s}</li>`).join('');
            planEl.style.display = 'block';
        }
    }
}

/* ---------- Follow-up chat ---------- */
async function sendFollowup(msg) {
    if (!msg.trim()) return;
    const msgEl = $('adp-followup-messages');
    msgEl.innerHTML += `<div class="adp-fu-msg adp-fu-user">${msg}</div>`;

    const thinkEl = document.createElement('div');
    thinkEl.className = 'adp-fu-msg adp-fu-ai adp-thinking';
    thinkEl.textContent = '…';
    msgEl.appendChild(thinkEl);
    msgEl.scrollTop = msgEl.scrollHeight;

    STATE.followHistory.push({ role:'user', content: msg });

    const fd = new FormData();
    fd.append('action', 'autodiag_chat');
    fd.append('nonce', AutoDiag.nonce);
    fd.append('message', msg);
    fd.append('session_id', 'diag_follow_' + Date.now());
    fd.append('vehicle_context', [STATE.vehicle.year, STATE.vehicle.make, STATE.vehicle.model].filter(Boolean).join(' '));
    fd.append('history', JSON.stringify(STATE.followHistory.slice(-6)));

    try {
        const resp = await fetch(AutoDiag.ajaxUrl, { method:'POST', body:fd });
        const data = await resp.json();
        const reply = data.data?.response || 'No response received.';
        STATE.followHistory.push({ role:'assistant', content: reply });
        thinkEl.className = 'adp-fu-msg adp-fu-ai';
        thinkEl.innerHTML = formatMarkdown(reply);
    } catch (e) {
        thinkEl.textContent = 'Connection error.';
    }
    msgEl.scrollTop = msgEl.scrollHeight;
}

document.getElementById('adp-followup-send').addEventListener('click', () => {
    const input = $('adp-followup-input');
    sendFollowup(input.value);
    input.value = '';
});
$('adp-followup-input').addEventListener('keydown', e => {
    if (e.key === 'Enter') { sendFollowup(e.target.value); e.target.value = ''; }
});
document.getElementById('adp-followup-suggestions').addEventListener('click', e => {
    if (e.target.dataset.q) sendFollowup(e.target.dataset.q);
});

/* ---------- Save session ---------- */
$('adp-save-session').addEventListener('click', async () => {
    const fd = new FormData();
    fd.append('action', 'autodiag_save_session');
    fd.append('nonce', AutoDiag.nonce);
    fd.append('dtc_codes', STATE.dtcCodes.join(', '));
    fd.append('vehicle_make', STATE.vehicle.make);
    fd.append('vehicle_model', STATE.vehicle.model);
    fd.append('vehicle_year', STATE.vehicle.year);
    fd.append('ai_summary', aiContent.textContent.slice(0, 2000));
    const resp = await fetch(AutoDiag.ajaxUrl, { method:'POST', body:fd });
    const data = await resp.json();
    if (data.success) {
        STATE.sessionId = data.data?.session_id;
        autodiagToast('Session saved!', 'success');
    }
});

/* ---------- PDF report ---------- */
$('adp-gen-report').addEventListener('click', async () => {
    if (!STATE.sessionId) {
        autodiagToast('Please save the session first.', 'warning');
        return;
    }
    const url = AutoDiag.ajaxUrl + '?action=autodiag_generate_report&nonce=' + AutoDiag.nonce + '&session_id=' + STATE.sessionId;
    window.open(url, '_blank');
});

/* ---------- Reset ---------- */
$('adp-reset-diag').addEventListener('click', () => {
    STATE.dtcCodes = [];
    STATE.symptoms = [];
    STATE.followHistory = [];
    renderDtcTags();
    document.querySelectorAll('[name="symptom"]:checked').forEach(cb => cb.checked = false);
    idle.style.display = 'block';
    result.style.display = 'none';
    processing.style.display = 'none';
    $('adp-save-session').style.display = 'none';
    $('adp-gen-report').style.display = 'none';
    $('adp-followup-messages').innerHTML = '';
});

/* ---------- Helpers ---------- */
function getSelectedSymptoms() {
    return [...document.querySelectorAll('[name="symptom"]:checked')].map(cb => cb.value);
}

/* --- Initial render --- */
renderDtcTags();

})();
</script>

<style>
.adp-page-ai-diag { padding:2rem 0 4rem; }
/* Layout */
.adp-ai-diag-wrap { max-width:1400px; }
.adp-ai-diag-header { display:flex; align-items:flex-start; gap:1rem; margin-bottom:2rem; flex-wrap:wrap; }
.adp-ai-diag-title { flex:1; }
.adp-ai-badge { display:inline-flex; align-items:center; gap:.4rem; background:rgba(255,107,0,.15); border:1px solid rgba(255,107,0,.3); color:var(--adp-orange); font-size:.72rem; font-weight:700; letter-spacing:.1em; padding:.3rem .75rem; border-radius:20px; margin-bottom:.75rem; }
.adp-pulse-dot { width:8px; height:8px; background:var(--adp-orange); border-radius:50%; animation:pulse-dot 1.5s infinite; }
@keyframes pulse-dot { 0%,100%{opacity:1;transform:scale(1)} 50%{opacity:.5;transform:scale(.7)} }
.adp-ai-diag-title h1 { font-size:2rem; color:var(--adp-text-primary); margin:0 0 .4rem; }
.adp-ai-diag-title p  { color:var(--adp-text-muted); margin:0; }
.adp-ai-diag-actions { display:flex; gap:.5rem; flex-wrap:wrap; align-items:center; }

/* 2-col layout */
.adp-ai-diag-layout { display:grid; grid-template-columns:340px 1fr; gap:1.5rem; align-items:start; }

/* Sidebar panels */
.adp-ai-panel { background:var(--adp-dark-2); border:1px solid var(--adp-border); border-radius:12px; padding:1.25rem; margin-bottom:1rem; }
.adp-ai-panel-header { display:flex; align-items:center; gap:.5rem; margin-bottom:1rem; }
.adp-ai-panel-header h3 { flex:1; font-size:.95rem; color:var(--adp-text-primary); margin:0; }
.adp-ai-panel-header .dashicons { color:var(--adp-orange); font-size:1.1rem; }
.adp-panel-toggle { background:none; border:none; color:var(--adp-text-muted); cursor:pointer; padding:.2rem; }
.adp-vehicle-form.adp-collapsed { display:none; }
.adp-vs-main { display:flex; align-items:center; gap:.75rem; }
.adp-vs-emoji { font-size:2rem; }
.adp-vs-main div strong { display:block; font-size:.95rem; }
.adp-vs-main div span  { font-size:.8rem; color:var(--adp-text-muted); }
.adp-form-row { margin-bottom:.75rem; }
.adp-select-sm,.adp-input-sm { width:100%; background:var(--adp-dark-3); border:1px solid var(--adp-border); color:var(--adp-text-primary); padding:.5rem .75rem; border-radius:6px; font-size:.88rem; }
.adp-btn-block { width:100%; justify-content:center; }
.adp-btn-glow  { box-shadow:0 0 20px rgba(255,107,0,.3); }

/* DTC tags */
.adp-dtc-input-wrap { display:flex; gap:.5rem; }
.adp-dtc-field { flex:1; }
.adp-btn-icon  { background:var(--adp-orange); color:#fff; border:none; border-radius:6px; width:36px; height:36px; font-size:1.3rem; cursor:pointer; flex-shrink:0; }
.adp-dtc-tags  { display:flex; flex-wrap:wrap; gap:.4rem; margin-top:.5rem; }
.adp-dtc-tag   { display:inline-flex; align-items:center; gap:.3rem; background:rgba(255,107,0,.15); color:var(--adp-orange); border:1px solid rgba(255,107,0,.3); padding:.2rem .6rem; border-radius:20px; font-size:.82rem; font-family:var(--adp-font-mono); }
.adp-dtc-remove{ background:none; border:none; color:var(--adp-orange); cursor:pointer; font-size:1rem; padding:0; line-height:1; }
.adp-hint { font-size:.75rem; color:var(--adp-text-muted); margin:.4rem 0 0; }

/* Symptoms */
.adp-symptom-list { display:flex; flex-direction:column; gap:.4rem; }
.adp-symptom-item { display:flex; align-items:center; gap:.6rem; font-size:.85rem; color:var(--adp-text-secondary); cursor:pointer; }
.adp-symptom-item input { accent-color:var(--adp-orange); }

/* Quick Q */
.adp-quick-q-list { display:flex; flex-direction:column; gap:.85rem; }
.adp-qq-item label { display:block; font-size:.78rem; color:var(--adp-text-muted); margin-bottom:.35rem; text-transform:uppercase; letter-spacing:.04em; }
.adp-radio-group { display:flex; gap.75rem; gap:.5rem; flex-wrap:wrap; }
.adp-radio-group label { display:flex; align-items:center; gap:.3rem; font-size:.83rem; cursor:pointer; }
.adp-radio-group input { accent-color:var(--adp-orange); }
.adp-textarea-sm { width:100%; background:var(--adp-dark-3); border:1px solid var(--adp-border); color:var(--adp-text-primary); padding:.5rem .75rem; border-radius:6px; font-size:.85rem; resize:vertical; }

/* Output area */
.adp-ai-diag-output { background:var(--adp-dark-2); border:1px solid var(--adp-border); border-radius:16px; min-height:600px; overflow:hidden; }

/* Idle */
.adp-diag-idle { display:flex; flex-direction:column; align-items:center; justify-content:center; text-align:center; padding:4rem 2rem; min-height:600px; }
.adp-idle-graphic { margin-bottom:2rem; }
.adp-idle-scanner { position:relative; width:140px; height:140px; display:flex; align-items:center; justify-content:center; }
.adp-scanner-ring { position:absolute; border-radius:50%; border:2px solid rgba(255,107,0,.3); animation:scanner-pulse 2s ease-in-out infinite; }
.adp-ring-1 { width:140px; height:140px; animation-delay:0s; }
.adp-ring-2 { width:100px; height:100px; animation-delay:.5s; }
.adp-ring-3 { width: 64px; height: 64px; animation-delay:1s; }
@keyframes scanner-pulse { 0%,100%{opacity:.3;transform:scale(1)} 50%{opacity:.9;transform:scale(1.05)} }
.adp-scanner-core { width:48px; height:48px; background:var(--adp-orange); border-radius:50%; display:flex; align-items:center; justify-content:center; font-weight:800; font-size:1rem; color:#fff; z-index:1; }
.adp-diag-idle h2 { font-size:1.6rem; color:var(--adp-text-primary); margin-bottom:.5rem; }
.adp-diag-idle p  { color:var(--adp-text-muted); max-width:420px; margin-bottom:2rem; }
.adp-idle-tips { display:flex; flex-direction:column; gap:.5rem; }
.adp-idle-tip { display:flex; align-items:center; gap:.5rem; font-size:.85rem; color:var(--adp-text-muted); background:var(--adp-dark-3); padding:.6rem 1rem; border-radius:8px; }

/* Processing */
.adp-diag-processing { padding:2rem; min-height:600px; display:flex; flex-direction:column; align-items:center; justify-content:center; gap:2rem; }
.adp-processing-bar { width:100%; max-width:400px; height:4px; background:var(--adp-border); border-radius:2px; overflow:hidden; }
.adp-processing-bar::after { content:''; display:block; height:100%; width:40%; background:var(--adp-orange); border-radius:2px; animation:bar-slide 1.2s ease-in-out infinite; }
@keyframes bar-slide { 0%{transform:translateX(-100%)} 100%{transform:translateX(350%)} }
.adp-proc-step { display:flex; align-items:center; gap:.75rem; font-size:1rem; color:var(--adp-text-primary); }
.adp-spin { animation:spin 1s linear infinite; }
@keyframes spin { to{transform:rotate(360deg)} }

/* Result */
.adp-diag-result { padding:1.5rem; }
.adp-ai-stream { background:var(--adp-dark-3); border:1px solid var(--adp-border); border-radius:12px; padding:1.5rem; margin-bottom:1.5rem; }
.adp-ai-stream-header { display:flex; align-items:center; gap:.75rem; margin-bottom:1rem; padding-bottom:.75rem; border-bottom:1px solid var(--adp-border); }
.adp-ai-avatar { width:40px; height:40px; background:var(--adp-orange); border-radius:50%; display:flex; align-items:center; justify-content:center; flex-shrink:0; }
.adp-ai-avatar .dashicons { color:#fff; }
.adp-ai-stream-header strong { display:block; font-size:.95rem; }
.adp-ai-stream-header span  { font-size:.78rem; color:var(--adp-text-muted); }
.adp-ai-stream-content h2 { font-size:1.1rem; color:var(--adp-orange); margin:1.25rem 0 .5rem; }
.adp-ai-stream-content h3 { font-size:.95rem; color:var(--adp-blue); margin:1rem 0 .4rem; }
.adp-ai-stream-content p  { font-size:.9rem; line-height:1.7; color:var(--adp-text-secondary); margin:.4rem 0; }
.adp-ai-stream-content ul { padding-left:1.25rem; }
.adp-ai-stream-content li { font-size:.9rem; line-height:1.7; color:var(--adp-text-secondary); margin:.2rem 0; }
.adp-ai-stream-content code { background:rgba(255,107,0,.12); color:var(--adp-orange); padding:.1rem .4rem; border-radius:4px; font-size:.85rem; font-family:var(--adp-font-mono); }
.adp-typing-cursor { animation:blink .7s infinite; color:var(--adp-orange); }
@keyframes blink { 0%,100%{opacity:1} 50%{opacity:0} }

/* DB Result cards */
.adp-dtc-db-results h3 { font-size:1.05rem; color:var(--adp-text-primary); margin-bottom:1rem; }
.adp-db-result-card { background:var(--adp-dark-3); border:1px solid var(--adp-border); border-radius:10px; padding:1.25rem; margin-bottom:1rem; }
.adp-db-card-header { display:flex; align-items:center; gap:.75rem; margin-bottom:.75rem; flex-wrap:wrap; }
.adp-dtc-badge { font-family:var(--adp-font-mono); font-weight:700; padding:.3rem .75rem; border-radius:6px; background:rgba(255,107,0,.15); color:var(--adp-orange); font-size:.95rem; }
.adp-db-card-header strong { flex:1; font-size:.95rem; }
.adp-sev-badge { font-size:.72rem; font-weight:700; padding:.2rem .55rem; border-radius:4px; text-transform:uppercase; }
.adp-sev-critical,.adp-sev-badge.adp-sev-critical { background:rgba(244,67,54,.15); color:#f44336; }
.adp-sev-high    ,.adp-sev-badge.adp-sev-high     { background:rgba(255,87,34,.15); color:#ff5722; }
.adp-sev-medium  ,.adp-sev-badge.adp-sev-medium   { background:rgba(255,152,0,.15); color:#ff9800; }
.adp-sev-low     ,.adp-sev-badge.adp-sev-low      { background:rgba(76,175,80,.15); color:#4caf50; }
.adp-db-field { margin-bottom:.5rem; font-size:.88rem; }
.adp-db-field span { font-weight:600; color:var(--adp-text-muted); font-size:.78rem; text-transform:uppercase; display:block; margin-bottom:.2rem; }
.adp-db-field p { color:var(--adp-text-secondary); margin:0; line-height:1.6; }

/* Action plan */
.adp-action-plan { background:rgba(0,200,83,.05); border:1px solid rgba(0,200,83,.2); border-radius:12px; padding:1.25rem; margin-bottom:1.25rem; }
.adp-action-plan h3 { font-size:1rem; color:#00c853; margin-bottom:.75rem; }
.adp-action-steps { padding-left:1.25rem; }
.adp-action-steps li { font-size:.9rem; line-height:1.7; color:var(--adp-text-secondary); margin-bottom:.4rem; }

/* Follow-up */
.adp-followup-chat { margin-top:2rem; border-top:1px solid var(--adp-border); padding-top:1.5rem; }
.adp-followup-chat h3 { font-size:1rem; color:var(--adp-text-primary); margin-bottom:1rem; }
.adp-followup-messages { max-height:300px; overflow-y:auto; display:flex; flex-direction:column; gap:.75rem; margin-bottom:1rem; }
.adp-fu-msg { padding:.85rem 1rem; border-radius:10px; font-size:.88rem; line-height:1.6; }
.adp-fu-user { background:rgba(255,107,0,.12); color:var(--adp-text-primary); align-self:flex-end; max-width:80%; }
.adp-fu-ai   { background:var(--adp-dark-3); border:1px solid var(--adp-border); max-width:90%; }
.adp-thinking { color:var(--adp-text-muted); font-style:italic; }
.adp-followup-input-wrap { display:flex; gap:.75rem; }
.adp-followup-input-wrap .adp-input { flex:1; }
.adp-followup-suggestions { margin-top:.75rem; display:flex; flex-wrap:wrap; gap:.5rem; align-items:center; }
.adp-followup-suggestions span { font-size:.78rem; color:var(--adp-text-muted); }
.adp-chip { background:var(--adp-dark-3); border:1px solid var(--adp-border); color:var(--adp-text-secondary); padding:.3rem .75rem; border-radius:20px; font-size:.78rem; cursor:pointer; transition:all .2s; }
.adp-chip:hover { border-color:var(--adp-orange); color:var(--adp-orange); }

/* Responsive */
@media(max-width:900px){
    .adp-ai-diag-layout { grid-template-columns:1fr; }
    .adp-ai-diag-sidebar { order:1; }
    .adp-ai-diag-output  { order:0; min-height:auto; }
}
</style>

<?php get_footer(); ?>
