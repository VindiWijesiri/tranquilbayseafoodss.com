<?php
declare(strict_types=1);

$pageTitle = 'Quality & Export Standards — Tranquil Bay Seafoods';
$pageDescription = 'Discover how Tranquil Bay Seafoods maintains strict cold-chain integrity, sustainable sourcing, and international export quality for Yellowfin Tuna and Swordfish.';
$currentPage = 'quality.php';

require_once __DIR__ . '/includes/header.php';
?>

<section class="page-hero page-hero--has-bg" style="background-image: url('assets/images/page-banner-quality.jpg');">
    <div class="container page-hero__inner reveal-up">
        <span class="eyebrow eyebrow--gold">QUALITY &amp; TRACEABILITY</span>
        <h1>International Export Standards</h1>
        <p>Every fish handled by Tranquil Bay Seafoods reflects over 70 years of family discipline, cold-chain care, and respect for the ocean.</p>
    </div>
</section>

<section class="section">
    <div class="container quality-grid">
        <article class="quality-card reveal-up">
            <div class="quality-card__icon">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M14 14.76V3.5a2.5 2.5 0 0 0-5 0v11.26a4.5 4.5 0 1 0 5 0z"/></svg>
            </div>
            <h3>Unbroken Cold Chain</h3>
            <p>
                From vessel deck to insulated EPS export cartons, core temperatures are strictly maintained between 0&deg;C and +2&deg;C for chilled shipments and -18&deg;C for frozen loins.
            </p>
        </article>

        <article class="quality-card reveal-up" style="--delay: 0.08s;">
            <div class="quality-card__icon">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></svg>
            </div>
            <h3>Sashimi-Grade Selection</h3>
            <p>
                Experienced graders inspect color, fat marbling, meat firmness, and skin integrity at our Daluwa, Trincomalee, and Mullaitivu landing points.
            </p>
        </article>

        <article class="quality-card reveal-up" style="--delay: 0.16s;">
            <div class="quality-card__icon">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M2 20c2-1 4-1 6 0s4 1 6 0 4-1 6 0"/><path d="M12 3v12"/><path d="m8 11 4 4 4-4"/></svg>
            </div>
            <h3>Responsible Sri Lankan Sourcing</h3>
            <p>
                We partner directly with Sri Lankan fishing communities we have known for generations, promoting selective catch handling and minimal post-harvest waste.
            </p>
        </article>

        <article class="quality-card reveal-up" style="--delay: 0.24s;">
            <div class="quality-card__icon">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M7 8h10M7 12h10M7 16h6"/></svg>
            </div>
            <h3>Export Documentation</h3>
            <p>
                Full catch traceability, packing lists, health &amp; origin documentation, and tailored buyer specifications for air and sea freight partners.
            </p>
        </article>
    </div>
</section>

<section class="section section--tinted">
    <div class="container quality-cta reveal-up">
        <div>
            <span class="eyebrow">BUYER ASSURANCE</span>
            <h2>Need Custom Cut Specs or Sample Trials?</h2>
            <p>Speak directly with <?= e(CONTACT_PERSON) ?> regarding packing weights, loin trim profiles, and export air-freight schedules.</p>
        </div>
        <div class="quality-cta__actions">
            <a href="contact.php" class="btn btn-primary btn-lg">Request Specifications</a>
            <a href="products.php" class="btn btn-outline btn-lg">View Product Range</a>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
