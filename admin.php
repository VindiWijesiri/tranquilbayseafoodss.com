<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';

$isAdmin = !empty($_SESSION['is_admin']);
$loginError = '';
$adminNotice = '';
$adminError = '';

$allowedTabs = ['overview', 'banners', 'feedbacks', 'inquiries'];
$activeTab = $_GET['tab'] ?? ($_POST['active_tab'] ?? 'overview');
if (!in_array($activeTab, $allowedTabs, true)) {
    $activeTab = 'overview';
}

// Handle Logout (before any HTML output)
if (isset($_GET['logout']) && $_GET['logout'] === '1') {
    unset($_SESSION['is_admin']);
    $isAdmin = false;
    $adminNotice = 'You have been signed out of the Admin Dashboard.';
}

// Handle Admin Login (before header.php so session_regenerate_id works cleanly)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['admin_login'])) {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        $loginError = 'Session expired. Please refresh and try again.';
    } else {
        $username = trim((string) ($_POST['username'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        if (hash_equals(ADMIN_USERNAME, $username) && hash_equals(ADMIN_PASSWORD, $password)) {
            session_regenerate_id(true);
            $_SESSION['is_admin'] = true;
            $isAdmin = true;
        } else {
            $loginError = 'Invalid admin username or password.';
        }
    }
}

// Handle Authenticated Admin Actions
if ($isAdmin && $_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['upload_banner'])) {
        $activeTab = 'banners';
        if (!verify_csrf($_POST['csrf_token'] ?? null)) {
            $adminError = 'Invalid security token. Please refresh and try again.';
        } else {
            $title = clean_input($_POST['banner_title'] ?? '');
            $res = upload_banner_image($_FILES['banner_image'] ?? [], $title);
            if ($res['ok']) {
                $adminNotice = $res['message'];
            } else {
                $adminError = $res['message'];
            }
        }
    } elseif (isset($_POST['delete_banner_id'])) {
        $activeTab = 'banners';
        if (!verify_csrf($_POST['csrf_token'] ?? null)) {
            $adminError = 'Invalid security token. Please refresh and try again.';
        } else {
            $id = (int) $_POST['delete_banner_id'];
            if (delete_banner_image($id)) {
                $adminNotice = 'Banner image #' . $id . ' was deleted.';
            } else {
                $adminError = 'Could not delete banner image #' . $id . '.';
            }
        }
    } elseif (isset($_POST['delete_testimonial_id'])) {
        $activeTab = 'feedbacks';
        if (!verify_csrf($_POST['csrf_token'] ?? null)) {
            $adminError = 'Invalid security token. Please refresh and try again.';
        } else {
            $id = (int) $_POST['delete_testimonial_id'];
            if (delete_testimonial($id)) {
                $adminNotice = 'Customer feedback #' . $id . ' was deleted.';
            } else {
                $adminError = 'Could not delete feedback #' . $id . '. Make sure MySQL is running.';
            }
        }
    } elseif (isset($_POST['delete_inquiry_id'])) {
        $activeTab = 'inquiries';
        if (!verify_csrf($_POST['csrf_token'] ?? null)) {
            $adminError = 'Invalid security token. Please refresh and try again.';
        } else {
            $id = (int) $_POST['delete_inquiry_id'];
            if (delete_inquiry($id)) {
                $adminNotice = 'Inquiry #' . $id . ' was deleted.';
            } else {
                $adminError = 'Could not delete inquiry #' . $id . '.';
            }
        }
    }
}

$pageTitle = 'Admin Dashboard — Tranquil Bay Seafoods';
$pageDescription = 'Admin dashboard for managing home banners, customer feedbacks, and export inquiries.';
$currentPage = 'admin.php';

require_once __DIR__ . '/includes/header.php';

