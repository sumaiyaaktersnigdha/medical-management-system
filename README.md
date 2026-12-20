# Medical Management System (MMS)

A web-based Medical Management System developed using PHP and MySQL to manage different hospital operations through role-based access.

## Project Overview

The Medical Management System (MMS) is designed to organize and manage hospital activities through a centralized web application. It provides separate modules for administrators, doctors, patients, pharmacists, receptionists, and laboratory staff.

The system aims to simplify hospital operations, patient management, appointments, prescriptions, billing, and medical test management.

## Key Features

### 1. Admin Module
- Manage doctors, patients, medicines, rooms, and tests.
- Add and manage appointments and bills.
- Manage room allotments.
- View hospital records.

### 2. Doctor Module
- View doctor dashboard.
- Manage appointments.
- View patient information.
- Provide prescriptions.
- Request medical tests.

### 3. Patient Module
- Book appointments.
- Check doctor schedules.
- View prescriptions and medical tests.
- Check available rooms.
- View bill history.

### 4. Pharmacy Module
- View medicine records.
- Manage prescriptions.
- Issue medicines.
- Handle medicine billing.

### 5. Reception Module
- Admit and discharge patients.
- View admitted and discharged patients.
- Manage room allotments.
- Handle patient billing.

### 6. Laboratory Module
- View pending medical tests.
- Manage test completion.

## Technologies Used

- **Backend:** PHP
- **Database:** MySQL
- **Frontend:** HTML, CSS, Bootstrap
- **Database Connectivity:** MySQLi
- **Development Environment:** XAMPP / Local Server

## Project Structure

```text
medical-management-system/
│
├── admin/
├── doctor/
├── patient/
├── pharmacy/
├── reception/
├── lab/
├── includes/
│
├── index.php
├── login.php
├── logout.php
└── README.md
```

## Installation and Setup

1. Install XAMPP on your computer.
2. Start Apache and MySQL.
3. Clone or download this repository.
4. Place the project folder inside the `htdocs` directory.
5. Create a MySQL database named `mms_db`.
6. Import the project's database SQL file, if provided.
7. Create your local `includes/config.php` file with your database connection settings.
8. Open the application in your browser:

```text
http://localhost/medical-management-system/
```

## Learning Objectives

This project provides practical experience with:

- PHP web development.
- MySQL database management.
- CRUD operations.
- Role-based application modules.
- Session-based login management.
- Database connectivity.

## Project Status

Developed as an academic Database Management System (DBMS) project.

---

**Project Name:** Medical Management System (MMS)  
**Repository:** medical-management-system
