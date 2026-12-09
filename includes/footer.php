<?php
declare(strict_types=1);

$newsletterFeedback = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['newsletter_submit'])) {
    if (verify_csrf($_POST['csrf_token'] ?? null)) {
        $newsletterFeedback = save_newsletter_email((string) ($_POST['newsletter_email'] ?? ''));
    } else {
        $newsletterFeedback = ['ok' => false, 'message' => 'Session expired. Please refresh and try again.'];
    }
}
?>
</main>

<!-- Wave Transition into Footer -->
<div class="footer-wave" aria-hidden="true">
    <svg viewBox="0 0 1440 90" preserveAspectRatio="none">
        <path d="M0,45 C240,90 480,0 720,45 C960,90 1200,15 1440,52 L1440,90 L0,90 Z"></path>
    </svg>
</div>

<footer class="site-footer">
    <div class="container">
        <!-- Top Newsletter / Export Alerts Bar -->
        <div class="footer-newsletter reveal-up">
            <div class="footer-newsletter__copy">
                <span class="eyebrow eyebrow--gold">Global Trade Updates</span>
                <h3>Partner With Sri Lanka's Trusted Seafood Legacy</h3>
                <p>Receive seasonal catch availability, Yellowfin Tuna &amp; Swordfish export schedules, and shipping updates.</p>
            </div>
            <form method="post" action="#footer-subscribe" id="footer-subscribe" class="footer-newsletter__form" novalidate>
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <input type="hidden" name="newsletter_submit" value="1">
                <div class="newsletter-input-group">
                    <label for="newsletterEmail" class="sr-only">Business Email Address</label>
                    <input type="email"
                           id="newsletterEmail"
                           name="newsletter_email"
                           placeholder="Enter your business email..."
                           required>
                    <button type="submit" class="btn btn-gold">Subscribe</button>
                </div>
                <?php if ($newsletterFeedback !== null && empty($newsletterFeedback['ok'])): ?>
                    <p class="newsletter-msg is-error">
                        <?= e($newsletterFeedback['message']) ?>
                    </p>
                <?php endif; ?>
            </form>
        </div>

        <!-- Main Footer Grid -->
        <div class="footer-grid">
            <div class="footer-col footer-col--brand">
                <a href="index.php" class="footer-brand">
                    <img src="<?= e(LOGO_SM_PATH) ?>" alt="<?= e(SITE_NAME) ?> Logo" class="footer-brand__logo" width="54" height="54" loading="lazy" decoding="async">
                    <div>
                        <span class="footer-brand__name">Tranquil Bay Seafoods</span>
                        <span class="footer-brand__since">A Family Legacy Since 1950</span>
                    </div>
                </a>
                <p class="footer-desc">
                    Founded by <?= e(SITE_FOUNDER) ?> in 1950, Tranquil Bay Seafoods connects Sri Lanka's coastal fishing heritage in Daluwa, Trincomalee, and Mullaitivu with international seafood markets.
                </p>
                <div class="footer-badges">
                    <span class="footer-pill">Since 1950</span>
                    <span class="footer-pill">Export Grade A</span>
                    <span class="footer-pill">Sri Lanka</span>
                </div>
            </div>

            <div class="footer-col footer-col--nav">
                <h4 class="footer-heading">Navigation</h4>
                <ul class="footer-links">
                    <li><a href="index.php">Home</a></li>
                    <li><a href="about.php">About Us &amp; Our Story</a></li>
                    <li><a href="products.php">Export Products</a></li>
                    <li><a href="locations.php">Coastal Locations</a></li>
                    <li><a href="quality.php">Quality &amp; Standards</a></li>
                    <li><a href="contact.php">Contact &amp; Inquiries</a></li>
                </ul>
            </div>

            <div class="footer-col footer-col--products">
                <h4 class="footer-heading">Product Range</h4>
                <ul class="footer-links">
                    <li><a href="products.php?species=Yellowfin+Tuna">Tuna Loins (Yellowfin)</a></li>
                    <li><a href="products.php?species=Yellowfin+Tuna">Tuna Whole Fish</a></li>
                    <li><a href="products.php?species=Swordfish">Sword Fish (Loins)</a></li>
                    <li><a href="products.php?species=Swordfish">Sword Whole Fish</a></li>
                </ul>
                <h4 class="footer-heading footer-heading--mt">Coastal Hubs</h4>
                <p class="footer-hubs">Daluwa &bull; Trincomalee &bull; Mullaitivu</p>
            </div>

            <div class="footer-col footer-col--contact">
                <h4 class="footer-heading">Head Office &amp; Contact</h4>
                <ul class="footer-contact">
                    <li class="footer-contact__person">
                        <strong>Contact Person:</strong>
                        <span><?= e(CONTACT_PERSON) ?></span>
                    </li>
                    <li class="footer-contact__address">
                        <strong>Address:</strong>
                        <span><?= e(OFFICE_ADDRESS) ?>, <?= e(OFFICE_POSTCODE) ?>, <?= e(OFFICE_COUNTRY) ?></span>
                    </li>
                    <li>
                        <strong>Phone / WhatsApp:</strong>
                        <a href="tel:+94763130014"><?= e(CONTACT_PHONE_LOCAL) ?> (<?= e(CONTACT_PHONE_INTL) ?>)</a>
                    </li>
                    <li>
                        <strong>Email:</strong>
                        <a href="mailto:<?= e(CONTACT_EMAIL) ?>"><?= e(CONTACT_EMAIL) ?></a>
                    </li>
                </ul>
            </div>
        </div>

        <div class="footer-bottom">
            <p>&copy; <?= date('Y') ?> <?= e(SITE_NAME) ?> &bull; Since 1950 &bull; Developed by <a href="https://www.facebook.com/chandilagroups/" target="_blank" rel="noopener noreferrer" class="footer-credit-link">Chandila</a></p>
            <div class="footer-bottom__links">
                <a href="quality.php">Export Compliance</a>
                <a href="contact.php">Request Quote</a>
                <a href="admin.php">Admin</a>
            </div>
        </div>
    </div>
