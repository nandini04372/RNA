<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>About – Roorkee NEET Academy</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; font-family: "Segoe UI", Arial, sans-serif; }

    body {
      background: linear-gradient(135deg, #f5fbff, #eef3ff);
      color: #1f2933;
      animation: pageIn 0.7s ease-out both;
    }
a { text-decoration: none; color: inherit; }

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

     
    main {
      padding: 40px 40px 20px;
    }

    h1 {
      font-size: 26px;
      color: #12345b;
      margin-bottom: 12px;
    }

    .subtitle {
      font-size: 14px;
      color: #4b5663;
      margin-bottom: 30px;
      max-width: 640px;
    }

    .about-grid {
      display: grid;
      grid-template-columns: minmax(0, 2fr) minmax(0, 2fr);
      gap: 24px;
      align-items: flex-start;
    }

    .about-text {
      background: #ffffff;
      border-radius: 16px;
      padding: 20px;
      box-shadow: 0 10px 22px rgba(15, 35, 95, 0.1);
      line-height: 1.7;
      font-size: 14px;
    }

    .about-text p {
      margin-bottom: 12px;
    }

    .highlights {
      margin-top: 6px;
    }

    .highlights li {
      margin-left: 18px;
      margin-bottom: 6px;
    }

    .gallery {
      display: grid;
      grid-template-columns: 1.3fr 1fr;
      grid-template-rows: 1fr 1fr;
      gap: 10px;
    }

    .gallery-item {
      border-radius: 14px;
      overflow: hidden;
      position: relative;
      box-shadow: 0 8px 20px rgba(15, 35, 95, 0.15);
      transform: translateY(20px);
      opacity: 0;
      animation: cardIn 0.7s ease forwards;
    }

    .gallery-item:nth-child(2) { animation-delay: 0.1s; }
    .gallery-item:nth-child(3) { animation-delay: 0.2s; }
    .gallery-item:nth-child(4) { animation-delay: 0.3s; }

    .gallery-item img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
      transition: transform 0.4s ease;
    }

    .gallery-item:hover img {
      transform: scale(1.05);
    }

    .gallery-caption {
      position: absolute;
      left: 10px;
      bottom: 10px;
      background: #ffffffdd;
      padding: 4px 10px;
      border-radius: 12px;
      font-size: 11px;
      color: #12345b;
    }
