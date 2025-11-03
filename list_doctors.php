<?php
require 'db.php';
include 'header.php';
$res = $mysqli->query("SELECT * FROM doctors ORDER BY created_at DESC");
?>
<div class="card">
  <h1>Doctors</h1>
  <table class="table">
    <thead>
      <tr><th>#</th><th>Name</th><th>Specialization</th><th>Department</th><th>Phone</th><th>Actions</th></tr>
    </thead>
    <tbody>
      <?php $i=1; while($r = $res->fetch_assoc()): ?>
      <tr>
        <td><?php echo $i++;?></td>
        <td><?php echo htmlspecialchars($r['name']);?></td>
        <td><?php echo htmlspecialchars($r['specialization']);?></td>
        <td><?php echo htmlspecialchars($r['department']);?></td>
        <td><?php echo htmlspecialchars($r['phone']);?></td>
        <td class="actions">
          <a href="edit_doctor.php?id=<?php echo $r['doctor_id']; ?>">Edit</a>
          <a href="delete_doctor.php?id=<?php echo $r['doctor_id']; ?>" onclick="return confirm('Delete this doctor?')">Delete</a>
        </td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>
<?php include 'footer.php'; ?>
