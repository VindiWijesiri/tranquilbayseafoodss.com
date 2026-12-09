<?php
declare(strict_types=1);

$pageTitle = 'Contact Us — Tranquil Bay Seafoods | Export & Trade Inquiries';
$pageDescription = 'Contact Sadeesh Wimukthi Peiris at Tranquil Bay Seafoods, Wennappuwa, Sri Lanka for Yellowfin Tuna and Swordfish export inquiries.';
$currentPage = 'contact.php';

require_once __DIR__ . '/includes/header.php';

$preselectedProduct = clean_input($_GET['product'] ?? '');
$formData = [
    'full_name'         => '',
    'company_name'      => '',
    'email'             => '',
    'phone'             => '',
    'country'           => '',
    'product_interest'  => $preselectedProduct,
    'quantity_estimate' => '',
    'message'           => '',
];
$errors = [];
$submitSuccess = false;
$submitBannerError = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['contact_submit'])) {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        $submitBannerError = 'Security token expired. Please refresh the page and submit your inquiry again.';
    } else {
        $result = validate_inquiry_form($_POST);
        $formData = $result['data'];
        $errors = $result['errors'];

        if (empty($errors)) {
            $saved = save_inquiry($formData);
            if ($saved) {
                $submitSuccess = true;
                $formData = [
                    'full_name'         => '',
                    'company_name'      => '',
                    'email'             => '',
                    'phone'             => '',
                    'country'           => '',
                    'product_interest'  => '',
                    'quantity_estimate' => '',
                    'message'           => '',
                ];
            } else {
                $submitBannerError = 'Your inquiry passed validation, but the database is currently unreachable. Please contact us directly via WhatsApp (+94763130014) or email.';
            }
        }
    }
}

$interestOptions = [
    'Tuna Loins',
    'Tuna Whole Fish',
    'Sword Fish (Loins)',
    'Sword Whole Fish',
    'Yellowfin Tuna & Swordfish (Mixed)',
    'General Export Partnership',
];
?>

<section class="page-hero page-hero--has-bg" style="background-image: url('assets/images/page-banner-contact.jpg');">
    <div class="container page-hero__inner reveal-up">
        <span class="eyebrow eyebrow--gold">GET IN TOUCH</span>
        <h1>Export &amp; Trade Inquiries</h1>
        <p>Connect directly with our family team in Wennappuwa, Sri Lanka for international seafood orders and partnerships.</p>
    </div>
</section>

