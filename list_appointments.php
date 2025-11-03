<?php
require 'db.php';
include 'header.php';
$q = "SELECT a.*, p.name AS patient_name, d.name AS doctor_name FROM appointments a
      JOIN patients p ON a.patient_id=p.patient_id
      JOIN doctors d ON a.doctor_id=d.doctor_id
      ORDER BY a.appt_date DESC, a.appt_time DESC";
$res = $mysqli->query($q);
?>
<div class="card">
  <h1>Appointments</h1>
  <table class="table">
    <thead>
      <tr><th>#</th><th>Patient</th><th>Doctor</th><th>Date</th><th>Time</th><th>Status</th><th>Actions</th></tr>
    </thead>
    <tbody>
      <?php $i=1; while($r = $res->fetch_assoc()): ?>
      <tr>
        <td><?php echo $i++;?></td>
        <td><?php echo htmlspecialchars($r['patient_name']);?></td>
        <td><?php echo htmlspecialchars($r['doctor_name']);?></td>
        <td><?php echo htmlspecialchars($r['appt_date']);?></td>
        <td><?php echo htmlspecialchars($r['appt_time']);?></td>
        <td><?php echo htmlspecialchars($r['status']);?></td>
        <td class="actions">
          <a href="edit_appointment.php?id=<?php echo $r['appointment_id']; ?>">Edit</a>
          <a href="delete_appointment.php?id=<?php echo $r['appointment_id']; ?>" onclick="return confirm('Delete this appointment?')">Delete</a>
        </td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>
<?php include 'footer.php'; ?>
