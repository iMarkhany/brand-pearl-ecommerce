<?php
session_start();
include 'db.php';
// include 'protect.php'; 

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$product = $conn->query("SELECT * FROM products WHERE id = $id")->fetch_assoc();

if (!$product) {
    echo "<div style='text-align:center; padding:50px;'>Product not found. <a href='index.php'>Go Home</a></div>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title><?php echo htmlspecialchars($product['name']); ?> | Brand Pearl</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;600&family=Playfair+Display:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Manrope'; background-color: #fdfbf7; color: #1c1917; }
        .brand-font { font-family: 'Playfair Display', serif; }
        .btn-loading { opacity: 0.7; pointer-events: none; }
        
        /* Lightbox Styles */
        #lightbox { transition: opacity 0.3s ease; }
        #lightbox.hidden { opacity: 0; pointer-events: none; }
        #lightbox:not(.hidden) { opacity: 1; pointer-events: auto; }
    </style>
</head>
<body>

    <div id="lightbox" class="fixed inset-0 z-[100] bg-black/90 hidden flex items-center justify-center p-4" onclick="closeLightbox()">
        <button class="absolute top-4 right-4 text-white text-4xl hover:text-gray-300">&times;</button>
        <img id="lightbox-img" src="" class="max-w-full max-h-full rounded shadow-2xl object-contain">
    </div>

    <nav class="bg-white/90 backdrop-blur-md border-b border-stone-100 sticky top-0 z-50">
        <div class="container mx-auto px-6 py-4 flex justify-between items-center">
            <a href="index.php" class="text-xl md:text-2xl font-bold tracking-widest brand-font">BRAND PEARL</a>
            <div class="flex gap-5 items-center">
                <a href="checkout.php" class="relative text-stone-800 hover:text-[#bfa094]">
                    <i class="fas fa-shopping-bag text-xl"></i>
                    <span id="cart-badge" class="absolute -top-2 -right-2 bg-[#bfa094] text-white text-[10px] font-bold px-1.5 py-0.5 rounded-full <?php echo (!isset($_SESSION['cart']) || count($_SESSION['cart']) == 0) ? 'hidden' : ''; ?>">
                        <?php echo isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0; ?>
                    </span>
                </a>
            </div>
        </div>
    </nav>

    <div class="container mx-auto px-6 py-12">
        <div class="flex flex-col md:flex-row gap-12">
            
            <div class="w-full md:w-1/2">
                <div class="cursor-zoom-in relative group" onclick="openLightbox('<?php echo $product['image_url']; ?>')">
                    <img src="<?php echo $product['image_url']; ?>" class="w-full rounded-lg shadow-sm border border-stone-100">
                    <div class="absolute inset-0 bg-black/0 group-hover:bg-black/5 transition flex items-center justify-center">
                        <i class="fas fa-search-plus text-white opacity-0 group-hover:opacity-100 text-3xl transition drop-shadow-md"></i>
                    </div>
                </div>

                <div class="grid grid-cols-4 gap-2 mt-2">
                    <?php if($product['image2']): ?>
                        <img src="<?php echo $product['image2']; ?>" class="w-full rounded border cursor-pointer hover:opacity-80 transition" onclick="openLightbox('<?php echo $product['image2']; ?>')">
                    <?php endif; ?>
                    <?php if($product['image3']): ?>
                        <img src="<?php echo $product['image3']; ?>" class="w-full rounded border cursor-pointer hover:opacity-80 transition" onclick="openLightbox('<?php echo $product['image3']; ?>')">
                    <?php endif; ?>
                    <?php if($product['image4']): ?>
                        <img src="<?php echo $product['image4']; ?>" class="w-full rounded border cursor-pointer hover:opacity-80 transition" onclick="openLightbox('<?php echo $product['image4']; ?>')">
                    <?php endif; ?>
                </div>
            </div>

            <div class="w-full md:w-1/2">
                <h1 class="text-3xl md:text-4xl font-bold brand-font mb-2"><?php echo htmlspecialchars($product['name']); ?></h1>
                <p class="text-2xl text-stone-600 mb-6"><?php echo number_format($product['price']); ?> EGP</p>
                
                <p class="text-stone-500 mb-8 leading-relaxed">
                    <?php echo nl2br(htmlspecialchars($product['description'])); ?>
                </p>

                <div class="flex gap-4 mb-8">
                    <button onclick="addToCart(this, <?php echo $product['id']; ?>, '<?php echo addslashes($product['name']); ?>', <?php echo $product['price']; ?>, '<?php echo $product['image_url']; ?>')" 
                            class="flex-1 py-4 border border-stone-800 text-stone-800 font-bold uppercase hover:bg-stone-50 transition tracking-widest">
                        Add to Cart
                    </button>
                    <button onclick="buyNow(this, <?php echo $product['id']; ?>, '<?php echo addslashes($product['name']); ?>', <?php echo $product['price']; ?>, '<?php echo $product['image_url']; ?>')" 
                            class="flex-1 py-4 bg-[#1c1917] text-white font-bold uppercase hover:bg-[#bfa094] transition tracking-widest">
                        Buy Now
                    </button>
                </div>

                <div class="border-t pt-6 space-y-2 text-sm text-stone-500">
                    <p><i class="fas fa-truck mr-2"></i> Fast Shipping to all of Egypt</p>
                    <p><i class="fas fa-undo mr-2"></i> Easy Returns & Exchanges</p>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white py-12 border-t border-stone-100">
        <div class="container mx-auto px-6">
            <h2 class="text-2xl font-bold brand-font mb-8 text-center">You May Also Like</h2>
            
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-8">
                <?php
                $others = $conn->query("SELECT * FROM products WHERE id != $id ORDER BY RAND() LIMIT 4");
                while($row = $others->fetch_assoc()):
                ?>
                <div class="group">
                    <a href="product.php?id=<?php echo $row['id']; ?>" class="block relative aspect-[4/5] overflow-hidden rounded bg-stone-100 mb-3">
                        <img src="<?php echo $row['image_url']; ?>" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    </a>
                    <a href="product.php?id=<?php echo $row['id']; ?>">
                        <h3 class="font-bold text-sm text-stone-800 truncate"><?php echo htmlspecialchars($row['name']); ?></h3>
                    </a>
                    <p class="text-xs text-stone-500"><?php echo number_format($row['price']); ?> EGP</p>
                </div>
                <?php endwhile; ?>
            </div>
        </div>
    </div>

    <footer class="bg-[#1c1917] text-white py-12 mt-auto text-center">
        <h2 class="text-xl md:text-2xl font-[Playfair_Display] font-bold mb-4">BRAND PEARL</h2>
        <div class="mt-4 flex justify-center gap-4">
            <a href="https://www.instagram.com/prand_pearl?igsh=MTk0OGZhN3E1bmV4eg==" target="_blank" class="text-white hover:text-[#bfa094]"><i class="fab fa-instagram text-2xl"></i></a>
        </div>
    </footer>

    <script>
        // LIGHTBOX LOGIC
        function openLightbox(src) {
            document.getElementById('lightbox-img').src = src;
            document.getElementById('lightbox').classList.remove('hidden');
            document.body.style.overflow = 'hidden'; // Stop background scrolling
        }

        function closeLightbox() {
            document.getElementById('lightbox').classList.add('hidden');
            document.body.style.overflow = 'auto'; // Restore scrolling
        }

        // AJAX ADD TO CART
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
        
        // AJAX BUY NOW
        function buyNow(btn, id, name, price, image) {
            const originalText = btn.innerText;
            btn.innerText = "Processing...";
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