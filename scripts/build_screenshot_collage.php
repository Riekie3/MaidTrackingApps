<?php
// One-off script: composites the full-page screenshots captured via
// html2canvas (see the project memory for how those were taken — this
// machine has no native browser-screenshot-to-file path, so each page
// was rendered to a canvas in-browser and its dataURL decoded to a
// local PNG) into a single labeled grid image for the README. Re-run
// whenever the page set changes; source PNGs are session-scratchpad
// only, not committed.

$srcDir = $argv[1] ?? null;
if (!$srcDir || !is_dir($srcDir)) {
    fwrite(STDERR, "Usage: php build_screenshot_collage.php <shots-dir>\n");
    exit(1);
}

$labels = [
    '00_index' => 'Homepage',
    '01_login' => 'Login',
    '02_client_register' => 'Client · Register',
    '03_agency_register' => 'Agency · Register',
    '04_freelancer_register' => 'Freelancer · Register',
    '05_admin_index' => 'Admin · Dashboard',
    '06_admin_agencies_pending' => 'Admin · Agencies Pending',
    '07_admin_housemaids_pending' => 'Admin · Housemaids Pending',
    '08_admin_freelancers_pending' => 'Admin · Freelancers Pending',
    '09_admin_incidents' => 'Admin · Incidents',
    '10_admin_master_data' => 'Admin · Master Data',
    '11_admin_report_overview' => 'Admin · Platform Report',
    '12_admin_audit_log' => 'Admin · Audit Log',
    '13_agency_index' => 'Agency · Dashboard',
    '14_agency_housemaids' => 'Agency · Roster',
    '15_agency_housemaid_view' => 'Agency · Housemaid Profile',
    '16_agency_bookings' => 'Agency · Bookings',
    '17_agency_reports' => 'Agency · Reports Hub',
    '18_agency_report_performance' => 'Agency · Performance Report',
    '19_agency_report_roster' => 'Agency · Roster Report',
    '20_agency_profile' => 'Agency · Company Profile',
    '21_client_index' => 'Client · Dashboard',
    '22_client_browse' => 'Client · Browse',
    '23_client_candidate' => 'Client · Housemaid Profile',
    '24_client_freelancer' => 'Client · Freelancer Profile',
    '25_client_bookings' => 'Client · My Bookings',
    '26_client_agency_profile' => 'Client · Agency Profile',
    '27_client_report_bookings' => 'Client · Booking History',
    '28_client_report_due_diligence' => 'Client · Due-Diligence Report',
    '29_freelancer_index' => 'Freelancer · Dashboard',
    '30_freelancer_profile' => 'Freelancer · Profile',
    '31_freelancer_services' => 'Freelancer · Services & Pricing',
    '32_freelancer_bookings' => 'Freelancer · Bookings',
];

$files = array_keys($labels);
$cols = 6;
$rows = (int) ceil(count($files) / $cols);

$thumbW = 340;
$thumbH = 220;
$labelH = 28;
$pad = 12;
$margin = 24;
$titleH = 90;

$canvasW = $margin * 2 + $cols * $thumbW + ($cols - 1) * $pad;
$canvasH = $titleH + $margin + $rows * ($thumbH + $labelH) + ($rows - 1) * $pad + $margin;

$canvas = imagecreatetruecolor($canvasW, $canvasH);
$bg = imagecolorallocate($canvas, 0xF7, 0xF8, 0xFC);
$cardBg = imagecolorallocate($canvas, 0xFF, 0xFF, 0xFF);
$border = imagecolorallocate($canvas, 0xE6, 0xE8, 0xF0);
$ink = imagecolorallocate($canvas, 0x33, 0x39, 0x4A);
$inkSoft = imagecolorallocate($canvas, 0x6B, 0x72, 0x80);
$primary = imagecolorallocate($canvas, 0x4A, 0x6D, 0x9C);
imagefill($canvas, 0, 0, $bg);

$fontTTF = null;
foreach (['C:/Windows/Fonts/segoeui.ttf', 'C:/Windows/Fonts/arial.ttf'] as $candidate) {
    if (is_file($candidate)) { $fontTTF = $candidate; break; }
}
function draw_text($canvas, $ttf, $size, $color, $x, $y, $text)
{
    if ($ttf) {
        imagettftext($canvas, $size, 0, $x, $y, $color, $ttf, $text);
    } else {
        imagestring($canvas, 4, $x, $y - 12, $text, $color);
    }
}

draw_text($canvas, $fontTTF, 22, $primary, $margin, 40, 'MaidTrack — Every Page');
draw_text($canvas, $fontTTF, 12, $inkSoft, $margin, 64, 'All ' . count($files) . ' screens across Guest, Admin, Agency, Client, and Freelancer roles');

foreach ($files as $i => $key) {
    $col = $i % $cols;
    $row = intdiv($i, $cols);
    $cellX = $margin + $col * ($thumbW + $pad);
    $cellY = $titleH + $margin + $row * ($thumbH + $labelH + $pad);

    $srcPath = "$srcDir/$key.png";
    imagefilledrectangle($canvas, $cellX, $cellY, $cellX + $thumbW, $cellY + $thumbH + $labelH, $cardBg);
    imagerectangle($canvas, $cellX, $cellY, $cellX + $thumbW, $cellY + $thumbH + $labelH, $border);

    if (is_file($srcPath)) {
        $src = imagecreatefrompng($srcPath);
        $srcW = imagesx($src);
        $srcH = imagesy($src);
        $scale = $thumbW / $srcW;
        $scaledH = (int) round($srcH * $scale);
        $cropH = min($scaledH, $thumbH);
        $tmp = imagecreatetruecolor($thumbW, $scaledH);
        imagecopyresampled($tmp, $src, 0, 0, 0, 0, $thumbW, $scaledH, $srcW, $srcH);
        imagecopy($canvas, $tmp, $cellX, $cellY, 0, 0, $thumbW, $cropH);
        imagedestroy($tmp);
        imagedestroy($src);
    }

    $label = $labels[$key];
    draw_text($canvas, $fontTTF, 9, $ink, $cellX + 8, $cellY + $thumbH + 19, $label);
}

$outPath = __DIR__ . '/../assets/screenshots/collage.png';
if (!is_dir(dirname($outPath))) mkdir(dirname($outPath), 0755, true);
imagepng($canvas, $outPath, 6);
imagedestroy($canvas);
echo "Collage written to $outPath (" . filesize($outPath) . " bytes, {$canvasW}x{$canvasH})\n";
