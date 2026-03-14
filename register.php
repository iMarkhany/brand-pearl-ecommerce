<?php
session_start();
include 'db.php';
$error = "";

// Redirect if already logged in
if (isset($_SESSION['user_id'])) { header("Location: index.php"); exit(); }

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // VALIDATION
    if (empty($first_name) || empty($last_name)) {
        $error = "Name cannot be empty.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format.";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters long.";
    } else {
        $name = $conn->real_escape_string($first_name . ' ' . $last_name);
        $email_safe = $conn->real_escape_string($email);
        $password_hash = password_hash($password, PASSWORD_DEFAULT);
        
        // Check for duplicates
        $check = $conn->query("SELECT id FROM users WHERE email='$email_safe'");
        if ($check->num_rows > 0) { 
            $error = "This email is already registered."; 
        } else {
            // Insert User
            if ($conn->query("INSERT INTO users (name, email, password) VALUES ('$name', '$email_safe', '$password_hash')")) {
                
                // --- CRITICAL UPDATE FOR PROFILE SYSTEM ---
                $_SESSION['user_id'] = $conn->insert_id;
                $_SESSION['user_name'] = $name;
                $_SESSION['user_email'] = $email_safe; // <--- ADDED THIS LINE
                
                // Redirect to Profile (Hub) instead of Index
                header("Location: profile.php"); 
                exit();
            } else { 
                $error = "Error creating account."; 
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Register | Brand Pearl</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;600&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
</head>
<body class="flex flex-col items-center justify-center min-h-screen p-6 bg-[#fdfbf7]">
    <div class="w-full max-w-sm text-center">
        <a href="index.php" class="text-2xl font-bold tracking-widest font-['Playfair_Display'] mb-8 block">BRAND PEARL</a>
        <h1 class="text-4xl font-['Playfair_Display'] mb-3">Create Account</h1>
        
        <?php if($error): ?>
            <div class="bg-red-50 text-red-500 text-sm p-3 mb-4 rounded border border-red-100"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST" class="text-left">
            <input type="text" name="first_name" placeholder="First Name" class="w-full p-3 mb-4 border rounded" required>
            <input type="text" name="last_name" placeholder="Last Name" class="w-full p-3 mb-4 border rounded" required>
            <input type="email" name="email" placeholder="Email" class="w-full p-3 mb-4 border rounded" required>
            <input type="password" name="password" placeholder="Password (Min 6 chars)" class="w-full p-3 mb-4 border rounded" required>
            <button type="submit" class="w-full bg-[#1c1917] text-white p-3 rounded font-bold uppercase hover:bg-[#bfa094] transition">Create Account</button>
        </form>

        <div class="mt-8 space-y-2">
            <a href="login.php" class="block text-sm text-gray-600 hover:text-[#bfa094]">Already have an account? Login</a>
            <a href="index.php" class="block mt-6 text-xs font-bold uppercase tracking-widest text-gray-400 hover:text-black">Return to Store</a>
        </div>
    </div>
</body>
</html>