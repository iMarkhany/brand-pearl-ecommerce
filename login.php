<?php
session_start();
include 'db.php';

// If already logged in as User, go to Profile
if (isset($_SESSION['user_id'])) { header("Location: profile.php"); exit(); }
// If already logged in as Admin, go to Admin Panel
if (isset($_SESSION['admin_logged_in'])) { header("Location: admin.php"); exit(); }

$error = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // 1. CHECK IF IT IS THE ADMIN TRYING TO LOGIN
    if ($email == 'admin' && $password == 'brandpearl123') {
        $_SESSION['admin_logged_in'] = true;
        header("Location: admin.php");
        exit();
    }

    // 2. OTHERWISE, CHECK IF IT IS A CUSTOMER
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format.";
    } elseif (empty($password)) {
        $error = "Password is required.";
    } else {
        $email_safe = $conn->real_escape_string($email);
        $result = $conn->query("SELECT * FROM users WHERE email='$email_safe'");
        
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            if (password_verify($password, $row['password'])) {
                
                // --- CRITICAL UPDATES HERE ---
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['user_name'] = $row['name'];
                $_SESSION['user_email'] = $row['email']; // <--- Save Email for Profile
                
                header("Location: profile.php"); // <--- Redirect to Profile Hub
                exit();
                
            } else { $error = "Incorrect password."; }
        } else { $error = "No account found."; }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Login | Brand Pearl</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;600&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <?php include 'protect.php'; ?>
</head>
<body class="flex flex-col items-center justify-center min-h-screen p-6 bg-[#fdfbf7]">
    <div class="w-full max-w-sm text-center">
        <a href="index.php" class="text-2xl font-bold tracking-widest font-['Playfair_Display'] mb-8 block">BRAND PEARL</a>
        <h1 class="text-4xl font-['Playfair_Display'] mb-3">Login</h1>
        <p class="text-stone-500 text-sm mb-8">Please enter your e-mail and password</p>
        
        <?php if($error): ?>
            <div class="bg-red-50 text-red-500 text-sm p-3 mb-4 rounded border border-red-100"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST" class="text-left">
            <input type="text" name="email" placeholder="Email" class="w-full p-3 mb-4 border rounded" required>
            <input type="password" name="password" placeholder="Password" class="w-full p-3 mb-4 border rounded" required>
            <button type="submit" class="w-full bg-[#1c1917] text-white p-3 rounded font-bold uppercase hover:bg-[#bfa094] transition">Sign In</button>
        </form>

        <div class="mt-8 space-y-2">
            <a href="register.php" class="block text-sm text-gray-600 hover:text-[#bfa094]">Create Account</a>
            <a href="forgot_password.php" class="block text-sm text-gray-600 hover:text-[#bfa094]">Forgot password?</a>
            <a href="index.php" class="block mt-6 text-xs font-bold uppercase tracking-widest text-gray-400 hover:text-black">Return to Store</a>
        </div>
    </div>
</body>
</html>