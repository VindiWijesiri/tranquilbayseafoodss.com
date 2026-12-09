<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';

/**
 * Returns a PDO connection to the MySQL database.
 * Automatically initializes the database & tables if MySQL is running
 * and the schema hasn't been imported yet via phpMyAdmin.
 */
function get_db_connection(): ?PDO
{
    static $pdo = null;
    static $attempted = false;

    if ($attempted) {
        return $pdo;
    }
    $attempted = true;

    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
        PDO::ATTR_TIMEOUT            => 2,
    ];

    try {
        $dsn = sprintf(
            'mysql:host=%s;port=%s;dbname=%s;charset=%s',
            DB_HOST,
            DB_PORT,
            DB_NAME,
            DB_CHARSET
        );
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        return $pdo;
    } catch (PDOException $e) {
        // Attempt to create the database and seed schema if DB does not exist (1049)
        if (str_contains($e->getMessage(), '1049') || str_contains($e->getMessage(), 'Unknown database')) {
            try {
                $rootDsn = sprintf('mysql:host=%s;port=%s;charset=%s', DB_HOST, DB_PORT, DB_CHARSET);
                $rootPdo = new PDO($rootDsn, DB_USER, DB_PASS, $options);
                $schemaFile = dirname(__DIR__) . '/database/schema.sql';
                if (is_file($schemaFile)) {
                    $sql = file_get_contents($schemaFile);
                    if ($sql !== false) {
                        $rootPdo->exec($sql);
                    }
                }
                $dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=%s', DB_HOST, DB_PORT, DB_NAME, DB_CHARSET);
                $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
                return $pdo;
            } catch (PDOException $inner) {
                error_log('DB Auto-Bootstrap Error: ' . $inner->getMessage());
                return null;
            }
        }
        error_log('DB Connection Error: ' . $e->getMessage());
        return null;
    }
}

/**
 * Fallback product catalog if MySQL is temporarily offline.
 */
function get_fallback_products(): array
{
    return [
        [
            'id'                => 1,
            'slug'              => 'tuna-loins',
            'name'              => 'Tuna Loins',
            'species'           => 'Yellowfin Tuna',
            'scientific_name'   => 'Thunnus albacares',
            'category'          => 'Export Loins',
            'grade'             => 'Sashimi & Export Grade A',
            'storage_temp'      => '0°C to +2°C (Fresh) / -18°C (Frozen)',
            'packaging'         => 'Vacuum-packed food-grade poly bags in insulated EPS export cartons',
            'origin'            => 'Daluwa, Trincomalee & Mullaitivu, Sri Lanka',
            'short_description' => 'Precision-trimmed, boneless Yellowfin Tuna loins with deep ruby color and firm texture, ready for international sashimi and culinary markets.',
            'description'       => 'Sourced from Sri Lankan day-boat and multi-day vessels, our Yellowfin Tuna Loins are hand-cut under strict temperature-controlled conditions. Each loin is skinless, bloodline-trimmed, and vacuum-sealed to preserve peak freshness, natural flavor, and shelf life for global air-freight and sea-freight buyers.',
            'image_path'        => 'assets/images/about-ice.jpg',
            'is_featured'       => 1,
        ],
        [
            'id'                => 2,
            'slug'              => 'tuna-whole-fish',
            'name'              => 'Tuna Whole Fish',
            'species'           => 'Yellowfin Tuna',
            'scientific_name'   => 'Thunnus albacares',
            'category'          => 'Whole Fish',
            'grade'             => 'Export Grade A (Gilled & Gutted)',
            'storage_temp'      => '0°C to +2°C (Chilled on Ice)',
            'packaging'         => 'Heavy-duty insulated export boxes with gel ice / flake ice',
            'origin'            => 'Daluwa, Trincomalee & Mullaitivu, Sri Lanka',
            'short_description' => 'Whole Yellowfin Tuna harvested from deep Indian Ocean waters, gilled and gutted at sea or at landing for maximum cold-chain integrity.',
            'description'       => 'Our Whole Yellowfin Tuna is carefully selected by experienced coastal graders in Daluwa, Trincomalee, and Mullaitivu. Handled with zero-bruising techniques and rapid ice-slurry chilling immediately upon catch, every fish meets international export specifications for wholesale distributors and processors.',
            'image_path'        => 'assets/images/product-tuna.jpg',
            'is_featured'       => 1,
        ],
        [
            'id'                => 3,
            'slug'              => 'sword-fish-loins',
            'name'              => 'Sword Fish (Loins)',
            'species'           => 'Swordfish',
            'scientific_name'   => 'Xiphias gladius',
            'category'          => 'Export Loins',
            'grade'             => 'Prime Export Grade',
            'storage_temp'      => '0°C to +2°C (Fresh) / -18°C (Frozen)',
            'packaging'         => 'Individually vacuum-sealed in insulated export cartons',
            'origin'            => 'Trincomalee & Mullaitivu Deep Waters, Sri Lanka',
            'short_description' => 'Thick, meaty Swordfish loins prized for their mild, slightly sweet flavor and firm steak-like texture.',
            'description'       => 'Tranquil Bay Seafoods supplies center-cut Swordfish Loins processed from sustainably caught Indian Ocean Xiphias gladius. Trimmed to buyer specifications (skin-on or skinless, boneless quarters), our Swordfish loins are ideal for international seafood importers, fine-dining suppliers, and retail programs.',
            'image_path'        => 'assets/images/about-ice.jpg',
            'is_featured'       => 1,
        ],
        [
            'id'                => 4,
            'slug'              => 'sword-whole-fish',
            'name'              => 'Sword Whole Fish',
            'species'           => 'Swordfish',
            'scientific_name'   => 'Xiphias gladius',
            'category'          => 'Whole Fish',
            'grade'             => 'Export Grade A (Headed & Gutted / Whole)',
            'storage_temp'      => '0°C to +2°C (Chilled)',
            'packaging'         => 'Custom export-grade insulated fish boxes',
            'origin'            => 'Trincomalee & Mullaitivu Deep Waters, Sri Lanka',
            'short_description' => 'Whole and headed-and-gutted Sri Lankan Swordfish prepared to international buyer tolerances with full catch traceability.',
            'description'       => 'Caught in the deep offshore waters of Sri Lanka, our Whole Swordfish undergoes immediate on-board chilling and rigorous dockside inspection. Backed by over seven decades of family seafood expertise since 1950, we deliver consistent sizing, firm flesh quality, and reliable export logistics.',
            'image_path'        => 'assets/images/product-swordfish.jpg',
            'is_featured'       => 1,
        ],
    ];
}

