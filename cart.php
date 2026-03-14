<?php
// Prevent Back Button caching
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

session_start();
if (!isset($_SESSION['cart'])) { $_SESSION['cart'] = []; }

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add_to_cart']) || isset($_POST['buy_now'])) {
        $product = [
            'id' => $_POST['product_id'],
            'name' => $_POST['product_name'],
            'price' => $_POST['product_price'],
            'image' => $_POST['product_image'],
            'quantity' => 1
        ];

        $found = false;
        foreach ($_SESSION['cart'] as &$item) {
            if ($item['id'] == $product['id']) {
                $item['quantity']++;
                $found = true;
                break;
            }
        }
        if (!$found) { $_SESSION['cart'][] = $product; }

        if (isset($_POST['buy_now'])) {
            header("Location: checkout.php");
        } else {
            header("Location: " . $_SERVER['HTTP_REFERER']); 
        }
        exit();
    }
    
    if (isset($_POST['remove_id'])) {
        foreach ($_SESSION['cart'] as $key => $item) {
            if ($item['id'] == $_POST['remove_id']) {
                unset($_SESSION['cart'][$key]);
                break;
            }
        }
        $_SESSION['cart'] = array_values($_SESSION['cart']);
        header("Location: cart.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Your Cart | Brand Pearl</title>
    <?php include 'protect.php'; ?>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;600&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-[#fdfbf7] font-['Manrope']">

    <nav class="bg-white border-b border-stone-200 px-6 py-4 flex justify-between items-center sticky top-0 z-50">
        <a href="index.php" class="text-xl md:text-2xl font-bold font-['Playfair_Display']">BRAND PEARL</a>
        <a href="index.php" class="text-xs md:text-sm font-bold uppercase tracking-widest text-stone-500 hover:text-[#bfa094]">Continue Shopping</a>
    </nav>

    <div class="max-w-4xl mx-auto px-4 md:px-6 py-8 md:py-12">
        <h1 class="text-3xl md:text-4xl font-bold font-['Playfair_Display'] mb-8">Shopping Cart</h1>

        <?php if (empty($_SESSION['cart'])): ?>
            <div class="text-center py-20 bg-white rounded-xl border border-stone-100">
                <p class="text-stone-400 mb-4">Your cart is empty.</p>
                <a href="index.php" class="text-[#bfa094] font-bold uppercase tracking-widest border-b border-[#bfa094]">Start Shopping</a>
            </div>
        <?php else: ?>
            <div class="bg-white rounded-xl shadow-sm border border-stone-100 overflow-hidden">
                <?php 
                $total = 0;
                foreach ($_SESSION['cart'] as $item): 
                    $total += $item['price'] * $item['quantity'];
                ?>
                <div class="flex items-center gap-4 p-4 border-b border-stone-100">
                    <img src="<?php echo $item['image']; ?>" class="w-16 h-16 md:w-20 md:h-20 object-cover rounded">
                    <div class="flex-1">
                        <h3 class="font-bold font-['Playfair_Display'] text-sm md:text-lg"><?php echo htmlspecialchars($item['name']); ?></h3>
                        <p class="text-stone-500 text-sm"><?php echo number_format($item['price']); ?> EGP</p>
                    </div>
                    <div class="flex items-center gap-4 md:gap-6">
                        <span class="font-bold text-sm">x<?php echo $item['quantity']; ?></span>
                        <form method="POST">
                            <input type="hidden" name="remove_id" value="<?php echo $item['id']; ?>">
                            <button type="submit" class="text-red-400 hover:text-red-600"><i class="fas fa-trash"></i></button>
                        </form>
                    </div>
                </div>
                <?php endforeach; ?>
                
                <div class="p-6 bg-stone-50 flex flex-col md:flex-row justify-between items-center gap-4">
                    <div class="text-xl">Total: <span class="font-bold font-mono"><?php echo number_format($total); ?> EGP</span></div>
                    <a href="checkout.php" class="bg-[#1c1917] text-white px-8 py-3 rounded font-bold uppercase tracking-widest hover:bg-[#bfa094] transition w-full md:w-auto text-center">Proceed to Checkout</a>
                </div>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>