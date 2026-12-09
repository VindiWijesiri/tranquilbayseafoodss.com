<?php
declare(strict_types=1);

$pageTitle = 'Products — Tranquil Bay Seafoods | Yellowfin Tuna & Swordfish';
$pageDescription = 'Explore Tranquil Bay Seafoods export product range: Tuna Loins, Tuna Whole Fish, Sword Fish (Loins), and Sword Whole Fish.';
$currentPage = 'products.php';

require_once __DIR__ . '/includes/header.php';

$allowedFilters = ['All', 'Yellowfin Tuna', 'Swordfish'];
$activeSpecies = $_GET['species'] ?? 'All';
if (!in_array($activeSpecies, $allowedFilters, true)) {
    $activeSpecies = 'All';
}

$products = fetch_products($activeSpecies === 'All' ? null : $activeSpecies);
?>

<section class="page-hero page-hero--has-bg" style="background-image: url('assets/images/page-banner-products.jpg');">
    <div class="container page-hero__inner reveal-up">
        <span class="eyebrow eyebrow--gold">EXPORT PRODUCT RANGE</span>
        <h1>Premium Sri Lankan Seafood</h1>
        <p>Wild-caught Yellowfin Tuna and Swordfish prepared to international export specifications.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <!-- Interactive Species Filter Bar -->
        <div class="filter-bar reveal-up" role="navigation" aria-label="Filter products by species">
            <div class="filter-tabs">
                <?php foreach ($allowedFilters as $filter): ?>
                    <?php $isCurrent = ($activeSpecies === $filter); ?>
                    <a href="products.php<?= $filter === 'All' ? '' : '?species=' . urlencode($filter) ?>"
                       class="filter-tab <?= $isCurrent ? 'is-active' : '' ?>">
                        <?= e($filter === 'All' ? 'All Products (4)' : $filter) ?>
                    </a>
                <?php endforeach; ?>
            </div>
            <span class="filter-count">Showing <?= count($products) ?> export <?= count($products) === 1 ? 'specification' : 'specifications' ?></span>
        </div>

        <!-- Product Catalog Grid -->
        <div class="catalog-grid">
            <?php foreach ($products as $index => $product): ?>
                <article class="catalog-card reveal-up" style="--delay: <?= number_format($index * 0.08, 2) ?>s;">
                    <div class="catalog-card__media">
                        <img src="<?= e($product['image_path']) ?>" alt="<?= e($product['name']) ?>" loading="lazy" decoding="async" width="800" height="600">
                        <span class="catalog-card__badge"><?= e($product['species']) ?></span>
                    </div>

                    <div class="catalog-card__body">
                        <div class="catalog-card__header">
                            <span class="catalog-card__sci"><?= e($product['scientific_name']) ?></span>
                            <h2><?= e($product['name']) ?></h2>
                        </div>

                        <p class="catalog-card__desc"><?= e($product['description']) ?></p>

                        <dl class="spec-table">
                            <div>
                                <dt>Category</dt>
                                <dd><?= e($product['category']) ?></dd>
                            </div>
                            <div>
                                <dt>Export Grade</dt>
                                <dd><?= e($product['grade']) ?></dd>
                            </div>
                            <div>
                                <dt>Cold-Chain Temp</dt>
                                <dd><?= e($product['storage_temp']) ?></dd>
                            </div>
                            <div>
                                <dt>Origin</dt>
                                <dd><?= e($product['origin']) ?></dd>
                            </div>
                            <div>
                                <dt>Packaging</dt>
                                <dd><?= e($product['packaging']) ?></dd>
                            </div>
                        </dl>

                        <div class="catalog-card__actions">
                            <a href="contact.php?product=<?= urlencode($product['name']) ?>" class="btn btn-primary">
                                Request Export Quote
                            </a>
                            <a href="https://wa.me/<?= e(WHATSAPP_NUMBER) ?>?text=<?= urlencode('Hello Tranquil Bay Seafoods, I would like pricing and export availability for ' . $product['name'] . '.') ?>"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="btn btn-outline">
                                WhatsApp Inquiry
                            </a>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
