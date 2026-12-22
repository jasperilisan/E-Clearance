E-CLEARANCE FRONT-END DEMO
==========================

Pages
- index.php       : Login page
- student_dashboard.php : Student dashboard / clearance tracking prototype
- personnel_dashboard.php : Faculty dashboard / request review prototype
- clearing_officer_dashboard.php : Office-assigned clearing officer dashboard (demo defaults to Library)
- admin_dashboard.php : Administrator dashboard / clearance monitoring prototype
- assets/css/style.css
- assets/js/app.js

How to run with XAMPP
1. Copy the folder "eclearance_frontend" into C:\xampp\htdocs\
2. Start Apache from the XAMPP Control Panel.
3. Open your browser and visit:
   http://localhost/eclearance_frontend/

Important
- This is FRONT-END ONLY.
- Login does not save or verify accounts in a database.
- The login page includes a demo selector for student, faculty, clearing officer, and admin views.
- Clearing officer requirements are configured for the assigned office, including Library, Records, Registrar's Office, Accounting Office, and Student Affairs.
- Selecting Admin opens admin_dashboard.php; this demo does not authenticate or authorize accounts.
- Admin dashboard tables display sample/demo records.
- Admins can save the request-opening and signing dates; the schedule is stored in database\clearance_schedule.json and displayed on student and staff pages. Staff review/signing controls are disabled outside the signing dates. This demo schedule is not authenticated or database-backed, and it does not yet include a student request-submission workflow.
- Forms redirect to a dashboard to demonstrate the user experience.
- Dashboard data is sample/demo data and can be replaced later with PHP/MySQL data.

Database starter schema
- Import database\eclearance.sql in phpMyAdmin (for example, open http://localhost/phpmyadmin, choose Import, and select the SQL file).
- The script creates the eclearance database, a students table, a personnel table, and eight fictional student records covering the listed courses.
- students.id_number is the primary key. The student table stores ID number, first name, optional middle name, last name, course, and year level.
- Supported student courses are BS Information Technology, BS Computer Science, BS Psychology, BS Business Administration, BS Foreign Service, BS Hospitality Management, BS Tourism Management, and BA Communication.
- Add personnel records to the personnel table. Store passwords only as PHP password_hash() output in password_hash, never as plain text.
- Re-importing the script does not overwrite existing student rows with the same ID number.
- Re-importing updates the earlier sample courses that were not in the supported course list.
- The current PHP pages are still demo-only and are not connected to this database.
