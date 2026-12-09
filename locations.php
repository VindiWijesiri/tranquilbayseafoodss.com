<?php
declare(strict_types=1);

$pageTitle = 'Our Locations — Tranquil Bay Seafoods | Sri Lanka';
$pageDescription = 'Explore Tranquil Bay Seafoods head office in Wennappuwa and coastal operations in Daluwa, Trincomalee, and Mullaitivu, Sri Lanka.';
$currentPage = 'locations.php';

require_once __DIR__ . '/includes/header.php';
?>

<section class="page-hero page-hero--has-bg" style="background-image: url('assets/images/page-banner-locations.jpg');">
    <div class="container page-hero__inner reveal-up">
        <span class="eyebrow eyebrow--gold">COASTAL FOOTPRINT</span>
        <h1>Our Locations Across Sri Lanka</h1>
        <p>Connecting Sri Lanka's richest coastal fishing grounds directly with international export logistics.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <!-- Head Office Highlight -->
        <div class="hq-card reveal-up">
            <div class="hq-card__info">
                <span class="eyebrow">HEAD OFFICE &amp; EXPORT DESK</span>
                <h2>Wennappuwa Operations</h2>
                <p>
                    Our central coordination and export desk in Wennappuwa oversees international buyer relations, quality documentation, and shipment scheduling for global partners.
                </p>
                <div class="hq-details">
                    <div>
                        <strong>Primary Contact</strong>
                        <span><?= e(CONTACT_PERSON) ?></span>
                    </div>
                    <div>
                        <strong>Office Address</strong>
                        <span><?= e(OFFICE_ADDRESS) ?>, <?= e(OFFICE_POSTCODE) ?>, <?= e(OFFICE_COUNTRY) ?></span>
                    </div>
                    <div>
                        <strong>Phone / WhatsApp</strong>
                        <a href="tel:+94763130014"><?= e(CONTACT_PHONE_LOCAL) ?> (<?= e(CONTACT_PHONE_INTL) ?>)</a>
                    </div>
                    <div>
                        <strong>Email</strong>
                        <a href="mailto:<?= e(CONTACT_EMAIL) ?>"><?= e(CONTACT_EMAIL) ?></a>
                    </div>
                </div>
                <div class="hq-actions">
                    <a href="contact.php" class="btn btn-primary">Schedule a Trade Call</a>
                    <a href="https://maps.google.com/?q=Wennappuwa+61170+Sri+Lanka" target="_blank" rel="noopener noreferrer" class="btn btn-outline">Open in Google Maps</a>
                </div>
            </div>

            <div class="hq-card__map">
                <iframe
                    title="Tranquil Bay Seafoods — Wennappuwa, Sri Lanka"
                    src="https://www.google.com/maps?q=Wennappuwa,+61170,+Sri+Lanka&output=embed"
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </div>

        <!-- Coastal Hubs -->
        <div class="section-header text-center reveal-up" style="margin-top: 4.5rem;">
            <span class="eyebrow eyebrow--center">SOURCING &amp; LANDING HUBS</span>
            <h2 class="section-title">Three Key Coastal Regions</h2>
            <p class="section-subtitle">
                Built over generations since 1950, our coastal presence ensures direct access to fresh daily landings on both the west and northeast coasts of Sri Lanka.
            </p>
        </div>

        <div class="locations-grid">
            <article class="location-card reveal-up">
                <div class="location-card__top">
                    <span class="location-card__coast">North-Western Coast</span>
                    <h3>Daluwa</h3>
                </div>
                <p>
                    Situated along the Kalpitiya peninsula corridor, our Daluwa operations connect directly with traditional coastal and multi-day fishing communities for rapid landing and ice-slurry handling.
                </p>
                <ul class="location-card__tags">
                    <li>Direct Vessel Sourcing</li>
                    <li>Yellowfin Tuna Landing</li>
                </ul>
            </article>

            <article class="location-card reveal-up" style="--delay: 0.1s;">
                <div class="location-card__top">
                    <span class="location-card__coast">North-Eastern Deep Harbor</span>
                    <h3>Trincomalee</h3>
                </div>
                <p>
                    Bordering one of the deepest natural harbors in the Indian Ocean, Trincomalee gives us year-round access to deep-water pelagic Yellowfin Tuna and Swordfish grounds.
                </p>
                <ul class="location-card__tags">
                    <li>Deep-Sea Pelagic Catch</li>
                    <li>Yellowfin Tuna &amp; Swordfish</li>
                </ul>
            </article>

            <article class="location-card reveal-up" style="--delay: 0.2s;">
                <div class="location-card__top">
                    <span class="location-card__coast">Northern Coastline</span>
                    <h3>Mullaitivu</h3>
                </div>
                <p>
                    Our Mullaitivu sourcing hub strengthens seasonal supply resilience and supports local fishing families with fair, long-standing partnerships built on trust.
                </p>
                <ul class="location-card__tags">
                    <li>Seasonal Supply Continuity</li>
                    <li>Community Partnerships</li>
                </ul>
            </article>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
