<?php
require 'db.php';
include 'header.php';
$res = $mysqli->query("SELECT p.*, d.name AS doctor_name FROM patients p LEFT JOIN doctors d ON p.doctor_id=d.doctor_id ORDER BY p.created_at DESC");
?>
<div class="card">
  <h1>Patients</h1>
  <table class="table">
    <thead>
      <tr><th>#</th><th>Name</th><th>Age</th><th>Gender</th><th>Doctor</th><th>Admit Date</th><th>Actions</th></tr>
    </thead>
    <tbody>
      <?php $i=1; while($r = $res->fetch_assoc()): ?>
      <tr>
        <td><?php echo $i++;?></td>
        <td><?php echo htmlspecialchars($r['name']);?></td>
        <td><?php echo htmlspecialchars($r['age']);?></td>
        <td><?php echo htmlspecialchars($r['gender']);?></td>
        <td><?php echo htmlspecialchars($r['doctor_name'] ?: '-');?></td>
        <td><?php echo htmlspecialchars($r['admit_date']);?></td>
        <td class="actions">
          <a href="edit_patient.php?id=<?php echo $r['patient_id']; ?>">Edit</a>
          <a href="delete_patient.php?id=<?php echo $r['patient_id']; ?>" onclick="return confirm('Delete this patient?')">Delete</a>
        </td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>
<?php include 'footer.php'; ?>
