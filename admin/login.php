<?php
session_start();

// All PHP logic must run before any HTML output
if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
    header("Location: ./index.php");
    exit;
}

function new_captcha(): string
{
    return substr(bin2hex(random_bytes(4)), 0, 5);
}

if (empty($_SESSION['captcha'])) {
    $_SESSION['captcha'] = new_captcha();
}

// Default login credentials
$userName = 'admin';
$userPassword = '12345678';

// Holds the error message
$errorMessage = '';

// Validate the submitted form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = is_string($_POST['username'] ?? null) ? trim($_POST['username']) : '';
    $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
    $captcha = is_string($_POST['captcha'] ?? null) ? trim($_POST['captcha']) : '';

    // Every attempt uses up the current captcha, so passwords cannot be guessed with one code
    $expectedCaptcha = $_SESSION['captcha'];
    $_SESSION['captcha'] = new_captcha();

    if ($username === '') {
        $errorMessage = "Username maydonini töldiring!";
    } elseif (strlen($username) < 3) {
        $errorMessage = "Username kamida 3 ta belgidan iborat bölişi kerak!";
    } elseif (!preg_match('/^[a-z0-9_]+$/', $username)) {
        $errorMessage = "Username faqat a-z, 0-9 va _ belgilaridan iborat bölişi mumkin!";
    } elseif ($password === '') {
        $errorMessage = "Password maydonini töldiring!";
    } elseif (strlen($password) < 8) {
        $errorMessage = "Password kamida 8 ta belgidan iborat bölişi kerak!";
    } elseif ($captcha === '') {
        $errorMessage = "Raqamça maydonini töldiring!";
    } elseif (!hash_equals($expectedCaptcha, $captcha)) {
        $errorMessage = "Raqamça xato!";
    } elseif (!hash_equals($userName, $username)) {
        $errorMessage = "Bunaqa foydalanuvçi mavjud emas!";
    } elseif (!hash_equals($userPassword, $password)) {
        $errorMessage = "Parol xato!";
    } else {
        // Successful login: new session id against session fixation
        session_regenerate_id(true);
        $_SESSION['logged_in'] = true;
        $_SESSION['username'] = $userName;
        header("Location: ./index.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Blog Creator</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="../assets/login.css">
</head>

<body>

    <!-- Error message -->
    <?php if (!empty($errorMessage)): ?>
        <div class="error-toast" id="errorToast">
            <i class="fas fa-exclamation-circle"></i>
            <?= htmlspecialchars($errorMessage) ?>
            <button class="close-toast" onclick="document.getElementById('errorToast').remove()">&times;</button>
        </div>
    <?php endif; ?>

    <form action="" method="post">
        <!-- Icon -->
        <div class="login-icon">
            <i class="fas fa-lock"></i>
        </div>

        <!-- Heading -->
        <h2 class="login-title">Xuş kelibsiz</h2>
        <p class="login-subtitle">Admin panelga kiriş</p>

        <!-- Username -->
        <div class="input-group">
            <i class="fas fa-user"></i>
            <input type="text" name="username" placeholder="Username" value="<?= htmlspecialchars($username ?? '') ?>">
        </div>

        <!-- Password -->
        <div class="input-group">
            <i class="fas fa-key"></i>
            <input type="password" name="password" placeholder="Password">
        </div>

        <!-- Captcha -->
        <div class="captcha-row">
            <div class="input-group">
                <i class="fas fa-shield-alt"></i>
                <input type="text" name="captcha" placeholder="Raqamçani kiriting">
            </div>
            <p class="captcha-code"
                oncopy="return false"
                oncut="return false"
                oncontextmenu="return false">
                <?= htmlspecialchars($_SESSION['captcha']) ?>
            </p>
        </div>

        <!-- Submit button -->
        <button type="submit">
            <i class="fas fa-sign-in-alt"></i> Kiriş
        </button>

        <!-- Footer -->
        <p class="login-footer">
            <i class="far fa-copyright"></i> 2026 Blog Creator Admin
        </p>
    </form>

</body>

</html>