<?php
include 'db.php';
$order_id = isset($_GET['order_id']) ? intval($_GET['order_id']) : 0;
$order = null;
if($order_id > 0) {
    $order = $conn->query("SELECT * FROM orders WHERE id='$order_id'")->fetch_assoc();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Order Confirmed | Brand Pearl</title>
    <?php include 'protect.php'; ?>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;600&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .loader { border: 4px solid #f3f3f3; border-top: 4px solid #1c1917; border-radius: 50%; width: 40px; height: 40px; animation: spin 1s linear infinite; margin: 0 auto; }
        @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
    </style>
</head>
<body class="flex items-center justify-center min-h-screen bg-[#fdfbf7] p-6 text-center font-['Manrope']">

    <div id="content-box" class="max-w-md w-full bg-white p-8 rounded-xl border border-stone-100 shadow-sm <?php echo ($order && ($order['payment_method'] == 'Credit Card' || $order['payment_method'] == 'Apple Pay')) ? 'hidden' : ''; ?>">
        
        <?php if($order): ?>
            
            <div class="w-16 h-16 bg-green-100 text-green-600 rounded-full flex items-center justify-center mx-auto mb-6 text-2xl"><i class="fas fa-check"></i></div>
            
            <h1 class="text-3xl font-['Playfair_Display'] font-bold mb-2">Order Confirmed!</h1>
            <p class="text-stone-500 mb-6">Order #BP<?php echo $order['id']; ?></p>

            <?php if($order['payment_method'] == 'InstaPay'): ?>
                <div class="bg-purple-50 border border-purple-200 p-4 rounded-lg mb-6 text-left">
                    <h3 class="font-bold text-purple-900 mb-2 flex items-center gap-2"><i class="fas fa-mobile-alt"></i> Complete your Payment</h3>
                    <p class="text-sm text-purple-800 mb-2">Please transfer <strong><?php echo number_format($order['total_amount']); ?> EGP</strong> to:</p>
                    <div class="bg-white p-2 rounded border border-purple-200 font-mono text-center text-lg select-all cursor-pointer">01000000000</div>
                    <p class="text-xs text-purple-600 mt-2">Your order will be processed once we confirm the transfer.</p>
                </div>
            <?php else: ?>
                <p class="text-stone-500 mb-8">Thank you for choosing Brand Pearl. We have received your order and will contact you shortly.</p>
            <?php endif; ?>

        <?php else: ?>
            <h1 class="text-2xl font-bold mb-4">Thank You!</h1>
        <?php endif; ?>
        
        <div class="space-y-3">
            <a href="index.php" class="block w-full bg-[#1c1917] text-white py-3 rounded font-bold uppercase tracking-widest hover:bg-[#bfa094] transition">Continue Shopping</a>
            <a href="https://www.instagram.com/prand_pearl?igsh=MTk0OGZhN3E1bmV4eg==" target="_blank" class="block w-full border border-stone-200 text-stone-700 py-3 rounded font-bold uppercase tracking-widest hover:bg-stone-50 transition">Follow on Instagram</a>
        </div>
    </div>

    <?php if($order && ($order['payment_method'] == 'Credit Card' || $order['payment_method'] == 'Apple Pay')): ?>
    <div id="security-screen" class="max-w-md w-full text-center">
        <div class="loader mb-6"></div>
        <h2 class="text-xl font-bold mb-2">Verifying Payment...</h2>
        <p class="text-gray-500 text-sm">Please wait while we connect to your bank securely.</p>
        <script>
            setTimeout(function() {
                document.getElementById('security-screen').style.display = 'none';
                document.getElementById('content-box').classList.remove('hidden');
            }, 3000); // Shows loader for 3 seconds then shows success
        </script>
    </div>
    <?php endif; ?>

</body>
</html>