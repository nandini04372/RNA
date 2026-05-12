<?php
include ("db_connect.php");
session_start();
if (!isset($_SESSION['admin_login']) || $_SESSION['admin_login'] !== true) {
    header("Location: signin.php");
    exit();
}
echo "Welcome " . $_SESSION['username'] . " to Admin Dashboard!";
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Panel – Roorkee NEET Academy</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    *{box-sizing:border-box;margin:0;padding:0;font-family:"Segoe UI",Arial,sans-serif}

    body{
      min-height:100vh;
      background:linear-gradient(135deg,#0f172a,#1e3a8a 40%,#e0f2fe 100%);
      color:#e5e7eb;
      display:flex;
      flex-direction:column;
    }

    .admin-header{
      padding:14px 22px;
      background:rgba(15,23,42,0.9);
      box-shadow:0 4px 10px rgba(0,0,0,0.4);
      font-size:22px;
      font-weight:700;
      letter-spacing:0.04em;
    }

    .layout{
      flex:1;
      display:grid;
      grid-template-columns:220px minmax(0,1fr);
      min-height:0;
    }

    /* Left menu */
    .sidebar{
      background:rgba(15,23,42,0.94);
      border-right:1px solid rgba(148,163,184,0.4);
      padding:16px 12px;
    }
    .sidebar h3{
      font-size:14px;
      font-weight:700;
      text-transform:uppercase;
      letter-spacing:0.08em;
      margin-bottom:10px;
      color:#9ca3af;
    }
    .menu{
      display:flex;
      flex-direction:column;
      gap:6px;
    }
    .menu a{
      display:block;
      padding:8px 10px;
      border-radius:8px;
      font-size:14px;
      font-weight:600;
      color:#e5e7eb;
      text-decoration:none;
      border:1px solid transparent;
      transition:background .2s,border-color .2s,transform .2s;
      cursor:pointer;
    }
    .menu a.active{
      background:#1d4ed8;
      border-color:#60a5fa;
      transform:translateX(2px);
    }
    .menu a:hover{
      background:rgba(37,99,235,0.6);
      border-color:#60a5fa;
    }

    /* Right content */
    .content{
      padding:18px 20px;
      position:relative;
      overflow:auto;
    }

    .panel{
      background:rgba(248,250,252,0.98);
      color:#0f172a;
      border-radius:16px;
      padding:16px 16px 18px;
      box-shadow:0 18px 42px rgba(15,23,42,0.45);
      animation:panelIn .45s ease-out both;
      min-height: 400px;
    }

    @keyframes panelIn{
      from{opacity:0;transform:translateY(26px) scale(.97);}
      to{opacity:1;transform:translateY(0) scale(1);}
    }

    .panel h2{
      font-size:18px;
      font-weight:700;
      margin-bottom:10px;
      color:#1e3a8a;
    }
    .panel small{
      font-size:12px;
      color:#6b7280;
      display:block;
      margin-bottom:15px;
    }

    .table-wrapper{
      margin-top:12px;
      overflow:auto;
      max-height:70vh;
    }
    table{
      opacity: 1.0;
      width:100%;
      border-collapse:collapse;
      font-size:13px;
    }
    thead{
      background:#0f172a;
      color:#e5e7eb;
    }
    th,td{
      padding:8px 10px;
      border-bottom:1px solid #d1d5db;
      vertical-align:top;
    }
   

    .loading {
      text-align: center;
      padding: 60px 20px;
      color: #6b7280;
      font-size: 14px;
    }

    .no-records {
      text-align: center;
      padding: 60px 20px;
      color: #94a3b8;
    }
    .no-records div {
      font-size: 48px;
      margin-bottom: 16px;
    }

    @media(max-width:800px){
      .layout{
        grid-template-columns:1fr;
      }
      .sidebar{
        display:flex;
        flex-direction:row;
        align-items:center;
        overflow-x:auto;
      }
      .sidebar h3{
        margin-bottom:0;
        margin-right:10px;
      }
      .menu{
        flex-direction:row;
        gap:8px;
      }
      .menu a{
        white-space:nowrap;
        padding: 6px 12px;
        font-size: 13px;
      }
    }
  </style>
</head>
<body>
  <header class="admin-header">
    👨‍💼 Hello Admin – Roorkee NEET Academy
  </header>

  <div class="layout">
    <!-- LEFT COLUMN: MENU -->
    <aside class="sidebar">
      <h3>Sections</h3>
      <nav class="menu">
        <a href="?page=enquiry" class="<?php echo (($_GET['page'] ?? 'enquiry') !== 'feedback') ? 'active' : ''; ?>">
          📋 Enquiry Person
        </a>
        <a href="?page=feedback" class="<?php echo ($_GET['page'] ?? '') === 'feedback' ? 'active' : ''; ?>">
          📝 Feedback
        </a>
      </nav>
    </aside>

    <!-- RIGHT COLUMN: TABLE CONTENT -->
    <main class="content">
      <div class="panel">
        <?php 
        // Determine which page to load
        $current_page = $_GET['page'] ?? 'enquiry';
        
        if ($current_page === 'feedback') {
            include("feeddisp.php");  // ← FEEDBACK SECTION LOADED HERE
        } else {
            // ENQUIRY SECTION
            $enquiry_query = "SELECT COUNT(*) as total FROM enquiry_form";
            $enquiry_total = mysqli_fetch_assoc(mysqli_query($mysqli, $enquiry_query))['total'] ?? 0;
            
            $query = "SELECT * FROM enquiry_form ORDER BY sn DESC LIMIT 50";
            $data = mysqli_query($mysqli, $query);
            
            if (!$data) {
                echo "<div class='loading'>❌ Database error: " . mysqli_error($mysqli) . "</div>";
            } else {
                $total = mysqli_num_rows($data);
        ?>
                <div>
                    <h2>📋 Enquiry Records</h2>
                    <small><?php echo $enquiry_total; ?> total enquiries | Showing latest 50</small>
                </div>
                
                <?php if ($total > 0): ?>
                        <?php include ("display.php");?>
                <?php else: ?>
                <div class="no-records">
                    <div>📭</div>
                    <h3>No enquiry records yet</h3>
                    <p>No student enquiries found.</p>
                </div>
                <?php endif; ?>
        <?php 
            }
        }
        ?>
      </div>
    </main>
  </div>

  <script>
    // Smooth menu switching
    document.querySelectorAll('.menu a').forEach(link => {
      link.addEventListener('click', function(e) {
        document.querySelectorAll('.menu a').forEach(l => l.classList.remove('active'));
        this.classList.add('active');
      });
    });
  </script>
</body>
</html>
