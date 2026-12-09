
<?php
session_start();
require_once __DIR__ . "/db.php";

$message = "";

if (isset($_SESSION['user_id'])) {
    header("Location: appointment.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if ($name === '' || $email === '' || $phone === '' ||
        $password === '' || $confirm_password === '') {

        $message = "Please fill all fields.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message = "Please enter a valid email.";

    } elseif ($password !== $confirm_password) {

        $message = "Passwords do not match.";

    } elseif (strlen($password) < 6) {

        $message = "Password must be at least 6 characters.";

    } else {

        $check = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $check->execute([$email]);

        if ($check->fetch()) {

            $message = "This email is already registered.";

        } else {

            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $pdo->prepare(
                "INSERT INTO users (name, email, password)
                 VALUES (?, ?, ?)"
            );

            if ($stmt->execute([$name, $email, $hashedPassword])) {

                $_SESSION['login_success'] = "Account created successfully! Please login to continue.";
                $_SESSION['registered_email'] = $email;

                header("Location: login.php");
                exit();

            } else {
                $message = "Signup failed. Please try again.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Signup | Healthcare Plus</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    background: #eaf7f8;
    padding: 20px;
}

.signup-box {
    width: 100%;
    max-width: 430px;
    background: white;
    padding: 35px;
    border-radius: 18px;
    box-shadow: 0 8px 30px rgba(0, 100, 110, 0.12);
}

.logo {
    text-align: center;
    color: #087f83;
    font-size: 28px;
    font-weight: bold;
    margin-bottom: 10px;
}

h2 {
    text-align: center;
    color: #234b50;
    margin-bottom: 8px;
}

.subtitle {
    text-align: center;
    color: #777;
    margin-bottom: 25px;
    font-size: 14px;
}

label {
    display: block;
    margin-bottom: 7px;
    color: #31575b;
    font-weight: 600;
}

input {
    width: 100%;
    padding: 13px;
    border: 1px solid #c9e3e4;
    border-radius: 9px;
    margin-bottom: 17px;
    outline: none;
    font-size: 15px;
}

input:focus {
    border-color: #087f83;
    box-shadow: 0 0 0 3px rgba(8,127,131,0.10);
}

button {
    width: 100%;
    padding: 14px;
    border: none;
    border-radius: 9px;
    background: #087f83;
    color: white;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
}

button:hover {
    background: #06696d;
}

.message {
    background: #fff0f0;
    color: #c0392b;
    padding: 11px;
    border-radius: 8px;
    margin-bottom: 17px;
    text-align: center;
}

.footer {
    text-align: center;
    margin-top: 20px;
    color: #777;
    font-size: 14px;
}

.auth-link {
    text-align: center;
    margin-top: 18px;
    font-size: 14px;
    color: #52627a;
}

.auth-link a {
    color: #087f83;
    font-weight: bold;
    text-decoration: none;
}

.auth-link a:hover {
    text-decoration: underline;
}
</style>
</head>

<body>

<div class="signup-box">

    <div class="logo">✚ Healthcare Plus</div>

    <h2>Create Account</h2>
    <p class="subtitle">Register to book your appointment</p>

    <?php if ($message !== ''): ?>
        <div class="message">
            <?= htmlspecialchars($message) ?>
        </div>
    <?php endif; ?>

    <form method="POST">

        <label>Full Name</label>
        <input type="text" name="name"
               placeholder="Enter your full name"
               value="<?= htmlspecialchars($_POST['name'] ?? '') ?>"
               required>

        <label>Email Address</label>
        <input type="email" name="email"
               placeholder="Enter your email"
               value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
               required>

        <label>Phone Number</label>
        <input type="tel" name="phone"
               placeholder="Enter your phone number"
               value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>"
               required>

        <label>Password</label>
        <input type="password" name="password"
               placeholder="Create password"
               required>

        <label>Confirm Password</label>
        <input type="password" name="confirm_password"
               placeholder="Confirm password"
               required>

        <button type="submit">Sign Up</button>

    </form>

    <div class="auth-link">
        Already have an account? <a href="login.php">Login Now</a>
    </div>

    <div class="footer">
        Healthcare Plus | Your Health, Our Priority
    </div>

</div>

</body>
</html>
