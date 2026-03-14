<?php
$message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = htmlspecialchars($_POST['email']);
    $message = "If an account exists for <b>$email</b>, we have sent a password reset link.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Reset Password | Brand Pearl</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;600&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
</head>
<body class="flex flex-col items-center justify-center min-h-screen p-6 bg-[#fdfbf7]">
    <div class="w-full max-w-sm text-center">
        <a href="index.php" class="text-2xl font-bold tracking-widest font-['Playfair_Display'] mb-8 block">BRAND PEARL</a>
        <h1 class="text-3xl font-['Playfair_Display'] mb-3">Reset Password</h1>
        <?php if($message): ?>
            <div class="bg-green-50 text-green-700 text-sm p-4 mb-4 rounded border border-green-100"><?php echo $message; ?></div>
        <?php else: ?>
            <form method="POST" class="text-left">
                <input type="email" name="email" placeholder="Email" class="w-full p-3 mb-4 border rounded" required>
                <button type="submit" class="w-full bg-[#1c1917] text-white p-3 rounded font-bold uppercase hover:bg-[#bfa094] transition">Recover Password</button>
            </form>
        <?php endif; ?>
        <div class="mt-8"><a href="login.php" class="text-sm text-gray-600 hover:text-[#bfa094]">Cancel</a></div>
    </div>
</body>
</html>