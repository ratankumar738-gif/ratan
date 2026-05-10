</div><!-- #page .site-wrapper -->

<!-- ============================================================
     FOOTER
     ============================================================ -->
<footer class="site-footer" role="contentinfo">
    <div class="container">

        <div class="footer-grid">

            <!-- Brand Column -->
            <div>
                <a href="<?php echo esc_url( home_url('/') ); ?>" class="site-logo" style="display:inline-flex; margin-bottom:1rem;">
                    <div class="logo-icon" style="width:36px;height:36px;font-size:1.1rem;" aria-hidden="true">🔧</div>
                    <div style="margin-left:0.6rem;">
                        <span class="logo-text" style="font-size:1.2rem;">Auto<span>Diag</span> Pro</span>
                        <span class="logo-sub">AI Diagnostic Platform</span>
                    </div>
                </a>
                <p class="footer-brand-desc">
                    Professional automotive diagnostic platform for mechanics, technicians, and car owners. Powered by AI for faster, accurate diagnoses.
                </p>
                <div class="flex gap-2 mt-3">
                    <a href="<?php echo esc_url( home_url('/contact/') ); ?>" class="btn btn-outline btn-sm">
                        <i class="fab fa-whatsapp"></i>
                        <?php echo esc_html( get_option('autodiag_whatsapp_number', 'WhatsApp') ); ?>
                    </a>
                </div>

                <!-- Social Links -->
                <div class="flex gap-2 mt-3">
                    <a href="#" class="badge badge-blue" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                    <a href="#" class="badge badge-blue" aria-label="Facebook"><i class="fab fa-facebook"></i></a>
                    <a href="#" class="badge badge-blue" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="badge badge-blue" aria-label="Telegram"><i class="fab fa-telegram"></i></a>
                </div>
            </div>

            <!-- Quick Links -->
            <div>
                <h3 class="footer-heading">Quick Tools</h3>
                <ul class="footer-links">
                    <li><a href="<?php echo esc_url( home_url('/dtc-search/') ); ?>" class="footer-link">DTC Code Search</a></li>
                    <li><a href="<?php echo esc_url( home_url('/vehicle-selection/') ); ?>" class="footer-link">Vehicle Selector</a></li>
                    <li><a href="<?php echo esc_url( home_url('/ai-diagnostic/') ); ?>" class="footer-link">AI Diagnostic</a></li>
                    <li><a href="<?php echo esc_url( home_url('/vin-decoder/') ); ?>" class="footer-link">VIN Decoder</a></li>
                    <li><a href="<?php echo esc_url( home_url('/repair-guides/') ); ?>" class="footer-link">Repair Guides</a></li>
                    <li><a href="<?php echo esc_url( home_url('/wiring-diagrams/') ); ?>" class="footer-link">Wiring Diagrams</a></li>
                </ul>
            </div>

            <!-- DTC Categories -->
            <div>
                <h3 class="footer-heading">DTC Categories</h3>
                <ul class="footer-links">
                    <li><a href="<?php echo esc_url( home_url('/dtc-search/?cat=generic') ); ?>" class="footer-link">Generic OBD2</a></li>
                    <li><a href="<?php echo esc_url( home_url('/dtc-search/?cat=abs') ); ?>" class="footer-link">ABS Codes</a></li>
                    <li><a href="<?php echo esc_url( home_url('/dtc-search/?cat=airbag') ); ?>" class="footer-link">Airbag / SRS</a></li>
                    <li><a href="<?php echo esc_url( home_url('/dtc-search/?cat=transmission') ); ?>" class="footer-link">Transmission</a></li>
                    <li><a href="<?php echo esc_url( home_url('/dtc-search/?cat=diesel') ); ?>" class="footer-link">Diesel Injector</a></li>
                    <li><a href="<?php echo esc_url( home_url('/dtc-search/?cat=hybrid') ); ?>" class="footer-link">Hybrid Vehicle</a></li>
                </ul>
            </div>

            <!-- Support & Info -->
            <div>
                <h3 class="footer-heading">Support</h3>
                <ul class="footer-links">
                    <li><a href="<?php echo esc_url( home_url('/contact/') ); ?>" class="footer-link">Contact Us</a></li>
                    <li><a href="<?php echo esc_url( home_url('/blog/') ); ?>" class="footer-link">Blog & Tips</a></li>
                    <li><a href="<?php echo esc_url( home_url('/about/') ); ?>" class="footer-link">About Us</a></li>
                    <li><a href="<?php echo esc_url( home_url('/privacy-policy/') ); ?>" class="footer-link">Privacy Policy</a></li>
                    <li><a href="<?php echo esc_url( home_url('/terms/') ); ?>" class="footer-link">Terms of Use</a></li>
                    <?php if ( is_user_logged_in() ) : ?>
                        <li><a href="<?php echo esc_url( home_url('/dashboard/') ); ?>" class="footer-link">My Dashboard</a></li>
                    <?php else : ?>
                        <li><a href="<?php echo esc_url( wp_login_url() ); ?>" class="footer-link">Login / Register</a></li>
                    <?php endif; ?>
                </ul>

                <!-- Supported Brands -->
                <h3 class="footer-heading mt-4">Supported Brands</h3>
                <div style="display:flex;flex-wrap:wrap;gap:0.4rem;">
                    <?php
                    $brands = ['Toyota','Honda','Hyundai','Maruti','Tata','Mahindra','BMW','Ford','Volkswagen','Renault','Nissan','Kia'];
                    foreach ( $brands as $brand ) :
                    ?>
                        <span class="badge badge-blue" style="font-size:0.65rem;"><?php echo esc_html($brand); ?></span>
                    <?php endforeach; ?>
                </div>
            </div>

        </div><!-- .footer-grid -->

        <!-- Bottom Bar -->
        <div class="footer-bottom">
            <p class="footer-copy">
                &copy; <?php echo date('Y'); ?> <strong><?php bloginfo('name'); ?></strong>.
                All rights reserved. Built for Automotive Professionals.
            </p>
            <div class="flex gap-2 items-center">
                <span class="badge badge-orange font-mono" style="font-size:0.65rem;">
                    <i class="fas fa-robot"></i> AI-POWERED
                </span>
                <span class="badge badge-green font-mono" style="font-size:0.65rem;">
                    <i class="fas fa-shield-alt"></i> SECURE
                </span>
                <span class="badge badge-blue font-mono" style="font-size:0.65rem;">
                    <i class="fas fa-database"></i> 1000+ DTC
                </span>
            </div>
        </div>

    </div><!-- .container -->
