<?php
require 'db.php';
include 'header.php';

$res1 = $mysqli->query("SELECT COUNT(*) AS c FROM patients");
$patients_count = $res1->fetch_assoc()['c'] ?? 0;
$res2 = $mysqli->query("SELECT COUNT(*) AS c FROM doctors");
$doctors_count = $res2->fetch_assoc()['c'] ?? 0;
$res3 = $mysqli->query("SELECT COUNT(*) AS c FROM appointments");
$appointments_count = $res3->fetch_assoc()['c'] ?? 0;
?>
<div class="card">
  <h1>Dashboard</h1>
  <p class="small-muted">Quick summary</p>
  <div style="display:flex;gap:14px;margin-top:16px;flex-wrap:wrap;">
    <div class="card" style="flex:1;min-width:180px;">
      <h2><?php echo $patients_count;?></h2>
      <div class="small-muted">Patients</div>
    </div>
    <div class="card" style="flex:1;min-width:180px;">
      <h2><?php echo $doctors_count;?></h2>
      <div class="small-muted">Doctors</div>
    </div>
    <div class="card" style="flex:1;min-width:180px;">
      <h2><?php echo $appointments_count;?></h2>
      <div class="small-muted">Appointments</div>
    </div>
  </div>
</div>

<div class="card">
  <h2>Quick actions</h2>
  <div style="display:flex;gap:10px;margin-top:10px;">
    <a class="btn-outline" href="add_patient.php">Add Patient</a>
    <a class="btn-outline" href="add_doctor.php">Add Doctor</a>
    <a class="btn-outline" href="add_appointment.php">Schedule Appointment</a>
  </div>
</div>

<?php include 'footer.php'; ?>
