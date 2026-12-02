<?php
// Expects $pageTitle to be set by the including page.
$role = current_role();
$base = rtrim(APP_URL, '/');
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title><?= e($pageTitle ?? APP_NAME) ?> · <?= e(APP_NAME) ?></title>

<script>
// Applied before the stylesheet paints, so returning visitors never see
// a flash of the wrong theme. The toggle button (app.js) writes the
// same localStorage key.
(function () {
    try {
        var saved = localStorage.getItem('maidtrack-theme');
        if (saved) document.documentElement.setAttribute('data-theme', saved);
    } catch (e) {}
})();
</script>

<?php $cssVer = @filemtime(__DIR__ . '/../assets/css/app.css') ?: time(); ?>
<link rel="stylesheet" href="<?= e($base) ?>/assets/css/app.css?v=<?= $cssVer ?>">

<!-- PWA / installability — see manifest.json and sw.js -->
<link rel="manifest" href="<?= e($base) ?>/manifest.json">
<meta name="theme-color" content="#4A6D9C">
<meta name="mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-status-bar-style" content="default">
<meta name="apple-mobile-web-app-title" content="<?= e(APP_NAME) ?>">
<link rel="apple-touch-icon" href="<?= e($base) ?>/assets/icons/apple-touch-icon.png">
<link rel="icon" type="image/png" sizes="32x32" href="<?= e($base) ?>/assets/icons/favicon-32.png">
</head>
<body data-sw-url="<?= e($base) ?>/sw.js">
<?php
// Nav definition per role: label => [file, extra files that should keep the tab highlighted].
$navMap = [
    'admin' => [
        ['Dashboard',  'admin/index.php', []],
        ['Agencies',   'admin/agencies_pending.php', ['admin/agency_review.php', 'admin/agency_housemaids.php']],
        ['Housemaids', 'admin/housemaids_pending.php', ['admin/housemaid_review.php']],
        ['Freelancers','admin/freelancers_pending.php', ['admin/freelancer_review.php']],
        ['Incidents',  'admin/incidents.php', []],
        ['Master Data','admin/master_data.php', []],
        ['Reports',    'admin/report_overview.php', []],
        ['Audit Log',  'admin/audit_log.php', []],
    ],
    'agency' => [
        ['Dashboard',      'agency/index.php', []],
        ['Roster',         'agency/housemaids.php', ['agency/housemaid_add.php', 'agency/housemaid_view.php']],
        ['Bookings',       'agency/bookings.php', ['agency/incident_report.php']],
        ['Reports',        'agency/reports.php', ['agency/report_performance.php', 'agency/report_roster.php']],
        ['Agency Profile', 'agency/profile.php', []],
    ],
    'client' => [
        ['Browse',      'client/browse.php', ['client/candidate.php', 'client/freelancer.php', 'client/agency_profile.php', 'client/booking_request.php', 'client/freelancer_booking_request.php']],
        ['My Bookings', 'client/bookings.php', ['client/review.php', 'client/incident_report.php']],
    ],
    'freelancer' => [
        ['Dashboard', 'freelancer/index.php', []],
        ['Profile',   'freelancer/profile.php', []],
        ['Services',  'freelancer/services.php', []],
        ['Bookings',  'freelancer/bookings.php', []],
    ],
];
$thisScript = (string) ($_SERVER['SCRIPT_NAME'] ?? '');
$isCurrent = fn (string $f): bool => substr($thisScript, -strlen($f) - 1) === '/' . $f;
?>
<nav class="topnav">
    <div class="topnav-inner">
        <a class="brand" href="<?= e($role ? dashboard_url_for($role) : $base . '/index.php') ?>">
            <span class="brand-mark" aria-hidden="true">🧹</span>
            <span><?= e(APP_NAME) ?></span>
            <?php if ($role): ?><span class="role-tag"><?= e(ucfirst($role)) ?></span><?php endif; ?>
        </a>
        <div class="nav-right">
            <?php if ($role && isset($navMap[$role])): ?>
            <div class="nav-links">
                <?php foreach ($navMap[$role] as [$label, $file, $also]): ?>
                <?php $isActive = $isCurrent($file) || array_filter($also, $isCurrent); ?>
                <a href="<?= e($base . '/' . $file) ?>"<?= $isActive ? ' class="active" aria-current="page"' : '' ?>><?= e($label) ?></a>
                <?php endforeach; ?>
                <a class="signout" href="<?= e($base) ?>/logout.php">Sign out</a>
            </div>
            <?php else: ?>
            <a class="btn btn-primary btn-sm" href="<?= e($base) ?>/login.php">Log in</a>
            <?php endif; ?>
            <button type="button" class="theme-toggle" data-theme-toggle aria-label="Switch between light and dark mode">
                <span class="icon-light" aria-hidden="true"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M4.93 19.07l1.41-1.41M17.66 6.34l1.41-1.41"/></svg></span>
                <span class="icon-dark" aria-hidden="true"><svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z"/></svg></span>
            </button>
        </div>
    </div>
</nav>
<?php $flash = get_flash(); if ($flash): ?>
<div class="container" style="padding-bottom:0;">
    <div class="alert <?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
</div>
<?php endif; ?>
