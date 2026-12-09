<?php
declare(strict_types=1);

require_once __DIR__ . '/db.php';

/**
 * Resize and recompress an uploaded image in place (keeps original path/extension).
 */
function optimize_uploaded_image(string $path, string $mime, int $maxWidth = 1600, int $quality = 75): void
{
    if (!is_file($path) || !extension_loaded('gd')) {
        return;
    }

    $src = null;
    if ($mime === 'image/jpeg') {
        $src = @imagecreatefromjpeg($path);
    } elseif ($mime === 'image/png') {
        $src = @imagecreatefrompng($path);
    } elseif ($mime === 'image/webp' && function_exists('imagecreatefromwebp')) {
        $src = @imagecreatefromwebp($path);
    }

    if (!$src) {
        return;
    }

    $w = imagesx($src);
    $h = imagesy($src);
    $newW = $w;
    $newH = $h;

    if ($w > $maxWidth) {
        $newW = $maxWidth;
        $newH = (int) max(1, round($h * ($maxWidth / $w)));
        $dst = imagecreatetruecolor($newW, $newH);

        if ($mime === 'image/png' || $mime === 'image/webp') {
            imagealphablending($dst, false);
            imagesavealpha($dst, true);
            $transparent = imagecolorallocatealpha($dst, 0, 0, 0, 127);
            imagefilledrectangle($dst, 0, 0, $newW, $newH, $transparent);
        }

        imagecopyresampled($dst, $src, 0, 0, 0, 0, $newW, $newH, $w, $h);
        imagedestroy($src);
        $src = $dst;
    }

    if ($mime === 'image/jpeg') {
        imagejpeg($src, $path, $quality);
    } elseif ($mime === 'image/png') {
        imagepng($src, $path, 6);
    } elseif ($mime === 'image/webp' && function_exists('imagewebp')) {
        imagewebp($src, $path, $quality);
    }

    imagedestroy($src);
}

/**
 * Fetch products from MySQL (or fallback if DB unavailable).
 */
function fetch_products(?string $species = null): array
{
    $pdo = get_db_connection();
    if ($pdo instanceof PDO) {
        try {
            if ($species !== null && $species !== '' && $species !== 'All') {
                $stmt = $pdo->prepare('SELECT * FROM products WHERE species = :species ORDER BY id ASC');
                $stmt->execute([':species' => $species]);
            } else {
                $stmt = $pdo->query('SELECT * FROM products ORDER BY id ASC');
            }
            $rows = $stmt->fetchAll();
            if (!empty($rows)) {
                return $rows;
            }
        } catch (PDOException $e) {
            error_log('Product fetch failed: ' . $e->getMessage());
        }
    }

    $fallback = get_fallback_products();
    if ($species !== null && $species !== '' && $species !== 'All') {
        return array_values(array_filter($fallback, static fn(array $p): bool => $p['species'] === $species));
    }
    return $fallback;
}

/**
 * Sanitize single-line text input.
 */
function clean_input(?string $value): string
{
    return trim((string) preg_replace('/\s+/', ' ', strip_tags((string) $value)));
}

/**
 * Validate contact / export inquiry form payload.
 * Returns ['errors' => array<string, string>, 'data' => array<string, string>]
 */