/* New footer like screenshot */
.site-footer {
  background: #050b13;          /* very dark navy */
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

.footer-logo-block img {
  max-height: 60px;
  margin-bottom: 10px;
}

.footer-logo-block p {
  font-size: 12px;
  color: #9ca3af;
}

/* Column headings */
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

.footer-text a {
  color: #f97316;
  text-decoration: none;
}

.footer-text a:hover {
  text-decoration: underline;
}

/* Email + buttons */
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

/* Bottom row: copyright + socials */
.site-footer-bottom {
  display: flex;
  justify-content: space-between;
  align-items: center;
  flex-wrap: wrap;
  gap: 10px;
  font-size: 12px;
  color: #9ca3af;
}

.footer-socials {
  display: flex;
  align-items: center;
  gap: 14px;
}

.footer-socials a {
  width: 28px;
  height: 28px;
  border-radius: 50%;
  border: 1px solid #9ca3af;
  display: flex;
  justify-content: center;
  align-items: center;
  color: #e5e7eb;
  font-size: 14px;
  text-decoration: none;
  transition: background 0.2s ease, color 0.2s ease, transform 0.2s ease;
}

.footer-socials a:hover {
  background: #f97316;
  color: #0b1120;
  transform: translateY(-1px);
}


/* Responsive footer */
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

    @keyframes cardIn {
      to { transform: translateY(0); opacity: 1; }
    }

    @keyframes pop {
      0%, 100% { transform: scale(1); }
      50% { transform: scale(1.1); }
    }

    @media (max-width: 900px) {
      main { padding: 30px 16px 10px; }
      .about-grid { grid-template-columns: 1fr; }
    
  </style>
</head>
<body>
 <!-- HEADER -->
  <header>
    <div class="logo"><img src="imgs/logo.png" height="80px" width="80px" align="middle">Roorkee NEET Academy</div>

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

  <!-- Mobile menu (hidden on desktop) -->
  <div class="mobile-menu" id="mobileMenu">
    <a href="index.php">Home</a>
    <a href="about.php">About</a>
    <a href="contact.php">Contact</a>
    <a href="feedback.php">Feedback</a>
  </div>
  
<?php include "en.php" ?>
 
  <main>
    <h1>About RNA Coaching</h1>
    <p class="subtitle">A focused learning space that brings together expert teachers, small batches, and disciplined systems to help students reach IITs, NITs, AIIMS, and top medical colleges.</p>

    <div class="about-grid">
      <div class="about-text">
        <p>RNA started as a small classroom with a simple belief: consistent effort in the right direction beats last–minute panic. Today, the institute mentors aspirants for IIT–JEE, NEET, and early foundation years while preserving the same personal attention.</p>
        <p>Faculty members include IIT graduates, medical professionals, and experienced subject experts who design each lecture to move from basics to advanced problem solving. Classes balance concept clarity, solved examples, and time–bound practice so that students can handle board exams and competitive tests together.</p>
        <p>The classroom environment is intentionally calm and academic. Students receive printed notes, curated problem sets, and access to an online portal for tests, solutions, and performance analytics. Periodic mentor–parent meetings ensure that progress and challenges are transparent for everyone involved.</p>
        <ul class="highlights">
          <li>Dedicated JEE and NEET wings with separate academic planners.</li>
          <li>Hybrid model: in–person classes with recorded backup and online doubt sessions.</li>
          <li>Scholarships based on performance in the internal aptitude test.</li>
          <li>Individual mentoring for high–potential and repeaters’ batches.</li>
        </ul>
      </div>

      <div class="gallery">
        <div class="gallery-item" style="grid-row: 1 / 3;">
          <img src="Imgs/Screenshot_20251217_182123_Gallery.jpg" alt="Students solving problems" alt="Smart classroom" />
          <div class="gallery-caption">Smart classroom with board + projection</div>
        </div>
        <div class="gallery-item">
          <img src="Imgs/20251204_102259.jpg" alt="Students solving problems" />
          <div class="gallery-caption">Students solving JEE/NEET sheets</div>
        </div>
        <div class="gallery-item">
          <img src="https://images.pexels.com/photos/5212325/pexels-photo-5212325.jpeg" alt="Faculty explaining concept" />
          <div class="gallery-caption">Faculty breaking down tough concepts</div>
        </div>
      </div>
    </div>
  </main>

  <footer class="site-footer">
  <div class="site-footer-top">
    <!-- Left: Logo & text -->
    <div class="footer-logo-block">
      <!-- Replace src with your logo if you have one -->
      <!-- <img src="your-logo.png" alt="Apex IIT–JEE & NEET Coaching" /> -->
      <h2 style="font-size:22px; font-weight:700; color:#f9fafb; margin-bottom:4px;">
        Roorkee NEET Academy
      </h2>
      <p>Focused preparation for IIT–JEE, NEET and foundation batches with disciplined classroom systems.</p>
    </div>

    <!-- Middle: Visit our location -->
    <div>
      <div class="footer-heading">Visit Our Location</div>
      <div class="footer-text">
        Opposite D.A.V College, Roorkee, Haridwar, <br />
       Uttarakhand – 247667<br />
        
      </div>
    </div>

    <!-- Right: Call + email + login buttons -->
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
      Managed by <span style="color:#fbbf24;">Nandini Verma</span>
    </div>
  </div>
</footer>

  <script>
    // Toggle mobile menu
    const hamburger = document.getElementById("hamburger");
    const mobileMenu = document.getElementById("mobileMenu");

    hamburger.addEventListener("click", () => {
      mobileMenu.classList.toggle("show");
    });
  </script>

</body>
</html>
