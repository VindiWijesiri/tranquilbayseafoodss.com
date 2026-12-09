<?php
declare(strict_types=1);

$pageTitle = 'Tranquil Bay Seafoods — Premium Seafood from Sri Lanka (Since 1950)';
$pageDescription = 'Tranquil Bay Seafoods is a family-owned Sri Lankan seafood exporter since 1950, delivering Yellowfin Tuna and Swordfish to global markets.';
$currentPage = 'index.php';

require_once __DIR__ . '/includes/functions.php';

$banners = fetch_banners();
$preloadImage = $banners[0]['image_path'] ?? 'assets/images/hero-ocean.jpg';

require_once __DIR__ . '/includes/header.php';

$products = fetch_products();

// Handle Customer Testimonial / Feedback Submission on Home Page
$feedbackData = [
    'customer_name'       => '',
    'company_or_location' => '',
    'rating'              => 5,
    'feedback'            => '',
];
$feedbackErrors = [];
$feedbackSuccess = false;
$feedbackBannerError = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['testimonial_submit'])) {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        $feedbackBannerError = 'Security token expired. Please refresh and try submitting your feedback again.';
    } else {
        $result = validate_testimonial_form($_POST);
        $feedbackData = $result['data'];
        $feedbackErrors = $result['errors'];

        if (empty($feedbackErrors)) {
            if (save_testimonial($feedbackData)) {
                $feedbackSuccess = true;
                $feedbackData = [
                    'customer_name'       => '',
                    'company_or_location' => '',
                    'rating'              => 5,
                    'feedback'            => '',
                ];
            } else {
                $feedbackBannerError = 'Unable to save feedback right now. Please ensure MySQL is running in XAMPP.';
            }
        }
    }
}

$testimonials = fetch_testimonials(12);
?>

<!-- HERO SECTION (Swapping Banner Carousel) -->
<section class="hero" id="heroBanner">
    <div class="hero__slides" aria-hidden="true">
        <?php foreach ($banners as $bIdx => $banner): ?>
            <?php if ($bIdx === 0): ?>
                <div class="hero__slide is-active" style="background-image: url('<?= e($banner['image_path']) ?>');"></div>
            <?php else: ?>
                <div class="hero__slide" data-bg="<?= e($banner['image_path']) ?>"></div>
            <?php endif; ?>
        <?php endforeach; ?>
    </div>
    <div class="hero__overlay" aria-hidden="true"></div>

    <div class="container hero__grid">
        <div class="hero__content reveal-up">
            <span class="hero__eyebrow">
                <span class="pulse-dot" aria-hidden="true"></span>
                A FAMILY LEGACY SINCE 1950
            </span>
            <h1 class="hero__title">Premium Seafood<br>from Sri Lanka</h1>
            <p class="hero__subtitle">
                Sustainably sourced, responsibly handled and ready for global markets.
            </p>
            <div class="hero__actions">
                <a href="products.php" class="btn btn-primary btn-lg">
                    <span>Our Products</span>
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                </a>
                <a href="about.php" class="btn btn-glass btn-lg">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"/><polygon points="10 8 16 12 10 16 10 8"/></svg>
                    <span>Our Story</span>
                </a>
            </div>
        </div>

        <aside class="hero__card reveal-up" style="--delay: 0.15s;" aria-label="Company Highlights">
            <div class="hero__card-head">
                <img src="<?= e(LOGO_SM_PATH) ?>" alt="<?= e(SITE_NAME) ?>" class="hero__card-logo" width="52" height="52" decoding="async">
                <div>
                    <span class="hero__card-kicker">Sri Lankan Export Heritage</span>
                    <strong>Founded by <?= e(SITE_FOUNDER) ?></strong>
                </div>
            </div>
            <div class="hero__stats">
                <div class="hero__stat">
                    <span class="hero__stat-num" data-count="76">76+</span>
                    <span class="hero__stat-label">Years of Legacy</span>
                </div>
                <div class="hero__stat">
                    <span class="hero__stat-num">3</span>
                    <span class="hero__stat-label">Coastal Hubs</span>
                </div>
                <div class="hero__stat">
                    <span class="hero__stat-num">0–2&deg;C</span>
                    <span class="hero__stat-label">Cold Chain</span>
                </div>
            </div>
            <div class="hero__card-foot">
                <span>Daluwa &bull; Trincomalee &bull; Mullaitivu</span>
                <a href="contact.php">Export Inquiry &rarr;</a>
            </div>
        </aside>
    </div>

    <!-- Banner Swap Controls -->
    <?php if (count($banners) > 1): ?>
        <div class="hero__controls" aria-label="Banner slide controls">
            <?php foreach ($banners as $bIdx => $banner): ?>
                <button type="button"
                        class="hero__dot <?= $bIdx === 0 ? 'is-active' : '' ?>"
                        data-slide="<?= $bIdx ?>"
                        aria-label="Banner slide <?= $bIdx + 1 ?>"></button>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <!-- Bottom Wave Curve -->
    <div class="hero__wave" aria-hidden="true">
        <svg viewBox="0 0 1440 80" preserveAspectRatio="none">
            <path d="M0,36 C320,84 640,0 960,42 C1200,72 1350,36 1440,22 L1440,80 L0,80 Z"></path>
        </svg>
    </div>
