# VivahBandhan-Matrimonial-DBMS
AI-powered PHP/MySQL matrimonial DBMS project with a 3NF 8-table schema, triggers, views, Kundli matching, and QR-verified biodata PDFs.
# VivahBandhan — AI-Powered Matrimonial Management System

A full-stack DBMS project built with **PHP 8, MySQL (InnoDB), Bootstrap 5, and JavaScript** featuring a normalized 3NF relational schema.

## Key Features
- **3NF Relational Schema:** 8 tables (`users`, `profiles`, `preferences`, `interests`, `shortlists`, `messages`, `profile_audit_logs`, `profile_views`) with FK & `CHECK (age >= 18)` constraints.
- **Automation:** MySQL Triggers (`trg_prevent_self_interest`, `trg_profile_update_log`) & SQL View (`v_active_matches`).
- **Matchmaking:** Weighted AI compatibility scoring, 36-Guna Kundli Milan, and Gotra checks.
- **Privacy & Utilities:** Mutual-acceptance photo blur lock, visitor analytics, printable QR-verified marriage biodata PDF card, and Admin DBMS Inspector.

## How to Run Locally
1. Copy the folder into `xampp/htdocs/matrimonial`.
2. Start **Apache** and **MySQL** in XAMPP.
3. Open `http://localhost/phpmyadmin`, create `matrimonial_db`, and import `matrimonial_db.sql`.
4. Visit `http://localhost/matrimonial`.
