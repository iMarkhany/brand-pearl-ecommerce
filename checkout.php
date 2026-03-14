<?php
// --- SECURITY HEADERS ---
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

session_start();
include 'db.php';
// include 'protect.php'; 

// CONFIGURATION
$shipping_cost = 50.00;
$subtotal = 0;
$cart_items = [];
$error = "";
$governorates = ['Cairo','Giza','Alexandria','Dakahlia','Red Sea','Beheira','Fayoum','Gharbiya','Ismailia','Menofia','Minya','Qaliubiya','New Valley','Suez','Aswan','Assiut','Beni Suef','Port Said','Damietta','Sharkia','South Sinai','Kafr Al Sheikh','Matrouh','Luxor','Qena','North Sinai','Sohag'];

// --- TELEGRAM CONFIG (OPTIONAL) ---
$tg_token = "YOUR_TOKEN"; 
$tg_chat_id = "YOUR_ID"; 

// --- REMOVE ITEM LOGIC ---
if (isset($_GET['remove_id'])) {
    $remove_id = $_GET['remove_id'];
    foreach ($_SESSION['cart'] as $key => $item) {
        if ($item['id'] == $remove_id) { unset($_SESSION['cart'][$key]); break; }
    }
    $_SESSION['cart'] = array_values($_SESSION['cart']);
    header("Location: checkout.php"); exit();
}

// --- PRE-FILL DATA ---
$pf_email = ""; $pf_fname = ""; $pf_lname = "";
if (isset($_SESSION['user_id'])) {
    $pf_email = $_SESSION['user_email'];
    $parts = explode(" ", $_SESSION['user_name']);
    $pf_fname = $parts[0];
    $pf_lname = isset($parts[1]) ? $parts[1] : "";
}

// 1. CONSOLIDATE CART
if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $id = $item['id'];
        if (isset($cart_items[$id])) { $cart_items[$id]['quantity'] += $item['quantity']; } 
        else { $cart_items[$id] = $item; }
    }
} else { header("Location: index.php"); exit(); }

// 2. CALCULATE TOTAL
foreach ($cart_items as $item) { $subtotal += ($item['price'] * $item['quantity']); }
$total_to_pay = $subtotal + $shipping_cost;

