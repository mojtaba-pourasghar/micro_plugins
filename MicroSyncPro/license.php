<?php
/**
 * License check (RTL-Theme). THIS FILE IS SENT FOR PROTECTION.
 *
 * Runs the RTL-Theme license verification and, only when the license is active, unlocks Micro Sync Pro.
 * Without an active license the plugin stays inactive and shows an admin notice.
 *
 * @package MicroStudio\MicroSyncPro
 */

defined( 'ABSPATH' ) || exit;

// phpcs:disable

// --------------------------------------------------------------------------------------------------- Start RTL License

$rtlLicenseClassName = 'RTL_License_4b8bfd99e03b418c';

if (
    class_exists($rtlLicenseClassName, false)
    && method_exists($rtlLicenseClassName, 'isActive')
) {
    try {
        $rtlLicenseReflection = new \ReflectionClass($rtlLicenseClassName);
        $rtlLicenseFilePath   = $rtlLicenseReflection->getFileName();

        if (is_string($rtlLicenseFilePath) && is_file($rtlLicenseFilePath)) {
            $rtlLicenseFileHash = @sha1_file($rtlLicenseFilePath);

            if (
                is_string($rtlLicenseFileHash)
                && hash_equals('560a025455538bf1717e7efd191aeefdf8cfb6d9', $rtlLicenseFileHash)
            ) {
                $rtlLicenseClass = new $rtlLicenseClassName();

                if ($rtlLicenseClass->{'isActive'}() === true) {
                    // لایسنس فعال است؛ کد امکانات لایسنس‌دار را اینجا قرار دهید.
                    \MicroStudio\MicroSyncPro\Plugin::instance()->unlock( 'c1eda7fd0e9dc36d14caffefff8a6aa2da684989' );
                }
            }
        }
    } catch (\ReflectionException $e) {
        // بررسی لایسنس ناموفق بود.
    }
}

// ----------------------------------------------------------------------------------------------------- End RTL License

// phpcs:enable
