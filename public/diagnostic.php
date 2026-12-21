<?php
// Emergency Diagnostic & Auto-Fix Tool for Hostinger (works from /public or root)
header('Content-Type: text/plain; charset=utf-8');

$root = file_exists(__DIR__ . '/vendor/autoload.php') ? __DIR__ : dirname(__DIR__);

echo "=== RISEO HOSTINGER DIAGNOSTIC & AUTO-FIX ===\n\n";

echo "1. Checking PHP Version & Paths...\n";
echo "PHP Version: " . PHP_VERSION . "\n";
echo "App Root: " . $root . "\n\n";

echo "2. Checking and Auto-Creating Storage Directories...\n";
$dirs = [
    $root . '/storage',
    $root . '/storage/framework',
    $root . '/storage/framework/views',
    $root . '/storage/framework/sessions',
    $root . '/storage/framework/cache',
    $root . '/storage/framework/cache/data',
    $root . '/storage/logs',
    $root . '/bootstrap/cache',
];

foreach ($dirs as $dir) {
    if (!is_dir($dir)) {
        $created = @mkdir($dir, 0775, true);
        echo "[CREATED] $dir: " . ($created ? 'SUCCESS' : 'FAILED (Check folder permissions)') . "\n";
    } else {
        $writable = is_writable($dir);
        echo "[EXISTS] $dir (Writable: " . ($writable ? 'YES' : 'NO - PLEASE FIX PERMISSIONS TO 755') . ")\n";
    }
}

echo "\n3. Checking Critical App Files...\n";
$criticalFiles = [
    $root . '/.env',
    $root . '/vendor/autoload.php',
    $root . '/bootstrap/app.php',
    $root . '/routes/web.php',
    $root . '/routes/admin.php',
    $root . '/app/Models/BlogPost.php',
    $root . '/app/Http/Controllers/Admin/BlogPostController.php',
    $root . '/app/Http/Controllers/Admin/ProfileController.php',
    $root . '/app/Http/Controllers/Admin/SettingController.php',
];

foreach ($criticalFiles as $f) {
    echo (file_exists($f) ? "[OK] " : "[MISSING] ") . basename($f) . " ($f)\n";
}

echo "\n4. Testing Laravel Bootstrap...\n";
try {
    require $root . '/vendor/autoload.php';
    $app = require_once $root . '/bootstrap/app.php';
    echo "[SUCCESS] Laravel bootstrapped successfully!\n";

    $kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
    $kernel->bootstrap();
    echo "[SUCCESS] Kernel bootstrapped successfully!\n";

    echo "\n5. Testing Database Connection...\n";
    \Illuminate\Support\Facades\DB::connection()->getPdo();
    echo "[SUCCESS] Database connected OK!\n";

} catch (\Throwable $e) {
    echo "\n[ERROR DETECTED]:\n";
    echo get_class($e) . ': ' . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . " (Line: " . $e->getLine() . ")\n\n";
    echo "Stack Trace:\n" . $e->getTraceAsString() . "\n";
}

echo "\n=== END DIAGNOSTIC ===\n";
