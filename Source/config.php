<?php
require_once __DIR__ . '/vendor/autoload.php';

use Dotenv\Dotenv;

// Load .env file
$dotenv = Dotenv::createImmutable(__DIR__);
$dotenv->safeLoad();

// Configuration setup
define('STRIPE_PUBLISHABLE_KEY', $_ENV['STRIPE_PUBLISHABLE_KEY'] ?? '');
define('STRIPE_SECRET_KEY', $_ENV['STRIPE_SECRET_KEY'] ?? '');
define('STRIPE_LIVE_MODE', ($_ENV['STRIPE_LIVE_MODE'] === 'true'));

define('PRODUCT_NAME', $_ENV['PRODUCT_NAME'] ?? 'Sample Product');
define('PRODUCT_PRICE', $_ENV['PRODUCT_PRICE'] ?? 10.00); 
define('PRODUCT_CURRENCY', $_ENV['PRODUCT_CURRENCY'] ?? 'usd');

define('BASE_URL', rtrim($_ENV['BASE_URL'] ?? 'http://localhost', '/'));
define('SUCCESS_URL', BASE_URL . '/success.php');
define('CANCEL_URL', BASE_URL . '/cancel.php');

// Simple helper for price formatting
function formatPrice($price, $currency) {
    $symbols = [
        'usd' => '$',
        'inr' => '₹',
        'eur' => '€',
        'gbp' => '£'
    ];
    $symbol = $symbols[strtolower($currency)] ?? $currency;
    return $symbol . number_format($price, 2);
}
