<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit();
}

include 'db_connect.php';

// Use your exact table name (change to cct_admissions if you renamed it)
$query = "SELECT * FROM admissions ORDER BY id DESC";
$result = $conn->query($query);

if (!$result) {
    die("Query error: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - CCT Admissions</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; margin: 0; padding: 20px; }
        .container { max-width: 1800px; margin: auto; background: white; padding: 25px; border-radius: 10px; box-shadow: 0 0 15px rgba(0,0,0,0.1); overflow-x: auto; }
        h2 { text-align: center; color: #333; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .logout a { color: #dc3545; text-decoration: none; font-weight: bold; font-size: 16px; }
        table { width: 100%; min-width: 2000px; border-collapse: collapse; margin-top: 20px; font-size: 14px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; vertical-align: top; }
        th { background: #007bff; color: white; position: sticky; top: 0; z-index: 10; }
        tr:nth-child(even) { background: #f8f9fa; }
        .total { font-weight: bold; font-size: 18px; color: #28a745; }
        .photo-preview img { max-width: 100px; max-height: 120px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
        .no-photo { color: #999; font-style: italic; }
        .address { white-space: pre-line; font-size: 13px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>CCT Admission Form Submissions</h2>
            <div class="logout"><a href="logout.php">Logout</a></div>
        </div>
        <p class="total">Total Submissions: <?= $result->num_rows ?></p>

        <?php if ($result->num_rows > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Photo</th>
                    <th>Program</th>
                    <th>Year/Sem</th>
                    <th>Full Name</th>
                    <th>DOB</th>
                    <th>Contact</th>
                    <th>Email</th>
                    <th>Permanent Address</th>
                    <th>Temporary Address</th>
                    <th>Father Name</th>
                    <th>Parent Contact</th>
                    <th>BSc Sub 1</th>
                    <th>BSc Sub 2</th>
                    <th>BSc Sub 3</th>
                    <th>BSc Sub 4</th>
                    <th>BSc Sub 5</th>
                    <th>BSc Major</th>
                    <th>Submitted At</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($row['id']) ?></td>
                    <td class="photo-preview">
                        <?php if (!empty($row['photo_path']) && file_exists($row['photo_path'])): ?>
                            <img src="<?= htmlspecialchars($row['photo_path']) ?>" alt="Photo">
                        <?php else: ?>
                            <span class="no-photo">No photo</span>
                        <?php endif; ?>
                    </td>
                    <td><?= htmlspecialchars($row['program'] ?? '') ?></td>
                    <td><?= htmlspecialchars($row['year_sem'] ?? '') ?></td>
                    <td><?= htmlspecialchars($row['full_name'] ?? '') ?></td>
                    <td><?= htmlspecialchars($row['dob'] ?? '') ?></td>
                    <td><?= htmlspecialchars($row['contact'] ?? '') ?></td>
                    <td><?= htmlspecialchars($row['email'] ?? '') ?></td>
                    <td class="address">
                        <?= htmlspecialchars($row['perm_province'] ?? '') ?><br>
                        <?= htmlspecialchars($row['perm_district'] ?? '') ?><br>
                        <?= htmlspecialchars($row['perm_municipality'] ?? '') ?><br>
                        Ward: <?= htmlspecialchars($row['perm_ward'] ?? '') ?>
                    </td>
                    <td class="address">
                        <?= htmlspecialchars($row['temp_province'] ?? '') ?><br>
                        <?= htmlspecialchars($row['temp_district'] ?? '') ?><br>
                        <?= htmlspecialchars($row['temp_municipality'] ?? '') ?><br>
                        Ward: <?= htmlspecialchars($row['temp_ward'] ?? '') ?>
                    </td>
                    <td><?= htmlspecialchars($row['father_name'] ?? '') ?></td>
                    <td><?= htmlspecialchars($row['parent_contact'] ?? '') ?></td>
                    <td><?= htmlspecialchars($row['bsc_sub1'] ?? '') ?></td>
                    <td><?= htmlspecialchars($row['bsc_sub2'] ?? '') ?></td>
                    <td><?= htmlspecialchars($row['bsc_sub3'] ?? '') ?></td>
                    <td><?= htmlspecialchars($row['bsc_sub4'] ?? '') ?></td>
                    <td><?= htmlspecialchars($row['bsc_sub5'] ?? '') ?></td>
                    <td><?= htmlspecialchars($row['bsc_major'] ?? '') ?></td>
                    <td><?= htmlspecialchars($row['submitted_at'] ?? $row['created_at'] ?? '') ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <?php else: ?>
        <p style="text-align:center; font-size:18px; color:#666; padding:50px;">
            No submissions yet.
        </p>
        <?php endif; ?>
    </div>
</body>
</html>