<?php
declare(strict_types=1);

$pageTitle = 'About Us — Tranquil Bay Seafoods | A Family Legacy Since 1950';
$pageDescription = 'Learn about Tranquil Bay Seafoods, founded by Betty Peiris in 1950, our coastal operations in Daluwa, Trincomalee and Mullaitivu, and our international export vision.';
$currentPage = 'about.php';

require_once __DIR__ . '/includes/header.php';
?>

<!-- PAGE HERO -->
<section class="page-hero page-hero--has-bg" style="background-image: url('assets/images/page-banner-about.jpg');">
    <div class="container page-hero__inner reveal-up">
        <span class="eyebrow eyebrow--gold">OUR STORY &bull; SINCE 1950</span>
        <h1>A Family Legacy Built on Sri Lankan Waters</h1>
        <p>From our family in Sri Lanka to markets around the world — over seven decades of trust, heritage, and ocean quality.</p>
    </div>
</section>

<!-- OUR STORY SECTION -->
<section class="section">
    <div class="container story-grid">
        <div class="story-media reveal-up">
            <div class="media-frame">
                <img src="assets/images/about-ice.jpg" alt="Freshly prepared Sri Lankan Yellowfin Tuna and Swordfish" loading="lazy" decoding="async" width="1200" height="800">
                <div class="media-frame__badge">
                    <span class="media-frame__year">1950</span>
                    <span>Founded by <?= e(SITE_FOUNDER) ?></span>
                </div>
            </div>
            <div class="heritage-quote">
                <blockquote>
                    &ldquo;From our family in Sri Lanka to markets around the world &mdash; a legacy built since 1950.&rdquo;
                </blockquote>
                <cite>&mdash; Tranquil Bay Seafoods</cite>
            </div>
        </div>

        <div class="story-content reveal-up" style="--delay: 0.1s;">
            <span class="eyebrow">OUR STORY</span>
            <h2 class="section-title">A Family Legacy Since 1950</h2>
            <p class="lead-text">
                Tranquil Bay Seafoods is a family-owned seafood business with a proud heritage dating back to 1950. Founded by <strong><?= e(SITE_FOUNDER) ?></strong>, our journey began with a simple vision: to provide quality seafood to local communities across Sri Lanka.
            </p>
            <p>
                What started as a locally operated family business has grown over generations, establishing operations across several key coastal locations, including <strong>Daluwa</strong>, <strong>Trincomalee</strong> and <strong>Mullaitivu</strong>.
            </p>
            <p>
                For decades, our business has been built on family values, dedication, local knowledge and a deep connection to Sri Lanka's rich fishing industry.
            </p>

            <div class="milestone-list">
                <div class="milestone-item">
                    <span class="milestone-item__year">1950</span>
                    <div>
                        <h4>Foundation in Sri Lanka</h4>
                        <p>Founded by Betty Peiris with a commitment to honest sourcing and community trust.</p>
                    </div>
                </div>
                <div class="milestone-item">
                    <span class="milestone-item__year">Coastal Growth</span>
                    <div>
                        <h4>Daluwa, Trincomalee &amp; Mullaitivu</h4>
                        <p>Expanded coastal sourcing operations across Sri Lanka's premier fishing regions.</p>
                    </div>
                </div>
                <div class="milestone-item">
                    <span class="milestone-item__year">Today</span>
                    <div>
                        <h4>International Export Chapter</h4>
                        <p>Delivering Sri Lanka's finest Yellowfin Tuna and Swordfish to global buyers.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- EXPANDING BEYOND BORDERS -->
<section class="section section--tinted" id="expanding">
    <div class="container expanding-grid">
        <div class="reveal-up">
            <span class="eyebrow">GLOBAL CHAPTER</span>
            <h2 class="section-title">Expanding Beyond Borders</h2>
            <p class="lead-text">
                Today, we are entering an exciting new chapter in our journey. Building on more than seven decades of family experience, we are taking our business beyond Sri Lanka's shores and stepping into the international seafood export industry.
            </p>
            <p>
                Our initial export operations focus on two premium seafood varieties:
            </p>
            <div class="species-pills">
                <div class="species-pill">
                    <span class="species-pill__dot"></span>
                    <div>
                        <strong>Yellowfin Tuna</strong>
                        <span>Tuna Loins &amp; Tuna Whole Fish</span>
                    </div>
                </div>
                <div class="species-pill">
                    <span class="species-pill__dot"></span>
                    <div>
                        <strong>Swordfish</strong>
                        <span>Sword Fish (Loins) &amp; Sword Whole Fish</span>
                    </div>
                </div>
            </div>
            <p>
                These products mark the beginning of our international expansion. As we continue to grow, we aim to expand our product range, establish lasting relationships with international buyers and suppliers, and introduce more of Sri Lanka's finest seafood to global markets.
            </p>
        </div>

        <div class="vision-card reveal-up" style="--delay: 0.12s;">
            <span class="eyebrow eyebrow--gold">OUR VISION</span>
            <h3>A Recognised International Seafood Company</h3>
            <p>
                Our vision is to build on the legacy established in 1950 and develop Tranquil Bay Seafoods into a recognised international seafood company.
            </p>
            <p>
                While our ambitions extend across borders, our foundation remains unchanged:
            </p>
            <ul class="vision-values">
                <li>Family values &amp; personal accountability</li>
                <li>Trusted relationships with fishermen &amp; buyers</li>
                <li>Uncompromising seafood quality</li>
                <li>Deep commitment to our Sri Lankan heritage</li>
            </ul>
            <div class="vision-card__contact">
                <div>
                    <small>Export &amp; Trade Leadership</small>
                    <strong><?= e(CONTACT_PERSON) ?></strong>
                    <span><?= e(OFFICE_ADDRESS) ?>, <?= e(OFFICE_POSTCODE) ?></span>
                </div>
                <a href="contact.php" class="btn btn-gold">Partner With Us</a>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
