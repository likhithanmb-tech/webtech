<?php
$fields = ["name"=>"Student Name", "usn"=>"USN", "email"=>"Email", "phone"=>"Mobile", "sem"=>"Semester", "course"=>"Elective Course"];
$data = []; $errors = [];
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    foreach ($fields as $key => $label) {
        $data[$key] = trim($_POST[$key] ?? "");
        if ($data[$key] === "") $errors[] = "$label is required.";
    }
    if (!filter_var($data["email"], FILTER_VALIDATE_EMAIL)) $errors[] = "Email is not valid.";
    if (!preg_match('/^[0-9]{10}$/', $data["phone"])) $errors[] = "Mobile must have 10 digits.";
}
$success = $data && !$errors;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Elective Course Registration</title>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<style>
body { font-family:Verdana, sans-serif; background:#f1f8f6; }
.card { max-width:480px; margin:20px auto; background:#fff; padding:24px; border-top:6px solid #0f766e; border-radius:8px; }
h2 { color:#0f766e; text-align:center; }
input, select { width:100%; box-sizing:border-box; padding:9px; margin:5px 0 12px; }
button { width:100%; padding:11px; background:#0f766e; color:#fff; border:0; border-radius:5px; }
table { width:100%; border-collapse:collapse; } td { padding:8px; border:1px solid #99d5c9; }
#msg, .error { color:#b91c1c; }
</style>
</head>
<body>
<div class="card">
<?php if ($success): ?>
  <h2>Registration Successful</h2>
  <table>
  <?php foreach ($fields as $key => $label): ?>
    <tr><td><b><?= $label ?></b></td><td><?= htmlspecialchars($data[$key]) ?></td></tr>
  <?php endforeach; ?>
  </table>
  <p><a href="register.php">Register another student</a></p>
<?php else: ?>
  <h2>Elective Course Registration</h2>
  <?php foreach ($errors as $e): ?><p class="error"><?= $e ?></p><?php endforeach; ?>
  <form id="regForm" method="post">
    <?php foreach (["name"=>"text", "usn"=>"text", "email"=>"email", "phone"=>"tel"] as $key => $type): ?>
      <label><?= $fields[$key] ?></label>
      <input type="<?= $type ?>" name="<?= $key ?>" id="<?= $key ?>" value="<?= htmlspecialchars($data[$key] ?? "") ?>" required>
    <?php endforeach; ?>
    <label>Semester</label>
    <select name="sem" required><option value="">Select</option><option>5</option><option>6</option><option>7</option></select>
    <label>Elective Course</label>
    <select name="course" required><option value="">Select</option><option>Cloud Computing</option><option>Cyber Security</option><option>Data Science</option></select>
    <p id="msg"></p>
    <button type="submit">Register</button>
  </form>
<?php endif; ?>
</div>
<script>
$("#regForm").on("submit", function (e) {
  if (!/^[0-9]{10}$/.test($("#phone").val().trim())) {
    $("#msg").text("Enter a 10-digit mobile number.");
    e.preventDefault();
  }
});
</script>
</body>
</html>
