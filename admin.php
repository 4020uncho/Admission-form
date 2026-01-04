<?php
$conn = new mysqli("localhost", "root", "", "cct_admission");
$result = $conn->query("SELECT * FROM admissions ORDER BY submitted_at DESC");
?>
<!DOCTYPE html>
<html><head><title>Admin - All Admissions</title>
<style>table{border-collapse:collapse;width:100%;}th,td{border:1px solid #ddd;padding:8px;}th{background:#f2f2f2;}</style>
</head>
<body>
<h2>All Submitted Forms (<?php echo $result->num_rows; ?> total)</h2>
<table>
<tr><th>ID</th><th>Name</th><th>Program</th><th>Year</th><th>Phone</th><th>Email</th><th>Date</th><th>Photo</th></tr>
<?php while($row = $result->fetch_assoc()): ?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['full_name']; ?></td>
<td><?php echo $row['program']; ?></td>
<td><?php echo $row['year_sem']; ?></td>
<td><?php echo $row['contact']; ?></td>
<td><?php echo $row['email']; ?></td>
<td><?php echo $row['submitted_at']; ?></td>
<td><?php if($row['photo_path']): ?><img src="<?php echo $row['photo_path']; ?>" width="50"><?php endif; ?></td>
</tr>
<?php endwhile; ?>
</table>
</body></html>