</footer>

<?php
// Unified success overlay for all public form submissions
$successOverlayTitle = '';
$successOverlayMessage = '';
$showSuccessOverlay = false;

if (!empty($submitSuccess)) {
    $showSuccessOverlay = true;
    $successOverlayTitle = 'Inquiry Received';
    $successOverlayMessage = 'Thank you! Your inquiry has been received and saved. ' . CONTACT_PERSON . ' will respond to your email or WhatsApp shortly.';
} elseif (!empty($feedbackSuccess)) {
    $showSuccessOverlay = true;
    $successOverlayTitle = 'Feedback Published';
    $successOverlayMessage = 'Thank you! Your feedback has been published to our testimonials.';
} elseif (is_array($newsletterFeedback ?? null) && !empty($newsletterFeedback['ok'])) {
    $showSuccessOverlay = true;
    $successOverlayTitle = 'Subscribed';
    $successOverlayMessage = (string) ($newsletterFeedback['message'] ?? 'Thank you for subscribing to our export updates.');
}
?>

<?php if ($showSuccessOverlay): ?>
<div class="modal-overlay success-overlay is-open"
     id="successOverlay"
     role="dialog"
     aria-modal="true"
     aria-labelledby="successOverlayTitle"
     aria-hidden="false">
    <div class="modal-dialog success-overlay__dialog">
        <button type="button" class="modal-close" id="closeSuccessOverlay" aria-label="Close success message">&times;</button>
        <div class="success-overlay__icon" aria-hidden="true">
            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                <circle cx="12" cy="12" r="10"/>
                <path d="M8 12.5l2.5 2.5L16 9"/>
            </svg>
        </div>
        <h3 id="successOverlayTitle"><?= e($successOverlayTitle) ?></h3>
        <p class="success-overlay__message"><?= e($successOverlayMessage) ?></p>
        <button type="button" class="btn btn-primary" id="successOverlayOk">Continue</button>
    </div>
</div>
<?php endif; ?>

<!-- Floating WhatsApp Button (+94763130014) -->
<a href="https://wa.me/<?= e(WHATSAPP_NUMBER) ?>?text=Hello%20Tranquil%20Bay%20Seafoods%2C%20I%20would%20like%20to%20inquire%20about%20your%20seafood%20export%20products."
   class="whatsapp-float"
   target="_blank"
   rel="noopener noreferrer"
   aria-label="Chat with Tranquil Bay Seafoods on WhatsApp (+94763130014)">
    <span class="whatsapp-float__pulse" aria-hidden="true"></span>
    <span class="whatsapp-float__tooltip">Chat on WhatsApp &bull; +94 76 313 0014</span>
    <svg viewBox="0 0 32 32" width="28" height="28" fill="currentColor" aria-hidden="true">
        <path d="M19.11 17.205c-.372 0-1.088 1.39-1.518 1.39a.63.63 0 0 1-.315-.1c-.802-.402-1.504-.817-2.163-1.447-.545-.516-1.146-1.29-1.46-1.963a.426.426 0 0 1-.073-.215c0-.33.99-.945.99-1.49 0-.143-.73-2.09-.832-2.335-.143-.372-.214-.487-.6-.487-.187 0-.36-.043-.53-.043-.302 0-.53.115-.746.315-.688.645-1.032 1.318-1.06 2.264v.114c-.015.99.472 1.977 1.017 2.78 1.23 1.82 2.506 3.41 4.554 4.34.616.287 2.035.888 2.722.888.817 0 2.15-.515 2.478-1.318.13-.33.244-.73.244-1.088 0-.058 0-.144-.03-.215-.1-.172-2.434-1.39-2.678-1.39zm-2.908 7.593c-1.747 0-3.48-.53-4.942-1.49L7.793 24.41l1.132-3.337a8.955 8.955 0 0 1-1.72-5.272c0-4.955 4.04-8.995 8.997-8.995S25.2 10.845 25.2 15.8c0 4.958-4.04 8.998-8.998 8.998zm0-19.798c-5.96 0-10.8 4.842-10.8 10.8 0 1.964.53 3.898 1.546 5.574L5 27.176l5.974-1.92a10.807 10.807 0 0 0 16.03-9.455c0-5.958-4.842-10.8-10.802-10.8z"/>
    </svg>
</a>

<script src="assets/js/main.js" defer></script>
</body>
</html>
