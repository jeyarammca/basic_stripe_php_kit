<?php
require_once 'config.php';

// Check if Stripe keys are set
if (empty(STRIPE_SECRET_KEY)) {
    die("Stripe Secret Key is missing! Please configure it in your .env file.");
}

\Stripe\Stripe::setApiKey(STRIPE_SECRET_KEY);

header('Content-Type: application/json');

try {
    // Convert price to cents for Stripe
    $unit_amount = PRODUCT_PRICE * 100;

    // Create a Checkout Session
    $checkout_session = \Stripe\Checkout\Session::create([
        'payment_method_types' => ['card'],
        'line_items' => [[
            'price_data' => [
                'currency' => PRODUCT_CURRENCY,
                'product_data' => [
                    'name' => PRODUCT_NAME,
                ],
                'unit_amount' => $unit_amount,
            ],
            'quantity' => 1,
        ]],
        'mode' => 'payment',
        'success_url' => SUCCESS_URL,
        'cancel_url' => CANCEL_URL,
    ]);

    // Redirect to the Checkout URL
    header("HTTP/1.1 303 See Other");
    header("Location: " . $checkout_session->url);
} catch (Error $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
} catch (\Stripe\Exception\ApiErrorException $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
