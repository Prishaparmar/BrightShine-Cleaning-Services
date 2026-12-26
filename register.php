
<?php
session_start();
include "db.php";

if (!isset($conn)) {
    die("Database connection variable was not created.");
}

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($name == "" || $email == "" || $password == "") {
        $error = "Please fill in all fields.";
    }
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    }
    elseif (strlen($password) < 8) {
        $error = "Password must contain at least 8 characters.";
    }
    else {
        $stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ?");

        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);

        if (mysqli_stmt_num_rows($stmt) > 0) {
            $error = "This email is already registered.";
        }
        else {
            mysqli_stmt_close($stmt);

            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $stmt = mysqli_prepare(
                $conn,
                "INSERT INTO users (name, email, password) VALUES (?, ?, ?)"
            );

            mysqli_stmt_bind_param(
                $stmt,
                "sss",
                $name,
                $email,
                $hashedPassword
            );

           if (mysqli_stmt_execute($stmt)) {

    session_start();

    $_SESSION["user_id"] = mysqli_insert_id($conn);
    $_SESSION["user_name"] = $name;
    $_SESSION["user_email"] = $email;

    header("Location: index.php");
    exit;
}
            else {
                $error = "Registration failed. Please try again.";
            }
        }

        if (isset($stmt)) {
            mysqli_stmt_close($stmt);
        }
    }
}
?>


<!DOCTYPE html>
<html>
<head>
    <title>Register - BrightShine</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<div class="modal-overlay open">
    <div class="modal-box">

        <div class="modal-header">
            <h3>Register</h3>
        </div>

        <?php if ($error != "") { ?>
            <p style="color:red;">
                <?php echo $error; ?>
            </p>
        <?php } ?>

        <?php if ($success != "") { ?>
            <p style="color:green;">
                <?php echo $success; ?>
            </p>
        <?php } ?>

        <form method="POST" action="register.php" autocomplete="off">

            <div class="form-row">
                <label>Name</label>
                <input type="text" name="name">
            </div>

            <div class="form-row">
                <label>Email</label>
                <input type="text" name="email">
            </div>

            <div class="form-row">
                <label>Password</label>
                <input type="password" name="password">
            </div>

            <div class="modal-footer">
                <button class="btn-submit" type="submit">
                    Register
                </button>
            </div>

        </form>

    </div>
</div>

</body>
</html>