function validate_inquiry_form(array $post): array
{
    $data = [
        'full_name'         => clean_input($post['full_name'] ?? ''),
        'company_name'      => clean_input($post['company_name'] ?? ''),
        'email'             => trim((string) ($post['email'] ?? '')),
        'phone'             => clean_input($post['phone'] ?? ''),
        'country'           => clean_input($post['country'] ?? ''),
        'product_interest'  => clean_input($post['product_interest'] ?? ''),
        'quantity_estimate' => clean_input($post['quantity_estimate'] ?? ''),
        'message'           => trim(strip_tags((string) ($post['message'] ?? ''))),
    ];

    $errors = [];

    if ($data['full_name'] === '' || mb_strlen($data['full_name']) < 2 || mb_strlen($data['full_name']) > 120) {
        $errors['full_name'] = 'Please enter your full name (2–120 characters).';
    } elseif (!preg_match("/^[\p{L}\s.'-]+$/u", $data['full_name'])) {
        $errors['full_name'] = 'Full name may only contain letters, spaces, dots, hyphens, or apostrophes.';
    }

    if ($data['company_name'] !== '' && mb_strlen($data['company_name']) > 150) {
        $errors['company_name'] = 'Company name must not exceed 150 characters.';
    }

    if ($data['email'] === '' || !filter_var($data['email'], FILTER_VALIDATE_EMAIL) || mb_strlen($data['email']) > 150) {
        $errors['email'] = 'Please enter a valid email address.';
    }

    $digitsOnly = preg_replace('/\D+/', '', $data['phone']);
    if ($data['phone'] === '' || strlen((string) $digitsOnly) < 7 || strlen((string) $digitsOnly) > 15 || !preg_match('/^[+\d\s()-]{7,25}$/', $data['phone'])) {
        $errors['phone'] = 'Please enter a valid phone / WhatsApp number (7–15 digits).';
    }

    if ($data['country'] === '' || mb_strlen($data['country']) < 2 || mb_strlen($data['country']) > 100) {
        $errors['country'] = 'Please enter your destination country or city.';
    }

    $allowedInterests = [
        'Tuna Loins',
        'Tuna Whole Fish',
        'Sword Fish (Loins)',
        'Sword Whole Fish',
        'Yellowfin Tuna & Swordfish (Mixed)',
        'General Export Partnership',
    ];
    if ($data['product_interest'] === '' || !in_array($data['product_interest'], $allowedInterests, true)) {
        $errors['product_interest'] = 'Please select a valid product or inquiry type.';
    }

    if ($data['quantity_estimate'] !== '' && mb_strlen($data['quantity_estimate']) > 100) {
        $errors['quantity_estimate'] = 'Estimated volume must be under 100 characters.';
    }

    if ($data['message'] === '' || mb_strlen($data['message']) < 10 || mb_strlen($data['message']) > 2000) {
        $errors['message'] = 'Please enter your inquiry details (10–2000 characters).';
    }

    return ['errors' => $errors, 'data' => $data];
}

/**
 * Persist a validated inquiry to MySQL.
 */
function save_inquiry(array $data): bool
{
    $pdo = get_db_connection();
    if (!$pdo instanceof PDO) {
        return false;
    }

    try {
        $stmt = $pdo->prepare(
            'INSERT INTO inquiries (
                full_name, company_name, email, phone, country,
                product_interest, quantity_estimate, message, ip_address
            ) VALUES (
                :full_name, :company_name, :email, :phone, :country,
                :product_interest, :quantity_estimate, :message, :ip_address
            )'
        );
        return $stmt->execute([
            ':full_name'         => $data['full_name'],
            ':company_name'      => $data['company_name'] !== '' ? $data['company_name'] : null,
            ':email'             => $data['email'],
            ':phone'             => $data['phone'],
            ':country'           => $data['country'],
            ':product_interest'  => $data['product_interest'],
            ':quantity_estimate' => $data['quantity_estimate'] !== '' ? $data['quantity_estimate'] : null,
            ':message'           => $data['message'],
            ':ip_address'        => $_SERVER['REMOTE_ADDR'] ?? null,
        ]);
    } catch (PDOException $e) {
        error_log('Save inquiry failed: ' . $e->getMessage());
        return false;
    }
}

/**
 * Save a newsletter email to MySQL.
 */
function save_newsletter_email(string $email): array
{
    $email = trim($email);
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return ['ok' => false, 'message' => 'Please enter a valid email address.'];
    }

    $pdo = get_db_connection();
    if (!$pdo instanceof PDO) {
        return ['ok' => false, 'message' => 'Database is currently unavailable. Please try again shortly.'];
    }

    try {
        $stmt = $pdo->prepare('INSERT IGNORE INTO newsletter_subscribers (email) VALUES (:email)');
        $stmt->execute([':email' => $email]);
        return ['ok' => true, 'message' => 'Thank you for subscribing to Tranquil Bay Seafoods updates.'];
    } catch (PDOException $e) {
        error_log('Newsletter save failed: ' . $e->getMessage());
        return ['ok' => false, 'message' => 'Unable to process subscription right now.'];
    }
}

/**
 * Fetch customer testimonials (newest first).
 */