$dbConnected = get_db_connection() instanceof PDO;
$banners = $isAdmin ? fetch_banners() : [];
$testimonials = $isAdmin ? fetch_testimonials(100) : [];
$inquiries = $isAdmin ? fetch_inquiries(100) : [];
$subscriberCount = $isAdmin ? count_newsletter_subscribers() : 0;
?>

<section class="page-hero page-hero--has-bg" style="background-image: url('assets/images/page-banner-admin.avif');">
    <div class="container page-hero__inner reveal-up">
        <span class="eyebrow eyebrow--gold">MANAGEMENT PORTAL</span>
        <h1>Admin Dashboard</h1>
        <p>Manage home page banner images, customer feedbacks, and export inquiries.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <?php if ($adminNotice !== ''): ?>
            <div class="alert alert--success" role="status"><?= e($adminNotice) ?></div>
        <?php endif; ?>

        <?php if ($adminError !== ''): ?>
            <div class="alert alert--error" role="alert"><?= e($adminError) ?></div>
        <?php endif; ?>

        <?php if (!$isAdmin): ?>
            <div class="admin-login-wrap">
                <div class="admin-login-card reveal-up">
                    <h2>Admin Sign In</h2>
                    <p>Sign in to manage banners, customer feedbacks, and export inquiries.</p>

                    <?php if ($loginError !== ''): ?>
                        <div class="alert alert--error" role="alert"><?= e($loginError) ?></div>
                    <?php endif; ?>

                    <form method="post" action="admin.php" novalidate>
                        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                        <input type="hidden" name="admin_login" value="1">

                        <div class="form-group">
                            <label for="admin_user">Username</label>
                            <input type="text" id="admin_user" name="username" required autocomplete="username" placeholder="admin">
                        </div>

                        <div class="form-group">
                            <label for="admin_pass">Password</label>
                            <input type="password" id="admin_pass" name="password" required autocomplete="current-password" placeholder="Enter password">
                        </div>

                        <button type="submit" class="btn btn-primary btn-block">Sign In to Dashboard</button>
                    </form>
                    <p class="admin-hint">Default credentials: <code>admin</code> / <code>Tranquil@1950</code> (configurable in <code>includes/config.php</code>).</p>
                </div>
            </div>
        <?php else: ?>
            <div class="admin-shell">
                <!-- Admin Sidebar -->
                <aside class="admin-sidebar" aria-label="Admin Navigation">
                    <div class="admin-sidebar__status">
                        <span class="badge-status <?= $dbConnected ? 'is-online' : 'is-offline' ?>">
                            <?= $dbConnected ? 'MySQL Connected' : 'MySQL Offline' ?>
                        </span>
                    </div>

                    <nav class="admin-sidebar__nav">
                        <a href="admin.php?tab=overview" class="admin-sidebar__link <?= $activeTab === 'overview' ? 'is-active' : '' ?>">
                            <span>Overview</span>
                        </a>
                        <a href="admin.php?tab=banners" class="admin-sidebar__link <?= $activeTab === 'banners' ? 'is-active' : '' ?>">
                            <span>Banner Images</span>
                            <span class="admin-sidebar__count"><?= count($banners) ?></span>
                        </a>
                        <a href="admin.php?tab=feedbacks" class="admin-sidebar__link <?= $activeTab === 'feedbacks' ? 'is-active' : '' ?>">
                            <span>Customer Feedbacks</span>
                            <span class="admin-sidebar__count"><?= count($testimonials) ?></span>
                        </a>
                        <a href="admin.php?tab=inquiries" class="admin-sidebar__link <?= $activeTab === 'inquiries' ? 'is-active' : '' ?>">
                            <span>Export Inquiries</span>
                            <span class="admin-sidebar__count"><?= count($inquiries) ?></span>
                        </a>
                    </nav>

                    <div class="admin-sidebar__footer">
                        <a href="index.php" class="btn btn-outline btn-block">View Live Site</a>
                        <a href="admin.php?logout=1" class="btn btn-primary btn-block">Sign Out</a>
                    </div>
                </aside>

                <!-- Admin Main Content -->
                <div class="admin-main">
                    <?php if ($activeTab === 'overview'): ?>
                        <div class="admin-kpis">
                            <div class="admin-kpi">
                                <span>Banner Slides</span>
                                <strong><?= count($banners) ?></strong>
                            </div>
                            <div class="admin-kpi">
                                <span>Customer Feedbacks</span>
                                <strong><?= count($testimonials) ?></strong>
                            </div>
                            <div class="admin-kpi">
                                <span>Export Inquiries</span>
                                <strong><?= count($inquiries) ?></strong>
                            </div>
                            <div class="admin-kpi">
                                <span>Newsletter Subscribers</span>
                                <strong><?= $subscriberCount ?></strong>
                            </div>
                        </div>

                        <div class="admin-panel">
                            <div class="admin-panel__head">
                                <h2>Quick Actions</h2>
                                <span>Jump directly to any management section</span>
                            </div>
                            <div class="admin-quick-grid">
                                <a href="admin.php?tab=banners" class="admin-quick-card">
                                    <strong>Manage Home Banners</strong>
                                    <span>Upload new hero images or remove old slides.</span>
                                </a>
                                <a href="admin.php?tab=feedbacks" class="admin-quick-card">
                                    <strong>Moderate Feedbacks</strong>
                                    <span>Review and delete customer testimonials.</span>
                                </a>
                                <a href="admin.php?tab=inquiries" class="admin-quick-card">
                                    <strong>View Export Inquiries</strong>
                                    <span>Check buyer requests submitted from Contact Us.</span>
                                </a>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if ($activeTab === 'banners'): ?>
                        <!-- Upload New Banner Image -->
                        <div class="admin-panel" style="margin-bottom: 1.75rem;">
                            <div class="admin-panel__head">
                                <h2>Add Home Banner Image</h2>
                                <span>JPG, PNG, or WEBP (max 5 MB). Recommended wide 16:9 ratio.</span>
                            </div>
                            <form method="post" action="admin.php?tab=banners" enctype="multipart/form-data" class="admin-banner-form">
                                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                <input type="hidden" name="active_tab" value="banners">
                                <input type="hidden" name="upload_banner" value="1">

                                <div class="form-row">
                                    <div class="form-group">
                                        <label for="banner_title">Banner Title (Optional)</label>
                                        <input type="text" id="banner_title" name="banner_title" placeholder="e.g. Fresh Tuna Catch" maxlength="150">
                                    </div>
                                    <div class="form-group">
                                        <label for="banner_image">Select Image File <span class="req">*</span></label>
                                        <input type="file" id="banner_image" name="banner_image" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" required>
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-primary">Upload Banner Image</button>
                            </form>
                        </div>

                        <!-- Existing Banners Grid -->
                        <div class="admin-panel">
                            <div class="admin-panel__head">
                                <h2>Active Home Page Banners (<?= count($banners) ?>)</h2>
                                <span>These images swap automatically in the home page hero</span>
                            </div>
                            <div class="admin-banners-grid">
                                <?php foreach ($banners as $b): ?>
                                    <div class="admin-banner-item">
                                        <img src="<?= e($b['image_path']) ?>" alt="<?= e($b['title'] ?? 'Home Banner') ?>">
                                        <div class="admin-banner-item__body">
                                            <strong><?= e($b['title'] ?: 'Home Banner #' . (int) $b['id']) ?></strong>
                                            <span><?= e($b['image_path']) ?></span>
                                            <form method="post" action="admin.php?tab=banners" onsubmit="return confirm('Remove this banner image from the home slider?');">
                                                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                                <input type="hidden" name="active_tab" value="banners">
                                                <input type="hidden" name="delete_banner_id" value="<?= (int) $b['id'] ?>">
                                                <button type="submit" class="btn-danger-sm">Delete Banner</button>
                                            </form>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if ($activeTab === 'feedbacks'): ?>
                        <div class="admin-panel">
                            <div class="admin-panel__head">
                                <h2>Customer Feedbacks (Testimonials)</h2>
                                <span>Newest submissions appear first on the Home page</span>
                            </div>

                            <?php if (empty($testimonials)): ?>
                                <p class="admin-empty">No customer feedbacks found.</p>
                            <?php else: ?>
                                <div class="admin-table-wrap">
                                    <table class="admin-table">
                                        <thead>
                                            <tr>
                                                <th>ID</th>
                                                <th>Customer</th>
                                                <th>Rating</th>
                                                <th>Feedback</th>
                                                <th>Submitted</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($testimonials as $t): ?>
                                                <tr>
                                                    <td>#<?= (int) $t['id'] ?></td>
                                                    <td>
                                                        <strong><?= e($t['customer_name']) ?></strong>
                                                        <?php if (!empty($t['company_or_location'])): ?>
                                                            <div class="admin-subtext"><?= e($t['company_or_location']) ?></div>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td><span class="admin-stars"><?= str_repeat('★', max(1, min(5, (int) $t['rating']))) ?></span></td>
                                                    <td class="admin-msg-cell"><?= e($t['feedback']) ?></td>
                                                    <td class="admin-date"><?= e(date('Y-m-d H:i', strtotime((string) ($t['created_at'] ?? 'now')))) ?></td>
                                                    <td>
                                                        <form method="post" action="admin.php?tab=feedbacks" onsubmit="return confirm('Delete this customer feedback permanently?');">
                                                            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                                            <input type="hidden" name="active_tab" value="feedbacks">
                                                            <input type="hidden" name="delete_testimonial_id" value="<?= (int) $t['id'] ?>">
                                                            <button type="submit" class="btn-danger-sm">Delete</button>
                                                        </form>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>

                    <?php if ($activeTab === 'inquiries'): ?>
                        <div class="admin-panel">
                            <div class="admin-panel__head">
                                <h2>Export &amp; Trade Inquiries</h2>
                                <span>Submitted from the Contact Us page</span>
                            </div>

                            <?php if (empty($inquiries)): ?>
                                <p class="admin-empty">No export inquiries recorded yet.</p>
                            <?php else: ?>
                                <div class="admin-table-wrap">
                                    <table class="admin-table">
                                        <thead>
                                            <tr>
                                                <th>ID</th>
                                                <th>Buyer</th>
                                                <th>Product &amp; Volume</th>
                                                <th>Message</th>
                                                <th>Date</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($inquiries as $inq): ?>
                                                <tr>
                                                    <td>#<?= (int) $inq['id'] ?></td>
                                                    <td>
                                                        <strong><?= e($inq['full_name']) ?></strong>
                                                        <div class="admin-subtext">
                                                            <?= e($inq['company_name'] ?: 'Individual') ?> &bull; <?= e($inq['country']) ?><br>
                                                            <?= e($inq['email']) ?> &bull; <?= e($inq['phone']) ?>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <strong><?= e($inq['product_interest']) ?></strong>
                                                        <?php if (!empty($inq['quantity_estimate'])): ?>
                                                            <div class="admin-subtext"><?= e($inq['quantity_estimate']) ?></div>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td class="admin-msg-cell"><?= e($inq['message']) ?></td>
                                                    <td class="admin-date"><?= e(date('Y-m-d H:i', strtotime((string) ($inq['created_at'] ?? 'now')))) ?></td>
                                                    <td>
                                                        <form method="post" action="admin.php?tab=inquiries" onsubmit="return confirm('Delete this inquiry?');">
                                                            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                                            <input type="hidden" name="active_tab" value="inquiries">
                                                            <input type="hidden" name="delete_inquiry_id" value="<?= (int) $inq['id'] ?>">
                                                            <button type="submit" class="btn-danger-sm">Delete</button>
                                                        </form>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
