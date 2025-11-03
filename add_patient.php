<?php
require 'db.php';
include 'header.php';

$name = $age = $gender = $contact = $address = $disease = $admit_date = $doctor_id = "";
$success = $error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $age = intval($_POST['age'] ?? 0);
    $gender = $_POST['gender'] ?? 'Male';
    $contact = trim($_POST['contact'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $disease = trim($_POST['disease'] ?? '');
    $admit_date = $_POST['admit_date'] ?? null;
    $doctor_id = !empty($_POST['doctor_id']) ? intval($_POST['doctor_id']) : null;

    if ($name === '') {
        $error = "Name is required.";
    } else {
        $stmt = $mysqli->prepare("INSERT INTO patients (name, age, gender, contact, address, disease, admit_date, doctor_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sisssssi", $name, $age, $gender, $contact, $address, $disease, $admit_date, $doctor_id);
        if ($stmt->execute()) {
            $success = "Patient added successfully.";
            $name = $age = $contact = $address = $disease = $admit_date = "";
            $gender = 'Male';
            $doctor_id = null;
        } else {
            $error = "DB error: " . $stmt->error;
        }
        $stmt->close();
    }
}

$doctors = $mysqli->query("SELECT doctor_id, name, specialization FROM doctors ORDER BY name");
?>
<div class="card">
  <h1>Add Patient</h1>
  <?php if ($success): ?><div style="color:green;margin:8px 0;"><?php echo $success; ?></div><?php endif; ?>
  <?php if ($error): ?><div style="color:red;margin:8px 0;"><?php echo $error; ?></div><?php endif; ?>

  <form method="post">
    <div class="form-row">
      <div class="form-group">
        <label>Name</label>
        <input type="text" name="name" required value="<?php echo htmlspecialchars($name); ?>">
      </div>
      <div class="form-group">
        <label>Age</label>
        <input type="number" name="age" value="<?php echo htmlspecialchars($age); ?>">
      </div>
      <div class="form-group">
        <label>Gender</label>
        <select name="gender">
          <option <?php if($gender=='Male') echo 'selected'; ?>>Male</option>
          <option <?php if($gender=='Female') echo 'selected'; ?>>Female</option>
          <option <?php if($gender=='Other') echo 'selected'; ?>>Other</option>
        </select>
      </div>
    </div>

    <div class="form-row">
      <div class="form-group">
        <label>Contact</label>
        <input type="text" name="contact" value="<?php echo htmlspecialchars($contact); ?>">
      </div>
      <div class="form-group">
        <label>Admit Date</label>
        <input type="date" name="admit_date" value="<?php echo htmlspecialchars($admit_date); ?>">
      </div>
      <div class="form-group">
        <label>Doctor (optional)</label>
        <select name="doctor_id">
          <option value="">-- Select Doctor --</option>
          <?php while ($d = $doctors->fetch_assoc()): ?>
            <option value="<?php echo $d['doctor_id']; ?>" <?php if($doctor_id==$d['doctor_id']) echo 'selected'; ?>>
              <?php echo htmlspecialchars($d['name'].' ('.$d['specialization'].')'); ?>
            </option>
          <?php endwhile; ?>
        </select>
      </div>
    </div>

    <div class="form-row">
      <div class="form-group" style="flex:1 1 100%;">
        <label>Address</label>
        <textarea name="address"><?php echo htmlspecialchars($address); ?></textarea>
      </div>
    </div>

    <div class="form-row">
      <div class="form-group" style="flex:1">
        <label>Disease / Complaint</label>
        <input type="text" name="disease" value="<?php echo htmlspecialchars($disease); ?>">
      </div>
    </div>

    <div style="margin-top:12px;">
      <button type="submit">Save Patient</button>
    </div>
  </form>
</div>

<?php include 'footer.php'; ?>