</section>

<!-- 4-PILLAR TRUST STRIP -->
<section class="trust-strip" aria-label="Core Values">
    <div class="container trust-strip__grid">
        <div class="trust-item reveal-up">
            <div class="trust-item__icon">
                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/><path d="M8 14h.01M12 14h.01M16 14h.01M8 18h.01M12 18h.01"/></svg>
            </div>
            <div>
                <h3>Since 1950</h3>
                <p>A trusted family legacy</p>
            </div>
        </div>

        <div class="trust-item reveal-up" style="--delay: 0.08s;">
            <div class="trust-item__icon">
                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M2 20c2-1 4-1 6 0s4 1 6 0 4-1 6 0"/><path d="M4 17 2 11h20l-2 6"/><path d="M12 11V4l5 3-5 2"/></svg>
            </div>
            <div>
                <h3>Locally Sourced</h3>
                <p>From Sri Lankan waters</p>
            </div>
        </div>

        <div class="trust-item reveal-up" style="--delay: 0.16s;">
            <div class="trust-item__icon">
                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="8" r="6"/><path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/><path d="m9.5 8 1.8 1.8 3.2-3.4"/></svg>
            </div>
            <div>
                <h3>Export Quality</h3>
                <p>International standards</p>
            </div>
        </div>

        <div class="trust-item reveal-up" style="--delay: 0.24s;">
            <div class="trust-item__icon">
                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="10"/><path d="M2 12h20"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
            </div>
            <div>
                <h3>Global Markets</h3>
                <p>Delivering premium seafood</p>
            </div>
        </div>
    </div>
</section>

<!-- ABOUT US PREVIEW -->
<section class="section about-preview">
    <div class="container about-preview__grid">
        <div class="about-preview__media reveal-up">
            <div class="media-frame">
                <img src="assets/images/about-ice.jpg" alt="Fresh Yellowfin Tuna loins and Swordfish on crushed ice" loading="lazy" decoding="async" width="1200" height="800">
                <div class="media-frame__badge">
                    <span class="media-frame__year">1950</span>
                    <span>Founded by <?= e(SITE_FOUNDER) ?></span>
                </div>
            </div>
        </div>

        <div class="about-preview__content reveal-up" style="--delay: 0.12s;">
            <span class="eyebrow">ABOUT US</span>
            <h2 class="section-title">A Family Legacy Since 1950</h2>
            <p class="lead-text">
                Tranquil Bay Seafoods is a family-owned seafood business with a proud heritage dating back to 1950. Founded by <?= e(SITE_FOUNDER) ?>, our journey began with a simple vision: to provide quality seafood to local communities across Sri Lanka.
            </p>
            <p>
                Over generations, we have established trusted coastal operations across Daluwa, Trincomalee, and Mullaitivu — built on family values, dedication, local knowledge, and a deep connection to Sri Lanka's rich fishing industry.
            </p>
            <div class="about-preview__actions">
                <a href="about.php" class="btn btn-primary">
                    <span>Learn More</span>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                </a>
                <a href="locations.php" class="btn btn-outline">Explore Our Coastal Hubs</a>
            </div>
        </div>
    </div>
