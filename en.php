<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title></title>
  <style>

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
<!-- Sticky enquiry tab on right -->
<div class="enquiry-tab">
  <button onclick="openSlotPopup()">ENQUIRY</button>
</div>

<div class="overlay" id="slot-overlay">
  <div class="popup">
    <!-- counselling form and Close button 
    ?php include "counselling_form.php" ?> -->
      </div>
  </div>
</div>

<!-- Counselling slot popup -->
<div class="slot-overlay" id="slotOverlay">
  <div class="slot-popup">
    <button class="slot-close" id="slotClose">&times;</button>
    <?php include 'counselling_form.php'; ?>
  </div>
</div>

  
<script>
  function openSlotPopup() {
  const overlay = document.getElementById("slot-overlay");
  if (overlay) overlay.classList.add("active");
}

function closeSlotPopup() {
  const overlay = document.getElementById("slot-overlay");
  if (overlay) overlay.classList.remove("active");
}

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

</script>
      
    </body>
</html>
