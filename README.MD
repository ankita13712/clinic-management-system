# 🏥 Clinic Management System

A web-based **Clinic Management System** developed as an academic project to help manage common clinic activities such as patients, staff, appointments, medicines, diseases, medical tests, checkups, and prescriptions.

---

## 📌 Project Overview

The Clinic Management System is designed to provide a centralized platform for managing clinic-related information.

The system includes different modules for administrators, doctors, receptionists, and patients. It helps reduce manual record keeping and provides an organized way to manage clinic information.

---

## 🎯 Objectives

The main objectives of this project are:

* Manage patient information
* Manage staff information
* Manage appointments
* Maintain medicine records
* Maintain disease and symptom records
* Manage medical tests
* Record checkup and prescription information
* Provide user authentication
* Organize clinic information in a centralized system
* Reduce manual paperwork

---

## 🛠️ Technologies Used

| Technology | Purpose                         |
| ---------- | ------------------------------- |
| PHP        | Backend/server-side programming |
| MySQL      | Database management             |
| HTML5      | Web page structure              |
| CSS3       | Styling and user interface      |
| JavaScript | Client-side functionality       |
| XAMPP      | Local development environment   |
| phpMyAdmin | Database management             |

---

## 📂 Main Modules

### 🔐 Authentication

The system provides authentication for different types of users.

Supported roles include:

* Administrator
* Doctor
* Receptionist
* Patient

---

### 📊 Dashboard

The dashboard provides an overview of the clinic system and provides access to the main modules.

---

### 👤 Patient Management

The patient module allows the system to maintain patient-related information such as:

* Patient name
* Email
* Gender
* Age
* Phone number
* Guardian information
* Patient account information

---

### 👨‍⚕️ Staff Management

The staff module maintains information about clinic staff members, including:

* Staff name
* Username
* Phone
* Address
* Role

The system supports roles such as:

* Administrator
* Doctor
* Receptionist

---

### 📅 Appointment Management

The appointment module manages:

* Patient appointments
* Doctor assignments
* Appointment date and time
* Appointment status

---

### 💊 Medicine Management

The medicine module maintains medicine information including:

* Medicine name
* Company
* Medicine type

---

### 🦠 Disease Management

The disease module maintains a list of diseases that can be used within the clinic system.

---

### 🤒 Symptoms Management

The system maintains symptom information that can be used during medical checkups.

---

### 🧪 Medical Tests

The test module maintains available medical tests such as:

* Complete Blood Count (CBC)
* Blood Sugar Test
* X-Ray

---

### 📝 Checkup & Prescription

The system provides functionality for maintaining:

* Checkup details
* Prescribed medicines
* Remarks
* Fees
* Discounts
* Prescription records

---

## 🗄️ Database

The project uses **MySQL** as its database management system.

The database is named:

```text
clinic_db
```

The database design contains tables such as:

```text
roles
staff
patients
appointments
prescriptions
medicines
diseases
symptoms
tests
```

---

## 📁 Project Structure

```text
Clinic-Management-System/
│
├── index.php
├── login.php
├── patients.php
├── staff.php
├── medicines.php
├── diseases.php
├── tests.php
├── checkup.php
├── appointments.php
├── reports.php
│
├── config.php
├── config.example.php
├── auth_check.php
├── sidebar.php
│
├── api/
│
├── assets/
│   ├── css/
│   ├── js/
│   └── images/
│
├── database/
│
├── .gitignore
└── README.md
```

---

## 💻 Requirements

To run the project locally, you need:

* XAMPP
* Apache
* MySQL
* PHP
* Web browser
* phpMyAdmin

---

## 🚀 Installation

### 1. Install XAMPP

Install XAMPP on your computer.

### 2. Clone the Repository

```bash
git clone YOUR_REPOSITORY_URL
```

### 3. Move the Project

Place the project inside the XAMPP `htdocs` directory:

```text
C:\xampp\htdocs\Clinic-Management-System
```

### 4. Start XAMPP

Start:

```text
Apache
MySQL
```

from the XAMPP Control Panel.

### 5. Configure the Database

The project uses:

```text
Database: clinic_db
Host: localhost
Username: root
```

Configure the local database connection in `config.php`.

For security, the actual `config.php` file should not be committed to a public repository.

Use `config.example.php` as a configuration template.

### 6. Run the Project

Open your browser and visit:

```text
http://localhost/Clinic-Management-System/
```

---

## 🔑 Demo Accounts

The project contains **sample/demo accounts for academic testing**.

> ⚠️ These credentials are for demonstration purposes only. Do not use real passwords or real patient information.

Example staff accounts:

```text
Administrator
Username: admin
Password: admin

Doctor
Username: priya
Password: priya123

Doctor
Username: diksha
Password: diksha123
```

---

## 🔒 Security Note

This project is intended primarily for **academic and demonstration purposes**.

For a production healthcare application, additional security measures should be implemented, including:

* Secure password hashing
* Prepared SQL statements
* Strong authentication
* Role-based authorization
* HTTPS
* Secure session management
* Input validation
* Protection of sensitive configuration files
* Database backups
* Protection of patient information

The sample data included in this project is intended for demonstration purposes.

---

## 📚 Project Purpose

This project was developed as an academic project to demonstrate the development of a database-driven web application using PHP, MySQL, HTML, CSS, and JavaScript.

It demonstrates concepts including:

* Web application development
* Database management
* CRUD operations
* Authentication
* Session management
* Relational database design
* Foreign-key relationships
* Clinic information management

---

## 👩‍💻 Author

**Clinic Management System**

Academic Project

---

## 📄 License

This project is created for educational and academic purposes.
