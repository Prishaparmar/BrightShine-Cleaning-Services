
<?php
session_start();
include "db.php";

$myBookings = [];

if (isset($_SESSION["user_id"])) {
    $userId = $_SESSION["user_id"];

    $stmt = mysqli_prepare(
        $conn,
        "SELECT service, date, time, address
         FROM bookings
         WHERE user_id = ?
         ORDER BY id DESC"
    );

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "i", $userId);
        mysqli_stmt_execute($stmt);

        mysqli_stmt_bind_result(
            $stmt,
            $service,
            $date,
            $time,
            $address
        );

        while (mysqli_stmt_fetch($stmt)) {
            $myBookings[] = [
                "service" => $service,
                "date" => $date,
                "time" => $time,
                "address" => $address
            ];
        }

        mysqli_stmt_close($stmt);
    }
}
?>
F
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Bright Shine Services </title>
<link rel="stylesheet" href="css/style.css?v=2">
</head>
<body>

  <header>
    <div class="logo">
      <div class="logo-icon">✦</div>
      <h1>BrightShine</h1>
    </div>
    <nav>
      <a href="#about">About</a>
      <a href="#services">Services</a>
      <a href="#how">How it works</a>
      <a href="#contact">Contact</a>
      <a href="#bookings">My bookings</a>
    </nav>
    <div id="authButtons" style="display:flex; gap:10px;">
    <?php if (isset($_SESSION["user_id"])) { ?>
        <span>Welcome, <?php echo htmlspecialchars($_SESSION["user_name"]); ?>!</span>
        <a class="btn-outline" href="logout.php">Logout</a>
    <?php } else { ?>
        <a class="btn-outline" href="login.php">Login</a>
        <a class="btn-primary" href="register.php">Register</a>
    <?php } ?>
</div>
  </header>

  <div class="hero">
    <div class="hero-badge">✦ Trusted by 5,000+ homes in Mumbai</div>
    <h2>Shining Homes,<br>Happy Hearts</h2>
    <p>Professional cleaning services at your doorstep. Book in 60 seconds, we handle the rest.</p>
    <div class="hero-btns">
      <button class="btn-primary" onclick="window.location.href='book.php'">Book Now</button>
      <button class="btn-outline" onclick="document.getElementById('services').scrollIntoView({behavior:'smooth'})">View Services</button>
    </div>
  </div>

  <div class="stats-bar">
    <div class="stat"><div class="stat-num">5,000+</div><div class="stat-label">Happy customers</div></div>
    <div class="stat"><div class="stat-num">98%</div><div class="stat-label">Satisfaction rate</div></div>
    <div class="stat"><div class="stat-num">500+</div><div class="stat-label">Cleanings/month</div></div>
    <div class="stat"><div class="stat-num">3 hrs</div><div class="stat-label">Avg. response time</div></div>
  </div>

  <div id="services" class="section services">
    <div class="section-label">What we offer</div>
    <h2>Our Services</h2>
    <p class="section-sub">From a single room to your full home — we've got you covered with trained staff and quality products.</p>
    <div class="grid">

      <div class="card">
        <div class="card-icon">🛏️</div>
        <h3>Room Cleaning</h3>
        <p class="card-desc">Deep clean of any single room including dusting and mopping</p>
        <div class="card-price">₹500 <span>/ room</span></div>
       <a href="book.php">Book Now</a>      </div>

      <div class="card">
        <div class="card-icon">🏠</div>
        <h3>1BHK Cleaning</h3>
        <p class="card-desc">Complete 1BHK — all rooms, kitchen, and bathroom</p>
        <div class="card-price">₹2,000 <span>/ visit</span></div>
       <a href="book.php">Book Now</a>
      </div>

      <div class="card" style="border: 2px solid #1a5ea8;">
        <div class="popular-badge">Most popular</div>
        <div class="card-icon">🏡</div>
        <h3>2BHK Cleaning</h3>
        <p class="card-desc">Full 2BHK clean — ideal for families and working couples</p>
        <div class="card-price">₹3,000 <span>/ visit</span></div>
        <a href="book.php">Book Now</a>
      </div>

      <div class="card">
        <div class="card-icon">🍳</div>
        <h3>Kitchen Cleaning</h3>
        <p class="card-desc">Hob, counters, sink, tiles — full kitchen degreasing</p>
        <div class="card-price">₹1,200 <span>/ visit</span></div>
        <a href="book.php">Book Now</a>
      </div>

      <div class="card">
        <div class="card-icon">🚿</div>
        <h3>Bathroom Cleaning</h3>
        <p class="card-desc">Scrubbing, descaling, sanitizing — squeaky clean</p>
        <div class="card-price">₹600 <span>/ bathroom</span></div>
        <a href="book.php">Book Now</a>
      </div>

      <div class="card">
        <div class="card-icon">🛋️</div>
        <h3>Sofa Cleaning</h3>
        <p class="card-desc">Foam extraction and fabric treatment for all sofa types</p>
        <div class="card-price">₹1,000 <span>/ sofa</span></div>
      <a href="book.php">Book Now</a>
      </div>

    </div>
  </div>

  <div id="how" class="section">
    <div class="section-label">Simple process</div>
    <h2>How it works</h2>
    <p class="section-sub">Get your home cleaned in three easy steps.</p>
    <div class="steps-grid">
      <div class="step">
        <div class="step-num">1</div>
        <h3>Book</h3>
        <p>Pick your service, date, and time slot online in seconds</p>
      </div>
      <div class="step">
        <div class="step-num">2</div>
        <h3>We clean</h3>
        <p>Trained professionals arrive on time with all equipment</p>
      </div>
      <div class="step">
        <div class="step-num">3</div>
        <h3>Enjoy!!!</h3>
        <p>Come home to a spotless, fresh-smelling space</p>
      </div>
    </div>
  </div>

  <div id="about" class="section about-section">
    <div class="section-label">Who we are</div>
    <h2>About BrightShine</h2>
    <p class="section-sub">Mumbai's trusted cleaning partner since 2019.</p>
    <div class="about-grid">
      <div class="about-card">
        <h4>✦ Trained staff</h4>
        <p>All cleaners are background-verified and trained in our 2-week program before their first visit.</p>
      </div>
      <div class="about-card">
        <h4>✦ Eco-friendly products</h4>
        <p>We use non-toxic, biodegradable cleaning solutions — safe for kids, pets, and the planet.</p>
      </div>
      <div class="about-card">
        <h4>✦ Fully insured</h4>
        <p>Every booking is covered. If anything is damaged, we take full responsibility — no questions asked.</p>
      </div>
    </div>
  </div>

  
