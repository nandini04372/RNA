<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>IIT JEE NEET Coaching - Home</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; font-family: "Segoe UI", Arial, sans-serif; }

    body {
      background: linear-gradient(135deg, #f5fbff, #eef3ff);
      color: #1f2933;
    }

    a { text-decoration: none; color: inherit; }

    /* HEADER WITH HAMBURGER */
    header {
      box-shadow: 0 5px 5px silver;
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 12px 20px;
      background: #263858;
      color: #f8f9fa;
      position: sticky;
      top: 0;
      z-index: 100;
    }

    .logo {
      font-weight: 700;
      font-size: 30px;
      color: #ffffffcc;
    }



    nav {
      display: flex;
      align-items: center;
      gap: 18px;
    }

    nav a {
      margin: 0 12px;
      font-size: 15px;
      padding-bottom: 3px;
      border-bottom: 2px solid transparent;
      transition: border-color 0.2s ease, color 0.2s ease;
    }

    nav a:hover {
      border-color: #1f60c4;
      color: #1f60c4;
    }

    .auth-buttons button {
      margin-left: 10px;
      padding: 6px 12px;
      border-radius: 18px;
      border: 1px solid #1f60c4;
      background: #ffffff;
      color: #1f60c4;
      cursor: pointer;
      font-size: 13px;
      transition: background 0.2s ease, color 0.2s ease, transform 0.2s ease;
    }

    .auth-buttons button:hover {
      background: #1f60c4;
      color: #ffffff;
      transform: translateY(-1px);
    }

    /* Hamburger icon */
    .hamburger {
      display: none;
      flex-direction: column;
      gap: 4px;
      cursor: pointer;
      margin-left: 14px;
    }
    .hamburger span {
      width: 20px;
      height: 2px;
      background: #f8f9fa;
      border-radius: 2px;
    }

    /* Mobile menu (hidden on desktop) */
    .mobile-menu {
      display: none;
      flex-direction: column;
      background: #111827;
      padding: 8px 16px 10px;
      gap: 6px;
    }
    .mobile-menu a {
      color: #e5e7eb;
      font-size: 14px;
      padding: 4px 0;
      border-bottom: 1px solid rgba(55, 65, 81, 0.6);
    }
    .mobile-menu a:last-child {
      border-bottom: none;
    }
    .mobile-menu.show {
      display: flex;
    }

    /* TOP SECTION (LEFT SLIDER + RIGHT TABS) */
    .top-feature-row {
      margin: 20px 0px;
      padding: 18px 20px 0;
    }

    .two-column {
      display: grid;
      grid-template-columns: minmax(0, 3fr) minmax(0, 2.5fr);
      gap: 16px;
      align-items: stretch;
    }

    /* Left slider */
    .slider-box {
      background: #ffffff;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 10px 24px rgba(15, 23, 42, 0.18);
      position: relative;
    }

    .slider-img {
      width: 100%;
      height: 260px;
      object-fit: cover;
      display: none;
    }
    .slider-img.active {
      display: block;
    }

    /* Right blog / tabs box */
    .info-box {
      background: #111827; /* black-greyish */
      border-radius: 12px;
      color: #e5e7eb;
      box-shadow: 0 10px 24px rgba(15, 23, 42, 0.6);
      display: flex;
      flex-direction: column;
      transition: transform 0.25s ease, box-shadow 0.25s ease;
    }

    .info-box:hover {
      transform: translateY(-4px);
      box-shadow: 0 18px 36px rgba(15, 23, 42, 0.9);
    }

    .info-tabs {
      display: flex;
      border-bottom: 1px solid #374151;
    }

    .info-tab-btn {
      flex: 1;
      padding: 10px 8px;
      font-size: 14px;
      font-weight: 600;
      text-align: center;
      border: none;
      background: transparent;
      color: #d1d5db;
      cursor: pointer;
      border-bottom: 3px solid transparent;
      transition: color 0.2s ease, border-color 0.2s ease, background 0.2s ease, transform 0.2s ease;
    }

    .info-tab-btn.active {
      color: #3b82f6;              /* blue */
      border-color: #3b82f6;
      background: #020617;
      transform: translateY(-1px);
    }

    .info-content {
      padding: 14px 14px 16px;
      flex: 1;
    }

    .info-content-item {
      display: none;
      font-size: 13px;
      line-height: 1.6;
    }
    .info-content-item.active {
      display: block;
    }

    .info-content-item h5 {
      font-size: 15px;
      font-weight: 700;
      margin-bottom: 6px;
      color: #f9fafb;
    }

    .info-content-item ul {
      padding-left: 18px;
    }

    .info-form label {
      font-size: 13px;
      font-weight: 600;
      margin-bottom: 2px;
      display: block;
    }

    .info-form input,
    .info-form textarea {
      width: 100%;
      padding: 6px 8px;
      border-radius: 6px;
      border: 1px solid #4b5563;
      background: #020617;
      color: #e5e7eb;
      font-size: 13px;
      margin-bottom: 6px;
    }

    .info-form textarea {
      resize: vertical;
      min-height: 56px;
    }

    .info-form button {
      padding: 6px 12px;
      border-radius: 16px;
      border: none;
      background: #3b82f6;
      color: #ffffff;
      font-size: 13px;
      font-weight: 600;
      cursor: pointer;
    }

    .info-form button:hover {
      background: #2563eb;
    }

    @media (max-width: 900px) {
      header { padding: 10px 16px; }
      nav { display: none; }       /* hide desktop nav */
      .hamburger { display: flex; }

      .two-column {
        grid-template-columns: 1fr;
      }
      .slider-img {
        height: 220px;
      }
    }

    @media (max-width: 600px) {
      .top-feature-row {
        padding: 14px 12px 0;
      }
    }

 /* Image popup overlay */
.img-popup-overlay {
  position: fixed;
  inset: 0;
  background: rgba(15, 23, 42, 0.55);
  display: flex;
  justify-content: center;
  align-items: center;
  z-index: 200;
  opacity: 0;
  visibility: hidden;
  transition: opacity 0.3s ease, visibility 0.3s ease;
}

/* small centered box */
.img-popup-box {
  position: relative;
  background: #ffffff;
  border-radius: 14px;
  padding: 10px;
  max-width: 420px;   /* small size */
  width: 80%;
  box-shadow: 0 18px 40px rgba(0, 0, 0, 0.4);
  transform: translateY(20px) scale(0.96);
  transition: transform 0.3s ease;
}

.img-popup-box img {
  width: 100%;
  height: auto;
  display: block;
  border-radius: 10px;
}

/* close button */
.img-popup-close {
  position: absolute;
  top: 6px;
  right: 8px;
  width: 24px;
  height: 24px;
  border-radius: 50%;
  border: none;
  background: #111827;
  color: #ffffff;
  font-size: 16px;
  cursor: pointer;
}

/* active state */
.img-popup-overlay.active {
  opacity: 1;
  visibility: visible;
}

.img-popup-overlay.active .img-popup-box {
  transform: translateY(0) scale(1);
}


    /* Why Us */
    .section{text-align: center;margin: 0 0 20px 0px;}
    .why-us {
      margin: 20px 0px;
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
      gap: 18px;
    }

    .why-card {
      background: #ffffff;
      border-radius: 14px;
      padding: 18px;
      box-shadow: 0 6px 14px rgba(15, 35, 95, 0.08);
      transform: translateY(20px);
      opacity: 0;
      transition: transform 0.5s ease, box-shadow 0.3s ease, opacity 0.5s ease;
    }

    .why-card h3 {
      margin-bottom: 8px;
      font-size: 16px;
      color: #1f60c4;
    }

    .why-card p {
      font-size: 14px;
      line-height: 1.6;
    }

    .why-card.visible {
      transform: translateY(0);
      opacity: 1;
    }

    .why-card:hover {
      box-shadow: 0 12px 24px rgba(15, 35, 95, 0.16);
    }

    /* Pricing */
    .pricing-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 20px;
      margin-top: 10px;
    }

    .price-card {
      background: #ffffff;
      border-radius: 16px;
      padding: 18px;

      /* Slightly colored shadow, different from why-us */
      box-shadow: 0 12px 24px rgba(45, 120, 220, 0.18);
      position: relative;
      overflow: hidden;
      transition: transform 0.25s ease, box-shadow 0.25s ease;
    }

    .price-card:hover {
      transform: translateY(-4px);
      box-shadow: 0 18px 34px rgba(54, 144, 255, 0.25);
    }

    .price-tag {
      position: absolute;
      top: 12px;
      right: 12px;
      background: #1f60c4;
      color: #ffffff;
      padding: 4px 10px;
      border-radius: 12px;
      font-size: 12px;
    }

    .price-card h3 {
      margin-top: 10px;
      margin-bottom: 6px;
      font-size: 17px;
    }

    .price-card p {
      font-size: 13px;
      line-height: 1.6;
      margin-bottom: 10px;
    }

    .course-img-wrap {
      border-radius: 10px;
      overflow: hidden;
      height: 120px;
      margin-bottom: 10px;
    }

    .course-img-wrap img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
    }

    .price-card ul {
      margin-left: 18px;
      font-size: 13px;
      margin-bottom: 10px;
    }

    .price-card button {
      padding: 8px 14px;
      border-radius: 16px;
      border: none;
      background: #1f60c4;
      color: #ffffff;
      font-size: 13px;
      cursor: pointer;
      transition: background 0.2s ease;
    }

    .price-card button:hover {
      background: #164a93;
    }
    /* Sticky enquiry tab on right middle */