</section>

<!-- OUR PRODUCTS SHOWCASE -->
<section class="section section--tinted products-showcase">
    <div class="container">
        <div class="section-header text-center reveal-up">
            <span class="eyebrow eyebrow--center">OUR PRODUCTS</span>
            <h2 class="section-title">Premium Seafood for Global Markets</h2>
            <p class="section-subtitle">
                Our international export operations focus on two prized Indian Ocean varieties, prepared as precision-trimmed loins and whole export-grade fish.
            </p>
        </div>

        <!-- Two Primary Species Feature Cards (Matching Sample Layout + Modern Depth) -->
        <div class="species-grid">
            <article class="species-card reveal-up">
                <div class="species-card__bg" data-bg="assets/images/product-tuna.jpg" aria-hidden="true"></div>
                <div class="species-card__overlay" aria-hidden="true"></div>
                <div class="species-card__body">
                    <span class="species-card__sci">Thunnus albacares</span>
                    <h3>Yellowfin Tuna</h3>
                    <ul class="species-card__list">
                        <li>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M20 6 9 17l-5-5"/></svg>
                            Tuna Loins
                        </li>
                        <li>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M20 6 9 17l-5-5"/></svg>
                            Tuna Whole Fish
                        </li>
                    </ul>
                    <a href="products.php?species=Yellowfin+Tuna" class="species-card__cta" aria-label="View Yellowfin Tuna Products">
                        <span>View Specifications</span>
                        <span class="circle-arrow">&rarr;</span>
                    </a>
                </div>
            </article>

            <article class="species-card reveal-up" style="--delay: 0.12s;">
                <div class="species-card__bg" data-bg="assets/images/product-swordfish.jpg" aria-hidden="true"></div>
                <div class="species-card__overlay" aria-hidden="true"></div>
                <div class="species-card__body">
                    <span class="species-card__sci">Xiphias gladius</span>
                    <h3>Swordfish</h3>
                    <ul class="species-card__list">
                        <li>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M20 6 9 17l-5-5"/></svg>
                            Sword Fish (Loins)
                        </li>
                        <li>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M20 6 9 17l-5-5"/></svg>
                            Sword Whole Fish
                        </li>
                    </ul>
                    <a href="products.php?species=Swordfish" class="species-card__cta" aria-label="View Swordfish Products">
                        <span>View Specifications</span>
                        <span class="circle-arrow">&rarr;</span>
                    </a>
                </div>
            </article>
        </div>

        <!-- 4-Product Quick Spec Grid from Database -->
        <div class="sku-strip">
            <?php foreach ($products as $index => $product): ?>
                <div class="sku-card reveal-up" style="--delay: <?= number_format($index * 0.06, 2) ?>s;">
                    <span class="sku-card__tag"><?= e($product['species']) ?></span>
                    <h4><?= e($product['name']) ?></h4>
                    <p><?= e($product['short_description']) ?></p>
                    <div class="sku-card__meta">
                        <span><?= e($product['grade']) ?></span>
                        <a href="contact.php?product=<?= urlencode($product['name']) ?>">Quote &rarr;</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- UNCOMMON CREATIVE TOUCH: CATCH-TO-EXPORT MARITIME TIMELINE -->
