<?php
session_start();
include 'db.php';

// 1. Get Order ID
$order_id = isset($_GET['order_id']) ? intval($_GET['order_id']) : 0;
if ($order_id === 0) { header("Location: index.php"); exit(); }

// 2. Fetch Order Data (Simulated for this template)
$res = $conn->query("SELECT * FROM orders WHERE id = $order_id");
if ($res->num_rows == 0) { die("Order not found."); }
$order = $res->fetch_assoc();

// --- PAYMOB INTEGRATION SECTION ---
// YOU MUST FILL THESE IN FROM YOUR PAYMOB DASHBOARD
$api_key = "ENTER_YOUR_API_KEY_HERE";
$integration_id = "ENTER_INTEGRATION_ID_HERE";
$iframe_id = "ENTER_IFRAME_ID_HERE";

// Check if keys are set (Safety check for the user)
if ($api_key == "ENTER_YOUR_API_KEY_HERE") {
    // If user hasn't set keys yet, show a simulation screen
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <title>Payment | Brand Pearl</title>
        <script src="https://cdn.tailwindcss.com"></script>
    </head>
    <body class="flex flex-col items-center justify-center min-h-screen bg-gray-50 text-center p-6">
        <div class="max-w-md bg-white p-8 rounded-lg shadow-xl">
            <div class="mb-4 text-green-500 text-5xl"><i class="fas fa-spinner fa-spin"></i></div>
            <h1 class="text-2xl font-bold mb-2">Redirecting to Payment...</h1>
            <p class="text-gray-500 mb-6">You would now be redirected to the secure Paymob payment page.</p>
            <p class="text-xs text-red-400 bg-red-50 p-2 rounded mb-6">
               
            </p>
            <a href="thank_you.php?order_id=<?php echo $order_id; ?>" class="bg-black text-white px-6 py-3 rounded font-bold hover:bg-gray-800">Simulate Successful Payment</a>
        </div>
    </body>
    </html>
    <?php
    exit();
}

// --- ACTUAL PAYMOB LOGIC (Uncomment when keys are ready) ---
/*
// 1. Auth Request
$request = [ 'api_key' => $api_key ];
$curl = curl_init('https://accept.paymob.com/api/auth/tokens');
curl_setopt($curl, CURLOPT_POST, true);
curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($request));
curl_setopt($curl, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
$response = json_decode(curl_exec($curl));
curl_close($curl);
$token = $response->token;

// 2. Order Registration
$request = [
    'auth_token' => $token,
    'delivery_needed' => 'false',
    'amount_cents' => $order['total_amount'] * 100,
    'currency' => 'EGP',
    'items' => [] // Add items if needed
];
$curl = curl_init('https://accept.paymob.com/api/ecommerce/orders');
curl_setopt($curl, CURLOPT_POST, true);
curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($request));
curl_setopt($curl, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
$response = json_decode(curl_exec($curl));
curl_close($curl);
$paymob_order_id = $response->id;

// 3. Payment Key
$request = [
    'auth_token' => $token,
    'amount_cents' => $order['total_amount'] * 100,
    'expiration' => 3600,
    'order_id' => $paymob_order_id,
    'billing_data' => [
        'apartment' => 'NA', 'email' => 'NA', 'floor' => 'NA', 
        'first_name' => $order['customer_name'], 'street' => 'NA', 'building' => 'NA', 
        'phone_number' => $order['customer_phone'] ?? '01000000000', 
        'shipping_method' => 'NA', 'postal_code' => 'NA', 'city' => 'NA', 
        'country' => 'NA', 'last_name' => 'NA', 'state' => 'NA'
    ],
    'currency' => 'EGP',
    'integration_id' => $integration_id
];
$curl = curl_init('https://accept.paymob.com/api/acceptance/payment_keys');
curl_setopt($curl, CURLOPT_POST, true);
curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($request));
curl_setopt($curl, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
$response = json_decode(curl_exec($curl));
curl_close($curl);
$payment_key = $response->token;

// 4. Redirect
header("Location: https://accept.paymob.com/api/acceptance/iframes/$iframe_id?payment_token=$payment_key");
exit();
*/
?>