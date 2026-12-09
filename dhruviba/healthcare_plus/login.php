
<?php

session_start();

require_once __DIR__ . "/db.php";

// =====================================
// INITIAL VARIABLES
// =====================================

$message = "";
$successMessage = "";
$emailValue = "";

// =====================================
// ALREADY LOGGED IN
// =====================================

if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}

// =====================================
// SIGNUP SUCCESS MESSAGE
// =====================================

if (isset($_SESSION['login_message'])) {

    $successMessage = $_SESSION['login_message'];

    unset($_SESSION['login_message']);
}

// Support optional older success message
if (isset($_SESSION['login_success'])) {

    $successMessage = $_SESSION['login_success'];

    unset($_SESSION['login_success']);
}

// Get registered email if available
if (isset($_SESSION['registered_email'])) {

    $emailValue = $_SESSION['registered_email'];

    unset($_SESSION['registered_email']);
}

// =====================================
// LOGIN PROCESS
// =====================================

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';

    $emailValue = $email;

    // Clear previous success message
    $successMessage = "";

    // =====================================
    // VALIDATION
    // =====================================

    if ($email === "" || $password === "") {

        $message = "Please enter email and password.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message = "Please enter a valid email address.";

    } else {

        try {

            if (!isset($pdo) || !($pdo instanceof PDO)) {
                throw new RuntimeException(
                    "Database connection is unavailable."
                );
            }

            // =====================================
            // FIND USER
            // =====================================

            $sql = "SELECT id, name, email, password
                    FROM users
                    WHERE email = ?
                    LIMIT 1";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([$email]);

            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            // =====================================
            // VERIFY PASSWORD
            // =====================================

            if (
                $user &&
                password_verify($password, $user['password'])
            ) {

                // Regenerate session ID
                session_regenerate_id(true);

                // =====================================
                // STORE USER SESSION
                // =====================================

                $_SESSION['user_id'] = $user['id'];

                $_SESSION['user_name'] = $user['name'];

                $_SESSION['user_email'] = $user['email'];

                // =====================================
                // LOGIN SUCCESS
                // =====================================

                header("Location: dashboard.php");
                exit();

            } else {

                $message =
                    "Invalid email or password. Please try again.";

            }

        } catch (Throwable $e) {

            error_log(
                "Healthcare Plus Login Error: " .
                $e->getMessage()
            );

            $message =
                "Something went wrong. Please check your database connection.";

        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Login | Healthcare Plus</title>

<style>

/* =====================================
   GENERAL
===================================== */

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Segoe UI', Arial, sans-serif;
}

body {
    min-height: 100vh;
    background: #eef7fa;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 25px;
}

/* =====================================
   MAIN CONTAINER
===================================== */

.login-container {
    width: 100%;
    max-width: 1050px;
    min-height: 590px;
    display: grid;
    grid-template-columns: 1fr 1fr;
    background: white;
    border-radius: 25px;
    overflow: hidden;
    box-shadow: 0 15px 45px rgba(8,100,110,0.13);
}

/* =====================================
   LEFT PANEL
===================================== */

.left-panel {
    background: linear-gradient(
        145deg,
        #087f86,
        #20aaa5
    );

    padding: 55px 45px;
    color: white;

    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

.logo {
    font-size: 25px;
    font-weight: bold;
}

.logo span {
    color: #b8f3eb;
}

.welcome {
    margin-top: 35px;
}

.welcome h1 {
    font-size: 37px;
    line-height: 1.3;
    margin-bottom: 18px;
}

.welcome p {
    color: #e0f7f6;
    font-size: 15px;
    line-height: 1.8;
}

.medical-icon {
    text-align: center;
    font-size: 110px;
    margin: 30px 0;
}

.features {
    display: grid;
    gap: 16px;
}

.feature {
    display: flex;
    align-items: center;
    gap: 12px;
    font-size: 14px;
}

.check {
    width: 28px;
    height: 28px;
    border-radius: 50%;
    background: rgba(255,255,255,0.2);

    display: flex;
    justify-content: center;
    align-items: center;
}

/* =====================================
   RIGHT PANEL
===================================== */

.right-panel {
    padding: 55px 50px;

    display: flex;
    flex-direction: column;
    justify-content: center;
}

.back-link {
    text-decoration: none;
    color: #07878d;
    font-size: 14px;
    font-weight: 600;
    margin-bottom: 35px;
}

.back-link:hover {
    color: #075965;
}

/* =====================================
   HEADING
===================================== */

.form-heading h2 {
    color: #087f86;
    font-size: 31px;
    margin-bottom: 10px;
}

.form-heading p {
    color: #8193a3;
    font-size: 14px;
    margin-bottom: 25px;
}

/* =====================================
   FORM
===================================== */

.form-group {
    margin-bottom: 23px;
}

label {
    display: block;
    font-size: 14px;
    font-weight: 600;
    color: #29465b;
    margin-bottom: 10px;
}

.input-box {
    position: relative;
}

.input-box input {
    width: 100%;
    padding: 15px 45px;

    background: #f4fafb;
    border: 1px solid #dcebed;
    border-radius: 11px;

    outline: none;
    font-size: 14px;
    transition: 0.3s;
}

.input-box input:focus {
    border-color: #0b9b9d;
    background: white;

    box-shadow: 0 0 0 3px
    rgba(11,155,157,0.10);
}

.input-icon {
    position: absolute;
    left: 15px;
    top: 14px;
    font-size: 17px;
}

.toggle-password {
    position: absolute;
    right: 13px;
    top: 13px;

    border: none;
    background: transparent;
    cursor: pointer;
    font-size: 17px;
}

/* =====================================
   OPTIONS
===================================== */

.form-options {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;

    margin-bottom: 28px;
    font-size: 13px;
}

.remember {
    display: flex;
    align-items: center;
    gap: 7px;

    color: #64798a;
    font-weight: normal;
    margin: 0;
}

.remember input {
    accent-color: #087f86;
}

.forgot {
    color: #078b91;
    text-decoration: none;
    font-weight: 600;
}

/* =====================================
   LOGIN BUTTON
===================================== */

.login-btn {
    width: 100%;
    padding: 16px;

    border: none;
    border-radius: 11px;

    color: white;
    background: linear-gradient(
        90deg,
        #087f86,
        #20aaa5
    );

    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
}

.login-btn:hover {
    background: #076b72;
    transform: translateY(-2px);

    box-shadow: 0 7px 18px
    rgba(8,127,134,0.2);
}

/* =====================================
   SIGNUP
===================================== */

.signup-text {
    text-align: center;
    color: #8193a3;

    margin-top: 25px;
    font-size: 14px;
}

.signup-text a {
    color: #078b91;
    text-decoration: none;
    font-weight: bold;
}

/* =====================================
   ALERT MESSAGES
===================================== */

.alert {
    padding: 13px;

    background: #fff0f0;
    border: 1px solid #ffcaca;
    color: #c62828;

    border-radius: 9px;
    margin-bottom: 20px;

    font-size: 14px;
    line-height: 1.5;
}

.alert.success {
    background: #e5f8f1;
    border-color: #b8ead7;
    color: #087e70;
}

/* =====================================
   FOOTER
===================================== */

.footer {
    text-align: center;
    margin-top: 25px;
    color: #94a5b4;
    font-size: 12px;
}

/* =====================================
   RESPONSIVE
===================================== */

@media(max-width: 750px) {

    body {
        padding: 12px;
    }

    .login-container {
        grid-template-columns: 1fr;
    }

    .left-panel {
        padding: 30px;
    }

    .welcome h1 {
        font-size: 28px;
    }

    .medical-icon {
        font-size: 70px;
        margin: 15px;
    }

    .right-panel {
        padding: 35px 25px;
    }

    .form-heading h2 {
        font-size: 26px;
    }
}

</style>

</head>

<body>

<div class="login-container">

    <!-- =================================
         LEFT PANEL
    ================================== -->

    <div class="left-panel">

        <div class="logo">
            🏥 Healthcare <span>Plus</span>
        </div>

        <div class="welcome">

            <h1>
                Welcome Back!<br>
                Your Health Matters.
            </h1>

            <p>
                Login to Healthcare Plus and access
                your healthcare services, appointments
                and patient information.
            </p>

            <div class="medical-icon">
                ⚕️
            </div>

        </div>

        <div class="features">

            <div class="feature">
                <span class="check">✓</span>
                Easy Online Access
            </div>

            <div class="feature">
                <span class="check">✓</span>
                Healthcare Services
            </div>

            <div class="feature">
                <span class="check">✓</span>
                Appointment Management
            </div>

        </div>

    </div>

    <!-- =================================
         RIGHT PANEL
    ================================== -->

    <div class="right-panel">

        <a href="index.php" class="back-link">
            ← Back to Home
        </a>

        <div class="form-heading">

            <h2>Login Account</h2>

            <p>
                Enter your registered details to access your account.
            </p>

        </div>

        <!-- =================================
             SUCCESS MESSAGE
        ================================== -->

        <?php if ($successMessage !== ""): ?>

            <div class="alert success" role="status">

                ✓

                <?php
                echo htmlspecialchars(
                    $successMessage,
                    ENT_QUOTES,
                    'UTF-8'
                );
                ?>

            </div>

        <?php endif; ?>

        <!-- =================================
             ERROR MESSAGE
        ================================== -->

        <?php if ($message !== ""): ?>

            <div class="alert" role="alert">

                <?php
                echo htmlspecialchars(
                    $message,
                    ENT_QUOTES,
                    'UTF-8'
                );
                ?>

            </div>

        <?php endif; ?>

        <!-- =================================
             LOGIN FORM
        ================================== -->

        <form
            action="login.php"
            method="POST"
            autocomplete="on"
        >

            <!-- EMAIL -->

            <div class="form-group">

                <label for="email">
                    Email Address
                </label>

                <div class="input-box">

                    <span class="input-icon">✉️</span>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="Enter your registered email"
                        value="<?php echo htmlspecialchars(
                            $emailValue,
                            ENT_QUOTES,
                            'UTF-8'
                        ); ?>"
                        maxlength="190"
                        autocomplete="username"
                        required
                    >

                </div>

            </div>

            <!-- PASSWORD -->

            <div class="form-group">

                <label for="password">
                    Password
                </label>

                <div class="input-box">

                    <span class="input-icon">🔒</span>

                    <input
                        type="password"
                        name="password"
                        id="password"
                        placeholder="Enter your password"
                        autocomplete="current-password"
                        required
                    >

                    <button
                        type="button"
                        class="toggle-password"
                        onclick="togglePassword()"
                        id="eye"
                        aria-label="Show password"
                    >
                        👁️
                    </button>

                </div>

            </div>

            <!-- OPTIONS -->

            <div class="form-options">

                <label class="remember">

                    <input
                        type="checkbox"
                        name="remember"
                    >

                    Remember Me

                </label>

                <a
                    href="forgot_password.php"
                    class="forgot"
                >
                    Forgot Password?
                </a>

            </div>

            <!-- LOGIN BUTTON -->

            <button
                type="submit"
                name="login"
                class="login-btn"
            >
                Login Now →
            </button>

        </form>

        <!-- =================================
             SIGNUP LINK
        ================================== -->

        <div class="signup-text">

            Don't have an account?

            <a href="signup.php">
                Create Account
            </a>

        </div>

        <!-- FOOTER -->

        <div class="footer">

            © 2026 Healthcare Plus.
            All Rights Reserved.

        </div>

    </div>

</div>

<!-- =================================
     SHOW / HIDE PASSWORD
================================== -->

<script>

function togglePassword() {

    const password =
        document.getElementById("password");

    const eye =
        document.getElementById("eye");

    if (password.type === "password") {

        password.type = "text";

        eye.textContent = "🙈";

        eye.setAttribute(
            "aria-label",
            "Hide password"
        );

    } else {

        password.type = "password";

        eye.textContent = "👁️";

        eye.setAttribute(
            "aria-label",
            "Show password"
        );

    }

}

</script>

</body>
</html>
