<?php
session_start();

$error = "";

if (isset($_POST['slot_form'])) {
    // Secure input handling with validation
    $username = trim($_POST['username'] ?? "");
    $password = trim($_POST['password'] ?? "");

    // Admin credentials
    $valid_user = "Roorkeeneet";
    $valid_pass = "RNA@123";

    if (empty($username)) {
        $error = "Username is required!";
    } elseif (empty($password)) {
        $error = "Password is required!";
    } elseif ($username === $valid_user && $password === $valid_pass) {
        // ✅ SUCCESS - Set session and redirect
        $_SESSION['admin_login'] = true;
        $_SESSION['username'] = $username;
        header("Location: admin_dashboard.php");
        exit();
    } else {
        $error = "❌ Invalid username or password!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Sign In – Roorkee NEET Academy</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    *{box-sizing:border-box;margin:0;padding:0;font-family:"Segoe UI",Arial,sans-serif}
    body{min-height:100vh;background:linear-gradient(135deg,#f0f9ff,#e0f2fe 45%,#ede9fe 90%);display:flex;align-items:center;justify-content:center;padding:20px;color:#111827;overflow-x:hidden;}
    .shell{width:100%;max-width:520px;background:#ffffffee;border-radius:24px;box-shadow:0 24px 60px rgba(15,23,42,.25);backdrop-filter:blur(10px);overflow:hidden;animation:cardEnter .8s ease-out both;}
    @keyframes cardEnter{from{opacity:0;transform:translateY(40px) scale(.96);}to{opacity:1;transform:translateY(0) scale(1);}}
    .inner{padding:24px 24px 20px;background:linear-gradient(145deg,#ffffff,#e5edff);}
    .academy-name{font-size:24px;font-weight:800;color:#1d4ed8;margin-bottom:2px;}
    .academy-tag{font-size:12px;color:#64748b;margin-bottom:18px;}
    h1{font-size:22px;font-weight:700;margin-bottom:4px;}
    .subtitle{font-size:13px;color:#4b5563;margin-bottom:14px;}
    .section-title{font-size:14px;font-weight:700;color:#111827;margin-bottom:6px;}
    form{display:flex;flex-direction:column;gap:10px;animation:formRise .7s ease-out .1s both;}
    @keyframes formRise{from{opacity:0;transform:translateY(26px);}to{opacity:1;transform:translateY(0);}}
    .field{display:flex;flex-direction:column;gap:4px;}
    label{font-size:13px;font-weight:700;color:#111827;}
    .input-shell{position:relative;border-radius:12px;background:#eef2ff;border:1px solid #d4daf5;padding:8px 10px;display:flex;align-items:center;gap:6px;transition:all .25s;}
    .input-shell span.icon{font-size:15px;color:#6366f1;}
    .input-shell input{border:none;outline:none;background:transparent;width:100%;font-size:13px;color:#111827;}
    .input-shell input::placeholder{color:#9ca3af;}
    .input-shell.focused{background:#ffffff;border-radius:18px;border-color:#4f46e5;box-shadow:0 16px 32px rgba(79,70,229,.35);transform:translateY(-2px);}
    .status{margin-bottom:8px;font-size:13px;padding:7px 9px;border-radius:8px;}
    .error{background:#fee2e2;color:#b91c1c;border:1px solid #fecaca;}
    .primary-btn{margin-top:6px;width:100%;border:none;border-radius:999px;padding:9px 14px;background:linear-gradient(135deg,#4f46e5,#1d4ed8);color:#ffffff;font-size:14px;font-weight:600;cursor:pointer;box-shadow:0 18px 36px rgba(55,48,163,.4);transition:all .2s;}
    .primary-btn:hover{transform:translateY(-1px);box-shadow:0 22px 40px rgba(55,48,163,.45);}
    .admin-hint{background:linear-gradient(135deg,#fef3c7,#fde68a);border:1px solid #f59e0b;border-radius:12px;padding:12px;margin:12px 0;font-size:12px;}
    .admin-hint strong{color:#b45309;display:block;margin-bottom:4px;}
    .bottom-text{margin-top:10px;font-size:12px;color:#6b7280;text-align:center;}
    @media(max-width:540px){body{padding:14px;}.inner{padding:20px 18px 18px;}.academy-name{font-size:21px;}}
  </style>
</head>
<body>
  <div class="shell">
    <div class="inner">
      <div class="academy-name">Roorkee NEET Academy</div>
      <div class="academy-tag">Employee Sign-in Area</div>

      <h1>Sign in</h1>
      <p class="subtitle">Enter your registered username and password.</p>

      <?php if (isset($error)): ?>
        <div class="status error"><?php echo htmlspecialchars($error); ?></div>
      <?php endif; ?>


      <div class="section-title">Account access</div>
      
      <form method="post" action="" class="slot-form">
        <div class="field">
          <label for="username">Username *</label>
          <div class="input-shell">
            <span class="icon">👤</span>
            <input type="text" id="username" name="username" placeholder="Enter your username "
                   value="<?php echo isset($username) ? htmlspecialchars($username) : ''; ?>" required>
          </div>
        </div>

        <div class="field">
          <label for="password">Password *</label>
          <div class="input-shell">
            <span class="icon">🔒</span>
            <input type="password" id="password" name="password" placeholder="Enter your password" required>
          </div>
        </div>

        <input type="submit" class="primary-btn" value="Sign in" name="slot_form">
      </form>

      <div class="bottom-text">
        Access restricted to authorised Roorkee NEET Academy staff.
      </div>
    </div>
  </div>

  <script>
    document.querySelectorAll(".input-shell input").forEach(el => {
      el.addEventListener("focus", () => el.parentElement.classList.add("focused"));
      el.addEventListener("blur", () => el.parentElement.classList.remove("focused"));
    });
  </script>
</body>
</html>
