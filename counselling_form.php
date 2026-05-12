<?php
include ("db_connect.php");
// counselling_form.php  (partial used inside popup)

// Handle submit (simple)
$slot_success = "";
$slot_error   = "";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["slot_form"])) {
    $student_name    = trim($_POST["student_name"] ?? "");
    $mobile          = trim($_POST["mobile"] ?? "");
    $email           = trim($_POST["email"] ?? "");
    $course            = trim($_POST["course"] ?? "");
    

    $errors = [];
    if ($student_name === "") $errors[] = "Student name is required.";
    if ($mobile === "")       $errors[] = "Mobile number is required.";
    if ($course === "")         $errors[] = "Please select course.";

    if ($email !== "" && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Email is not valid.";
    }

    #insert data into table


 
      $query ="INSERT INTO enquiry_form(name,mob,email,course) VALUES('$student_name' , '$mobile' , '$email' , '$course')";
      $data=mysqli_query($mysqli,$query);
  
    if($data){
       echo "<script>alert('We will reach to you soon');</script>";
    }
    else{
      echo "fail to insert";
    }
}

?>

<div class="slot-card">
  <h3>Book your counselling slot</h3>
  <p class="slot-sub">Share a few details and our team will call back with batch & options.</p>

  <?php if($slot_success): ?>
    <div class="slot-status success"><?php echo $slot_success; ?></div>
  <?php elseif($slot_error): ?>
    <div class="slot-status error"><?php echo $slot_error; ?></div>
  <?php endif; ?>

  <form method="POST" action="" class="slot-form">
    <input type="hidden" name="slot_form" value="1">

    <div class="slot-field">
      <label for="student_name">Student Name *</label>
      <input type="text" id="student_name" name="student_name" placeholder="Enter your name"
             value="<?php echo htmlspecialchars($student_name ?? ""); ?>" required>
    </div>

    <div class="slot-field">
      <label for="mobile">Mobile Number *</label>
      <input type="tel" id="mobile" name="mobile"
             placeholder="+91‑XXXXXXXXXX"
             value="<?php echo htmlspecialchars($mobile ?? ""); ?>" required>
    </div>

    <div class="slot-field">
      <label for="email">Email</label>
      <input type="email" id="email" name="email" placeholder="abc@gmail.com"
             value="<?php echo htmlspecialchars($email ?? ""); ?>">
    </div>

    <div class="slot-field">
      <label for="course">Course *</label>
      <select id="course" name="course" required>
        <?php
        $course = ["","NEET (UG)","IIT‑JEE","Foundation (8‑10)"];
        foreach($course as $c){
          $sel = (isset($course) && $course==$c) ? "selected" : "";
          $text = $c=="" ? "Select course" : $c;
          echo "<option value=\"$c\" $sel>$text</option>";
        }
        ?>
      </select>
    </div>

  
    <input type="submit" class="slot-btn" value="Send" name="send">
  </form>
</div>
