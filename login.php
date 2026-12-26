
<?php
session_start();
include "db.php";
$error = "";

$savedEmail = $_COOKIE["remember_email"] ?? "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($email == "" || $password == "") {
        $error = "Please enter your email and password.";
    }
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    }
    else {
        $stmt = mysqli_prepare(
            $conn,
            "SELECT id, name, email, password FROM users WHERE email = ?"
        );

        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "s", $email);
            mysqli_stmt_execute($stmt);

            mysqli_stmt_bind_result(
                $stmt,
                $userId,
                $userName,
                $userEmail,
                $hashedPassword
            );

            if (mysqli_stmt_fetch($stmt)) {

                if (password_verify($password, $hashedPassword)) {
                    if (isset($_POST["remember_email"])) {
    setcookie("remember_email", $email, time() + ( 60 * 60), "/");
} else {
    setcookie("remember_email", "", time() - 3600, "/");
}

                    session_regenerate_id(true);

                    $_SESSION["user_id"] = $userId;
                    $_SESSION["user_name"] = $userName;
                    $_SESSION["user_email"] = $userEmail;

                    mysqli_stmt_close($stmt);

                    header("Location: index.php");
                    exit;

                } else {
                    $error = "Incorrect email or password.";
                }

            } else {
                $error = "Incorrect email or password.";
            }

            mysqli_stmt_close($stmt);

        } else {
            $error = "Something went wrong. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login - BrightShine</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<div class="modal-overlay open">
    <div class="modal-box">

        <div class="modal-header">
            <h3>Login</h3>
        </div>

        <?php if (isset($_GET["registered"])) { ?>
            <p style="color:green; margin-bottom:15px;">
                Registration successful! Please log in.
            </p>
        <?php } ?>

        <?php if ($error != "") { ?>
            <p style="color:red; margin-bottom:15px;">
                <?php echo htmlspecialchars($error); ?>
            </p>
        <?php } ?>

        <form method="POST" action="login.php" autocomplete="off">

            <div class="form-row">
                <label>Email</label>
               <input
    type="email"
    name="email"
    placeholder="you@example.com"
    value="<?php echo htmlspecialchars($savedEmail); ?>"
    required
>
            </div>

            <div class="form-row">
                <label>Password</label>
                <input
                    type="password"
                    name="password"
                    placeholder="Enter your password"
                    required
                >
            </div>
            <div class="form-row">
    <label>
        <input type="checkbox" name="remember_email" value="yes">
        Remember my email
    </label>
</div>

            <div class="modal-footer">
                <button class="btn-submit" type="submit">
                    Login
                </button>
            </div>

        </form>

        <p style="margin-top:15px; text-align:center;">
            Don't have an account?
            <a href="register.php">Register</a>
        </p>

    </div>
</div>

</body>
</html>