function fetch_testimonials(int $limit = 12): array
{
    $pdo = get_db_connection();
    if ($pdo instanceof PDO) {
        try {
            ensure_testimonials_table($pdo);
            $stmt = $pdo->prepare('SELECT * FROM testimonials ORDER BY created_at DESC, id DESC LIMIT :lim');
            $stmt->bindValue(':lim', $limit, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log('Testimonials fetch failed: ' . $e->getMessage());
        }
    }
    return get_fallback_testimonials();
}

/**
 * Validate customer feedback / testimonial submission.
 */
function validate_testimonial_form(array $post): array
{
    $data = [
        'customer_name'       => clean_input($post['customer_name'] ?? ''),
        'company_or_location' => clean_input($post['company_or_location'] ?? ''),
        'rating'              => (int) ($post['rating'] ?? 5),
        'feedback'            => trim(strip_tags((string) ($post['feedback'] ?? ''))),
    ];

    $errors = [];

    if ($data['customer_name'] === '' || mb_strlen($data['customer_name']) < 2 || mb_strlen($data['customer_name']) > 120) {
        $errors['customer_name'] = 'Please enter your name (2–120 characters).';
    }

    if ($data['company_or_location'] !== '' && mb_strlen($data['company_or_location']) > 150) {
        $errors['company_or_location'] = 'Company or location must be under 150 characters.';
    }

    if ($data['rating'] < 1 || $data['rating'] > 5) {
        $errors['rating'] = 'Please select a rating between 1 and 5 stars.';
    }

    if ($data['feedback'] === '' || mb_strlen($data['feedback']) < 10 || mb_strlen($data['feedback']) > 1000) {
        $errors['feedback'] = 'Please share your feedback (10–1000 characters).';
    }

    return ['errors' => $errors, 'data' => $data];
}

/**
 * Save a validated customer testimonial to MySQL.
 */
function save_testimonial(array $data): bool
{
    $pdo = get_db_connection();
    if (!$pdo instanceof PDO) {
        return false;
    }

    try {
        ensure_testimonials_table($pdo);
        $stmt = $pdo->prepare(
            'INSERT INTO testimonials (customer_name, company_or_location, rating, feedback)
             VALUES (:customer_name, :company_or_location, :rating, :feedback)'
        );
        return $stmt->execute([
            ':customer_name'       => $data['customer_name'],
            ':company_or_location' => $data['company_or_location'] !== '' ? $data['company_or_location'] : null,
            ':rating'              => $data['rating'],
            ':feedback'            => $data['feedback'],
        ]);
    } catch (PDOException $e) {
        error_log('Save testimonial failed: ' . $e->getMessage());
        return false;
    }
}

/**
 * Delete a testimonial by ID (Admin action).
 */
function delete_testimonial(int $id): bool
{
    $pdo = get_db_connection();
    if (!$pdo instanceof PDO || $id <= 0) {
        return false;
    }

    try {
        ensure_testimonials_table($pdo);
        $stmt = $pdo->prepare('DELETE FROM testimonials WHERE id = :id');
        return $stmt->execute([':id' => $id]) && $stmt->rowCount() > 0;
    } catch (PDOException $e) {
        error_log('Delete testimonial failed: ' . $e->getMessage());
        return false;
    }
}

/**
 * Fetch inquiries for Admin Dashboard.
 */
function fetch_inquiries(int $limit = 50): array
{
    $pdo = get_db_connection();
    if (!$pdo instanceof PDO) {
        return [];
    }

    try {
        $stmt = $pdo->prepare('SELECT * FROM inquiries ORDER BY created_at DESC, id DESC LIMIT :lim');
        $stmt->bindValue(':lim', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log('Fetch inquiries failed: ' . $e->getMessage());
        return [];
    }
}

/**
 * Delete an inquiry by ID (Admin action).
 */
function delete_inquiry(int $id): bool
{
    $pdo = get_db_connection();
    if (!$pdo instanceof PDO || $id <= 0) {
        return false;
    }

    try {
        $stmt = $pdo->prepare('DELETE FROM inquiries WHERE id = :id');
        return $stmt->execute([':id' => $id]) && $stmt->rowCount() > 0;
    } catch (PDOException $e) {
        error_log('Delete inquiry failed: ' . $e->getMessage());
        return false;
    }
}

/**
 * Count newsletter subscribers for Admin Dashboard.
 */
function count_newsletter_subscribers(): int
{
    $pdo = get_db_connection();
    if (!$pdo instanceof PDO) {
        return 0;
    }

    try {
        return (int) $pdo->query('SELECT COUNT(*) FROM newsletter_subscribers')->fetchColumn();
    } catch (PDOException $e) {
        return 0;
    }
}

/**
 * Fetch hero banner images for home page & admin.
 */
function fetch_banners(): array
{
    $pdo = get_db_connection();
    if ($pdo instanceof PDO) {
        try {
            ensure_banner_images_table($pdo);
            $rows = $pdo->query('SELECT * FROM banner_images ORDER BY id ASC')->fetchAll();
            if (!empty($rows)) {
                return $rows;
            }
        } catch (PDOException $e) {
            error_log('Fetch banners failed: ' . $e->getMessage());
        }
    }
    return get_fallback_banners();
}

/**
 * Upload and save a new hero banner image (Admin action).
 * Returns ['ok' => bool, 'message' => string]
 */
function upload_banner_image(array $file, string $title = ''): array
{
    if (empty($file) || ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        return ['ok' => false, 'message' => 'Please choose a valid image file to upload.'];
    }

    if (($file['size'] ?? 0) > 5 * 1024 * 1024) {
        return ['ok' => false, 'message' => 'Image file must be smaller than 5 MB.'];
    }

    $tmpPath = (string) ($file['tmp_name'] ?? '');
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($tmpPath);
    $allowedMimes = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];
    if (!isset($allowedMimes[$mime])) {
        return ['ok' => false, 'message' => 'Only JPG, PNG, or WEBP images are allowed.'];
    }

    $bannerDir = dirname(__DIR__) . '/assets/images/banners';
    if (!is_dir($bannerDir) && !mkdir($bannerDir, 0755, true) && !is_dir($bannerDir)) {
        return ['ok' => false, 'message' => 'Unable to create banner upload directory.'];
    }

    $filename = 'banner_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $allowedMimes[$mime];
    $destPath = $bannerDir . '/' . $filename;
    $relPath = 'assets/images/banners/' . $filename;

    if (!move_uploaded_file($tmpPath, $destPath)) {
        return ['ok' => false, 'message' => 'Failed to save uploaded image file.'];
    }

    // Compress / resize uploaded banners so the home slider stays fast
    optimize_uploaded_image($destPath, $mime, 1600, 75);

    // Compress / resize uploaded banners so the home hero stays fast
    optimize_uploaded_image($destPath, $mime, 1600, 75);

    $pdo = get_db_connection();
    if (!$pdo instanceof PDO) {
        @unlink($destPath);
        return ['ok' => false, 'message' => 'Database is offline. Please start MySQL in XAMPP.'];
    }

    try {
        ensure_banner_images_table($pdo);
        $stmt = $pdo->prepare('INSERT INTO banner_images (title, image_path) VALUES (:title, :image_path)');
        $stmt->execute([
            ':title'      => $title !== '' ? $title : 'Home Banner',
            ':image_path' => $relPath,
        ]);
        return ['ok' => true, 'message' => 'New banner image added to the home page slider.'];
    } catch (PDOException $e) {
        @unlink($destPath);
        error_log('Insert banner failed: ' . $e->getMessage());
        return ['ok' => false, 'message' => 'Database error while saving banner image.'];
    }
}

/**
 * Delete a banner image by ID (Admin action).
 */
function delete_banner_image(int $id): bool
{
    $pdo = get_db_connection();
    if (!$pdo instanceof PDO || $id <= 0) {
        return false;
    }

    try {
        ensure_banner_images_table($pdo);
        $stmt = $pdo->prepare('SELECT image_path FROM banner_images WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        if (!$row) {
            return false;
        }

        $del = $pdo->prepare('DELETE FROM banner_images WHERE id = :id');
        if ($del->execute([':id' => $id]) && $del->rowCount() > 0) {
            $path = (string) $row['image_path'];
            if (str_starts_with($path, 'assets/images/banners/')) {
                $abs = dirname(__DIR__) . '/' . $path;
                if (is_file($abs)) {
                    @unlink($abs);
                }
            }
            return true;
        }
        return false;
    } catch (PDOException $e) {
        error_log('Delete banner failed: ' . $e->getMessage());
        return false;
    }
}
