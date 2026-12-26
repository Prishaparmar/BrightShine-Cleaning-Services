
<?php
session_start();
include "db.php";

$message = "";
$success = false;

// Only logged-in users can book
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$name = $_SESSION["user_name"];
$email = $_SESSION["user_email"];

$serviceOptions = [
    "Room Cleaning — ₹500",
    "1BHK Cleaning — ₹2,000",
    "2BHK Cleaning — ₹3,000",
    "Kitchen Cleaning — ₹1,200",
    "Bathroom Cleaning — ₹600",
    "Sofa Cleaning — ₹1,000"
];

$selectedService = $_GET["service"] ?? "";

if (!in_array($selectedService, $serviceOptions, true)) {
    $selectedService = "";
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $phone = trim($_POST["phone"] ?? "");
    $service = $_POST["service"] ?? "";
    $date = $_POST["date"] ?? "";
    $time = $_POST["time"] ?? "";
    $address = trim($_POST["address"] ?? "");
    $notes = trim($_POST["notes"] ?? "");

    if ($phone == "" || $service == "" || $date == "" ||
        $time == "" || $address == "") {
        $message = "Please fill in all required fields.";
    }
    elseif (!preg_match("/^[0-9]{10}$/", $phone)) {
        $message = "Please enter a valid 10-digit phone number.";
    }
    elseif (!in_array($service, $serviceOptions, true)) {
        $message = "Please select a valid service.";
    }
    elseif ($date < date("Y-m-d")) {
        $message = "Please select today or a future date.";
    }
    else {
        $userId = $_SESSION["user_id"];

        $stmt = mysqli_prepare(
            $conn,
            "INSERT INTO bookings
            (user_id, name, email, phone, service, date, time, address, notes)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
        );

        if ($stmt) {
            mysqli_stmt_bind_param(
                $stmt,
                "issssssss",
                $userId,
                $name,
                $email,
                $phone,
                $service,
                $date,
                $time,
                $address,
                $notes
            );

            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_close($stmt);
                header("Location: index.php?booking=success#bookings");
                exit;
            } else {
    $message = "Database error: " . mysqli_stmt_error($stmt);
    mysqli_stmt_close($stmt);
}
        } else {
            $message = "Unable to process booking. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Book a Service - BrightShine</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<div class="modal-overlay open">
    <div class="modal-box">

        <div class="modal-header">
            <h3>Book a Service</h3>
        </div>

        <p style="margin-bottom:15px;">
            Booking for
            <strong><?php echo htmlspecialchars($name); ?></strong>
        </p>

        <?php if ($message != "") { ?>
            <p style="color:red; margin-bottom:15px;">
                <?php echo htmlspecialchars($message); ?>
            </p>
        <?php } ?>

        <form method="POST" action="book.php">

            <div class="form-row">
                <label>Phone</label>
                <input
                    type="tel"
                    name="phone"
                    maxlength="10"
                    pattern="[0-9]{10}"
                    placeholder="10-digit phone number"
                    value="<?php echo htmlspecialchars($_POST["phone"] ?? ""); ?>"
                    required
                >
            </div>

            <div class="form-row">
                <label>Service</label>
                <select name="service" required>
                    <option value="">Select a service</option>

                    <?php foreach ($serviceOptions as $option) { ?>
                        <option
                            value="<?php echo htmlspecialchars($option); ?>"
                            <?php
                            $currentService = $_POST["service"] ?? $selectedService;
                            echo ($currentService === $option) ? "selected" : "";
                            ?>
                        >
                            <?php echo htmlspecialchars($option); ?>
                        </option>
                    <?php } ?>
                </select>
            </div>

            <div class="form-grid">
                <div class="form-row">
                    <label>Date</label>
                    <input
                        type="date"
                        name="date"
                        min="<?php echo date("Y-m-d"); ?>"
                        value="<?php echo htmlspecialchars($_POST["date"] ?? ""); ?>"
                        required
                    >
                </div>

                <div class="form-row">
                    <label>Time</label>
                    <input
                        type="time"
                        name="time"
                        value="<?php echo htmlspecialchars($_POST["time"] ?? ""); ?>"
                        required
                    >
                </div>
            </div>

            <div class="form-row">
                <label>Address</label>
                <textarea name="address" required><?php
                    echo htmlspecialchars($_POST["address"] ?? "");
                ?></textarea>
            </div>

            <div class="form-row">
                <label>Notes (optional)</label>
                <textarea name="notes"><?php
                    echo htmlspecialchars($_POST["notes"] ?? "");
                ?></textarea>
            </div>

            <div class="modal-footer">
                <button class="btn-submit" type="submit">
                    Confirm Booking
                </button>
            </div>

        </form>

        <p style="margin-top:15px; text-align:center;">
            <a href="index.php">Back to Home</a>
        </p>

    </div>
</div>

</body>
</html>
