<?php
require 'db.php';
include 'header.php';

$patient_id = $doctor_id = $appt_date = $appt_time = "";
$success = $error = "";

$patients = $mysqli->query("SELECT patient_id, name FROM patients ORDER BY name");
$doctors = $mysqli->query("SELECT doctor_id, name, specialization FROM doctors ORDER BY name");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $patient_id = intval($_POST['patient_id'] ?? 0);
    $doctor_id = intval($_POST['doctor_id'] ?? 0);
    $appt_date = $_POST['appt_date'] ?? '';
    $appt_time = $_POST['appt_time'] ?? '';

    if (!$patient_id || !$doctor_id || !$appt_date) {
        $error = "Select patient, doctor and date.";
    } else {
        $stmt = $mysqli->prepare("INSERT INTO appointments (patient_id, doctor_id, appt_date, appt_time) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("iiss", $patient_id, $doctor_id, $appt_date, $appt_time);
        if ($stmt->execute()) {
            $success = "Appointment scheduled successfully.";
            $patient_id = $doctor_id = $appt_date = $appt_time = "";
        } else {
            $error = "DB error: " . $stmt->error;
        }
        $stmt->close();
    }
}
?>
<div class="card">
  <h1>Schedule Appointment</h1>
  <?php if ($success): ?><div style="color:green;margin:8px 0;"><?php echo $success; ?></div><?php endif; ?>
  <?php if ($error): ?><div style="color:red;margin:8px 0;"><?php echo $error; ?></div><?php endif; ?>

  <form method="post">
    <div class="form-row">
      <div class="form-group">
        <label>Patient</label>
        <select name="patient_id" required>
          <option value="">-- Select Patient --</option>
          <?php
            $patients->data_seek(0);
            while ($p = $patients->fetch_assoc()):
          ?>
            <option value="<?php echo $p['patient_id']; ?>" <?php if($patient_id==$p['patient_id']) echo 'selected'; ?>>
              <?php echo htmlspecialchars($p['name']); ?>
            </option>
          <?php endwhile; ?>
        </select>
      </div>

      <div class="form-group">
        <label>Doctor</label>
        <select name="doctor_id" required>
          <option value="">-- Select Doctor --</option>
          <?php
            $doctors->data_seek(0);
            while ($d = $doctors->fetch_assoc()):
          ?>
            <option value="<?php echo $d['doctor_id']; ?>" <?php if($doctor_id==$d['doctor_id']) echo 'selected'; ?>>
              <?php echo htmlspecialchars($d['name'] . ' (' . $d['specialization'] . ')'); ?>
            </option>
          <?php endwhile; ?>
        </select>
      </div>

      <div class="form-group">
        <label>Appointment Date</label>
        <input type="date" name="appt_date" value="<?php echo htmlspecialchars($appt_date); ?>" required>
      </div>

      <div class="form-group">
        <label>Time</label>
        <input type="time" name="appt_time" value="<?php echo htmlspecialchars($appt_time); ?>">
      </div>
    </div>

    <div style="margin-top:12px;">
      <button type="submit">Schedule</button>
    </div>
  </form>
</div>

<?php include 'footer.php'; ?>