// --- HANDLE ORDER ---
if (isset($_POST['place_order'])) {
    // Contact
    $contact_input = trim($_POST['contact']);
    $marketing = isset($_POST['marketing']) ? 1 : 0;
    
    // Shipping
    $s_fname = trim($_POST['first_name']);
    $s_lname = trim($_POST['last_name']);
    $s_company = trim($_POST['company']);
    $s_address = trim($_POST['address']);
    $s_apt = trim($_POST['apartment']);
    $s_city = trim($_POST['city']);
    $s_gov = $_POST['governorate'];
    $s_postal = trim($_POST['postal_code']);
    $s_phone = trim($_POST['phone']); 
    
    $payment_method = $_POST['payment_method'];

    // Validation Helpers
    $is_email = filter_var($contact_input, FILTER_VALIDATE_EMAIL);
    $is_mobile_contact = preg_match('/^01[0125][0-9]{8}$/', $contact_input);
    $is_valid_shipping_phone = preg_match('/^01[0125][0-9]{8}$/', $s_phone);

    // Billing Logic
    $billing_same = $_POST['billing_selection'] === 'same' ? 1 : 0;
    if ($billing_same) {
        $b_fname=$s_fname; $b_lname=$s_lname; $b_company=$s_company;
        $b_address=$s_address; $b_apt=$s_apt;
        $b_city=$s_city; $b_gov=$s_gov; $b_postal=$s_postal; $b_phone=$s_phone;
    } else {
        $b_fname = trim($_POST['billing_first_name']);
        $b_lname = trim($_POST['billing_last_name']);
        $b_company = trim($_POST['billing_company']);
        $b_address = trim($_POST['billing_address']);
        $b_apt = trim($_POST['billing_apartment']);
        $b_city = trim($_POST['billing_city']);
        $b_gov = $_POST['billing_governorate'];
        $b_postal = trim($_POST['billing_postal_code']);
        $b_phone = trim($_POST['billing_phone']);
    }

    // --- STRICT VALIDATIONS ---
    if (empty($contact_input)) { 
        $error = "Contact information is required."; 
    } elseif (!$is_email && !$is_mobile_contact) { 
        $error = "Please enter a valid email or 11-digit Egyptian mobile number."; 
    } elseif (empty($s_fname) || empty($s_lname)) { 
        $error = "First and Last name are required."; 
    } elseif (empty($s_address) || empty($s_city) || empty($s_gov)) { 
        $error = "Please complete your shipping address."; 
    } elseif (empty($s_phone) || !$is_valid_shipping_phone) {
        $error = "Please enter a valid 11-digit phone number for shipping.";
    } elseif (!$billing_same && (empty($b_fname) || empty($b_lname) || empty($b_address) || empty($b_city) || empty($b_gov))) { 
        $error = "Please complete your billing address."; 
    } else {
        // Save
        $c_email = $is_email ? $contact_input : null;
        $c_phone = $is_mobile_contact ? $contact_input : $s_phone;
        
        $user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 'NULL';
        $contact_safe = $conn->real_escape_string($contact_input);
        $c_name_safe = $conn->real_escape_string($s_fname . ' ' . $s_lname);
        $c_comp_safe = $conn->real_escape_string($s_company);
        $c_email_safe = $c_email ? "'".$conn->real_escape_string($c_email)."'" : "NULL";
        $c_phone_safe = $c_phone ? "'".$conn->real_escape_string($c_phone)."'" : "NULL";
        
        $s_addr_safe = $conn->real_escape_string($s_address . ($s_apt ? ', '.$s_apt : ''));
        $s_city_safe = $conn->real_escape_string($s_city); $s_gov_safe=$conn->real_escape_string($s_gov); $s_post_safe=$conn->real_escape_string($s_postal);

        $b_name_safe = $conn->real_escape_string($b_fname . ' ' . $b_lname);
        $b_comp_safe = $conn->real_escape_string($b_company);
        $b_addr_safe = $conn->real_escape_string($b_address . ($b_apt ? ', '.$b_apt : ''));
        $b_city_safe = $conn->real_escape_string($b_city); $b_gov_safe=$conn->real_escape_string($b_gov); $b_post_safe=$conn->real_escape_string($b_postal);
        $b_phone_safe = $conn->real_escape_string($b_phone);

        $sql = "INSERT INTO orders (
            user_id, contact_input, customer_name, company, customer_email, customer_phone, 
            customer_address, customer_city, customer_governorate, customer_postal, marketing_opt_in,
            billing_same_as_shipping, billing_name, billing_company, billing_address, billing_city, billing_governorate, billing_postal, billing_phone,
            total_amount, payment_method
        ) VALUES (
            $user_id, '$contact_safe', '$c_name_safe', '$c_comp_safe', $c_email_safe, $c_phone_safe,
            '$s_addr_safe', '$s_city_safe', '$s_gov_safe', '$s_post_safe', $marketing,
            $billing_same, '$b_name_safe', '$b_comp_safe', '$b_addr_safe', '$b_city_safe', '$b_gov_safe', '$b_post_safe', '$b_phone_safe',
            '$total_to_pay', '$payment_method'
        )";

        if ($conn->query($sql)) {
            $order_id = $conn->insert_id;
            foreach ($cart_items as $item) {
                $p = $conn->real_escape_string($item['name']);
                $conn->query("INSERT INTO order_items (order_id, product_name, quantity, price) VALUES ('$order_id', '$p', '{$item['quantity']}', '{$item['price']}')");
            }
            
            if (isset($tg_token) && !empty($tg_token)) {
                $msg = "🚨 *NEW ORDER #$order_id*\n💰 Total: $total_to_pay EGP\n👤 $c_name_safe";
                @file_get_contents("https://api.telegram.org/bot$tg_token/sendMessage?chat_id=$tg_chat_id&parse_mode=Markdown&text=".urlencode($msg));
            }

            unset($_SESSION['cart']);

            // --- REDIRECT LOGIC ---
            if ($payment_method == 'Credit Card') {
                header("Location: paymob_process.php?order_id=" . $order_id);
                exit();
            } else {
                header("Location: thank_you.php?order_id=" . $order_id);
                exit();
            }

        } else { $error = "DB Error: " . $conn->error; }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Checkout | Brand Pearl</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Manrope', sans-serif; background-color: #ffffff; color: #1f2937; }
        .brand-font { font-family: 'Playfair Display', serif; }
        .input-field { width: 100%; padding: 0.8rem; border: 1px solid #d1d5db; border-radius: 0.375rem; font-size: 0.9rem; transition: all 0.2s; }
        .input-field:focus { border-color: #1c1917; outline: none; ring: 1px solid #1c1917; }
        .input-group { margin-bottom: 0.75rem; }
        
        /* General Radio Box */
        .radio-box { border: 1px solid #e5e7eb; border-radius: 0.5rem; overflow: hidden; }
        .radio-item { display: flex; align-items: center; padding: 1rem; border-bottom: 1px solid #e5e7eb; cursor: pointer; transition: 0.2s; background: white; }
        .radio-item:last-child { border-bottom: none; }
        .radio-item:hover { background-color: #f9fafb; }
        .radio-item.checked { background-color: #fdfbf7; border-color: #1c1917; }
        .radio-item input { accent-color: #1c1917; margin-right: 0.75rem; transform: scale(1.2); }
        
        /* New Styles for Credit Card (Gold/Beige Theme) */
        .radio-item.card-checked { background-color: #fff9f5; border-color: #bfa094; border-bottom: 1px solid #bfa094; border-bottom-left-radius: 0; border-bottom-right-radius: 0; position: relative; z-index: 10; }
        .card-redirect-box { background-color: #fff9f5; padding: 2rem 1.5rem; text-align: center; border: 1px solid #bfa094; border-top: none; border-bottom-left-radius: 0.5rem; border-bottom-right-radius: 0.5rem; margin-top: -1px; display: none; }
        
        .section-head { font-size: 1.1rem; font-weight: 700; margin-bottom: 1rem; margin-top: 2rem; color: #111827; }
        .hidden-form { display: none; padding: 1rem; background: #f9fafb; border-top: 1px solid #e5e7eb; }
        .instapay-badge { background: linear-gradient(45deg, #622f87, #b22678); color: white; padding: 2px 8px; border-radius: 4px; font-weight: bold; font-size: 10px; }
        .pay-icons { display: flex; gap: 4px; align-items: center; }
        .pay-icon-box { background: white; border: 1px solid #ddd; border-radius: 3px; height: 20px; width: 32px; display: flex; align-items: center; justify-content: center; }
        .pay-icon-box img { max-height: 14px; max-width: 28px; }
    </style>
    <script>
        function toggleBilling(val) {
            const form = document.getElementById('billing-form');
            if(val === 'diff') form.style.display = 'block'; else form.style.display = 'none';
        }
        function selectPayment(id) {
            // Reset ALL
            document.querySelectorAll('.radio-item').forEach(el => {
                el.classList.remove('checked', 'card-checked');
                el.style.backgroundColor = 'white';
                el.style.borderColor = '#e5e7eb';
            });
            document.querySelectorAll('.pay-details').forEach(el => el.style.display = 'none');
            document.getElementById('card-redirect-msg').style.display = 'none';

            // Select Current
            const row = document.getElementById('opt-'+id);
            document.getElementById('rad-'+id).checked = true;

            if (id === 'card') {
                row.classList.add('card-checked');
                row.style.borderColor = '#bfa094'; // Brown border
                row.style.borderBottom = 'none'; // Merge with box below
                document.getElementById('card-redirect-msg').style.display = 'block';
            } else {
                row.classList.add('checked');
                row.style.backgroundColor = '#fdfbf7';
                row.style.borderColor = '#1c1917';
                const det = document.getElementById('det-'+id);
                if(det) det.style.display = 'block';
            }
        }
        function toggleMobileSummary() {
            const summary = document.getElementById('mobile-summary');
            const icon = document.getElementById('summary-icon');
            if (summary.classList.contains('hidden')) { 
                summary.classList.remove('hidden'); 
                icon.classList.remove('fa-chevron-down'); 
                icon.classList.add('fa-chevron-up'); 
            } else { 
                summary.classList.add('hidden'); 
                icon.classList.remove('fa-chevron-up'); 
                icon.classList.add('fa-chevron-down'); 
            }
        }
    </script>
</head>
<body class="bg-white">

    <div class="lg:hidden p-4 border-b flex justify-between items-center bg-[#fafafa] border-gray-200 sticky top-0 z-20 cursor-pointer" onclick="toggleMobileSummary()">
        <div class="flex items-center gap-2 text-[#1c1917] text-sm font-bold">
            <span class="text-[#bfa094]">Show order summary</span>
            <i id="summary-icon" class="fas fa-chevron-down text-xs ml-1"></i>
        </div>
        <div class="font-bold text-lg text-[#1c1917]"><?php echo number_format($total_to_pay); ?> EGP</div>
    </div>
    
    <div id="mobile-summary" class="hidden lg:hidden bg-[#fafafa] border-b border-gray-200 p-4 transition-all">
        <?php foreach ($cart_items as $item): ?>
        <div class="flex items-center gap-4 mb-4">
            <div class="relative border bg-white p-1 rounded-md w-16 h-16"><img src="<?php echo $item['image']; ?>" class="w-full h-full object-cover rounded"><span class="absolute -top-2 -right-2 bg-gray-600 text-white text-xs w-5 h-5 flex items-center justify-center rounded-full"><?php echo $item['quantity']; ?></span></div>
            <div class="flex-1 text-sm font-bold"><?php echo htmlspecialchars($item['name']); ?><?php if($item['quantity'] > 1): ?><span class="text-xs font-normal text-gray-500 ml-1">x<?php echo $item['quantity']; ?></span><?php endif; ?></div>
            <div class="text-right"><div class="text-sm font-bold"><?php echo number_format($item['price'] * $item['quantity']); ?> EGP</div><a href="checkout.php?remove_id=<?php echo $item['id']; ?>" class="text-[10px] text-red-500 font-bold hover:underline mt-1 block">Remove</a></div>
        </div>
        <?php endforeach; ?>
        <hr class="my-4 border-gray-300">
        <div class="flex justify-between text-sm mb-2 text-gray-600"><span>Subtotal</span><span class="font-bold text-black"><?php echo number_format($subtotal); ?> EGP</span></div>
        <div class="flex justify-between text-sm mb-2 text-gray-600"><span>Shipping</span><span class="font-bold text-black"><?php echo number_format($shipping_cost); ?> EGP</span></div>
        <div class="flex justify-between text-xl font-bold mt-4 pt-4 border-t border-gray-300"><span>Total</span><span><?php echo number_format($total_to_pay); ?> EGP</span></div>
    </div>

    <div class="flex flex-col lg:flex-row min-h-screen">
        
        <div class="lg:w-[45%] bg-[#fafafa] border-l border-gray-200 order-1 lg:order-2 p-8 lg:p-12 hidden lg:block">
            <div class="sticky top-10 max-w-md">
                <?php foreach ($cart_items as $item): ?>
                <div class="flex items-center gap-4 mb-4">
                    <div class="relative border bg-white p-1 rounded-md w-16 h-16"><img src="<?php echo $item['image']; ?>" class="w-full h-full object-cover rounded"><span class="absolute -top-2 -right-2 bg-gray-600 text-white text-xs w-5 h-5 flex items-center justify-center rounded-full"><?php echo $item['quantity']; ?></span></div>
                    <div class="flex-1 text-sm font-bold"><?php echo htmlspecialchars($item['name']); ?></div>
                    <div class="text-right"><div class="text-sm font-bold mb-1"><?php echo number_format($item['price']*$item['quantity']);?> EGP</div><a href="checkout.php?remove_id=<?php echo $item['id'];?>" class="text-xs font-bold text-red-500 hover:text-red-700 underline block mt-1">Remove</a></div>
                </div>
                <?php endforeach; ?>
                <hr class="my-6 border-gray-300">
                <div class="flex justify-between text-sm mb-2"><span>Subtotal</span><span class="font-bold"><?php echo number_format($subtotal); ?> EGP</span></div>
                <div class="flex justify-between text-sm mb-4"><span>Shipping</span><span class="font-bold"><?php echo number_format($shipping_cost); ?> EGP</span></div>
                <div class="flex justify-between text-xl font-bold pt-4 border-t border-gray-300"><span>Total</span><span><?php echo number_format($total_to_pay); ?> EGP</span></div>
            </div>
        </div>

        <div class="lg:w-[55%] p-6 lg:p-12 order-2 lg:order-1">
            <div class="max-w-xl mx-auto">
                <a href="index.php" class="text-2xl font-bold brand-font tracking-widest block mb-8 hidden lg:block">BRAND PEARL</a>
                
                <?php if($error): ?><div class="bg-red-50 text-red-600 p-4 rounded mb-6 text-sm border border-red-200"><?php echo $error; ?></div><?php endif; ?>

                <form method="POST">
                    <div class="flex justify-between items-end mb-2">
                        <h2 class="section-head mb-0 mt-0">Contact</h2>
                        <?php if(!isset($_SESSION['user_id'])): ?><a href="login.php" class="text-sm text-[#bfa094] hover:underline">Sign in</a><?php endif; ?>
                    </div>
                    <input type="text" name="contact" value="<?php echo $pf_email; ?>" placeholder="Email or mobile phone number" class="input-field mb-3" required>
                    <label class="flex items-center gap-2 text-sm text-gray-600 mb-6 cursor-pointer"><input type="checkbox" name="marketing" class="w-4 h-4 accent-[#1c1917]"> Email me with news and offers</label>

                    <h2 class="section-head">Delivery</h2>
                    <div class="input-group"><select class="input-field bg-gray-50 text-gray-500 cursor-not-allowed"><option>Egypt</option></select></div>
                    <div class="flex gap-3 input-group"><input type="text" name="first_name" value="<?php echo $pf_fname; ?>" placeholder="First name" class="input-field w-1/2" required><input type="text" name="last_name" value="<?php echo $pf_lname; ?>" placeholder="Last name" class="input-field w-1/2" required></div>
                    <div class="input-group"><input type="text" name="company" placeholder="Company (optional)" class="input-field"></div>
                    <div class="input-group"><input type="text" name="address" placeholder="Address" class="input-field" required></div>
                    <div class="input-group"><input type="text" name="apartment" placeholder="Apartment, suite, etc. (optional)" class="input-field"></div>
                    <div class="flex gap-3 input-group">
                        <input type="text" name="city" placeholder="City" class="input-field w-1/3" required>
                        <select name="governorate" class="input-field w-1/3" required><option value="" disabled selected>Governorate</option><?php foreach($governorates as $g) echo "<option value='$g'>$g</option>"; ?></select>
                        <input type="text" name="postal_code" placeholder="Postal code" class="input-field w-1/3">
                    </div>
                    <div class="input-group"><input type="tel" name="phone" placeholder="Phone" class="input-field" required></div>
                    
                    <h2 class="section-head">Billing address</h2>
                    <div class="radio-box mb-8">
                        <label class="radio-item"><input type="radio" name="billing_selection" value="same" checked onclick="toggleBilling('same')"><span class="text-sm font-semibold ml-2">Same as shipping address</span></label>
                        <label class="radio-item"><input type="radio" name="billing_selection" value="diff" onclick="toggleBilling('diff')"><span class="text-sm font-semibold ml-2">Use a different billing address</span></label>
                        <div id="billing-form" class="hidden-form">
                            <div class="input-group"><select class="input-field bg-gray-50"><option>Egypt</option></select></div>
                            <div class="flex gap-3 input-group"><input type="text" name="billing_first_name" placeholder="First name" class="input-field w-1/2"><input type="text" name="billing_last_name" placeholder="Last name" class="input-field w-1/2"></div>
                            <div class="input-group"><input type="text" name="billing_company" placeholder="Company (optional)" class="input-field"></div>
                            <div class="input-group"><input type="text" name="billing_address" placeholder="Address" class="input-field"></div>
                            <div class="input-group"><input type="text" name="billing_apartment" placeholder="Apartment (optional)" class="input-field"></div>
                            <div class="flex gap-3 input-group"><input type="text" name="billing_city" placeholder="City" class="input-field w-1/3"><select name="billing_governorate" class="input-field w-1/3"><option value="" disabled selected>Gov</option><?php foreach($governorates as $g) echo "<option value='$g'>$g</option>"; ?></select><input type="text" name="billing_postal_code" placeholder="Postal code" class="input-field w-1/3"></div>
                            <div class="input-group"><input type="tel" name="billing_phone" placeholder="Phone (optional)" class="input-field"></div>
                        </div>
                    </div>

                    <h2 class="section-head">Payment</h2>
                    <p class="text-xs text-gray-500 mb-3">All transactions are secure and encrypted.</p>
                    <div class="radio-box mb-8">
                        
                        <div id="opt-card" class="radio-item" onclick="selectPayment('card')">
                            <div class="flex-1 flex items-center">
                                <input type="radio" id="rad-card" name="payment_method" value="Credit Card">
                                <span class="ml-2 text-sm font-bold leading-tight">Pay via (Debit/Credit cards/Wallets/Installments)</span>
                            </div>
                            <div class="pay-icons">
                                <div class="pay-icon-box"><i class="fas fa-credit-card text-blue-600 text-[10px]"></i></div>
                                <div class="pay-icon-box"><i class="fab fa-cc-mastercard text-red-500 text-sm"></i></div>
                                <div class="pay-icon-box"><i class="fab fa-cc-visa text-blue-800 text-sm"></i></div>
                                <span class="text-[10px] bg-white border border-gray-300 rounded px-1 text-gray-500 font-bold">+8</span>
                            </div>
                        </div>
                        
                        <div id="card-redirect-msg" class="card-redirect-box">
                            <div class="flex justify-center mb-4 text-gray-400 text-5xl relative">
                                <i class="far fa-window-maximize"></i>
                                <i class="fas fa-arrow-right absolute top-1/2 left-1/2 transform -translate-y-1/2 text-2xl bg-[#fff9f5] px-1"></i>
                            </div>
                            <p class="text-sm text-gray-600 leading-relaxed px-4">
                                After clicking “Pay now”, you will be redirected to Pay via (Debit/Credit cards/Wallets/Installments) to complete your purchase securely.
                            </p>
                        </div>

                        <div id="opt-instapay" class="radio-item" onclick="selectPayment('instapay')"><div class="flex-1 flex items-center"><input type="radio" id="rad-instapay" name="payment_method" value="InstaPay"><span class="ml-2 text-sm font-bold">InstaPay</span></div><span class="instapay-badge">InstaPay</span></div>
                        <div id="det-instapay" class="pay-details hidden bg-gray-50 p-6 border-t border-gray-200 text-center"><p class="text-sm text-gray-600 mb-2">Please send <strong><?php echo number_format($total_to_pay); ?> EGP</strong> to:</p><div class="bg-white border rounded p-3 font-mono font-bold text-lg select-all">markhany@instapay</div><p class="text-xs text-gray-400 mt-2">Your order will be processed once payment is confirmed.</p></div>

                        <div id="opt-cod" class="radio-item checked" onclick="selectPayment('cod')"><div class="flex-1 flex items-center"><input type="radio" id="rad-cod" name="payment_method" value="COD" checked><span class="ml-2 text-sm font-bold">Cash on Delivery (COD)</span></div></div>
                    </div>

                    <button type="submit" name="place_order" class="w-full bg-[#1c1917] text-white font-bold py-4 rounded hover:bg-gray-800 transition text-lg shadow-lg">Pay now</button>
                    
                    <div class="flex justify-center gap-6 mt-6 text-xs text-[#bfa094] underline">
                        <a href="refund_policy.php" target="_blank">Refund policy</a>
                        <a href="privacy_policy.php" target="_blank">Privacy policy</a>
                        <a href="terms_of_service.php" target="_blank">Terms of service</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>