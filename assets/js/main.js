/**
 * Rabet Download Website - Main Script
 * Vanilla JavaScript - لا توجد مكتبات خارجية
 */

(function () {
    'use strict';

    // ============================================================
    // تهيئة الصفحة
    // ============================================================
    document.addEventListener('DOMContentLoaded', function () {

        // تفعيل أزرار التنزيل
        initDownloadButton();

        // إضافة تأثيرات ظهور سلسة
        initRevealAnimations();

    });

    // ============================================================
    // زر التنزيل
    // ============================================================
    function initDownloadButton() {
        var downloadLink = document.getElementById('downloadLink');

        if (!downloadLink) return;

        downloadLink.addEventListener('click', function (e) {
            // تسجيل التنزيل (يمكن إضافة تحليلات لاحقاً)
            console.log('[Rabet] Download started:', this.href);
        });
    }

    // ============================================================
    // تأثيرات الظهور
    // ============================================================
    function initRevealAnimations() {
        var elements = document.querySelectorAll('.info-item, .install-box');

        elements.forEach(function (el, index) {
            el.style.opacity = '0';
            el.style.transform = 'translateY(12px)';
            el.style.transition = 'opacity 0.4s ease, transform 0.4s ease';

            setTimeout(function () {
                el.style.opacity = '1';
                el.style.transform = 'translateY(0)';
            }, 150 + (index * 80));
        });
    }

})();