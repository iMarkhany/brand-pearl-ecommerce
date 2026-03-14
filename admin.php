<?php
// --- SECURITY & SETUP ---
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
session_start();
include 'db.php';

// LOGIN LOGIC
if (isset($_POST['login'])) {
    if ($_POST['username'] == 'admin' && $_POST['password'] == 'brandpearl123') {
        $_SESSION['admin_logged_in'] = true;
    } else { $error = "Incorrect credentials."; }
}
if (isset($_GET['logout'])) { session_destroy(); header("Location: admin.php"); exit(); }

// UPLOAD HELPER
function uploadFile($file) {
    if (isset($file['size']) && $file['size'] > 0) {
        $target = "images/" . time() . "_" . basename($file["name"]);
        if (move_uploaded_file($file["tmp_name"], $target)) return $target;
    }
    return false;
}

// --- ADMIN ACTIONS ---
if (isset($_SESSION['admin_logged_in'])) {
    
    // UPDATE ORDER STATUS
    if (isset($_POST['update_status'])) {
        $status = $_POST['status'];
        $oid = $_POST['order_id'];
        $conn->query("UPDATE orders SET status='$status' WHERE id='$oid'");
        header("Location: admin.php?tab=orders");
    }

    // DELETE ORDER
    if (isset($_GET['delete_order'])) {
        $oid = $_GET['delete_order'];
        $conn->query("DELETE FROM order_items WHERE order_id='$oid'"); // Delete items first
        $conn->query("DELETE FROM orders WHERE id='$oid'"); // Then order
        header("Location: admin.php?tab=orders");
    }

    // PRODUCT ACTIONS (Add/Update/Delete)
    if (isset($_POST['add_product']) || isset($_POST['update_product'])) {
        $name = $conn->real_escape_string($_POST['name']);
        $price = $conn->real_escape_string($_POST['price']);
        $cat = $conn->real_escape_string($_POST['category']);
        $desc = $conn->real_escape_string($_POST['description']);
        $tag = $conn->real_escape_string($_POST['tag']);
        
        // --- IMAGE HANDLING LOGIC (Delete OR Upload OR Keep) ---
        
        // Image 1
        if (isset($_POST['delete_img1'])) { $img1 = ""; } 
        else { $img1 = uploadFile($_FILES['img1']) ?: ($_POST['old_img1'] ?? ""); }

        // Image 2
        if (isset($_POST['delete_img2'])) { $img2 = ""; } 
        else { $img2 = uploadFile($_FILES['img2']) ?: ($_POST['old_img2'] ?? ""); }

        // Image 3
        if (isset($_POST['delete_img3'])) { $img3 = ""; } 
        else { $img3 = uploadFile($_FILES['img3']) ?: ($_POST['old_img3'] ?? ""); }

        // Image 4
        if (isset($_POST['delete_img4'])) { $img4 = ""; } 
        else { $img4 = uploadFile($_FILES['img4']) ?: ($_POST['old_img4'] ?? ""); }


        if(isset($_POST['add_product'])) {
            $conn->query("INSERT INTO products (name, price, category, image_url, image2, image3, image4, description, tag) VALUES ('$name', '$price', '$cat', '$img1', '$img2', '$img3', '$img4', '$desc', '$tag')");
        } else {
            $id = $_POST['id'];
            $conn->query("UPDATE products SET name='$name', price='$price', category='$cat', image_url='$img1', image2='$img2', image3='$img3', image4='$img4', description='$desc', tag='$tag' WHERE id='$id'");
        }
        header("Location: admin.php?tab=products");
    }
    if (isset($_GET['delete_id'])) {
        $conn->query("DELETE FROM products WHERE id='{$_GET['delete_id']}'");
        header("Location: admin.php?tab=products");
    }
}