<section class="section process-section">
    <div class="container">
        <div class="section-header text-center reveal-up">
            <span class="eyebrow eyebrow--center">COLD-CHAIN EXCELLENCE</span>
            <h2 class="section-title">From Sri Lankan Waters to Global Ports</h2>
            <p class="section-subtitle">
                Every shipment is backed by seven decades of coastal expertise and disciplined temperature control.
            </p>
        </div>

        <div class="process-grid">
            <div class="process-step reveal-up">
                <span class="process-step__num">01</span>
                <h3>Coastal Harvest</h3>
                <p>Wild-caught in the deep waters off Daluwa, Trincomalee, and Mullaitivu by experienced local fleets.</p>
            </div>
            <div class="process-step reveal-up" style="--delay: 0.08s;">
                <span class="process-step__num">02</span>
                <h3>Immediate Chilling</h3>
                <p>Rapid ice-slurry cooling onboard and at landing sites locks in ruby color, firmness, and natural ocean freshness.</p>
            </div>
            <div class="process-step reveal-up" style="--delay: 0.16s;">
                <span class="process-step__num">03</span>
                <h3>Precision Grading</h3>
                <p>Hand-trimmed Tuna Loins, Swordfish Loins, and Whole Fish graded to strict international buyer tolerances.</p>
            </div>
            <div class="process-step reveal-up" style="--delay: 0.24s;">
                <span class="process-step__num">04</span>
                <h3>Global Dispatch</h3>
                <p>Insulated EPS export packaging and verified 0&deg;C–2&deg;C logistics for air and sea freight worldwide.</p>
            </div>
        </div>
    </div>
</section>

<!-- CUSTOMER TESTIMONIALS & FEEDBACK -->
<section class="section section--tinted testimonials-section" id="testimonials">
    <div class="container">
        <div class="section-header text-center reveal-up">
            <span class="eyebrow eyebrow--center">CLIENT TESTIMONIALS</span>
            <h2 class="section-title">Trusted by Seafood Buyers &amp; Partners</h2>
            <p class="section-subtitle">
                Read what our customers say about Tranquil Bay Seafoods, or share your own experience.
            </p>
        </div>

        <!-- Single-Card One-by-One Testimonial Carousel -->
        <div class="testimonial-carousel reveal-up" id="testimonialCarousel">
            <?php if (empty($testimonials)): ?>
                <div class="testimonial-empty">
                    <p>No feedbacks yet. Be the first to share your experience with Tranquil Bay Seafoods!</p>
                </div>
            <?php else: ?>
                <div class="testimonial-stage">
                    <?php foreach ($testimonials as $idx => $item): ?>
                        <?php $stars = max(1, min(5, (int) ($item['rating'] ?? 5))); ?>
                        <article class="testimonial-slide <?= $idx === 0 ? 'is-active' : '' ?>" data-t-slide="<?= $idx ?>">
                            <div class="testimonial-card__stars" aria-label="<?= $stars ?> out of 5 stars">
                                <?= str_repeat('&#9733;', $stars) ?><?= str_repeat('&#9734;', 5 - $stars) ?>
                            </div>
                            <blockquote class="testimonial-slide__quote">
                                &ldquo;<?= e($item['feedback']) ?>&rdquo;
                            </blockquote>
                            <div class="testimonial-card__author testimonial-slide__author">
                                <div class="testimonial-card__avatar" aria-hidden="true">
                                    <?= e(mb_strtoupper(mb_substr((string) $item['customer_name'], 0, 1))) ?>
                                </div>
                                <div>
                                    <strong><?= e($item['customer_name']) ?></strong>
                                    <?php if (!empty($item['company_or_location'])): ?>
                                        <span><?= e($item['company_or_location']) ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>

                <?php if (count($testimonials) > 1): ?>
                    <div class="testimonial-nav">
                        <button type="button" class="testimonial-arrow" id="testimonialPrev" aria-label="Previous testimonial">&larr;</button>
                        <div class="testimonial-dots" id="testimonialDots">
                            <?php foreach ($testimonials as $idx => $item): ?>
                                <button type="button"
                                        class="testimonial-dot <?= $idx === 0 ? 'is-active' : '' ?>"
                                        data-t-dot="<?= $idx ?>"
                                        aria-label="Show testimonial <?= $idx + 1 ?>"></button>
                            <?php endforeach; ?>
                        </div>
                        <button type="button" class="testimonial-arrow" id="testimonialNext" aria-label="Next testimonial">&rarr;</button>
                    </div>
                <?php endif; ?>
            <?php endif; ?>

            <div class="testimonial-cta-wrap">
                <button type="button" class="btn btn-primary btn-lg" id="openFeedbackModal">
                    Share Your Feedback
                </button>
            </div>
        </div>
    </div>
</section>

