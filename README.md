# PathLab — Pathology Management System

A DBMS mini-project built with PHP, MySQL, HTML5, CSS3, JavaScript, jQuery, Ajax, Bootstrap 5, and Chart.js.

## Key Features
- **Result Auto-Flagging:** Database trigger marks test values Low, Normal, or High against reference ranges.
- **Result Trend Graphs:** Tracks how a patient's test values change over time.
- **Online Report Tracking (`track.php`):** Patients check reports using their booking number and phone number.
- **WhatsApp Report Sharing:** Quick sharing of report links with patients.
- **Home Sample Collection:** Marks bookings scheduled for home collection.
- **Billing & Dues:** Trigger calculates bill totals with discount, part-payment, and pending-due support.
- **Doctor Commission & Pending Payments:** Summary views for lab administration.
- **Live Ajax Search:** Instant patient search while typing.

## Local Setup (XAMPP)
1. Install **XAMPP** and start **Apache** and **MySQL**.
2. Copy or extract the project into `C:\xampp\htdocs\pathlab`.
3. Open `http://localhost/phpmyadmin`, create the database if needed, click **Import**, and import `sql/pathology.sql`.
4. Open `http://localhost/pathlab` and log in with `admin` / `password`.

## Note on Live Mobile Access
GitHub hosts the source code and SQL schema. To run the PHP/MySQL application live over the internet on a phone or laptop browser, upload the files and import `sql/pathology.sql` onto a PHP/MySQL hosting provider.
