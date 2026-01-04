<?php
$conn = new mysqli("localhost", "root", "", "cct_admission");

if ($conn->connect_error) {
    die("Database connection failed. Please try again later.");
}

// Upload photo
$photo_path = "";
if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
    $target_dir = "uploads/";
    $photo_name = time() . "_" . basename($_FILES["photo"]["name"]);
    $target_file = $target_dir . $photo_name;
    if (move_uploaded_file($_FILES["photo"]["tmp_name"], $target_file)) {
        $photo_path = $target_file;
    }
}

// Collect all data
$program = $_POST['program'] ?? '';
$year_sem = $_POST['year_sem'] ?? '';
$full_name = $_POST['full_name'] ?? '';
$dob = $_POST['dob'] ?? '';
$contact = $_POST['contact'] ?? '';
$email = $_POST['email'] ?? '';
$perm_province = $_POST['perm_province'] ?? '';
$perm_district = $_POST['perm_district'] ?? '';
$perm_municipality = $_POST['perm_municipality'] ?? '';
$perm_ward = $_POST['perm_ward'] ?? '';
$temp_province = $_POST['temp_province'] ?? '';
$temp_district = $_POST['temp_district'] ?? '';
$temp_municipality = $_POST['temp_municipality'] ?? '';
$temp_ward = $_POST['temp_ward'] ?? '';
$father_name = $_POST['father_name'] ?? '';
$parent_contact = $_POST['parent_contact'] ?? '';
$bsc_sub1 = $_POST['bsc_sub1'] ?? '';
$bsc_sub2 = $_POST['bsc_sub2'] ?? '';
$bsc_sub3 = $_POST['bsc_sub3'] ?? '';
$bsc_sub4 = $_POST['bsc_sub4'] ?? '';
$bsc_sub5 = $_POST['bsc_sub5'] ?? '';
$bsc_major = $_POST['bsc_major'] ?? '';

$sql = "INSERT INTO admissions (
    program, year_sem, full_name, dob, contact, email,
    perm_province, perm_district, perm_municipality, perm_ward,
    temp_province, temp_district, temp_municipality, temp_ward,
    father_name, parent_contact,
    bsc_sub1, bsc_sub2, bsc_sub3, bsc_sub4, bsc_sub5, bsc_major,
    photo_path
) VALUES (
    ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?
)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("sssssssssssssssssssssss",
    $program, $year_sem, $full_name, $dob, $contact, $email,
    $perm_province, $perm_district, $perm_municipality, $perm_ward,
    $temp_province, $temp_district, $temp_municipality, $temp_ward,
    $father_name, $parent_contact,
    $bsc_sub1, $bsc_sub2, $bsc_sub3, $bsc_sub4, $bsc_sub5, $bsc_major,
    $photo_path
);

if ($stmt->execute()) {
    echo "<h2 style='text-align:center; color:green; margin-top:50px;'>Application Submitted Successfully!</h2>";
    echo "<p style='text-align:center;'>Thank you, $full_name. Your form has been saved.</p>";
    echo "<p style='text-align:center;'><a href='index.php'>Submit Another Form</a></p>";
} else {
    echo "<p style='color:red;'>Error saving form. Please try again.</p>";
}

$stmt->close();
$conn->close();
?>