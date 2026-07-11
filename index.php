<?php
/**
 * Rabet Download Website
 * صفحة تنزيل تطبيق Rabet
 * 
 * @package   Rabet_Download_Website
 * @version   1.0.0
 */

// ============================================================
// الإعدادات - غيّر المتغيرات التالية حسب الحاجة
// ============================================================

/** مسار ملف APK (نسبي من جذر الموقع) */
$apkFile = "downloads/Rabet.apk";

/** اسم التطبيق */
$appName = "رابـط";

/** رقم الإصدار */
$appVersion = "1.0.0";

/** حجم التطبيق */
$appSize = "25 ميغابايت";

/** تاريخ آخر تحديث */
$lastUpdated = "2026-07-10";

/** الحد الأدنى لإصدار Android */
$minAndroid = "Android 8.0 (Oreo)";

/** وصف التطبيق */
$appDescription = "نظام إدارة الكليات والمحاضرات - تطبيق الطلاب";

/** رابط السيرفر لجلب البيانات (اختياري - اتركه فارغاً لاستخدام الإعدادات اليدوية) */
$apiUrl = "";

// ============================================================
// محاولة جلب معلومات التطبيق من API (اختياري)
// ============================================================
if (!empty($apiUrl)) {
    $ch = curl_init($apiUrl);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 5,
        CURLOPT_SSL_VERIFYPEER => false,
    ]);
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($httpCode === 200 && $response) {
        $data = json_decode($response, true);
        if ($data && !empty($data['success']) && !empty($data['data'])) {
            $api = $data['data'];
            if (!empty($api['app_name'])) $appName = $api['app_name'];
            if (!empty($api['version'])) $appVersion = $api['version'];
            if (!empty($api['size'])) $appSize = $api['size'];
            if (!empty($api['last_updated'])) $lastUpdated = $api['last_updated'];
            if (!empty($api['min_android_version'])) $minAndroid = $api['min_android_version'];
            if (!empty($api['description'])) $appDescription = $api['description'];
            if (!empty($api['apk_url'])) $apkFile = $api['apk_url'];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تنزيل <?= htmlspecialchars($appName) ?></title>
    <meta name="description" content="تنزيل تطبيق <?= htmlspecialchars($appName) ?> - <?= htmlspecialchars($appDescription) ?>">
    <link rel="icon" type="image/jpeg" href="assets/images/logo.jpg">
    <link rel="shortcut icon" href="assets/images/logo.jpg">

    <!-- Google Fonts: Cairo -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Stylesheet -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <div class="page">
        <div class="card">

            <!-- رأس البطاقة -->
            <div class="card-header">
                <div class="logo-wrapper">
                    <img src="assets/images/logo.jpg" alt="<?= htmlspecialchars($appName) ?> Logo" class="logo">
                </div>
                <h2 class="title">تنزيل التطبيق</h2>
                <p class="subtitle"><?= htmlspecialchars($appDescription) ?></p>
            </div>

            <!-- معلومات التطبيق -->
            <div class="info-grid">
                <div class="info-item">
                    <span class="info-label">رقم الإصدار</span>
                    <span class="info-value"><?= htmlspecialchars($appVersion) ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">حجم التطبيق</span>
                    <span class="info-value"><?= htmlspecialchars($appSize) ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">آخر تحديث</span>
                    <span class="info-value"><?= htmlspecialchars($lastUpdated) ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">الحد الأدنى</span>
                    <span class="info-value"><?= htmlspecialchars($minAndroid) ?></span>
                </div>
            </div>

            <!-- زر التنزيل -->
            <a href="<?= htmlspecialchars($apkFile) ?>" class="download-btn" download target="_blank" id="downloadLink">
                <span class="btn-icon">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                        <polyline points="7 10 12 15 17 10"/>
                        <line x1="12" y1="15" x2="12" y2="3"/>
                    </svg>
                </span>
                تنزيل التطبيق
            </a>

            <!-- طريقة التثبيت -->
            <div class="install-box">
                <h3 class="install-title">طريقة التثبيت</h3>
                <ol class="install-list">
                    <li>اضغط على زر تنزيل التطبيق</li>
                    <li>انتظر حتى يكتمل التنزيل</li>
                    <li>افتح ملف APK</li>
                    <li>إذا ظهرت رسالة "السماح بالتثبيت من هذا المصدر"، قم بالموافقة مرة واحدة فقط</li>
                    <li>بعد انتهاء التثبيت، افتح التطبيق وسجل الدخول باستخدام حسابك</li>
                </ol>
            </div>

        </div>
    </div>

    <!-- JavaScript -->
    <script src="assets/js/main.js"></script>
</body>
</html>