<section class="section">
    <div class="container contact-grid">
        <!-- Direct Contact Card -->
        <aside class="contact-info-card reveal-up">
            <div class="contact-info-card__brand">
                <img src="<?= e(LOGO_PATH) ?>" alt="<?= e(SITE_NAME) ?> Logo">
                <div>
                    <span class="eyebrow eyebrow--gold">DIRECT TRADE DESK</span>
                    <h2><?= e(SITE_NAME) ?></h2>
                </div>
            </div>

            <div class="contact-list">
                <div class="contact-list__item">
                    <span class="contact-list__label">Full Name</span>
                    <strong><?= e(CONTACT_PERSON) ?></strong>
                </div>
                <div class="contact-list__item">
                    <span class="contact-list__label">Company / Brand Name</span>
                    <strong><?= e(SITE_NAME) ?></strong>
                </div>
                <div class="contact-list__item">
                    <span class="contact-list__label">Email Address</span>
                    <a href="mailto:<?= e(CONTACT_EMAIL) ?>"><?= e(CONTACT_EMAIL) ?></a>
                </div>
                <div class="contact-list__item">
                    <span class="contact-list__label">Phone / WhatsApp</span>
                    <a href="tel:+94763130014"><?= e(CONTACT_PHONE_LOCAL) ?> (<?= e(CONTACT_PHONE_INTL) ?>)</a>
                </div>
                <div class="contact-list__item">
                    <span class="contact-list__label">Office Address</span>
                    <span><?= e(OFFICE_ADDRESS) ?>, <?= e(OFFICE_POSTCODE) ?>, <?= e(OFFICE_COUNTRY) ?></span>
                </div>
            </div>

            <div class="contact-info-card__cta">
                <a href="https://wa.me/<?= e(WHATSAPP_NUMBER) ?>?text=Hello%20Tranquil%20Bay%20Seafoods%2C%20I%20would%20like%20to%20discuss%20an%20export%20order."
                   target="_blank"
                   rel="noopener noreferrer"
                   class="btn btn-gold btn-block">
                    Message on WhatsApp (+94 76 313 0014)
                </a>
            </div>
        </aside>

        <!-- Validated Inquiry Form -->
        <div class="contact-form-card reveal-up" style="--delay: 0.1s;">
            <h2>Send an Export Inquiry</h2>
            <p class="contact-form-card__sub">All fields marked with <span class="req">*</span> are required. Inquiries are stored securely for prompt follow-up.</p>

            <?php if ($submitSuccess): ?>
                <div class="alert alert--success" role="status">
                    <strong>Thank you!</strong> Your inquiry has been received and saved. <?= e(CONTACT_PERSON) ?> will respond to your email or WhatsApp shortly.
                </div>
            <?php endif; ?>

            <?php if ($submitBannerError !== ''): ?>
                <div class="alert alert--error" role="alert">
                    <?= e($submitBannerError) ?>
                </div>
            <?php endif; ?>

            <form method="post" action="contact.php" id="inquiryForm" class="inquiry-form" novalidate>
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <input type="hidden" name="contact_submit" value="1">

                <div class="form-row">
                    <div class="form-group <?= isset($errors['full_name']) ? 'has-error' : '' ?>">
                        <label for="full_name">Full Name <span class="req">*</span></label>
                        <input type="text"
                               id="full_name"
                               name="full_name"
                               value="<?= e($formData['full_name']) ?>"
                               placeholder="e.g. John Silva"
                               required
                               minlength="2"
                               maxlength="120">
                        <span class="field-error"><?= e($errors['full_name'] ?? '') ?></span>
                    </div>

                    <div class="form-group <?= isset($errors['company_name']) ? 'has-error' : '' ?>">
                        <label for="company_name">Company / Organization</label>
                        <input type="text"
                               id="company_name"
                               name="company_name"
                               value="<?= e($formData['company_name']) ?>"
                               placeholder="e.g. Ocean Fresh Imports Ltd"
                               maxlength="150">
                        <span class="field-error"><?= e($errors['company_name'] ?? '') ?></span>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group <?= isset($errors['email']) ? 'has-error' : '' ?>">
                        <label for="email">Email Address <span class="req">*</span></label>
                        <input type="email"
                               id="email"
                               name="email"
                               value="<?= e($formData['email']) ?>"
                               placeholder="buyer@company.com"
                               required
                               maxlength="150">
                        <span class="field-error"><?= e($errors['email'] ?? '') ?></span>
                    </div>

                    <div class="form-group <?= isset($errors['phone']) ? 'has-error' : '' ?>">
                        <label for="phone">Phone / WhatsApp Number <span class="req">*</span></label>
                        <input type="tel"
                               id="phone"
                               name="phone"
                               value="<?= e($formData['phone']) ?>"
                               placeholder="e.g. +94 76 313 0014"
                               required
                               maxlength="25">
                        <span class="field-error"><?= e($errors['phone'] ?? '') ?></span>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group <?= isset($errors['country']) ? 'has-error' : '' ?>">
                        <label for="country">Destination Country / City <span class="req">*</span></label>
                        <input type="text"
                               id="country"
                               name="country"
                               value="<?= e($formData['country']) ?>"
                               placeholder="e.g. Tokyo, Japan / Dubai, UAE"
                               required
                               minlength="2"
                               maxlength="100">
                        <span class="field-error"><?= e($errors['country'] ?? '') ?></span>
                    </div>

                    <div class="form-group <?= isset($errors['product_interest']) ? 'has-error' : '' ?>">
                        <label for="product_interest">Product of Interest <span class="req">*</span></label>
                        <select id="product_interest" name="product_interest" required>
                            <option value="">-- Select Product Range --</option>
                            <?php foreach ($interestOptions as $opt): ?>
                                <option value="<?= e($opt) ?>" <?= $formData['product_interest'] === $opt ? 'selected' : '' ?>>
                                    <?= e($opt) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <span class="field-error"><?= e($errors['product_interest'] ?? '') ?></span>
                    </div>
                </div>

                <div class="form-group <?= isset($errors['quantity_estimate']) ? 'has-error' : '' ?>">
                    <label for="quantity_estimate">Estimated Order Volume (Optional)</label>
                    <input type="text"
                           id="quantity_estimate"
                           name="quantity_estimate"
                           value="<?= e($formData['quantity_estimate']) ?>"
                           placeholder="e.g. 500 kg weekly air-freight / 1x 20ft reefer"
                           maxlength="100">
                    <span class="field-error"><?= e($errors['quantity_estimate'] ?? '') ?></span>
                </div>

                <div class="form-group <?= isset($errors['message']) ? 'has-error' : '' ?>">
                    <label for="message">Inquiry Details <span class="req">*</span></label>
                    <textarea id="message"
                              name="message"
                              rows="5"
                              placeholder="Please share your preferred cut specifications (loins or whole fish), chilled/frozen preference, and destination port..."
                              required
                              minlength="10"
                              maxlength="2000"><?= e($formData['message']) ?></textarea>
                    <span class="field-error"><?= e($errors['message'] ?? '') ?></span>
                </div>

                <button type="submit" class="btn btn-primary btn-lg btn-block">
                    Submit Export Inquiry
                </button>
            </form>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
