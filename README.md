# Elite Scholar — School Management Website

A complete, responsive PHP & MySQL school management and institutional website built for **Elite Scholars**.

- **Live Website:** [http://school-managment-website.site.je/](http://school-managment-website.site.je/)

---

## Key Features

- **Home (`index.php`):** Hero carousel, flip info cards, progress dashboard counters, featured books, quick signup form saved to MySQL, and programs showcase.
- **About Us (`about.php`):** Institute history, vision statement, principal's message, school leadership/faculty hover cards, core values, and campus previews.
- **Courses & Curriculum (`courses.php`):** Playgroup to S.S.C Part II curriculum with grade filter, live subject search, interactive book details modal, and primary/secondary faculty profiles.
- **Campuses Network (`campuses.php`):** 24 campuses across Pakistan with city filter, live search, flip detail cards, WhatsApp/phone links, and an interactive **Leaflet / OpenStreetMap** campus map.
- **Achievements (`achievements.php`):** Category-filterable awards gallery and board position holders spotlight.
- **Admissions (`admission_detailes.php`):** 4-step admission procedure, fee structure table, required documents checklist, and a MySQL-backed **Online Admission Application Form** with printable application slip.
- **Student Portal (`student_portal.php`):** Session-authenticated portal featuring attendance progress, monthly fee challan status, subject-wise exam result sheet, printable report card, weekly timetable, and campus notices.
- **Media & Resources:**
  - **Photos & Videos Gallery (`photos_videos.php`)** with category filters and lightbox modal
  - **Downloads Center (`downloads.php`)** with printable/downloadable forms, academic calendar, and date sheets
  - **Books Catalog (`our_books.php`)** with search and grade filtering
  - **Scholarships & Donations (`donation.php`)** with MySQL pledge receipts
- **Contact & Feedback (`contact_us.php` / `submit_feedback.php`):** Validated contact form with safe file attachment uploads and ticket ID confirmation.
- **Staff / Admin Dashboard (`admin.php`):** Manage online admission applications, parent feedback tickets, newsletter signups, and scholarship donations.

---

## Demo Credentials

- **Student Portal (`student_portal.php`):**
  - Roll No: `ES-2026-101` | Password: `elite123` *(also `ES-2026-102`, `ES-2026-103`)*
- **Staff / Admin Panel (`admin.php`):**
  - Username: `admin` | Password: `elite123` *(change before production use)*

---

## Tech Stack

- **Backend:** PHP 8+, MySQL / MariaDB (`mysqli` prepared statements)
- **Frontend:** HTML5, CSS3, Bootstrap 5.3, Bootstrap Icons, FontAwesome 6, AOS Animations
- **Maps:** Leaflet.js + OpenStreetMap

---

## Setup Instructions (XAMPP & InfinityFree)

1. Clone or copy this repository into your web root (`htdocs` on XAMPP or InfinityFree).
2. Create a MySQL database (e.g. `feedback_db` locally, or `if0_XXXXXXXX_feedback_db` on InfinityFree).
3. Import `database.sql` via **phpMyAdmin** (or let `db.php` auto-initialize tables and demo student records on first load).
4. Update database credentials in `db.php`:
   ```php
   $dbHost = "localhost";     // InfinityFree: sqlXXX.infinityfree.com
   $dbUser = "root";          // InfinityFree: if0_XXXXXXXX
   $dbPass = "";              // InfinityFree: your hosting password
   $dbName = "feedback_db";   // InfinityFree: if0_XXXXXXXX_feedback_db
   ```
5. Open the project in your browser.

---

## Designer & Developer

- **Name:** Hassan
- **Email:** hassanwork.pk@gmail.com
- **WhatsApp / Phone:** +923710391108
