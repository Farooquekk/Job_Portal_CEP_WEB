# 🎓 Student Job Portal

A full-stack web application connecting students, graduates, professionals, and employers - developed as a **Complex Engineering Problem (CEP)** for the **Web Engineering** course at MUET Jamshoro.

> **Project Supervisor / Instructor:** Dr. Din Muhammad - Department of Software Engineering, MUET Jamshoro

---

# 📹 Project Demo

## 🎥 Watch Full Project Demo


<video src="assets/demo/Video_demo_Cep_WEB.mp4" controls width="100%"></video>

---

# 🏗️ Architecture Workflow Diagram


![Architecture Workflow Diagram](assets/diagrams/architectural_work_flow_diagram.png)

---

# 🗂️ Entity Relationship Diagram (ERD)

>
![ERD Diagram](assets/diagrams/ERD_Job_Portal.jpg)

---

# 📸 Platform Screenshots

## 👨‍🎓 Student Dashboard


![Student Dashboard](assets/project/ss_01.png)

---

## 💼 Browse Jobs + Apply Modal



![Browse Jobs](assets/project/ss_02.png)

---

## 🏢 Employer View Applications



![Employer Applications](assets/project/ss_03.png)

---

## 🛡️ Admin Dashboard


![Admin Dashboard](assets/project/ss_04.png)

---

# Test Case Execution Screenshots

## 📋 Test Case Execution Sheet


![Test Case Sheet](assets/test/t_01.png)

---

## 🧪 Test Case Result / Execution


![Test Case Execution](assets/test/t_02.png)

---

---

# 👥 Group Contributions

| Member                             | Role / Contribution                                                                                                                                                                                                                             |
| ---------------------------------- | ----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| **Farooque Sajjad (Group Leader)** | Architectural Workflow Diagram, ERD Design, Database Design, Backend Setup, Complete `includes/` Helper System, `index.php`, `login.php`, `logout.php`, `header.php`, `footer.php`, Complete Documentation Report, Test Case Design & Execution |
| **Arbab Hussain**                          | Complete Employer Module Implementation, Resume Upload System                                                                                                                                                                                   |
| **Muhammad Talha**                          | Complete Student Module Implementation                                                                                                                                                                                                          |
| **Rafy Mustafa**                           | Complete Admin Panel Implementation                                                                                                                                                                                                             |


---

# 🚀 Features

## 👤 Applicant Features

* Secure registration and login
* Dynamic applicant profile system
* 4 applicant categories
* Resume upload (PDF only)
* Browse and filter jobs
* Application status tracking

## 🏢 Employer Features

* Post/edit/delete jobs
* View applicants
* Download resumes
* Update application status
* Private employer notes

## 🛡️ Admin Features

* Manage users
* Ban/unban accounts
* Remove fake/spam jobs
* Monitor platform statistics

---

# 🛠️ Technology Stack

| Layer    | Technology                             |
| -------- | -------------------------------------- |
| Frontend | HTML5, Bootstrap 5                     |
| Icons    | Bootstrap Icons                        |
| Fonts    | Google Fonts - Poppins                 |
| Backend  | PHP 8                                  |
| Database | MySQL                                  |
| Server   | Apache (XAMPP)                         |
| Security | Prepared Statements, bcrypt, .htaccess |

---

# 🔐 Security Features

| Threat                 | Protection                  |
| ---------------------- | --------------------------- |
| SQL Injection          | Prepared Statements         |
| XSS                    | htmlspecialchars()          |
| Password Security      | bcrypt hashing              |
| Unauthorized Access    | RBAC                        |
| Duplicate Applications | UNIQUE KEY                  |
| Malicious Uploads      | MIME + Extension Validation |
| URL Tampering          | Integer Casting             |
| Expired Jobs           | Date Filtering              |

---

# ⚙️ Local Setup (XAMPP)

## 1️⃣ Start Apache & MySQL

```bash
Open XAMPP Control Panel
→ Start Apache
→ Start MySQL
```

## 2️⃣ Place Project

```bash
C:\xampp\htdocs\job_portal\
```

## 3️⃣ Import Database

```bash
http://localhost/phpmyadmin
```

Import:

```bash
db/database.sql
```

Then run:

```bash
db/upgrade.sql
```

## 4️⃣ Run Project

```bash
http://localhost/job_portal/
```

---

# 🔑 Default Admin Credentials

| Email                                             | Password |
| ------------------------------------------------- | -------- |
| [admin@jobportal.com](mailto:admin@jobportal.com) | password |

---

# 📚 Concepts Covered

* Session Authentication
* RBAC (Role-Based Access Control)
* Prepared Statements
* Password Hashing
* File Upload Security
* SQL JOINs
* Dynamic SQL Queries
* Bootstrap Responsive Design
* Soft Delete System
* POST/Redirect/GET Pattern

---

# 📖 References

* [https://getbootstrap.com](https://getbootstrap.com)
* [https://php.net](https://php.net)
* [https://dev.mysql.com](https://dev.mysql.com)
* [https://owasp.org](https://owasp.org)
* [https://linkedin.com](https://linkedin.com)
* [https://rozee.pk](https://rozee.pk)
* [https://indeed.com](https://indeed.com)

---

# 📄 License

Developed for academic purposes at:

**Department of Software Engineering**
**Mehran University of Engineering & Technology, Jamshoro**

---

<div align="center">

## ❤️ Built with Passion by Software Engineering Students

### MUET Jamshoro - Web Engineering CEP Project

</div>

