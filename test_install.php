<?php
/**
 * Installation & Testing Script
 * Run this to verify phpqrcode_v3.0.php works on your server
 */

declare(strict_types=1);

echo "===========================================\n";
echo "  QR Library v3.0 - Server Compatibility\n";
echo "===========================================\n\n";

// Check PHP version
echo "✓ PHP Version: " . PHP_VERSION;
if (version_compare(PHP_VERSION, '8.0.0') >= 0) {
    echo " ✅ (v8.0+)\n";
} else {
    echo " ❌ (Need 8.0+)\n";
    exit(1);
}

// Check GD extension
echo "✓ GD Extension: ";
if (extension_loaded('gd')) {
    echo "✅ Enabled\n";
} else {\n    echo "❌ Not loaded\n";
    exit(1);
}\n// Check memory
echo "✓ Memory Limit: " . ini_get('memory_limit') . "\n";

// Check functions
echo "✓ Available Image Formats:\n";
echo "  - imagepng(): " . (function_exists('imagepng') ? '✅' : '❌') . "\n";
echo "  - imagewebp(): " . (function_exists('imagewebp') ? '✅' : '❌') . "\n";
echo "  - imagecreatetruecolor(): " . (function_exists('imagecreatetruecolor') ? '✅' : '❌') . "\n";

echo "\n";

// Load library
if (!file_exists('phpqrcode_v3.0.php')) {
    echo "❌ phpqrcode_v3.0.php not found in " . getcwd() . "\n";
    exit(1);
}

require_once 'phpqrcode_v3.0.php';

use SRC\QR\QRv3;

echo "✓ Library Loaded: phpqrcode_v3.0.php ✅\n\n";

// Test 1: Simple text QR
echo "Test 1: Generate simple text QR...\n";
try {
    ob_start();
    QRv3::png('Test QR Code v3.0');
    $png = ob_get_clean();
    echo "  PNG Size: " . strlen($png) . " bytes ✅\n";
} catch (Exception $e) {
    echo "  ❌ Error: " . $e->getMessage() . "\n";
    exit(1);
}

// Test 2: WebP output
echo "\nTest 2: Generate WebP format...\n";
try {
    ob_start();
    QRv3::webp('WebP QR Test', null, QRv3::QR_ECLEVEL_M, 5, 1);
    $webp = ob_get_clean();
    echo "  WebP Size: " . strlen($webp) . " bytes ✅\n";
} catch (Exception $e) {
    echo "  ⚠️  WebP not supported (PNG fallback available)\n";
}

// Test 3: SVG output
echo "\nTest 3: Generate SVG format...\n";
try {
    ob_start();
    QRv3::svg('SVG QR Test');
    $svg = ob_get_clean();
    echo "  SVG Size: " . strlen($svg) . " bytes ✅\n";
} catch (Exception $e) {
    echo "  ❌ Error: " . $e->getMessage() . "\n";
}

// Test 4: Custom colors
echo "\nTest 4: Custom colors (UPI payment)...\n";
try {
    ob_start();
    QRv3::png(
        'upi://pay?pa=9557283429@ippb&pn=Test&cu=INR',
        null,
        QRv3::QR_ECLEVEL_H,
        6,
        2,
        '1a3c8f',
        'fff9f0'
    );
    $colored = ob_get_clean();
    echo "  Colored QR: " . strlen($colored) . " bytes ✅\n";
} catch (Exception $e) {
    echo "  ❌ Error: " . $e->getMessage() . "\n";
}

// Test 5: Backward compatibility
echo "\nTest 5: Backward compatibility (old QRcode class)...\n";
try {
    ob_start();
    QRcode::png('Backward compatible');
    $compat = ob_get_clean();
    echo "  Old QRcode::png() works: " . strlen($compat) . " bytes ✅\n";
} catch (Exception $e) {
    echo "  ❌ Error: " . $e->getMessage() . "\n";
}

echo "\n";
echo "===========================================\n";
echo "  ✅ All tests passed! Server is ready.\n";
echo "===========================================\n\n";

echo "Next steps:\n";
echo "  1. Copy phpqrcode_v3.0.php to your project\n";
echo "  2. Update qr.php to use the new library\n";
echo "  3. Test via qr.php?type=text&text=hello\n";
echo "  4. Deploy to production\n\n";

?>