<div id="bookings" class="bookings-section">
    <div class="bookings-inner">
        <h2>My bookings</h2>

        <div id="bookingList">

            <?php if (!isset($_SESSION["user_id"])) { ?>

                <div class="empty-state">
                    <p>Please log in to view your bookings.</p>
                    <a href="login.php">Login</a>
                </div>

            <?php } elseif (empty($myBookings)) { ?>

                <div class="empty-state">
                    <div class="empty-icon">📋</div>
                    <p>No bookings yet. Use "Book Now" to get started.</p>
                </div>

            <?php } else { ?>

                <?php foreach ($myBookings as $booking) { ?>

                    <div class="booking-card">
                        <h3>
                            <?php echo htmlspecialchars($booking["service"]); ?>
                        </h3>

                        <p>
                            <strong>Date:</strong>
                            <?php echo htmlspecialchars($booking["date"]); ?>
                        </p>

                        <p>
                            <strong>Time:</strong>
                            <?php echo htmlspecialchars(substr($booking["time"], 0, 5)); ?>
                        </p>

                        <p>
                            <strong>Address:</strong>
                            <?php echo htmlspecialchars($booking["address"]); ?>
                        </p>
                    </div>

                <?php } ?>

            <?php } ?>

        </div>
    </div>
</div>

  <div id="contact" class="section contact-section">
    <div class="section-label" style="color: rgba(255,255,255,0.6);">Get in touch</div>
    <h2>Contact us</h2>
    <p style="color: rgba(255,255,255,0.7); margin-bottom: 32px; font-size: 15px;">Available Mon–Sat, 8am–8pm</p>
    <div class="contact-grid">
      <div class="contact-card">
        <h4>Email</h4>
        <p>support@brightshine.com</p>
      </div>
      <div class="contact-card">
        <h4>Phone</h4>
        <p>+91 98765 43210</p>
      </div>
      <div class="contact-card">
        <h4>Location</h4>
        <p>Mumbai, Maharashtra</p>
      </div>
    </div>
  </div>

  <footer>
    <p>© 2025 BrightShine Company · Shining homes across Mumbai</p>
  </footer>


  <div class="toast" id="toast"></div>
  <div class="modal-overlay" id="authModal">
  <div class="modal-box">
    <div class="modal-header">
      <h3 id="authTitle">Login</h3>
      <button class="modal-close" onclick="closeAuth()">✕</button>
    </div>

    <div class="form-row" id="nameRow" style="display:none;">
  <label>Name</label>
  <input type="text" id="auth-name">
</div>
    <div class="form-row">
      <label>Email</label>
      <input type="email" id="auth-email">
    </div>

    <div class="form-row">
      <label>Password</label>
      <input type="password" id="auth-password">
    </div>

    <div class="modal-footer">
      <button class="btn-submit" onclick="handleAuth()">Submit</button>
    </div>
  </div>
</div>
 <script src="js/script.js"></script>
</body>
</body>
</html>