</footer><!-- .site-footer -->

<!-- ============================================================
     AI CHATBOT LAUNCHER
     ============================================================ -->
<?php if ( get_option('autodiag_chatbot_enabled', 'yes') === 'yes' ) : ?>
<div class="chatbot-launcher" id="chatbot-launcher" aria-label="AI Diagnostic Assistant">

    <!-- Chat Window -->
    <div class="chatbot-window" id="chatbot-window" role="dialog" aria-modal="true" aria-label="AutoDiag AI Assistant">

        <!-- Header -->
        <div class="chatbot-header">
            <div class="chatbot-title">
                <div class="chatbot-avatar" aria-hidden="true">🤖</div>
                <div>
                    <div class="chatbot-name">AutoDiag AI</div>
                    <div class="chatbot-status">Online • Ready to diagnose</div>
                </div>
            </div>
            <div class="flex gap-2 items-center">
                <button class="chatbot-close" id="chatbot-clear" title="Clear chat" aria-label="Clear chat history">
                    <i class="fas fa-trash" style="font-size:0.8rem;"></i>
                </button>
                <button class="chatbot-close" id="chatbot-close" aria-label="Close AI Assistant">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>

        <!-- Messages Area -->
        <div class="chatbot-messages" id="chatbot-messages" role="log" aria-live="polite">
            <!-- Welcome message injected by JS -->
        </div>

        <!-- Input Area -->
        <div class="chatbot-input-area">
            <!-- Quick Actions -->
            <div class="chatbot-quick-actions" id="quick-actions">
                <button class="quick-action" data-msg="How to diagnose P0171?">P0171 Help</button>
                <button class="quick-action" data-msg="My car won't start, what should I check?">Won't Start</button>
                <button class="quick-action" data-msg="Check engine light is flashing">CEL Flashing</button>
                <button class="quick-action" data-msg="Car is overheating">Overheating</button>
            </div>

            <!-- Input Row -->
            <div class="chatbot-input-row">
                <textarea
                    class="chatbot-textarea"
                    id="chatbot-input"
                    placeholder="Describe your car problem or enter a DTC code..."
                    rows="1"
                    aria-label="Type your message"
                ></textarea>
                <button class="chatbot-send" id="chatbot-send" aria-label="Send message">
                    <i class="fas fa-paper-plane"></i>
                </button>
            </div>

            <div style="margin-top:0.5rem; font-size:0.68rem; color:var(--clr-text-muted); text-align:center;">
                <i class="fas fa-lock" style="font-size:0.65rem;"></i>
                AI responses are for guidance only. Always consult a qualified mechanic.
            </div>
        </div>

    </div><!-- .chatbot-window -->

    <!-- Toggle Button -->
    <button class="chatbot-toggle" id="chatbot-toggle" aria-label="Open AI Diagnostic Assistant" aria-expanded="false">
        <div class="chatbot-pulse" aria-hidden="true"></div>
        <span id="chatbot-toggle-icon" aria-hidden="true">🤖</span>
    </button>

</div><!-- .chatbot-launcher -->
<?php endif; ?>

<!-- Vehicle Context (hidden, used by AI chatbot) -->
<div id="vehicle-context" class="hidden"
     data-make=""
     data-model=""
     data-year=""
     data-fuel=""
     data-dtc=""
     aria-hidden="true">
</div>

<?php wp_footer(); ?>
</body>
</html>
