<?php
session_start();
include 'db.php';

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }

$user_name = $_SESSION['user_name'];
$user_email = $_SESSION['user_email'];

// Fetch Orders for this user
$orders = $conn->query("SELECT * FROM orders WHERE customer_email = '$user_email' ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>My Account | Brand Pearl</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;600&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>body { font-family: 'Manrope', sans-serif; background-color: #fdfbf7; }</style>
</head>
<body class="text-[#1c1917]">

    <nav class="bg-white/90 backdrop-blur border-b border-stone-100 sticky top-0 z-50">
        <div class="container mx-auto px-6 py-4 flex justify-between items-center">
            <a href="index.php" class="text-xl font-bold tracking-widest font-['Playfair_Display']">BRAND PEARL</a>
            <div class="flex items-center gap-4 text-sm font-bold">
                <a href="index.php" class="hover:text-[#bfa094]">Shop</a>
                <a href="logout.php" class="text-red-500">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mx-auto px-6 py-12 max-w-4xl">
        
        <div class="mb-10">
            <h1 class="text-3xl font-['Playfair_Display'] font-bold mb-2">Hello, <?php echo htmlspecialchars($user_name); ?></h1>
            <p class="text-stone-500 text-sm">Welcome back to your personal hub.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            
            <div class="md:col-span-1">
                <div class="bg-white p-6 rounded-lg shadow-sm border border-stone-100">
                    <h2 class="font-bold uppercase text-xs tracking-widest mb-4 text-stone-400">Profile Details</h2>
                    <div class="mb-4">
                        <p class="text-xs text-stone-500 uppercase">Name</p>
                        <p class="font-bold"><?php echo htmlspecialchars($user_name); ?></p>
                    </div>
                    <div class="mb-4">
                        <p class="text-xs text-stone-500 uppercase">Email</p>
                        <p class="font-bold"><?php echo htmlspecialchars($user_email); ?></p>
                    </div>
                </div>
            </div>

            <div class="md:col-span-2">
                <h2 class="font-bold uppercase text-xs tracking-widest mb-4 text-stone-400">Order History</h2>
                
                <?php if ($orders->num_rows > 0): ?>
                    <div class="space-y-4">
                        <?php while($o = $orders->fetch_assoc()): ?>
                        <div class="bg-white p-6 rounded-lg shadow-sm border border-stone-100 flex flex-col gap-4">
                            
                            <div class="flex justify-between items-start border-b border-stone-100 pb-3">
                                <div>
                                    <span class="text-lg font-bold">Order #<?php echo $o['id']; ?></span>
                                    <div class="text-xs text-stone-500"><?php echo date('M d, Y', strtotime($o['order_date'])); ?></div>
                                </div>
                                <div class="text-right">
                                    <span class="inline-block px-2 py-1 rounded text-[10px] font-bold uppercase tracking-wide
                                        <?php echo ($o['status']=='Delivered'?'bg-green-100 text-green-700':($o['status']=='Shipped'?'bg-blue-100 text-blue-700':'bg-yellow-100 text-yellow-700')); ?>">
                                        <?php echo $o['status']; ?>
                                    </span>
                                </div>
                            </div>

                            <div class="space-y-2">
                                <?php 
                                    $oid = $o['id'];
                                    $items = $conn->query("SELECT * FROM order_items WHERE order_id = $oid");
                                    while($item = $items->fetch_assoc()):
                                ?>
                                <div class="flex justify-between text-sm">
                                    <span class="text-stone-600"><?php echo $item['quantity']; ?>x <?php echo $item['product_name']; ?></span>
                                    <span class="font-medium"><?php echo number_format($item['price'] * $item['quantity']); ?> EGP</span>
                                </div>
                                <?php endwhile; ?>
                            </div>

                            <div class="flex justify-between items-center pt-3 border-t border-stone-100">
                                <span class="text-xs text-stone-400 font-bold uppercase">Total Amount</span>
                                <span class="text-lg font-bold"><?php echo number_format($o['total_amount']); ?> EGP</span>
                            </div>

                        </div>
                        <?php endwhile; ?>
                    </div>
                <?php else: ?>
                    <div class="bg-white p-10 text-center rounded-lg border border-stone-100">
                        <i class="fas fa-shopping-bag text-4xl text-stone-200 mb-4"></i>
                        <p class="text-stone-500 mb-4">You haven't placed any orders yet.</p>
                        <a href="index.php" class="inline-block bg-[#1c1917] text-white px-6 py-2 rounded text-sm font-bold uppercase hover:bg-[#bfa094]">Start Shopping</a>
                    </div>
                <?php endif; ?>
            </div>

        </div>
    </div>

</body>
</html>