.enquiry-tab {
  position: fixed;
  right: 0;
  top: 50%;
  transform: translateY(-50%);
  z-index: 80;
}

.enquiry-tab button {
  writing-mode: vertical-rl;     /* vertical text like example */
  text-orientation: mixed;
  padding: 14px 8px;
  border: none;
  border-radius: 8px 0 0 8px;    /* rounded on left side */
  cursor: pointer;
  font-size: 13px;
  font-weight: 700;
  letter-spacing: 0.06em;
  color: #ffffff;
  background: linear-gradient(135deg, #f97316, #ec4899); /* vibrant orange‑pink */
  box-shadow: 0 8px 20px rgba(249, 115, 22, 0.45);
  text-transform: uppercase;
  transition: transform 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
}

.enquiry-tab button:hover {
  transform: translateX(-3px);
  box-shadow: 0 12px 26px rgba(236, 72, 153, 0.55);
  background: linear-gradient(135deg, #ec4899, #6366f1);
}


    /* Extended testimonial slider */
#testimonials-extended h2 {
  font-size: 22px;
  margin-bottom: 16px;
  color: #12345b;
  text-align: center;
}

.testimonial-extended-wrapper {
  max-width: 900px;
  margin: 0 auto;
  background: #ffffff;
  border-radius: 18px;
  padding: 20px;
  box-shadow: 0 8px 22px rgba(15, 35, 95, 0.12);
  overflow: hidden;
  position: relative;
}

.testimonial-extended-inner {
  display: flex;
  transition: transform 0.6s ease;
}

/* Single card */
.testimonial-card {
  min-width: 100%;
  padding: 12px 8px 8px;
  border-radius: 14px;
  background: #f8fafc;
  box-shadow: 0 6px 16px rgba(15, 23, 42, 0.12);
  transition: transform 0.25s ease, box-shadow 0.25s ease, background 0.25s ease;
}

.testimonial-card p {
  font-size: 14px;
  margin-bottom: 8px;
  line-height: 1.6;
  color: #111827;
}

.testimonial-card span {
  font-size: 13px;
  color: #4b5563;
  font-weight: 600;
}

/* Hover pop + blue shade */
.testimonial-card:hover {
  transform: translateY(-4px);
  background: #e0f2fe;
  box-shadow: 0 14px 30px rgba(37, 99, 235, 0.45); /* blue glow */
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


    /* Slot booking popup 
    .overlay {
      position: fixed;
      inset: 0;
      background: rgba(4, 18, 35, 0.55);
      display: flex;
      justify-content: center;
      align-items: center;
      z-index: 100;
      opacity: 0;
      visibility: hidden;
      transition: opacity 0.3s ease, visibility 0.3s ease;
    }

    .overlay.active {
      opacity: 1;
      visibility: visible;
    }

    .popup {
      background: #ffffff;
      border-radius: 18px;
      max-width: 420px;
      width: 90%;
      padding: 22px 20px;
      box-shadow: 0 18px 40px rgba(0, 0, 0, 0.25);
      transform: translateY(30px);
      transition: transform 0.3s ease;
    }

    .overlay.active .popup {
      transform: translateY(0);
    }

    .popup h3 {
      font-size: 18px;
      margin-bottom: 6px;
      color: #12345b;
    }

    .popup p {
      font-size: 13px;
      margin-bottom: 12px;
      color: #4b5663;
    }

    .popup form {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 10px;
      margin-bottom: 12px;
    }

    .popup form input,
    .popup form select {
      padding: 7px 9px;
      border-radius: 8px;
      border: 1px solid #c4ceda;
      font-size: 13px;
      width: 100%;
    }

    .popup .full {
      grid-column: 1 / 3;
    }

    .popup button {
      padding: 8px 14px;
      border-radius: 16px;
      border: none;
      background: #1f60c4;
      color: #ffffff;
      font-size: 13px;
      cursor: pointer;
      margin-right: 8px;
    }

    .popup .close-btn {
      background: #e3e8f0;
      color: #1f2933;
    }

    @keyframes fadeInUp {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    @keyframes fadeIn {
      from { opacity: 0; }
      to { opacity: 1; }
    }

    @keyframes pop {
      0%, 100% { transform: scale(1); }
      50% { transform: scale(1.1); }
    }

    @media (max-width: 768px) {
      header { padding: 10px 16px; }
      .hero { padding: 40px 16px 20px; }
      .section { padding: 30px 16px 5px; }
     */

/* Slot popup overlay */
.slot-overlay {
  position: fixed;
  inset: 0;
  background: rgba(15,23,42,0.6);
  display: flex;
  justify-content: center;
  align-items: center;
  z-index: 200;
  opacity: 0;
  visibility: hidden;
  transition: opacity 0.3s ease, visibility 0.3s ease;
}

/* active state */
.slot-overlay.active {
  opacity: 1;
  visibility: visible;
}

/* small popup card */
.slot-popup {
  width: 90%;
  max-width: 430px;
  background: #ffffff;
  border-radius: 18px;
  box-shadow: 0 20px 40px rgba(0,0,0,0.45);
  transform: translateY(40px) scale(0.96);
  transition: transform 0.3s ease;
  overflow: hidden;
}

.slot-overlay.active .slot-popup {
  transform: translateY(0) scale(1);
}

/* inner form styles */
.slot-card {
  padding: 18px 18px 16px;
  background: linear-gradient(145deg,#ffffff,#eef2ff);
}

.slot-card h3 {
  font-size: 18px;
  font-weight: 700;
  color: #12345b;
  margin-bottom: 4px;
}

.slot-sub {
  font-size: 12px;
  color: #4b5563;
  margin-bottom: 10px;
}

.slot-field {
  margin-bottom: 8px;
  display: flex;
  flex-direction: column;
}

.slot-field label {
  font-size: 12px;
  font-weight: 600;
  margin-bottom: 2px;
  color: #111827;
}

.slot-field input,
.slot-field select {
  padding: 7px 9px;
  border-radius: 10px;
  border: 1px solid #cbd5e1;
  font-size: 13px;
}

.slot-btn {
  margin-top: 6px;
  width: 100%;
  border: none;
  border-radius: 999px;
  padding: 8px 12px;
  background: linear-gradient(135deg,#4f46e5,#1d4ed8);
  color: #ffffff;
  font-size: 13px;
  font-weight: 600;
  cursor: pointer;
  box-shadow: 0 16px 32px rgba(55,48,163,0.4);
  transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.slot-btn:hover {
  transform: translateY(-1px);
  box-shadow: 0 20px 38px rgba(55,48,163,0.45);
}

.slot-status {
  margin-bottom: 8px;
  padding: 6px 8px;
  border-radius: 8px;
  font-size: 12px;
}
.slot-status.success {
  background:#dcfce7;
  color:#166534;
  border:1px solid #86efac;
}
.slot-status.error {
  background:#fee2e2;
  color:#b91c1c;
  border:1px solid #fecaca;
}

/* close button */
.slot-close {
  position:absolute;
  top:6px;
  right:8px;
  width:24px;
  height:24px;
  border-radius:50%;
  border:none;
  background:#0f172a;
  color:#ffffff;
  font-size:16px;
  cursor:pointer;
}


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
 
  <!--------enquiry---------->
    <div class="enquiry-tab">
      <button onclick="openSlotPopup()">ENQUIRY</button>
    </div>

  <!-- TOP SECTION: LEFT SLIDER + RIGHT TABS -->
  <section class="top-feature-row">
    <div class="two-column">
      <!-- LEFT SLIDER -->
      <div class="slider-box">
        <img src="Imgs/20251204_102301.jpg"
             class="slider-img active" alt="Banner 1">
        <img src="https://images.pexels.com/photos/5212338/pexels-photo-5212338.jpeg"
             class="slider-img" alt="Banner 2">
        <img src="Imgs/Screenshot_20251217_182249_Gallery.jpg"
             class="slider-img" alt="Banner 3">
        <img src="https://images.pexels.com/photos/5212343/pexels-photo-5212343.jpeg"
             class="slider-img" alt="Banner 4">
        <img src="https://images.pexels.com/photos/5212340/pexels-photo-5212340.jpeg"
             class="slider-img" alt="Banner 5">
      </div>

      <!-- RIGHT TABS BOX -->
      <div class="info-box" id="infoBox">
        <div class="info-tabs">
          <button class="info-tab-btn active" data-target="tab-notification">Notification</button>
          <button class="info-tab-btn" data-target="tab-about">About</button>
          
        </div>
        <div class="info-content">
          <!-- Notification -->
          <div class="info-content-item active" id="tab-notification">
            <h5>Latest Notifications</h5>
            <ul>
              <li>NEET 2026 Test Series Schedule – Practice to Perfection.</li>
              <li>Information brochure for new foundation batches (Class 9–10).</li>
              <li>Scholarship test dates for IIT‑JEE and NEET aspirants.</li>
            </ul>
          </div>

          <!-- About -->
          <div class="info-content-item" id="tab-about">
            <h5>About RNA Coaching</h5>
            <p>RNA provides structured classroom coaching for IIT‑JEE and NEET with small batches, regular testing, and personalised mentor tracking.</p>
            <ul>
              <li>Dedicated JEE & NEET academic planning teams.</li>
              <li>Hybrid classroom plus computer‑based test platform.</li>
              <li>One‑to‑one academic mentoring for each student.</li>
            </ul>
          </div>

          
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- REST OF YOUR EXISTING HOME PAGE SECTIONS GO BELOW THIS -->


<!-- Image popup overlay -->
<div class="img-popup-overlay" id="imgPopupOverlay">
  <div class="img-popup-box">
    <img
      src="Imgs/IMG-20251203-WA0011.jpg"
      alt="Welcome offer"
    />
    <button class="img-popup-close" id="imgPopupClose">×</button>
  </div>
</div>




  <section class="section" id="why">
    <h2>Why Choose Our Coaching?</h2>
    <div class="why-us">
      <div class="why-card">
        <h3>Expert faculty</h3>
        <p>Experienced IITians and doctors deliver concept–first teaching, bridging NCERT and advanced problems step by step.</p>
      </div>
      <div class="why-card">
        <h3>Structured planning</h3>
        <p>Monthly planners, micro–schedules, and discipline support keep you consistent without overwhelming you.</p>
      </div>
      <div class="why-card">
        <h3>Exam–ready practice</h3>
        <p>Topicwise sheets, PYQ drills, and CBT–style full tests build speed, accuracy, and exam temperament.</p>
      </div>
      <div class="why-card">
        <h3>Mentor tracking</h3>
        <p>Performance dashboards, one–to–one reviews, and parent connect meetings keep everyone aligned.</p>
      </div>
    </div>
  </section>

  <section class="section">
    <h2>Course Plans </h2>
    <div class="pricing-grid">
      <div class="price-card">
        <div class="price-tag"></div>
        <div class="course-img-wrap">
          <img src="https://images.pexels.com/photos/8422205/pexels-photo-8422205.jpeg" alt="Foundation classroom" />
        </div>
        <h3>Foundation (Class 9–10)</h3>
        <p>Strong science–math base, olympiad exposure, and early JEE/NEET orientation for serious school students.</p>
        <ul>
          <pre>3 classes / week.</pre>
          <pre>Monthly tests & analysis.</pre>
          <pre>Parent mentor calls each term.</pre>
        </ul>
        <button onclick="openSlotPopup()">Book free counselling</button>
      </div>

      <div class="price-card">
        <div class="price-tag"></div>
        <div class="course-img-wrap">
          <img src="https://images.pexels.com/photos/6325959/pexels-photo-6325959.jpeg" alt="IIT JEE coaching" />
        </div>
        <h3>IIT–JEE (XI–XII)</h3>
        <p>Full JEE Main + Advanced coverage with intensive practice and revision for physics, chemistry, and mathematics.</p>
        <ul>
          <prepre>4 classes / week + doubt labs.</prepre>
          <prepre>Chapter tests & full mocks.</prepre>
          <prepre>Advanced problem solving sessions.</prepre>
        </ul>
        <button onclick="openSlotPopup()">Reserve demo class</button>
      </div>

      <div class="price-card">
        <div class="price-tag"></div>
        <div class="course-img-wrap">
          <img src="https://cache.careers360.mobi/media/article_images/2022/4/13/NEET-Coaching-Survey-Story-NEET-Respondents-featured-images.jpg" alt="NEET coaching" />
        </div>
        <h3>NEET (XI–XII)</h3>
        <p>Concept–focused physics, chemistry, and biology with NCERT first plus targeted high–yield MCQ practice.</p>
        <ul>
          <pre>4 classes / week.</pre>
          <pre>Daily practice problems.</pre>
          <pre>Full NEET pattern mock tests.</pre>
        </ul>
        <button onclick="openSlotPopup()">Book NEET batch seat</button>
      </div>
    </div>
  </section>

 <section class="section" id="testimonials-extended">
  <h2>What Our Students Say</h2>
  <div class="testimonial-extended-wrapper">
    <div class="testimonial-extended-inner" id="testimonialExtendedInner">

      <div class="testimonial-card">
        <p>“Regular tests and detailed discussions helped me fix my weak topics well before JEE Main.”</p>
        <span>Rohan · JEE Main 99.3 percentile</span>
      </div>

      <div class="testimonial-card">
        <p>“NCERT‑first teaching in biology and daily MCQs made NEET preparation smooth and structured.”</p>
        <span>Aisha · NEET 660</span>
      </div>

      <div class="testimonial-card">
        <p>“Foundation batches from Class 9 gave me a strong base and confidence for advanced problems.”</p>
        <span>Pranav · JEE Advanced qualifier</span>
      </div>

      <div class="testimonial-card">
        <p>“The doubt‑lab concept ensured that I never went home with half‑understood questions.”</p>
        <span>Mehak · Class 12, JEE 2026 aspirant</span>
      </div>

      <div class="testimonial-card">
        <p>“Detailed scorecards after every mock helped me understand accuracy, speed, and time management.”</p>
        <span>Arjun · NEET 2025 aspirant</span>
      </div>

      <div class="testimonial-card">
        <p>“Mentor calls with my parents kept everyone aligned and reduced exam pressure at home.”</p>
        <span>Simran · Foundation 10th</span>
      </div>

      <div class="testimonial-card">
        <p>“Physics numericals became easier after the step‑wise problem solving sessions.”</p>
        <span>Aditya · JEE 2025 aspirant</span>
      </div>

      <div class="testimonial-card">
        <p>“The scheduled revision modules right before boards and JEE removed last‑minute stress.”</p>
        <span>Kavya · JEE + Boards</span>
      </div>

      <div class="testimonial-card">
        <p>“Online tests felt exactly like the real exam and improved my comfort with CBT pattern.”</p>
        <span>Farhan · NEET mock topper</span>
      </div>

      <div class="testimonial-card">
        <p>“Faculty remained approachable even after class hours, which really boosted my confidence.”</p>
        <span>Anjali · XI NEET batch</span>
      </div>

    </div>
  </div>
</section>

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
<!-----
    <div class="overlay" id="slot-overlay">
  <div class="popup">
    <h3>Book your counselling slot</h3>
    <p>Share a few details and the team will call back with suitable batch options and scholarships.</p>
    <form>
      <input type="text" placeholder="Student name" class="full" />
      <input type="text" placeholder="City" />
      <input type="text" placeholder="Current class (9/10/11/12/Drop)" />
      <select class="full">
        <option>Select goal (IIT–JEE / NEET / Foundation)</option>
        <option>IIT–JEE</option>
        <option>NEET</option>
        <option>Foundation (9–10)</option>
      </select>
      <input type="tel" placeholder="Mobile number" class="full" />
      <input type="email" placeholder="Email (optional)" class="full" />
    </form>
    <button>Submit</button>
    <button class="close-btn" onclick="closeSlotPopup()">Close</button>
  </div>
</div>
------->
<div class="enquiry-tab">
  <button onclick="openSlotPopup()">ENQUIRY</button>
</div>

<!-- Counselling slot popup -->
<div class="slot-overlay" id="slotOverlay">
  <div class="slot-popup">
    <button class="slot-close" id="slotClose">&times;</button>
    <?php include 'counselling_form.php'; ?>
  </div>
</div>

  

  <script>

     /* HAMBURGER MENU TOGGLE */
    const hamburger = document.getElementById("hamburger");
    const mobileMenu = document.getElementById("mobileMenu");

    hamburger.addEventListener("click", () => {
      mobileMenu.classList.toggle("show");
    });

    /* IMAGE SLIDER (5 images, every 3 sec) */
    const sliderImages = document.querySelectorAll(".slider-img");
    let sliderIndex = 0;

    setInterval(() => {
      sliderImages[sliderIndex].classList.remove("active");
      sliderIndex = (sliderIndex + 1) % sliderImages.length;
      sliderImages[sliderIndex].classList.add("active");
    }, 3000);

    /* TABS INTERLINKING + POP EFFECT */
    const tabButtons = document.querySelectorAll(".info-tab-btn");
    const tabContents = document.querySelectorAll(".info-content-item");
    const infoBox = document.getElementById("infoBox");

    tabButtons.forEach(btn => {
      btn.addEventListener("click", () => {
        const targetId = btn.getAttribute("data-target");

        // change active tab
        tabButtons.forEach(b => b.classList.remove("active"));
        btn.classList.add("active");

        // show only selected content
        tabContents.forEach(c => {
          c.classList.toggle("active", c.id === targetId);
        });

        // small pop effect on whole right box
        infoBox.style.transform = "translateY(-4px)";
        infoBox.style.boxShadow = "0 18px 36px rgba(15, 23, 42, 0.9)";
        setTimeout(() => {
          infoBox.style.transform = "";
          infoBox.style.boxShadow = "";
        }, 200);
      });
    });

    // also pop when hovering over entire box (CSS already handles basic hover)

// enquiry click book slot page open.
  function openSlotPopup() {
    const overlay = document.getElementById("slot-overlay");
    if (overlay) {
      overlay.classList.add("active");
    }
  }

  function closeSlotPopup() {
    const overlay = document.getElementById("slot-overlay");
    if (overlay) {
      overlay.classList.remove("active");
    }
  }
// counselling
  const slotOverlay = document.getElementById("slotOverlay");
  const slotClose   = document.getElementById("slotClose");

  function openSlotPopup() {
    if (slotOverlay) {
      slotOverlay.classList.add("active");
    }
  }

  function closeSlotPopup() {
    if (slotOverlay) {
      slotOverlay.classList.remove("active");
    }
  }

  if (slotClose) {
    slotClose.addEventListener("click", closeSlotPopup);
  }

  if (slotOverlay) {
    slotOverlay.addEventListener("click", (e) => {
      if (e.target === slotOverlay) closeSlotPopup();
    });
  }

  // make openSlotPopup globally usable from Enquiry tab/button
  window.openSlotPopup = openSlotPopup;




    // Why Us intersection animation
    const whyCards = document.querySelectorAll(".why-card");
    const observer = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            entry.target.classList.add("visible");
          }
        });
      },
      { threshold: 0.2 }
    );
    whyCards.forEach((card) => observer.observe(card));

   
  // Extended testimonial slider (10 cards)
  const extInner = document.getElementById("testimonialExtendedInner");
  const extCards = document.querySelectorAll("#testimonialExtendedInner .testimonial-card");
  let extIndex = 0;
  const extCount = extCards.length;

  setInterval(() => {
    extIndex = (extIndex + 1) % extCount;
    extInner.style.transform = "translateX(-" + (extIndex * 100) + "%)";
  }, 3000); // change every 3 sec


  // Show small image popup 1.5s after opening website
  
  (function() {
    const overlay = document.getElementById("imgPopupOverlay");
    const closeBtn = document.getElementById("imgPopupClose");
    const POPUP_KEY = "welcomeImageSeen";

    function showImgPopup() {
      if (!overlay) return;
      overlay.classList.add("active");
    }

    function hideImgPopup() {
      if (!overlay) return;
      overlay.classList.remove("active");
    }

    // Show only if not seen in this browser session yet
    window.addEventListener("load", function () {
      const hasSeen = sessionStorage.getItem(POPUP_KEY);
      if (!hasSeen) {
        setTimeout(() => {
          showImgPopup();
          sessionStorage.setItem(POPUP_KEY, "true");
        }, 1500); // 1.5 seconds
      }
    });

    // Close handlers
    if (closeBtn) {
      closeBtn.addEventListener("click", hideImgPopup);
    }
    if (overlay) {
      overlay.addEventListener("click", (e) => {
        if (e.target === overlay) hideImgPopup();
      });
    }
  })();

  </script>
</body>
</html>


