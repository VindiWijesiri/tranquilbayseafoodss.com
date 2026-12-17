<?php
declare(strict_types=1);

require_once __DIR__ . '/functions.php';

$pageTitle = $pageTitle ?? SITE_NAME . ' — ' . SITE_TAGLINE;
$pageDescription = $pageDescription ?? 'Tranquil Bay Seafoods is a Sri Lankan family-owned seafood exporter since 1950, supplying premium Yellowfin Tuna and Swordfish to global markets.';
$currentPage = $currentPage ?? basename($_SERVER['PHP_SELF'] ?? 'index.php');

$navItems = [
    ['label' => 'Home', 'href' => 'index.php', 'slug' => 'index.php'],
    ['label' => 'Products', 'href' => 'products.php', 'slug' => 'products.php'],
    ['label' => 'Our Locations', 'href' => 'locations.php', 'slug' => 'locations.php'],
    ['label' => 'Quality', 'href' => 'quality.php', 'slug' => 'quality.php'],
    ['label' => 'About Us', 'href' => 'about.php', 'slug' => 'about.php'],
    ['label' => 'Contact Us', 'href' => 'contact.php', 'slug' => 'contact.php'],
];
?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= e($pageDescription) ?>">
    <title><?= e($pageTitle) ?></title>
    <link rel="icon" type="image/jpeg" href="<?= e(LOGO_SM_PATH) ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
    <noscript><link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet"></noscript>
    <link rel="stylesheet" href="assets/css/style.css?v=20261217b">
    <?php if (($currentPage ?? '') === 'index.php'): ?>
        <link rel="preload" as="image" href="<?= e(LOGO_PATH) ?>" fetchpriority="high">
    <?php endif; ?>
    <?php if (!empty($preloadImage)): ?>
        <link rel="preload" as="image" href="<?= e($preloadImage) ?>"<?= (($currentPage ?? '') === 'index.php') ? '' : ' fetchpriority="high"' ?>>
    <?php endif; ?>
</head>
<body class="page-<?= e(pathinfo($currentPage, PATHINFO_FILENAME)) ?>">

<?php if (($currentPage ?? '') === 'index.php'): ?>
<!-- Home Page Brand Intro -->
<div class="page-loader" id="pageLoader" aria-live="polite" aria-busy="true">
    <div class="page-loader__bg" aria-hidden="true"></div>
    <div class="page-loader__veil" aria-hidden="true"></div>
    <div class="page-loader__inner">
        <img src="<?= e(LOGO_PATH) ?>" alt="<?= e(SITE_NAME) ?>" class="page-loader__logo" width="512" height="512" decoding="async" fetchpriority="high">
        <div class="page-loader__meta">
            <span class="page-loader__line" aria-hidden="true"></span>
            <p>Since <?= e(SITE_FOUNDED) ?> &middot; Sri Lanka</p>
            <span class="page-loader__line" aria-hidden="true"></span>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Top Heritage Info Bar (Desktop) -->
<div class="top-bar">
    <div class="container top-bar__inner">
        <div class="top-bar__left">
            <span class="top-bar__badge">EST. <?= e(SITE_FOUNDED) ?></span>
            <span>Family-Owned Sri Lankan Seafood Exporter &bull; Daluwa &bull; Trincomalee &bull; Mullaitivu</span>
        </div>
        <div class="top-bar__right">
            <a href="tel:+94763130014" class="top-bar__link">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                <?= e(CONTACT_PHONE_INTL) ?>
            </a>
            <span class="top-bar__sep" aria-hidden="true">|</span>
            <a href="mailto:<?= e(CONTACT_EMAIL) ?>" class="top-bar__link">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
                <?= e(CONTACT_EMAIL) ?>
            </a>
        </div>
    </div>
</div>

<!-- Main Sticky Navigation -->
<header class="site-header" id="siteHeader">
    <div class="container header-inner">
        <a href="index.php" class="brand" aria-label="<?= e(SITE_NAME) ?> Home">
            <img src="<?= e(LOGO_SM_PATH) ?>" alt="<?= e(SITE_NAME) ?> Logo" class="brand__logo" width="54" height="54" decoding="async">
            <div class="brand__text">
                <span class="brand__title">TRANQUIL BAY</span>
                <span class="brand__sub">SEAFOODS &bull; SINCE 1950</span>
            </div>
        </a>

        <nav class="main-nav" aria-label="Primary Navigation">
            <ul class="main-nav__list">
                <?php foreach ($navItems as $item): ?>
                    <?php $isActive = ($currentPage === $item['slug']); ?>
                    <li>
                        <a href="<?= e($item['href']) ?>"
                           class="main-nav__link <?= $isActive ? 'is-active' : '' ?>"
                           <?= $isActive ? 'aria-current="page"' : '' ?>>
                            <?= e($item['label']) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </nav>

        <div class="header-actions">
            <a href="contact.php" class="btn btn-primary btn-nav-cta">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
                <span>Get in Touch</span>
            </a>

            <button type="button"
                    class="mobile-toggle"
                    id="mobileMenuToggle"
                    aria-label="Open Navigation Menu"
                    aria-expanded="false"
                    aria-controls="mobileDrawer">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>
    </div>

    <!-- Mobile Navigation Drawer -->
    <div class="mobile-drawer" id="mobileDrawer" aria-hidden="true">
        <div class="container mobile-drawer__inner">
            <ul class="mobile-nav__list">
                <?php foreach ($navItems as $item): ?>
                    <?php $isActive = ($currentPage === $item['slug']); ?>
                    <li>
                        <a href="<?= e($item['href']) ?>"
                           class="mobile-nav__link <?= $isActive ? 'is-active' : '' ?>">
                            <?= e($item['label']) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
            <div class="mobile-drawer__footer">
                <a href="contact.php" class="btn btn-primary btn-block">Request Export Quote</a>
                <div class="mobile-drawer__meta">
                    <a href="tel:+94763130014"><?= e(CONTACT_PHONE_INTL) ?></a>
                    <a href="mailto:<?= e(CONTACT_EMAIL) ?>"><?= e(CONTACT_EMAIL) ?></a>
                </div>
            </div>
        </div>
    </div>
</header>

<main id="mainContent">
