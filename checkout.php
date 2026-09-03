<?php
require_once __DIR__ . '/dotenv.php';

header('Content-Type: application/json');

// Check if cart data is sent
$data = json_decode(file_get_contents('php://input'), true);

if (!$data || empty($data['items'])) {
    echo json_encode(['error' => 'Cart is empty or invalid data.']);
    exit;
}

$stripeSecretKey = getenv('STRIPE_SECRET_KEY');

if (!$stripeSecretKey || $stripeSecretKey === 'sk_test_...') {
    echo json_encode(['error' => 'Stripe Secret Key is not configured in .env']);
    exit;
}

$line_items = [];
foreach ($data['items'] as $item) {
    // Stripe expects amount in paise/cents
    $amount_in_paise = (int)($item['price'] * 100);
    
    $line_items[] = [
        'price_data' => [
            'currency' => 'inr',
            'product_data' => [
                'name' => $item['name']
            ],
            'unit_amount' => $amount_in_paise,
        ],
        'quantity' => $item['quantity'],
    ];
}

// Prepare Data for Stripe API Checkout Session
$postData = [
    'payment_method_types' => ['card'],
    'mode' => 'payment',
    'success_url' => 'http://localhost/hospital/success.php',
    'cancel_url' => 'http://localhost/hospital/cart.html',
    'line_items' => $line_items
];

// PHP http_build_query naturally formats this correctly for Stripe (x-www-form-urlencoded)
$postFields = http_build_query($postData);

// Initialize cURL
$ch = curl_init('https://api.stripe.com/v1/checkout/sessions');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $postFields);
curl_setopt($ch, CURLOPT_USERPWD, $stripeSecretKey . ':');
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/x-www-form-urlencoded'
]);

$response = curl_exec($ch);
$err = curl_error($ch);
curl_close($ch);

if ($err) {
    echo json_encode(['error' => 'cURL Error: ' . $err]);
    exit;
}

$responseData = json_decode($response, true);

if (isset($responseData['error'])) {
    echo json_encode(['error' => $responseData['error']['message']]);
} else if (isset($responseData['url'])) {
    // Return the checkout URL to redirect the client
    echo json_encode(['url' => $responseData['url']]);
} else {
    echo json_encode(['error' => 'Failed to create checkout session.']);
}
?>