/**
 * Ensure testimonials table exists when DB was created earlier.
 */
function ensure_testimonials_table(PDO $pdo): void
{
    static $checked = false;
    if ($checked) {
        return;
    }
    $checked = true;
    $pdo->exec(
        "CREATE TABLE IF NOT EXISTS `testimonials` (
            `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
            `customer_name` VARCHAR(120) NOT NULL,
            `company_or_location` VARCHAR(150) DEFAULT NULL,
            `rating` TINYINT UNSIGNED NOT NULL DEFAULT 5,
            `feedback` TEXT NOT NULL,
            `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`),
            INDEX `idx_testimonials_created` (`created_at`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
    );
}

/**
 * Fallback testimonials if MySQL is temporarily offline.
 */
function get_fallback_testimonials(): array
{
    return [
        [
            'id'                  => 1,
            'customer_name'       => 'Kenji Takahashi',
            'company_or_location' => 'Tokyo Marine Imports, Japan',
            'rating'              => 5,
            'feedback'            => 'The Yellowfin Tuna Loins arrived with exceptional ruby color and firm sashimi-grade texture. Cold-chain consistency from Sri Lanka was impeccable.',
            'created_at'          => '2026-12-01 09:00:00',
        ],
        [
            'id'                  => 2,
            'customer_name'       => 'Marco Bellini',
            'company_or_location' => 'Mediterranean Seafood Group, Italy',
            'rating'              => 5,
            'feedback'            => 'Tranquil Bay Seafoods has been a reliable partner for Swordfish loins. Their family-run attention to detail shows in every shipment.',
            'created_at'          => '2026-12-03 14:30:00',
        ],
        [
            'id'                  => 3,
            'customer_name'       => 'Amina Al-Mansoor',
            'company_or_location' => 'Gulf Fresh Distributors, UAE',
            'rating'              => 5,
            'feedback'            => 'Prompt communication from Sadeesh and consistent grading across our weekly air-freight tuna orders. Truly a trusted Sri Lankan exporter.',
            'created_at'          => '2026-12-05 11:15:00',
        ],
    ];
}

/**
 * Ensure banner_images table exists and has initial defaults if empty.
 */
function ensure_banner_images_table(PDO $pdo): void
{
    static $checked = false;
    if ($checked) {
        return;
    }
    $checked = true;
    $pdo->exec(
        "CREATE TABLE IF NOT EXISTS `banner_images` (
            `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
            `title` VARCHAR(150) DEFAULT NULL,
            `image_path` VARCHAR(255) NOT NULL,
            `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
    );
    $count = (int) $pdo->query('SELECT COUNT(*) FROM banner_images')->fetchColumn();
    if ($count === 0) {
        $pdo->exec(
            "INSERT INTO `banner_images` (`title`, `image_path`) VALUES
            ('Sri Lankan Fishing Trawler at Sunrise', 'assets/images/hero-ocean.jpg'),
            ('Fresh Sashimi-Grade Seafood on Ice', 'assets/images/about-ice.jpg'),
            ('Whole Yellowfin Tuna Export Grade', 'assets/images/product-tuna.jpg'),
            ('Deep-Water Indian Ocean Swordfish', 'assets/images/product-swordfish.jpg')"
        );
    }
}

/**
 * Fallback banner images if MySQL is offline.
 */
function get_fallback_banners(): array
{
    return [
        ['id' => 1, 'title' => 'Sri Lankan Fishing Trawler at Sunrise', 'image_path' => 'assets/images/hero-ocean.jpg'],
        ['id' => 2, 'title' => 'Fresh Sashimi-Grade Seafood on Ice', 'image_path' => 'assets/images/about-ice.jpg'],
        ['id' => 3, 'title' => 'Whole Yellowfin Tuna Export Grade', 'image_path' => 'assets/images/product-tuna.jpg'],
        ['id' => 4, 'title' => 'Deep-Water Indian Ocean Swordfish', 'image_path' => 'assets/images/product-swordfish.jpg'],
    ];
}
