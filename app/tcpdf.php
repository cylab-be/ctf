<?php

/*
|--------------------------------------------------------------------------
| TCPDF (v7) configuration
|--------------------------------------------------------------------------
|
| TCPDF 7 delegates to the tc-lib-pdf engine, which sandboxes file access
| and loads fonts from its own converted definitions. These constants
| must be defined before the TCPDF class is autoloaded.
|
| K_TCPDF_EXTERNAL_CONFIG makes the package skip its own
| config/tcpdf_config.php (it redefines constants unconditionally); every
| other constant falls back to the guarded defaults in
| tcpdf_autoconfig.php.
|
*/

if (!defined('K_TCPDF_EXTERNAL_CONFIG')) {
    define('K_TCPDF_EXTERNAL_CONFIG', true);
}

// The tc-lib-pdf font model does not bundle the Core14 definitions
// (helvetica, courier, ...); the application only uses DejaVu Sans.
if (!defined('PDF_FONT_NAME_MAIN')) {
    define('PDF_FONT_NAME_MAIN', 'dejavusans');
}

// Same value as the package's tcpdf_config.php (the autoconfig default differs).
if (!defined('PDF_IMAGE_SCALE_RATIO')) {
    define('PDF_IMAGE_SCALE_RATIO', 1.25);
}

if (!defined('K_PATH_FONTS')) {
    // Converted DejaVu Sans font definitions (see resources/pdf/fonts).
    define('K_PATH_FONTS', dirname(__DIR__) . '/resources/pdf/fonts/');
}

if (!defined('K_ALLOWED_PATHS')) {
    define('K_ALLOWED_PATHS', [
        // Certificate background image.
        dirname(__DIR__) . '/resources/certificate/',
    ]);
}
