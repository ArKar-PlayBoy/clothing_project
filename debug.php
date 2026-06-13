<?php
// Diagnostic file - DELETE THIS AFTER DEBUGGING
echo "<h1>Server Diagnostics</h1>";

// 1. PHP Version
echo "<h2>1. PHP Version</h2>";
echo "<p>PHP Version: <strong>" . phpversion() . "</strong></p>";
echo "<p>Laravel 12 requires PHP 8.2+</p>";
if (version_compare(phpversion(), '8.2.0', '>=')) {
    echo "<p style='color:green'>✅ PHP version is OK</p>";
} else {
    echo "<p style='color:red'>❌ PHP version is TOO OLD! Need 8.2+</p>";
}

// 2. Required Extensions
echo "<h2>2. PHP Extensions</h2>";
$required = ['openssl', 'pdo', 'pdo_mysql', 'mbstring', 'tokenizer', 'xml', 'ctype', 'json', 'bcmath', 'fileinfo', 'curl'];
foreach ($required as $ext) {
    $loaded = extension_loaded($ext);
    echo "<p>" . ($loaded ? "✅" : "❌") . " $ext: " . ($loaded ? "Loaded" : "MISSING") . "</p>";
}

// 3. File/Directory Check
echo "<h2>3. File & Directory Check</h2>";
$paths = [
    'vendor/autoload.php',
    'bootstrap/app.php',
    'routes/web.php',
    'storage/framework/sessions',
    'storage/framework/cache',
    'storage/framework/views',
    'storage/logs',
    '.env',
    'config/app.php',
];
foreach ($paths as $path) {
    $full = __DIR__ . '/' . $path;
    $exists = file_exists($full);
    $writable = is_writable($full);
    echo "<p>" . ($exists ? "✅" : "❌") . " $path: " . ($exists ? "Exists" : "MISSING");
    if ($exists) {
        echo " | " . ($writable ? "Writable" : "NOT Writable");
    }
    echo "</p>";
}

// 4. Try loading Laravel
echo "<h2>4. Laravel Boot Test</h2>";
try {
    if (!file_exists(__DIR__.'/vendor/autoload.php')) {
        echo "<p style='color:red'>❌ vendor/autoload.php not found! Did you upload the vendor folder?</p>";
    } else {
        require __DIR__.'/vendor/autoload.php';
        echo "<p style='color:green'>✅ Autoloader loaded successfully</p>";
        
        try {
            $app = require_once __DIR__.'/bootstrap/app.php';
            echo "<p style='color:green'>✅ Bootstrap loaded successfully</p>";
        } catch (Throwable $e) {
            echo "<p style='color:red'>❌ Bootstrap error: " . $e->getMessage() . "</p>";
            echo "<p>File: " . $e->getFile() . " Line: " . $e->getLine() . "</p>";
        }
    }
} catch (Throwable $e) {
    echo "<p style='color:red'>❌ Autoload error: " . $e->getMessage() . "</p>";
    echo "<p>File: " . $e->getFile() . " Line: " . $e->getLine() . "</p>";
}

// 5. Server info
echo "<h2>5. Server Info</h2>";
echo "<p>Document Root: " . ($_SERVER['DOCUMENT_ROOT'] ?? 'unknown') . "</p>";
echo "<p>Script Filename: " . ($_SERVER['SCRIPT_FILENAME'] ?? 'unknown') . "</p>";
echo "<p>__DIR__: " . __DIR__ . "</p>";
