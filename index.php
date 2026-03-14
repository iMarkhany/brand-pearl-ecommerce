<?php
// ENABLE ERRORS FOR DEBUGGING
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
include 'db.php';
// include 'protect.php'; 

// Filter Logic
$category = isset($_GET['cat']) ? $_GET['cat'] : 'All';
if ($category == 'All') { 
    $sql = "SELECT * FROM products ORDER BY id DESC"; 
} else { 
    $cat_clean = $conn->real_escape_string($category); 
    $sql = "SELECT * FROM products WHERE category = '$cat_clean' ORDER BY id DESC"; 
}
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Brand Pearl | Luxury Jewelry</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;600&family=Playfair+Display:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Manrope'; background-color: #fdfbf7; color: #1c1917; }
        .brand-font { font-family: 'Playfair Display', serif; }
        .filter-btn { padding: 0.5rem 1rem; border-radius: 999px; font-weight: 600; border: 1px solid #e7e5e4; transition: 0.3s; text-transform: uppercase; font-size: 0.75rem; white-space: nowrap; }
        .filter-btn:hover, .filter-btn.active { background: #1c1917; color: white; border-color: #1c1917; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        .btn-loading { opacity: 0.7; pointer-events: none; }
    </style>
</head>
<body class="flex flex-col min-h-screen">

    <nav class="bg-white/90 backdrop-blur-md border-b border-stone-100 sticky top-0 z-50">
        <div class="container mx-auto px-6 py-4 flex justify-between items-center">
            <a href="index.php" class="text-xl md:text-2xl font-bold tracking-widest brand-font">BRAND PEARL</a>
            <div class="flex gap-5 items-center">
                <a href="https://www.instagram.com/prand_pearl?igsh=MTk0OGZhN3E1bmV4eg==" target="_blank" class="text-stone-800 hover:text-[#bfa094] transition"><i class="fab fa-instagram text-xl"></i></a>
                
                <?php if(isset($_SESSION['user_id'])): ?>
                    <a href="profile.php" class="text-xs md:text-sm font-bold uppercase hover:text-[#bfa094] flex items-center gap-1">
                        Hi, <?php echo htmlspecialchars($_SESSION['user_name']); ?>
                    </a>
                    
                    <a href="logout.php" class="text-xs font-bold uppercase hover:text-red-500 flex items-center gap-1"><i class="fas fa-sign-out-alt"></i> Logout</a>
                <?php else: ?>
                    <a href="login.php" class="flex items-center gap-1 text-stone-800 hover:text-[#bfa094] transition font-bold text-xs uppercase"><i class="fas fa-user text-lg"></i> <span class="hidden md:inline">Login</span></a>
                <?php endif; ?>
                
                <a href="checkout.php" class="relative text-stone-800 hover:text-[#bfa094]">
                    <i class="fas fa-shopping-bag text-xl"></i>
                    <span id="cart-badge" class="absolute -top-2 -right-2 bg-[#bfa094] text-white text-[10px] font-bold px-1.5 py-0.5 rounded-full <?php echo (!isset($_SESSION['cart']) || count($_SESSION['cart']) == 0) ? 'hidden' : ''; ?>">
                        <?php echo isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0; ?>
                    </span>
                </a>
            </div>
        </div>
    </nav>

    <div class="relative h-[50vh] md:h-[60vh] flex items-center justify-center text-center text-white">
        <div class="absolute inset-0">
            <img src="images/bg.jpg" class="w-full h-full object-cover brightness-[0.7]">
        </div>
        <div class="relative z-10 p-6">
            <h1 class="text-4xl md:text-6xl font-bold mb-6 brand-font leading-tight">Elegance is an Attitude</h1>
            <button onclick="document.getElementById('shop').scrollIntoView({behavior: 'smooth'})" class="bg-white text-stone-900 px-6 py-3 md:px-8 md:py-3 font-bold uppercase tracking-widest hover:bg-[#bfa094] hover:text-white transition text-sm md:text-base">Shop Now</button>
        </div>
    </div>

    <div id="shop" class="container mx-auto px-4 md:px-6 py-12">
        <div class="flex overflow-x-auto gap-3 mb-8 pb-2 no-scrollbar md:justify-center">
            <?php 
                $cats = ['All', 'Necklace', 'Earrings', 'Bracelets', 'Bags'];
                foreach($cats as $c) {
                    $activeClass = ($category == $c) ? 'active' : 'bg-white text-stone-500';
                    $link = ($c == 'All') ? 'index.php#shop' : "index.php?cat=$c#shop";
                    echo "<a href='$link' class='filter-btn $activeClass flex-shrink-0'>$c</a>";
                }
            ?>
        </div>

        <?php if($result->num_rows > 0): ?>
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 md:gap-8">
                <?php while($row = $result->fetch_assoc()): ?>
                <div class="group flex flex-col h-full">
                    
                    <a href="product.php?id=<?php echo $row['id']; ?>" class="block relative aspect-[4/5] overflow-hidden rounded-lg bg-stone-100 mb-3">
                        <img src="<?php echo $row['image_url']; ?>" class="w-full h-full object-cover group-hover:scale-105 transition duration-700">
                        <?php if($row['tag']): ?>
                            <span class="absolute top-2 left-2 bg-white/90 text-[9px] md:text-[10px] uppercase font-bold px-2 py-1 tracking-widest rounded-sm"><?php echo htmlspecialchars($row['tag']); ?></span>
                        <?php endif; ?>
                    </a>
                    
                    <div class="flex-1">
                        <a href="product.php?id=<?php echo $row['id']; ?>">
                            <h3 class="text-sm md:text-lg font-bold brand-font text-stone-800 truncate"><?php echo htmlspecialchars($row['name']); ?></h3>
                        </a>
                        <div class="flex justify-between items-center mt-1 mb-3">
                            <span class="text-stone-500 text-sm"><?php echo number_format($row['price']); ?> EGP</span>
                        </div>
                    </div>

                    <div class="flex gap-2 mt-auto">
                        <button onclick="addToCart(this, <?php echo $row['id']; ?>, '<?php echo addslashes($row['name']); ?>', <?php echo $row['price']; ?>, '<?php echo $row['image_url']; ?>')" 
                                class="flex-1 py-2 border border-stone-300 text-stone-800 text-[10px] md:text-xs font-bold uppercase hover:bg-stone-50 transition rounded-sm">
                            Add Cart
                        </button>
                        <button onclick="buyNow(this, <?php echo $row['id']; ?>, '<?php echo addslashes($row['name']); ?>', <?php echo $row['price']; ?>, '<?php echo $row['image_url']; ?>')" 
                                class="flex-1 py-2 bg-[#1c1917] text-white text-[10px] md:text-xs font-bold uppercase hover:bg-[#bfa094] transition rounded-sm">
                            Buy Now
                        </button>
                    </div>

                </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="text-center py-20 text-stone-400 font-['Playfair_Display'] text-xl">No products found.</div>
        <?php endif; ?>
    </div>

    <footer class="bg-[#1c1917] text-white py-12 mt-auto text-center">
        <h2 class="text-xl md:text-2xl font-[Playfair_Display] font-bold mb-4">BRAND PEARL</h2>
        <p class="text-stone-400 text-sm">&copy; 2025 Brand Pearl. All Rights Reserved.</p>
        <div class="mt-4 flex justify-center gap-4">
            <a href="https://www.instagram.com/prand_pearl?igsh=MTk0OGZhN3E1bmV4eg==" target="_blank" class="text-white hover:text-[#bfa094]"><i class="fab fa-instagram text-2xl"></i></a>
        </div>
    </footer>

    <script>
        function addToCart(btn, id, name, price, image) {
            const originalText = btn.innerText;
            btn.innerText = "Adding...";
            btn.classList.add("btn-loading");
            const formData = new FormData();
            formData.append('product_id', id); formData.append('name', name); formData.append('price', price); formData.append('image', image);
            fetch('add_to_cart.php', { method: 'POST', body: formData })
            .then(response => response.json())
            .then(data => {
                if(data.status === 'success') {
                    document.getElementById('cart-badge').innerText = data.cart_count;
                    document.getElementById('cart-badge').classList.remove('hidden');
                    btn.innerText = "Added";
                    btn.style.backgroundColor = "#e7e5e4";
                    setTimeout(() => { btn.innerText = originalText; btn.classList.remove("btn-loading"); btn.style.backgroundColor = ""; }, 1500);
                }
            });
        }
        function buyNow(btn, id, name, price, image) {
            const originalText = btn.innerText;
            btn.innerText = "...";
            btn.classList.add("btn-loading");
            const formData = new FormData();
            formData.append('product_id', id); formData.append('name', name); formData.append('price', price); formData.append('image', image);
            fetch('add_to_cart.php', { method: 'POST', body: formData })
            .then(response => response.json())
            .then(data => { if(data.status === 'success') { window.location.href = 'checkout.php'; } });
        }
    </script>
</body>
</html>