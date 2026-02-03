# CCT Admission Form

A complete  project demonstrating online admission system for Central Campus of Technology (CCT) built with PHP and MySQL. Features a user-friendly form with photo upload and a secure admin panel to view and manage all submissions.

# Motive
As a student of the tribhivan university, the paperwork that follows on the every step , part of the academics is horrendous . This is just a small effort of a student who is a part of thousands of students facing the burden of academics and the academic beurocracy on the daily basis. Efforts are underway to integrate this onto the campus website but i recon this attemp would not bear the success ive hoping so as TU doesnt embrace the sudden changes in its laid system which has been the principle of its governing entirety. Even if it may not succed , let this be the demonstration that it can be done

##  Features
- Responsive admission form with file upload (student photo)
- Secure admin login with hashed passwords
- Admin dashboard showing all submissions with **photo previews**
- Detailed student information including permanent/temporary address, BSc subjects, and more
- Clean and organized code with proper security practices

##  Screenshots

### Admission Form
![Admission Form](screenshots/form.png)

### Admin Login
![Admin Login](screenshots/admin-login.png)

### Admin Panel (with photo previews)
![Admin Panel](screenshots/admin-panel.png)

### Successful Submission
![Submission Success](screenshots/submission-success.png)

## 🛠️ Technologies Used
- PHP
- MySQL
- HTML/CSS/JavaScript
- XAMPP (for local development)

## 📋 Setup Instructions
1. Clone or download the repository
2. Place files in your XAMPP `htdocs` folder
3. Create a database named `cct_admission` in phpMyAdmin
4. Import your table structure (if needed)
5. Copy `db_connect.example.php` to `db_connect.php` and fill in your database details
6. Access the form: `http://localhost/admission-form/index.php`
7. Admin login: `http://localhost/admission-form/admin_login.php`

**Default admin credentials** (change immediately after setup):
- Username: `admin`
- Password: your strong password

## Security Notes
- Real database credentials are ignored via `.gitignore`
- Admin passwords are properly hashed
- Use `db_connect.example.php` as template only

## Author
unchohang limbu  
GitHub: [@4020uncho](https://github.com/4020uncho)

## License
This project is licensed under the MIT License - see the [license](license) file for details.

---

Thank you for visiting my first full-stack project! Feedback welcome 😊
