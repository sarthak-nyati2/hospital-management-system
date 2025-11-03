<?php
require 'db.php';
include 'header.php';

$name = $specialization = $department = $phone = "";
$success = $error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $specialization = trim($_POST['specialization'] ?? '');
    $department = trim($_POST['department'] ?? '');
    $phone = trim($_POST['phone'] ?? '');

    if ($name === '') {
        $error = "Doctor name is required.";
    } else {
        $stmt = $mysqli->prepare("INSERT INTO doctors (name, specialization, department, phone) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $name, $specialization, $department, $phone);
        if ($stmt->execute()) {
            $success = "Doctor added successfully.";
            $name = $specialization = $department = $phone = "";
        } else {
            $error = "DB error: " . $stmt->error;
        }
        $stmt->close();
    }
}
?>
<div class="card">
  <h1>Add Doctor</h1>
  <?php if ($success): ?><div style="color:green;margin:8px 0;"><?php echo $success; ?></div><?php endif; ?>
  <?php if ($error): ?><div style="color:red;margin:8px 0;"><?php echo $error; ?></div><?php endif; ?>

  <form method="post">
    <div class="form-row">
      <div class="form-group">
        <label>Name</label>
        <input type="text" name="name" required value="<?php echo htmlspecialchars($name); ?>">
      </div>
      <div class="form-group">
        <label>Specialization</label>
        <input type="text" name="specialization" value="<?php echo htmlspecialchars($specialization); ?>">
      </div>
      <div class="form-group">
        <label>Department</label>
        <input type="text" name="department" value="<?php echo htmlspecialchars($department); ?>">
      </div>
    </div>
    <div class="form-row">
      <div class="form-group">
        <label>Phone</label>
        <input type="text" name="phone" value="<?php echo htmlspecialchars($phone); ?>">
      </div>
    </div>
    <div style="margin-top:12px;">
      <button type="submit">Save Doctor</button>
    </div>
  </form>
</div>

<?php include 'footer.php'; ?>