<!-- FEEDBACK MODAL OVERLAY -->
<?php $openModalOnLoad = (!empty($feedbackErrors) || $feedbackBannerError !== ''); ?>
<div class="modal-overlay <?= $openModalOnLoad ? 'is-open' : '' ?>"
     id="feedbackModal"
     role="dialog"
     aria-modal="true"
     aria-labelledby="feedbackModalTitle"
     aria-hidden="<?= $openModalOnLoad ? 'false' : 'true' ?>">
    <div class="modal-dialog">
        <button type="button" class="modal-close" id="closeFeedbackModal" aria-label="Close feedback form">&times;</button>
        <h3 id="feedbackModalTitle">Share Your Feedback</h3>
        <p class="feedback-form-card__sub">Have you sourced Yellowfin Tuna or Swordfish from us? Leave a review.</p>

        <?php if ($feedbackBannerError !== ''): ?>
            <div class="alert alert--error" role="alert">
                <?= e($feedbackBannerError) ?>
            </div>
        <?php endif; ?>

        <form method="post" action="index.php#testimonials" id="testimonialForm" novalidate>
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="testimonial_submit" value="1">

            <div class="form-group <?= isset($feedbackErrors['customer_name']) ? 'has-error' : '' ?>">
                <label for="customer_name">Your Name <span class="req">*</span></label>
                <input type="text"
                       id="customer_name"
                       name="customer_name"
                       value="<?= e($feedbackData['customer_name']) ?>"
                       placeholder="e.g. Nimal Perera"
                       required
                       minlength="2"
                       maxlength="120">
                <span class="field-error"><?= e($feedbackErrors['customer_name'] ?? '') ?></span>
            </div>

            <div class="form-group <?= isset($feedbackErrors['company_or_location']) ? 'has-error' : '' ?>">
                <label for="company_or_location">Company / Country (Optional)</label>
                <input type="text"
                       id="company_or_location"
                       name="company_or_location"
                       value="<?= e($feedbackData['company_or_location']) ?>"
                       placeholder="e.g. Colombo / Tokyo, Japan"
                       maxlength="150">
                <span class="field-error"><?= e($feedbackErrors['company_or_location'] ?? '') ?></span>
            </div>

            <div class="form-group <?= isset($feedbackErrors['rating']) ? 'has-error' : '' ?>">
                <label for="rating">Rating <span class="req">*</span></label>
                <select id="rating" name="rating" required>
                    <?php for ($r = 5; $r >= 1; $r--): ?>
                        <option value="<?= $r ?>" <?= (int) $feedbackData['rating'] === $r ? 'selected' : '' ?>>
                            <?= str_repeat('★', $r) ?> (<?= $r ?>/5)
                        </option>
                    <?php endfor; ?>
                </select>
                <span class="field-error"><?= e($feedbackErrors['rating'] ?? '') ?></span>
            </div>

            <div class="form-group <?= isset($feedbackErrors['feedback']) ? 'has-error' : '' ?>">
                <label for="feedback">Your Feedback <span class="req">*</span></label>
                <textarea id="feedback"
                          name="feedback"
                          rows="4"
                          placeholder="Tell us about our seafood quality, packaging, or service..."
                          required
                          minlength="10"
                          maxlength="1000"><?= e($feedbackData['feedback']) ?></textarea>
                <span class="field-error"><?= e($feedbackErrors['feedback'] ?? '') ?></span>
            </div>

            <button type="submit" class="btn btn-primary btn-block">
                Submit Feedback
            </button>
        </form>
    </div>
</div>

<!-- EXPANDING BEYOND BORDERS BANNER -->
<section class="export-banner">
    <div class="container export-banner__inner reveal-up">
        <div class="export-banner__left">
            <div class="export-banner__icon" aria-hidden="true">
                <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="10"/><path d="M2 12h20"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
            </div>
            <div>
                <h2>Expanding<br>Beyond Borders</h2>
            </div>
        </div>

        <div class="export-banner__divider" aria-hidden="true"></div>

        <p class="export-banner__copy">
            Now in our next chapter, we are taking Sri Lanka's finest seafood &mdash; Yellowfin Tuna and Swordfish &mdash; to international markets.
        </p>

        <a href="about.php#expanding" class="btn btn-outline-light">
            <span>Our Export Journey</span>
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
        </a>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
