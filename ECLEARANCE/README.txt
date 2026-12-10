E-CLEARANCE FRONT-END DEMO
==========================

Pages
- index.php       : Login page
- dashboard.php   : Student dashboard / clearance tracking prototype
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
- The login page includes a demo selector for student, faculty, and admin views.
- Selecting Admin opens admin_dashboard.php; this demo does not authenticate or authorize accounts.
- Admin sidebar links and setup shortcuts navigate to dashboard sections; the displayed records are sample/demo data.
- Forms redirect to a dashboard to demonstrate the user experience.
- Dashboard data is sample/demo data and can be replaced later with PHP/MySQL data.
