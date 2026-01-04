<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Admission Form - Central Campus of Technology</title>
    <link rel="stylesheet" href="style1.css" />
</head>
<body>
<form action="submit.php" method="POST" enctype="multipart/form-data">
<div class="a4-page">
    <div class="header">
        <img class="picture" src="pictures/download.jpeg" alt="Campus Logo">

        <div class="university-info">
            <p class="University">Tribhuvan University<br>INSTITUTE OF SCIENCE & TECHNOLOGY</p>
            <p class="CAMPUS">CENTRAL CAMPUS OF TECHNOLOGY</p>
            <p class="address">HATTISAR, DHARAN</p>
            <p class="number">Phone No: 025-570228, 576530</p>
        </div>

        <div class="photo-block">
            <div class="photo-preview">
                <img id="photoImg" src="" alt="Applicant Photo" />
            </div>
            <input type="file" id="photoInput" name="photo" accept="image/*" />
            <label for="photoInput" class="photo-btn">Add Photo</label>
        </div>
    </div>

    <h2 class="title">ADMISSION FORM</h2>

    <div class="letter">
        <p>
            To<br>
            The Campus Chief,<br>
            Central Campus of Technology,<br>
            Hattisar, Dharan.<br><br>

            I hereby request you to grant my admission on 
            <select class="blank" id="program">
                <option value="" selected disabled>__________</option>
                <option>BSc CSIT</option>
                <option>BIT</option>
                <option>BSc</option>
                <option>BTech Food</option>
                <option>BND</option>
                <option>MSc</option>
                <option>MTech</option>
            </select>
            program, 
            <select class="blank" id="year">
                <option value="" selected disabled>__________</option>
                <option>1st Year</option>
                <option>2nd Year</option>
                <option>3rd Year</option>
                <option>4th Year</option>
                <option>1st Semester</option>
                <option>2nd Semester</option>
                <option>3rd Semester</option>
                <option>4th Semester</option>
                <option>5th Semester</option>
                <option>6th Semester</option>
                <option>7th Semester</option>
                <option>8th Semester</option>
            </select>.
            according to the curriculum of Tribhuvan University, Institute of Science & Technology, Central Campus of Technology, Dharan.
        </p>

        <br>
        1. Student's Full Name: <input type="text" class="blank-long" name="full_name" required /><br><br>
2. Date of Birth: <input type="text" class="blank-short" name="dob" placeholder="YYYY/MM/DD" /><br><br>
3. Contact No: <input type="text" class="blank-short" name="contact" /><br><br>
4. Email Address: <input type="text" class="blank-long" name="email" /><br><br>

<!-- Permanent Address -->
Province: <input type="text" class="blank-short" name="perm_province" />
District: <input type="text" class="blank-short" name="perm_district" /><br>
Municipality/Rural Municipality: <input type="text" class="blank-long" name="perm_municipality" />
Ward No.: <input type="text" class="blank-short" name="perm_ward" /><br><br>

<!-- Temporary Address -->
Province: <input type="text" class="blank-short" name="temp_province" />
District: <input type="text" class="blank-short" name="temp_district" /><br>
Municipality/Rural Municipality: <input type="text" class="blank-long" name="temp_municipality" />
Ward No.: <input type="text" class="blank-short" name="temp_ward" /><br><br>

Father's Name: <input type="text" class="blank-long" name="father_name" />
Parent's Contact: <input type="text" class="blank-short" name="parent_contact" /><br><br>

<div class="for-bsc">FOR BSC GENERAL STUDENTS ONLY</div>
For BSc First & Second Year Students: <input type="text" class="bsc1" name="bsc_sub1" placeholder="Subject 1" />
<input type="text" class="bsc2" name="bsc_sub2" placeholder="Subject 2" />
<input type="text" class="bsc3" name="bsc_sub3" placeholder="Subject 3" /><br><br>

For BSc Third Year (SUBJECT COMBINATION): <input type="text" class="bsc4" name="bsc_sub4" />
+ <input type="text" class="bsc5" name="bsc_sub5" /><br><br>

For BSc Fourth Year (MAJOR SUBJECT): <input type="text" class="bsc6" name="bsc_major" /><br><br>

        <label>
    <input type="checkbox" id="declaration" required>
    I declare that the above entered details are correct and up-to-date to the best of my knowledge.
</label>

                            <div class="ver1">
            <span>FINANCE SECTION</span>
            <span>EXAM SECTION</span>
            <span>STUDENT SIGNATURE</span>
        </div>

        <!-- Submit Button (BIG and centered) -->
        <div style="text-align:center; margin-top:60px;">
            <button type="submit" id="submitBtn" disabled style="padding:18px 70px; font-size:22px; background:#aaa; color:white; border:none; border-radius:10px; cursor:not-allowed; font-weight:bold; box-shadow:0 6px 12px rgba(0,0,0,0.3);">
    Submit Application
</button>
        </div>

        <!-- Screen-only buttons (Remove Details & Remove Photo) -->
        <div style="text-align:center; margin-top:30px; margin-bottom:50px;">
            <button type="button" onclick="resetAll()" style="padding:12px 30px; margin:0 15px; background:#777; color:white; border:none; border-radius:6px; cursor:pointer;">
                Remove All Details
            </button>
            <button type="button" id="removePhotoBtn" style="padding:12px 30px; margin:0 15px; background:#777; color:white; border:none; border-radius:6px; cursor:pointer;">
                Remove Photo
            </button>
        </div>

    </div> <!-- closes .letter -->
</div>     <!-- closes .a4-page -->
</form>    <!-- CLOSES THE FORM - THIS IS CRITICAL! -->

<script src="script.js"></script>
</body>
</html>
<script>
    const checkbox = document.getElementById("declaration");
    const submitBtn = document.getElementById("submitBtn");

    checkbox.addEventListener("change", function() {
        if (this.checked) {
            submitBtn.disabled = false;
            submitBtn.style.background = "#004d99";  // Original blue color
            submitBtn.style.cursor = "pointer";
        } else {
            submitBtn.disabled = true;
            submitBtn.style.background = "#aaa";      // Gray when disabled
            submitBtn.style.cursor = "not-allowed";
        }
    });
</script>