// --- DATA FETCHING ---
$tab = isset($_GET['tab']) ? $_GET['tab'] : 'dashboard';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Admin Dashboard | Brand Pearl</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script> 
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Manrope', sans-serif; }
        .nav-active { background-color: #374151; color: #bfa094; border-right: 4px solid #bfa094; }
    </style>
</head>
<body class="bg-gray-100 min-h-screen">

<?php if (!isset($_SESSION['admin_logged_in'])): ?>
    <div class="flex h-screen items-center justify-center p-6 bg-gradient-to-br from-gray-200 to-gray-300">
        <form method="POST" class="bg-white p-10 rounded-2xl shadow-2xl w-full max-w-sm">
            <h2 class="text-3xl font-bold mb-8 text-center text-gray-800 tracking-tight">Admin Portal</h2>
            <?php if(isset($error)) echo "<div class='bg-red-50 text-red-500 p-3 rounded mb-4 text-center text-sm'>$error</div>"; ?>
            <div class="space-y-4">
                <input type="text" name="username" placeholder="Username" class="w-full border p-3 rounded-lg focus:ring-2 focus:ring-black outline-none" required>
                <input type="password" name="password" placeholder="Password" class="w-full border p-3 rounded-lg focus:ring-2 focus:ring-black outline-none" required>
                <button type="submit" name="login" class="w-full bg-black text-white py-3 rounded-lg font-bold hover:bg-gray-800 transition shadow-lg">Login</button>
            </div>
        </form>
    </div>
<?php else: ?>
    
    <div class="flex flex-col md:flex-row min-h-screen">
        
        <div class="w-full md:w-64 bg-[#1c1917] text-white flex flex-col shadow-xl z-10">
            <div class="p-8 text-2xl font-bold tracking-widest text-center border-b border-gray-800">BRAND PEARL</div>
            <nav class="flex-1 py-6 space-y-1">
                <a href="admin.php?tab=dashboard" class="flex items-center gap-3 px-6 py-4 hover:bg-gray-800 transition <?php echo $tab=='dashboard'?'nav-active':'text-gray-400'; ?>">
                    <i class="fas fa-chart-pie w-5"></i> Dashboard
                </a>
                <a href="admin.php?tab=orders" class="flex items-center gap-3 px-6 py-4 hover:bg-gray-800 transition <?php echo $tab=='orders'?'nav-active':'text-gray-400'; ?>">
                    <i class="fas fa-box-open w-5"></i> Orders
                </a>
                <a href="admin.php?tab=products" class="flex items-center gap-3 px-6 py-4 hover:bg-gray-800 transition <?php echo $tab=='products'?'nav-active':'text-gray-400'; ?>">
                    <i class="fas fa-tag w-5"></i> Products
                </a>
            </nav>
            <div class="p-4 border-t border-gray-800">
                <a href="index.php" target="_blank" class="block p-3 text-sm text-gray-400 hover:text-white mb-2"><i class="fas fa-external-link-alt mr-2"></i> View Website</a>
                <a href="admin.php?logout=true" class="block p-3 text-red-400 hover:text-red-300 text-sm font-bold"><i class="fas fa-sign-out-alt mr-2"></i> Logout</a>
            </div>
        </div>

        <div class="flex-1 p-6 md:p-10 overflow-y-auto">
            
            <?php if ($tab == 'dashboard'): 
                $total_sales = $conn->query("SELECT SUM(total_amount) as total FROM orders")->fetch_assoc()['total'] ?? 0;
                $total_orders = $conn->query("SELECT COUNT(id) as count FROM orders")->fetch_assoc()['count'] ?? 0;
                $avg_order = $total_orders > 0 ? ($total_sales / $total_orders) : 0;
                
                $chart_dates = [];
                $chart_revenue = [];
                $seven_days_ago = date('Y-m-d', strtotime('-7 days'));
                
                $chart_res = $conn->query("SELECT DATE(order_date) as date, SUM(total_amount) as total FROM orders WHERE order_date >= '$seven_days_ago' GROUP BY DATE(order_date) ORDER BY date ASC");
                if ($chart_res) {
                    while($row = $chart_res->fetch_assoc()) {
                        $chart_dates[] = date('M d', strtotime($row['date']));
                        $chart_revenue[] = $row['total'];
                    }
                }
                $top_products = $conn->query("SELECT product_name, COUNT(*) as qty, SUM(price) as rev FROM order_items GROUP BY product_name ORDER BY qty DESC LIMIT 5");
            ?>
                <div class="mb-8 flex justify-between items-center">
                    <h2 class="text-3xl font-bold text-gray-800">Business Overview</h2>
                    <span class="text-sm text-gray-500 bg-white px-3 py-1 rounded shadow-sm border"><?php echo date('F j, Y'); ?></span>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200 flex items-center justify-between">
                        <div><div class="text-gray-400 text-xs font-bold uppercase tracking-wider mb-1">Total Revenue</div><div class="text-3xl font-bold text-gray-900"><?php echo number_format($total_sales); ?><span class="text-sm text-gray-400 ml-1">EGP</span></div></div>
                        <div class="w-12 h-12 bg-green-50 text-green-600 rounded-full flex items-center justify-center text-xl"><i class="fas fa-dollar-sign"></i></div>
                    </div>
                    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200 flex items-center justify-between">
                        <div><div class="text-gray-400 text-xs font-bold uppercase tracking-wider mb-1">Total Orders</div><div class="text-3xl font-bold text-gray-900"><?php echo $total_orders; ?></div></div>
                        <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-full flex items-center justify-center text-xl"><i class="fas fa-shopping-bag"></i></div>
                    </div>
                    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200 flex items-center justify-between">
                        <div><div class="text-gray-400 text-xs font-bold uppercase tracking-wider mb-1">Avg. Order Value</div><div class="text-3xl font-bold text-gray-900"><?php echo number_format($avg_order); ?><span class="text-sm text-gray-400 ml-1">EGP</span></div></div>
                        <div class="w-12 h-12 bg-purple-50 text-purple-600 rounded-full flex items-center justify-center text-xl"><i class="fas fa-chart-line"></i></div>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <div class="lg:col-span-2 bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                        <h3 class="font-bold text-gray-800 mb-6">Revenue Analytics (Last 7 Days)</h3>
                        <?php if ($chart_res): ?><canvas id="salesChart" height="250"></canvas><?php else: ?><div class="text-red-500 text-sm">Please run the SQL command to add 'order_date' column.</div><?php endif; ?>
                    </div>
                    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                        <h3 class="font-bold text-gray-800 mb-6">Top Selling Products</h3>
                        <div class="space-y-4">
                            <?php if ($top_products && $top_products->num_rows > 0): ?>
                                <?php while($prod = $top_products->fetch_assoc()): ?>
                                <div class="flex items-center justify-between border-b border-gray-50 pb-3 last:border-0">
                                    <div><div class="font-bold text-sm text-gray-800"><?php echo htmlspecialchars($prod['product_name']); ?></div><div class="text-xs text-gray-500"><?php echo $prod['qty']; ?> units sold</div></div>
                                    <div class="font-bold text-sm text-green-600">+<?php echo number_format($prod['rev']); ?></div>
                                </div>
                                <?php endwhile; ?>
                            <?php else: ?><div class="text-gray-400 text-sm">No sales data yet.</div><?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php if ($chart_res): ?>
                <script>
                    const ctx = document.getElementById('salesChart').getContext('2d');
                    new Chart(ctx, { type: 'line', data: { labels: <?php echo json_encode($chart_dates); ?>, datasets: [{ label: 'Revenue (EGP)', data: <?php echo json_encode($chart_revenue); ?>, borderColor: '#1c1917', backgroundColor: 'rgba(28, 25, 23, 0.1)', tension: 0.4, fill: true }] }, options: { responsive: true, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true } } } });
                </script>
                <?php endif; ?>
            <?php endif; ?>

            <?php if ($tab == 'orders'): ?>
                <div class="mb-6 flex justify-between items-center">
                    <h2 class="text-3xl font-bold">Order Management</h2>
                    <input type="text" id="orderSearch" placeholder="Search customer..." class="border p-2 rounded text-sm w-64">
                </div>
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm" id="ordersTable">
                            <thead class="bg-gray-50 border-b text-gray-500 uppercase text-xs"><tr><th class="p-4">ID</th><th class="p-4">Customer Details</th><th class="p-4">Items</th><th class="p-4">Total</th><th class="p-4">Status</th><th class="p-4 text-right">Actions</th></tr></thead>
                            <tbody class="divide-y divide-gray-100">
                                <?php $res = $conn->query("SELECT * FROM orders ORDER BY id DESC"); while($o=$res->fetch_assoc()): ?>
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="p-4 font-bold text-gray-600">#<?php echo $o['id']; ?></td>
                                    <td class="p-4"><div class="font-bold text-gray-900 customer-name"><?php echo htmlspecialchars($o['customer_name']); ?></div><div class="text-xs text-gray-500"><?php echo htmlspecialchars($o['customer_phone']); ?></div><div class="text-xs text-gray-400 mt-1"><?php echo htmlspecialchars($o['customer_address']); ?></div></td>
                                    <td class="p-4 text-gray-600"><?php $items=$conn->query("SELECT * FROM order_items WHERE order_id={$o['id']}"); while($i=$items->fetch_assoc()) echo "<div class='text-xs'>• {$i['quantity']}x ".htmlspecialchars($i['product_name'])."</div>"; ?></td>
                                    <td class="p-4"><div class="font-bold"><?php echo number_format($o['total_amount']); ?> EGP</div><div class="text-xs text-gray-500 bg-gray-100 inline-block px-1 rounded"><?php echo $o['payment_method']; ?></div></td>
                                    <td class="p-4">
                                        <form method="POST" class="flex flex-col gap-2">
                                            <input type="hidden" name="order_id" value="<?php echo $o['id']; ?>">
                                            <select name="status" onchange="this.form.submit()" class="border rounded text-xs p-1 font-bold cursor-pointer <?php echo ($o['status']=='Pending'?'text-yellow-600 bg-yellow-50':($o['status']=='Shipped'?'text-blue-600 bg-blue-50':'text-green-600 bg-green-50')); ?>">
                                                <option value="Pending" <?php if(($o['status']??'')=='Pending') echo 'selected'; ?>>Pending</option>
                                                <option value="Shipped" <?php if(($o['status']??'')=='Shipped') echo 'selected'; ?>>Shipped</option>
                                                <option value="Delivered" <?php if(($o['status']??'')=='Delivered') echo 'selected'; ?>>Delivered</option>
                                            </select>
                                            <input type="hidden" name="update_status" value="1">
                                        </form>
                                    </td>
                                    <td class="p-4 text-right">
                                        <button onclick="printInvoice(<?php echo htmlspecialchars(json_encode($o)); ?>)" class="text-gray-500 hover:text-black mr-3" title="Print"><i class="fas fa-print"></i></button>
                                        <a href="admin.php?tab=orders&delete_order=<?php echo $o['id']; ?>" onclick="return confirm('Delete this order?')" class="text-red-400 hover:text-red-600"><i class="fas fa-trash"></i></a>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <script>
                    document.getElementById('orderSearch').addEventListener('keyup', function() {
                        let filter = this.value.toUpperCase();
                        let rows = document.querySelector("#ordersTable tbody").rows;
                        for (let i = 0; i < rows.length; i++) {
                            let name = rows[i].querySelector(".customer-name").textContent;
                            if (name.toUpperCase().indexOf(filter) > -1) { rows[i].style.display = ""; } else { rows[i].style.display = "none"; }
                        }
                    });
                    function printInvoice(order) {
                        let w = window.open('', 'PRINT', 'height=600,width=800');
                        w.document.write('<html><head><title>Invoice #'+order.id+'</title><style>body{font-family:sans-serif; padding:20px;} .header{text-align:center; margin-bottom:40px;} table{width:100%; border-collapse:collapse; margin-top:20px;} th,td{border:1px solid #ddd; padding:10px; text-align:left;}</style></head><body><div class="header"><h1>BRAND PEARL</h1><p>Invoice #BP'+order.id+'</p></div><p><strong>Customer:</strong> '+order.customer_name+'</p><p><strong>Phone:</strong> '+order.customer_phone+'</p><p><strong>Address:</strong> '+order.customer_address+'</p><table><thead><tr><th>Total</th><th>Payment</th><th>Date</th></tr></thead><tbody><tr><td>'+order.total_amount+' EGP</td><td>'+order.payment_method+'</td><td>'+(order.order_date || 'N/A')+'</td></tr></tbody></table><br><button onclick="window.print()">Print Now</button></body></html>');
                        w.document.close(); w.focus(); 
                    }
                </script>
            <?php endif; ?>

            <?php if ($tab == 'products'): 
                $edit_mode = isset($_GET['edit_id']);
                $edit_id = $edit_mode ? intval($_GET['edit_id']) : 0;
                $p = null;
                if ($edit_mode) { $res = $conn->query("SELECT * FROM products WHERE id='$edit_id'"); if ($res) $p = $res->fetch_assoc(); }
            ?>
                <div class="flex flex-col xl:flex-row gap-8">
                    <div class="w-full xl:w-1/3 bg-white p-6 rounded-xl shadow-sm border border-gray-200 h-fit">
                        <h3 class="font-bold mb-4 text-lg border-b pb-2"><?php echo $edit_mode ? 'Edit Product' : 'Add New Product'; ?></h3>
                        <form method="POST" enctype="multipart/form-data">
                            <?php if($edit_mode && $p): ?>
                                <input type="hidden" name="id" value="<?php echo $p['id']; ?>">
                                <input type="hidden" name="old_img1" value="<?php echo $p['image_url']; ?>">
                                <input type="hidden" name="old_img2" value="<?php echo $p['image2']; ?>">
                                <input type="hidden" name="old_img3" value="<?php echo $p['image3']; ?>">
                                <input type="hidden" name="old_img4" value="<?php echo $p['image4']; ?>">
                            <?php endif; ?>
                            <input type="text" name="name" placeholder="Name" required class="border p-2 rounded w-full mb-2" value="<?php echo ($edit_mode && $p)?$p['name']:''; ?>">
                            <input type="number" name="price" placeholder="Price" required class="border p-2 rounded w-full mb-2" value="<?php echo ($edit_mode && $p)?$p['price']:''; ?>">
                            <select name="category" class="w-full border p-2 rounded mb-2">
                                <?php foreach(['Necklace','Earrings','Bracelets','Bags'] as $c) echo "<option value='$c' ".($edit_mode && $p && $p['category']==$c?'selected':'').">$c</option>"; ?>
                            </select>
                            
                            <div class="bg-gray-50 p-3 rounded mb-3 border border-gray-200">
                                <label class="block text-xs font-bold text-gray-500 mb-2">Images (Max 4)</label>
                                
                                <div class="mb-3">
                                    <div class="flex justify-between items-center mb-1">
                                        <label class="text-[10px] uppercase font-bold text-gray-400">Main Image</label>
                                        <?php if($edit_mode && !empty($p['image_url'])): ?>
                                            <label class="flex items-center gap-1 text-[10px] text-red-500 cursor-pointer hover:underline"><input type="checkbox" name="delete_img1" value="1"> Delete</label>
                                        <?php endif; ?>
                                    </div>
                                    <?php if($edit_mode && !empty($p['image_url'])): ?>
                                        <img src="<?php echo $p['image_url']; ?>" class="w-10 h-10 object-cover border rounded mb-1">
                                    <?php endif; ?>
                                    <input type="file" name="img1" class="w-full text-xs">
                                </div>

                                <div class="mb-3">
                                    <div class="flex justify-between items-center mb-1">
                                        <label class="text-[10px] uppercase font-bold text-gray-400">Image 2</label>
                                        <?php if($edit_mode && !empty($p['image2'])): ?>
                                            <label class="flex items-center gap-1 text-[10px] text-red-500 cursor-pointer hover:underline"><input type="checkbox" name="delete_img2" value="1"> Delete</label>
                                        <?php endif; ?>
                                    </div>
                                    <?php if($edit_mode && !empty($p['image2'])): ?>
                                        <img src="<?php echo $p['image2']; ?>" class="w-10 h-10 object-cover border rounded mb-1">
                                    <?php endif; ?>
                                    <input type="file" name="img2" class="w-full text-xs">
                                </div>

                                <div class="mb-3">
                                    <div class="flex justify-between items-center mb-1">
                                        <label class="text-[10px] uppercase font-bold text-gray-400">Image 3</label>
                                        <?php if($edit_mode && !empty($p['image3'])): ?>
                                            <label class="flex items-center gap-1 text-[10px] text-red-500 cursor-pointer hover:underline"><input type="checkbox" name="delete_img3" value="1"> Delete</label>
                                        <?php endif; ?>
                                    </div>
                                    <?php if($edit_mode && !empty($p['image3'])): ?>
                                        <img src="<?php echo $p['image3']; ?>" class="w-10 h-10 object-cover border rounded mb-1">
                                    <?php endif; ?>
                                    <input type="file" name="img3" class="w-full text-xs">
                                </div>

                                <div class="mb-3">
                                    <div class="flex justify-between items-center mb-1">
                                        <label class="text-[10px] uppercase font-bold text-gray-400">Image 4</label>
                                        <?php if($edit_mode && !empty($p['image4'])): ?>
                                            <label class="flex items-center gap-1 text-[10px] text-red-500 cursor-pointer hover:underline"><input type="checkbox" name="delete_img4" value="1"> Delete</label>
                                        <?php endif; ?>
                                    </div>
                                    <?php if($edit_mode && !empty($p['image4'])): ?>
                                        <img src="<?php echo $p['image4']; ?>" class="w-10 h-10 object-cover border rounded mb-1">
                                    <?php endif; ?>
                                    <input type="file" name="img4" class="w-full text-xs">
                                </div>
                            </div>

                            <input type="text" name="tag" placeholder="Tag (e.g. Best Seller)" class="w-full border p-2 mb-2 rounded" value="<?php echo ($edit_mode && $p)?$p['tag']:''; ?>">
                            <textarea name="description" placeholder="Description" class="w-full border p-2 mb-4 rounded h-20"><?php echo ($edit_mode && $p)?$p['description']:''; ?></textarea>
                            <button type="submit" name="<?php echo $edit_mode?'update_product':'add_product'; ?>" class="w-full bg-black text-white py-2 rounded font-bold">Save</button>
                            <?php if($edit_mode): ?><a href="admin.php?tab=products" class="block text-center mt-2 text-xs text-gray-500">Cancel</a><?php endif; ?>
                        </form>
                    </div>
                    <div class="w-full xl:w-2/3 bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                        <table class="w-full text-left text-sm">
                            <thead class="bg-gray-50 border-b"><tr><th class="p-3">Product</th><th class="p-3">Price</th><th class="p-3">Action</th></tr></thead>
                            <tbody>
                                <?php $res = $conn->query("SELECT * FROM products ORDER BY id DESC"); while($row=$res->fetch_assoc()): ?>
                                <tr class="hover:bg-gray-50 border-b">
                                    <td class="p-3 flex items-center gap-3"><img src="<?php echo $row['image_url']; ?>" class="w-8 h-8 rounded object-cover"><?php echo htmlspecialchars($row['name']); ?></td>
                                    <td class="p-3"><?php echo number_format($row['price']); ?></td>
                                    <td class="p-3"><a href="admin.php?tab=products&edit_id=<?php echo $row['id']; ?>" class="text-blue-600 mr-2">Edit</a><a href="admin.php?tab=products&delete_id=<?php echo $row['id']; ?>" class="text-red-500">Delete</a></td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php endif; ?>

        </div>
    </div>
<?php endif; ?>
</body>
</html>