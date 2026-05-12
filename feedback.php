<?php
include("db_connect.php");

// Initialize variables for form repopulation
$name = $course = $overallrating = $worked_well = $improve = "";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["fdbk"])) {  // Fixed: was "slot_form"
    $name = trim($_POST["name"] ?? "");
    $course = trim($_POST["course"] ?? "");
    $overallrating = trim($_POST["rating"] ?? "");
    $worked_well = trim($_POST["workedWell"] ?? "");  // Note: name mismatch with DB
    $improve = trim($_POST["improve"] ?? "");

    $errors = [];
    if (empty($name)) $errors[] = "Student name is required.";
    if (empty($course)) $errors[] = "Course is required.";
    if (empty($overallrating) || !in_array($overallrating, ['1','2','3','4','5'])) $errors[] = "Please select rating 1-5.";
    if (empty($worked_well)) $errors[] = "What worked well is required.";
    if (empty($improve)) $errors[] = "Improvement suggestions required.";

    // ONLY insert if NO errors
    if (empty($errors)) {
        // Use prepared statement to prevent SQL injection [web:14]
        $stmt = $mysqli->prepare("INSERT INTO feedback (name, course, rating, worked_well, improve) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("ssiss", $name, $course, $overallrating, $worked_well, $improve);
        
        if ($stmt->execute()) {
            $success = "Thank you! Feedback submitted successfully.";
            // Reset form vars after success
            $name = $course = $overallrating = $worked_well = $improve = "";
        } else {
            $error_msg = "Database error: " . $mysqli->error;
        }
        $stmt->close();
    } else {
        $error_msg = implode("<br>", $errors);  // Show all errors
    }
}
?>
 
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Feedback – Roorkee NEET Academy</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <style>
    * { box-sizing:border-box;margin:0;padding:0;font-family:"Segoe UI",Arial,sans-serif; }

    body {
      background:linear-gradient(135deg,#f5fbff,#eef3ff);
      color:#1f2933;
    }

    a { text-decoration:none;color:inherit; }

    /* Header */
    header {
      box-shadow:0 5px 5px silver;
      display:flex;
      align-items:center;
      justify-content:space-between;
      padding:12px 20px;
      background:#263858;
      color:#f8f9fa;
      position:sticky;
      top:0;
      z-index:100;
    }
    .logo {
      font-weight:700;
      font-size:24px;
      color:#ffffffcc;
    }
    .logo img {
      vertical-align:middle;
      margin-right:8px;
      border-radius:50%;
    }
    nav { display:flex;align-items:center;gap:18px; }
    nav a {
      margin:0 8px;
      font-size:15px;
      padding-bottom:3px;
      border-bottom:2px solid transparent;
      transition:border-color .2s,color .2s;
    }
    nav a:hover { border-color:#1f60c4;color:#1f60c4; }

    .hamburger {
      display:none;
      flex-direction:column;
      gap:4px;
      cursor:pointer;
      margin-left:14px;
    }
    .hamburger span {
      width:24px;height:2px;border-radius:2px;background:#f9fafb;
    }
    .mobile-menu {
      display:none;
      flex-direction:column;
      background:#050b12;
      border-top:1px solid #1f2933;
    }
    .mobile-menu a {
      padding:10px 20px;
      border-bottom:1px solid #1f2933;
      font-size:15px;
      color:#f9fafb;
    }
    .mobile-menu a:last-child { border-bottom:none; }
    .mobile-menu.show { display:flex; }

    @media (max-width:900px){
      nav{display:none;}
      .hamburger{display:flex;}
    }

    main { padding:32px 32px 24px; }
    h1 { font-size:26px;color:#12345b;margin-bottom:10px; }
    .subtitle { font-size:14px;color:#4b5663;margin-bottom:24px;max-width:640px; }

    .layout {
      display:grid;
      grid-template-columns:minmax(0,2fr) minmax(0,2fr);
      gap:22px;
      align-items:flex-start;
    }
    @media(max-width:900px){
      main{padding:24px 16px;}
      .layout{grid-template-columns:1fr;}
    }

    .card {
      background:#ffffff;
      border-radius:16px;
      padding:20px;
      box-shadow:0 10px 22px rgba(15,35,95,0.1);
    }
    .card h2 {
      font-size:18px;
      margin-bottom:10px;
      color:#1f60c4;
    }

    label {
      display:block;
      font-size:13px;
      margin-top:10px;
      margin-bottom:4px;
    }
    input,textarea {
      width:100%;
      padding:8px 10px;
      border-radius:8px;
      border:1px solid #c4ceda;
      font-size:13px;
    }
    textarea { min-height:90px;resize:vertical; }

    .status {
      margin-bottom:10px;
      padding:8px 10px;
      font-size:13px;
      border-radius:8px;
      display:none;
    }
    .success { background:#dcfce7;color:#166534;border:1px solid #86efac; }
    .error   { background:#fee2e2;color:#b91c1c;border:1px solid #fecaca; }

    button,.slot-btn {
      margin-top:14px;
      padding:8px 16px;
      border-radius:16px;
      border:none;
      background:#1f60c4;
      color:#ffffff;
      font-size:13px;
      cursor:pointer;
    }
    button:hover,.slot-btn:hover { background:#164a93; }

    /* Star rating */
    .star-rating {
      display:flex;
      gap:6px;
      margin-top:6px;
      font-size:22px;
      cursor:pointer;
    }
    .star {
      color:#9ca3af;
      transition:color .2s,transform .2s;
    }
    .star.selected {
      color:#facc15;
      transform:translateY(-1px) scale(1.05);
    }

    /* Right panel text + images */
    .side-panel { font-size:14px;line-height:1.7; }
    .side-panel h3 {
      font-size:16px;
      color:#12345b;
      margin-top:12px;
      margin-bottom:6px;
    }
    .side-gallery {
      display:grid;
      grid-template-columns:repeat(2,minmax(0,1fr));
      gap:10px;
      margin-top:10px;
    }
    .side-gallery img {
      width:100%;
      height:90px;
      object-fit:cover;
      border-radius:10px;
      box-shadow:0 6px 16px rgba(15,35,95,0.15);
    }

    /* Footer */
.site-footer {
  background: #050b13;
  color: #e5e7eb;
  padding: 28px 40px 18px;
  font-size: 13px;
}

.site-footer-top {
  display: grid;
  grid-template-columns: minmax(0, 2.2fr) minmax(0, 2fr) minmax(0, 2fr);
  gap: 32px;
  align-items: flex-start;
  border-bottom: 1px solid #111827;
  padding-bottom: 16px;
  margin-bottom: 12px;
}

.footer-logo-block p {
  font-size: 12px;
  color: #9ca3af;
}

.footer-heading {
  font-weight: 700;
  font-size: 14px;
  margin-bottom: 6px;
  color: #f9fafb;
}

.footer-text {
  font-size: 13px;
  color: #d1d5db;
  line-height: 1.7;
}

.footer-email {
  margin-bottom: 6px;
  font-size: 13px;
}

.footer-login-buttons {
  display: flex;
  flex-wrap: wrap;
  gap: 8px;
  margin-top: 6px;
}

.footer-login-buttons a {
  display: inline-block;
  padding: 6px 14px;
  border-radius: 4px;
  background: #dc5a5a;
  color: #ffffff;
  font-size: 12px;
  font-weight: 600;
  text-decoration: none;
  box-shadow: 0 3px 8px rgba(220, 90, 90, 0.4);
  transition: background 0.2s ease, transform 0.2s ease;
}

.footer-login-buttons a:hover {
  background: #b23232;
  transform: translateY(-1px);
}

.site-footer-bottom {
  display: flex;
  justify-content: space-between;
  align-items: center;
  flex-wrap: wrap;
  gap: 10px;
  font-size: 12px;
  color: #9ca3af;
}

@media (max-width: 900px) {
  .site-footer-top {
    grid-template-columns: 1fr;
  }
}

@media (max-width: 600px) {
  .site-footer {
    padding: 22px 16px 14px;
  }
  .site-footer-bottom {
    flex-direction: column;
    align-items: flex-start;
  }
}
  </style>
</head>
<body>
<header>
  <div class="logo">
    <img src="imgs/logo.png" width="60" height="60" alt="Logo">
    Roorkee NEET Academy
  </div>

  <nav>
      <a href="index.php">Home</a>
      <a href="about.php">About</a>
      <a href="contact.php">Contact</a>
      <a href="feedback.php">Feedback</a>
    </nav>

    <!-- Hamburger for mobile -->
    <div class="hamburger" id="hamburger">
      <span></span>
      <span></span>
      <span></span>
    </div>
</header>

<!-- Mobile menu -->
<div class="mobile-menu" id="mobileMenu">
  <a href="index.php">Home</a>
  <a href="about.php">About</a>
  <a href="contact.php">Contact</a>
  <a href="feedback.html">Feedback</a>
</div>

<main>
  <h1>Share your feedback</h1>
  <p class="subtitle">Your feedback helps refine teaching, testing and mentoring at Roorkee NEET Academy for future IIT‑JEE, NEET and Foundation batches.</p>

  <div class="layout">
    <!-- LEFT: feedback form -->
    <div class="card">
      <h2>Feedback form</h2>

      <div id="statusBox" class="status"></div>

      <form id="feedbackForm" action="" method="POST">
    <!-- Add status display for PHP messages -->
    <?php if (isset($success)): ?>
        <div class="status success" style="display:block;"><?php echo $success; ?></div>
    <?php endif; ?>
    <?php if (isset($error_msg)): ?>
        <div class="status error" style="display:block;"><?php echo $error_msg; ?></div>
    <?php endif; ?>

    <label for="name">Name *</label>
    <input type="text" id="name" name="name" placeholder="Enter your name" value="<?php echo htmlspecialchars($name); ?>" required>

    <label for="course">Course *</label>
    <input type="text" id="course" name="course" placeholder="Enter your course(IIT‑JEE,NEET,Foundation)" value="<?php echo htmlspecialchars($course); ?>" required>

    <label>Overall rating (1–5) *</label>
    <input type="hidden" id="ratingValue" name="rating" value="<?php echo htmlspecialchars($overallrating); ?>" required>
    <div class="star-rating" id="starRating">
        <span class="star" data-value="1">★</span>
        <span class="star" data-value="2">★</span>
        <span class="star" data-value="3">★</span>
        <span class="star" data-value="4">★</span>
        <span class="star" data-value="5">★</span>
    </div>

    <label for="worked_well">What worked well? *</label>
    <textarea id="worked_well" name="workedWell" placeholder="Give your review" required><?php echo htmlspecialchars($worked_well); ?></textarea>

    <label for="improve">What can improve? *</label>
    <textarea id="improve" name="improve" placeholder="What we can improve" required><?php echo htmlspecialchars($improve); ?></textarea>

    <input type="submit" class="slot-btn" value="Submit" name="fdbk">
</form>

    </div>

    <!-- RIGHT: continuous improvement + campus life -->
    <div class="card">
      <div class="side-panel">
        <h2>Continuous improvement culture</h2>
        <p>Every term, feedback from students and parents is reviewed by the academic and mentoring teams to refine teaching plans, sheets, and test schedules. Meaningful suggestions quickly flow into batch‑wise changes so that the next month is better than the previous one.</p>
        <p>Inputs from you have already led to smaller doubt sessions, flexible test timing, clearer communication and more structured revision. Your comments here continue that cycle of improvement for upcoming aspirants.</p>

        <h3>Life on campus</h3>
        <div class="side-gallery">
          <img src="https://images.pexels.com/photos/5212344/pexels-photo-5212344.jpeg" alt="Self study hall">
          <img src="https://images.pexels.com/photos/5212343/pexels-photo-5212343.jpeg" alt="Doubt session">
          <img src="https://images.pexels.com/photos/5212341/pexels-photo-5212341.jpeg" alt="Test day">
          <img src="https://images.pexels.com/photos/5212340/pexels-photo-5212340.jpeg" alt="Mentor interaction">
        </div>
      </div>
    </div>
  </div>
</main>

<footer class="site-footer">
  <div class="site-footer-top">
    <div class="footer-logo-block">
      <h2 style="font-size:22px; font-weight:700; color:#f9fafb; margin-bottom:4px;">
        Roorkee NEET Academy
      </h2>
      <p>Focused preparation for IIT–JEE, NEET and foundation batches with disciplined classroom systems.</p>
    </div>

    <div>
      <div class="footer-heading">Visit Our Location</div>
      <div class="footer-text">
        Opposite D.A.V College, Roorkee, Haridwar,<br />
        Uttarakhand – 247667<br />
      </div>
    </div>

    <div>
      <div class="footer-heading">Give Us a Call</div>
      <div class="footer-text">
        +91-9917523625, 9897058349<br />
        (08:00 AM to 08:00 PM)
      </div>
      <div style="height:8px;"></div>

      <div class="footer-heading">Send Us a Message</div>
      <div class="footer-email">roorkeeneetacademyrNa@gmail.com</div>

      <div class="footer-login-buttons">
        <a href="signin.php">Employee Log‑in</a>
      </div>
    </div>
  </div>

  <div class="site-footer-bottom">
    <div>
      Roorkee Neet Academy © 2025. All Rights Reserved.
      <br />
      Managed by <span style="color:#fbbf24;">nandiniv8887@gmail.com</span>
    </div>
  </div>
</footer>

<script>
// Mobile menu toggle
const hamburger = document.getElementById("hamburger");
const mobileMenu = document.getElementById("mobileMenu");
hamburger.addEventListener("click", () => {
    mobileMenu.classList.toggle("show");
});

// Star rating interaction ONLY (no form submission handling)
const stars = document.querySelectorAll("#starRating .star");
const ratingInput = document.getElementById("ratingValue");

stars.forEach(star => {
    star.addEventListener("click", () => {
        const value = star.getAttribute("data-value");
        ratingInput.value = value;
        stars.forEach(s => {
            s.classList.toggle("selected", s.getAttribute("data-value") <= value);
        });
    });
});

// REMOVE the form submit event listener that was blocking submission!

  // Simple front-end validation + fake submit
  /*const form = document.getElementById("feedbackForm");
  const statusBox = document.getElementById("statusBox");

  form.addEventListener("submit", function(e){
    e.preventDefault();

    if (ratingInput.value === "0") {
      statusBox.className = "status error";
      statusBox.textContent = "Please select a rating from 1 to 5.";
      statusBox.style.display = "block";
      return;
    }

    statusBox.className = "status success";
    statusBox.textContent = "Thank you! Your feedback has been recorded.";
    statusBox.style.display = "block";

    form.reset();
    ratingInput.value = "0";
    stars.forEach(s => s.classList.remove("selected"));
  });*/
</script>
</body>
</html>
