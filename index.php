<?php
require_once __DIR__ . '/includes/bootstrap.php';

if (is_logged_in()) {
    redirect(dashboard_url_for(current_role()));
}

$tableCount = 0;
$dbOk = false;
try {
    $tableCount = (int) getDB()->query("SELECT COUNT(*) FROM information_schema.tables WHERE table_schema = DATABASE()")->fetchColumn();
    $dbOk = true;
} catch (Throwable $e) {
    $dbOk = false;
}

$base = rtrim(APP_URL, '/');
$pageTitle = 'Welcome';
require __DIR__ . '/includes/header.php';
?>
<header class="hero">
    <div class="hero-inner">
        <span class="eyebrow">✓ Every housemaid verified before she's ever shown</span>
        <h1>Hire and place housemaids with <span class="grad">real trust</span></h1>
        <p class="lead">MaidTrack is a records and trust platform for housemaid agencies, independent freelancers and the families who hire them. Admin approves every registration and every profile first.</p>
        <div class="btn-row">
            <a class="btn btn-primary btn-lg" href="<?= e($base) ?>/client/register.php">I'm looking to hire</a>
            <a class="btn btn-outline btn-lg" href="<?= e($base) ?>/login.php">Log in</a>
        </div>
    </div>
</header>

<?php if (!$dbOk || $tableCount === 0): ?>
<div class="section" style="padding-top:32px;">
    <div class="card">
        <strong>Setup check</strong>
        <p class="muted" style="margin:8px 0 0;">
            <?= $dbOk ? "$tableCount tables found — import database/schema.sql if this reads 0." : 'Database connection failed — check config/database.php.' ?>
        </p>
    </div>
</div>
<?php endif; ?>

<section class="section">
    <div class="section-head">
        <h2>Who are you joining as?</h2>
        <p>Pick the door that fits. Each one gets its own tools.</p>
    </div>
    <div class="role-grid">
        <a class="role-card" href="<?= e($base) ?>/client/register.php">
            <span class="role-icon" aria-hidden="true">🏠</span>
            <h3>I'm looking to hire</h3>
            <p>Browse approved agency housemaids and independent freelancers, compare profiles, and book directly.</p>
            <p class="go">Create a client account</p>
        </a>
        <a class="role-card" href="<?= e($base) ?>/agency/register.php">
            <span class="role-icon" aria-hidden="true">🏢</span>
            <h3>Register your agency</h3>
            <p>Manage your roster and documents, receive booking requests, and build a verified track record.</p>
            <p class="go">Register your agency</p>
        </a>
        <a class="role-card" href="<?= e($base) ?>/freelancer/register.php">
            <span class="role-icon" aria-hidden="true">🧹</span>
            <h3>Register as a freelancer</h3>
            <p>Offer your own services and set your own prices. Clients book you directly, with no agency in between.</p>
            <p class="go">Offer your services</p>
        </a>
    </div>
</section>

<section class="section">
    <div class="section-head">
        <h2>Built around trust</h2>
        <p>Records that stay honest, for everyone involved.</p>
    </div>
    <div class="feature-grid">
        <div class="feature">
            <span class="feature-ico" aria-hidden="true">🛡️</span>
            <div><h3>Admin-verified</h3><p>No agency, freelancer or housemaid appears to clients until Admin has reviewed their documents.</p></div>
        </div>
        <div class="feature">
            <span class="feature-ico" aria-hidden="true">🔒</span>
            <div><h3>Private by design</h3><p>Passport, ID and bank details are encrypted and only released through a protected gateway.</p></div>
        </div>
        <div class="feature">
            <span class="feature-ico" aria-hidden="true">📅</span>
            <div><h3>Clear bookings</h3><p>Pick a date and service, send the request, and track it from requested to completed.</p></div>
        </div>
        <div class="feature">
            <span class="feature-ico" aria-hidden="true">⭐</span>
            <div><h3>Reviews and incidents</h3><p>Honest ratings after each job, with a verified incident process when things go wrong.</p></div>
        </div>
    </div>
</section>

<footer class="site-foot">© <?= date('Y') ?> <?= e(APP_NAME) ?> · Housemaid agency records &amp; trust platform</footer>
<?php require __DIR__ . '/includes/footer.php'; ?>
