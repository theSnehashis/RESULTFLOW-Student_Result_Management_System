<div align="center">

# 🎓 ResultFlow

### Student Result Management System

A responsive web application for managing student records, academic results, and performance analytics.

![PHP](https://img.shields.io/badge/PHP-8.0%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![HTML5](https://img.shields.io/badge/HTML5-E34F26?style=for-the-badge&logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-1572B6?style=for-the-badge&logo=css3&logoColor=white)
![XAMPP](https://img.shields.io/badge/XAMPP-FB7A24?style=for-the-badge&logo=xampp&logoColor=white)

[Features](#-features) • [Installation](#-installation) • [Demo Login](#-demo-login) • [Usage](#-usage-guide) • [Security](#-security) • [Contributing](#-contributing)

</div>

## 📖 Overview

**ResultFlow** is a full-stack student result management system built with PHP and MySQL. Administrators can manage student information, configure subjects, enter examination marks, and review performance from a central dashboard.

The project teaches beginner and intermediate developers how to connect PHP forms to a relational database. Follow a result from entry to the student's profile to see how validation, prepared statements, database constraints, and percentage calculations work together.

## 📑 Table of Contents

- [Overview](#-overview)
- [Features](#-features)
- [Technology Stack](#-technology-stack)
- [System Requirements](#-system-requirements)
- [Installation](#-installation)
- [Demo Login](#-demo-login)
- [Usage Guide](#-usage-guide)
- [Database Architecture](#-database-architecture)
- [Percentage Calculation](#-percentage-calculation)
- [Validation and Error Handling](#-validation-and-error-handling)
- [Security](#-security)
- [Testing Checklist](#-testing-checklist)
- [Troubleshooting](#-troubleshooting)
- [Learning Roadmap](#-learning-roadmap)
- [Updating an Existing Installation](#-updating-an-existing-installation)
- [Future Enhancements](#-future-enhancements)
- [Contributing](#-contributing)
- [Bug Reports and Feature Requests](#-bug-reports-and-feature-requests)
- [Educational Purpose](#-educational-purpose)
- [Author](#-author)
- [Support the Project](#-support-the-project)

## 🚀 Features

### 🔐 Authentication and Authorization

- Administrator login and logout
- Password hashing and verification
- Session-based access to administrative pages
- Clear authentication errors

### 📊 Administrative Dashboard

- Live statistics for students, subjects, and results
- Academic performance overview
- Access to management modules

### 👨‍🎓 Student Management

- Register, view, update, and delete students
- Search records and open individual profiles
- Prevent duplicate Student IDs
- Review individual academic performance

### 📚 Subject Management

- Create, view, edit, and delete subjects
- Assign unique subject codes and semesters
- Configure maximum marks and validate changes against existing results

### 📝 Result Management

- Record, review, edit, and delete subject-level marks
- Validate marks against the subject maximum
- Calculate percentages automatically
- Follow a direct edit link when a result already exists

### 📈 Analytics and Reporting

- Review grade distribution and top performers
- Compare performance across subjects with different maximum marks
- View individual performance summaries and overall percentages

### 🎨 User Interface

- Responsive layouts and structured data tables
- Organized forms and navigation
- Clear validation messages

## 🛠 Technology Stack

| Technology | Purpose |
| --- | --- |
| PHP 8+ | Server-side logic and form processing |
| MySQL | Relational data storage |
| HTML5 | Page structure |
| CSS3 | Responsive layouts and styling |
| Apache | Web server |
| XAMPP | Local development environment |
| phpMyAdmin | Database administration |
| PHP sessions | Administrator authentication |
| Prepared statements | Parameterized database operations |

## 💻 System Requirements

| Component | Requirement |
| --- | --- |
| PHP | 8.0 or later with MySQLi enabled |
| Database | MySQL or a compatible MariaDB installation |
| Local server | Apache with PHP support |
| Browser | Chrome, Edge, Firefox, or another modern browser |
| Operating system | Windows for this guide. Adapt paths for Linux or macOS. |

Install [XAMPP](https://www.apachefriends.org/) for the setup below. [Visual Studio Code](https://code.visualstudio.com/) and [Git](https://git-scm.com/) are optional development tools.

## ⚙️ Installation

On GitHub, select **Code → Download ZIP**. Extract the archive and rename the project folder to `resultflow`.

These instructions assume a Windows installation of XAMPP at `C:\xampp` and Apache running on its default HTTP port. You will need PHP 8 or later, Apache, a MySQL-compatible database server, phpMyAdmin, and the project files including `database.sql`.

> [!IMPORTANT]
> **Updating an existing installation?** If you already use the ResultFlow schema in `student_result_db`, back up your database and application files first. Keep your existing database and local connection settings. Update the PHP files and skip the fresh database import below.

### 1. Place the project in the web root

Extract the project into `C:\xampp\htdocs\resultflow`. Check that the application files are directly inside this folder. If extraction created a second project folder inside it, move the application files up one level.

### 2. Start the local services

Open the XAMPP Control Panel and start **Apache** and **MySQL**. Confirm that both services are running before continuing.

### 3. Import the database for a fresh installation

1. Open [phpMyAdmin](http://localhost/phpmyadmin/).
2. Open `database.sql` in a text editor and check for `CREATE DATABASE` and `USE` statements.
3. If the script creates and selects `student_result_db`, use the server-level **Import** tab. Otherwise, create an empty database named `student_result_db`, select it, and open **Import**.
4. Choose `database.sql` from the project folder and click **Go** or **Import**.
5. Confirm that the import completed successfully and that tables appear under `student_result_db`.

If you use custom database credentials or a different port, check that the application's database connection settings match your local server.

If you need to create the database manually, you can run this in the phpMyAdmin SQL tab before importing the tables.

```sql
CREATE DATABASE IF NOT EXISTS student_result_db
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;
```

### 4. Verify database configuration

| Parameter | Typical local XAMPP value |
| --- | --- |
| Host | `localhost` |
| Username | `root` |
| Password | Empty on some local installations |
| Database | `student_result_db` |
| Port | `3306` |

Use your actual MySQL settings. Reserve these example credentials for local development.

### 5. Open ResultFlow

Choose the URL that matches the folder inside `htdocs`.

| Project folder | Local URL |
| --- | --- |
| `resultflow` | [http://localhost/resultflow/](http://localhost/resultflow/) |
| `student_result_manager` | [http://localhost/student_result_manager/](http://localhost/student_result_manager/) |

If Apache uses port 8080, for example, open [http://localhost:8080/resultflow/](http://localhost:8080/resultflow/).

## 🔑 Demo Login

Use this administrator account after a fresh database import.

| Field | Value |
| --- | --- |
| Email | `admin@resultflow.local` |
| Password | `Admin@123` |

> [!WARNING]
> These credentials are public. Use them only for local testing with fictional records. Change the demo password before making the application accessible to others. Review access controls, database permissions, and student data privacy before using real records.

## 📘 Usage Guide

1. **Sign in** with the demo account to open the administrative dashboard.
2. **Register a student** with a unique Student ID.
3. **Create subjects** with unique codes, semesters, and maximum marks.
4. **Record results** by selecting a student and subject and entering the marks earned.
5. **Open a student profile** to review individual scores, totals, and overall performance.
6. **Review analytics** to see grade distribution and top performers.
7. **Log out** to end the administrative session.

### First walkthrough

Use this example to check that the main features work together.

1. Sign in and create a fictional student with ID `STU001`.
2. Add two subjects for the same semester. Set **Mathematics** (`MTH101`) to 100 marks and **Practical** (`LAB101`) to 50 marks.
3. Record 80 in Mathematics and 35 in Practical for `STU001`.
4. Search for the student and open their profile. The overall percentage should be approximately **76.67%**.
5. Try adding another Mathematics result for the same student. Follow the duplicate warning's edit link and change the existing score to 85.
6. Reopen the profile. The updated total should be **120 out of 150**, or **80%**. Review the dashboard and analytics, then sign out.

## 🗄 Database Architecture

| Entity | Purpose |
| --- | --- |
| Administrators | Store authentication information |
| Students | Store student details and unique identifiers |
| Subjects | Define subject codes, semesters, and maximum marks |
| Results | Link each student to the marks earned in a subject |

### Entity Relationship Diagram

```mermaid
erDiagram
    STUDENTS ||--o{ RESULTS : receives
    SUBJECTS ||--o{ RESULTS : contains
    STUDENTS {
        int id PK
        string student_id UK
        string name
    }
    SUBJECTS {
        int id PK
        string subject_code UK
        string subject_name
        int semester
        int max_marks
    }
    RESULTS {
        int id PK
        int student_id FK
        int subject_id FK
        decimal marks_obtained
    }
```

This diagram illustrates the conceptual model. See `database.sql` for exact column names, types, and constraints.

Each result belongs to one student and one subject. A student can have results in many subjects, and a subject can have results from many students.

| Constraint | Purpose |
| --- | --- |
| `PRIMARY KEY` | Identifies each record |
| `UNIQUE` | Prevents duplicate Student IDs and subject codes |
| `FOREIGN KEY` | Links results to valid students and subjects |
| Composite `UNIQUE` | Allows one result per student–subject pair |
| `ON DELETE CASCADE` | Deletes linked results when the parent record is deleted |

> [!CAUTION]
> Deleting a student or subject also removes its associated results. Review linked records and back up the database before deleting data.

## 🧮 Percentage Calculation

### Individual subject percentage

$$
\text{Subject percentage} = \frac{\text{Marks obtained}}{\text{Maximum marks}} \times 100
$$

| Subject | Marks obtained | Maximum marks | Percentage |
| --- | ---: | ---: | ---: |
| Mathematics | 85 | 100 | 85.00% |
| Computer Science | 45 | 50 | 90.00% |
| Database Management | 72 | 80 | 90.00% |
| **Total** | **202** | **230** | **87.83%** |

### Overall student percentage

$$
\text{Overall percentage} = \frac{\sum \text{Marks obtained}}{\sum \text{Maximum marks}} \times 100
$$

$$
\frac{202}{230} \times 100 \approx \boxed{87.83\%}
$$

Each recorded subject contributes in proportion to its maximum marks. A 100-mark subject carries twice the weight of a 50-mark subject.

### Analytics calculations

The scores 40/50, 80/100, and 160/200 all represent **80%**. Converting marks to percentages allows comparisons across different marking scales.

## 🛡 Validation and Error Handling

| Situation | How to resolve it |
| --- | --- |
| Student ID or subject code already exists | Open the existing record or choose a unique identifier. |
| A result already exists for this student and subject | Use the edit link in the validation message to update the score. |
| Marks exceed the subject maximum | Verify the score and the subject's configured maximum. |
| A lower maximum conflicts with saved marks | Review the existing scores. The new maximum must cover the highest recorded score. |
| Semester or maximum marks are invalid | Correct the value using the form's validation guidance. |
| A record is missing or was deleted | Refresh the list and select an existing record. |

Application checks provide feedback before changes are saved. Database `UNIQUE` and `FOREIGN KEY` constraints provide a second layer of protection. Connection, query, and deletion failures display user-facing messages without exposing raw database errors.

## 🔒 Security

ResultFlow uses password hashing, password verification, session authentication, prepared statements, input validation, and database constraints. Handled database failures display generic messages to limit exposure of internal details.

> [!IMPORTANT]
> This project is intended for learning and local development. Review security and privacy before handling real academic records.

### Production deployment checklist

- [ ] Change the administrator password and remove unused demo accounts.
- [ ] Configure HTTPS and secure session cookies.
- [ ] Use a dedicated database account with limited privileges.
- [ ] Store credentials outside the public web directory and restrict access to SQL scripts.
- [ ] Disable public PHP error display and enable server-side logging.
- [ ] Review CSRF protection on all state-changing requests.
- [ ] Verify output escaping to prevent cross-site scripting.
- [ ] Regenerate session identifiers after login and implement login rate limiting.
- [ ] Schedule backups and test restoration.
- [ ] Review student privacy, access controls, and application security.

## 🧪 Testing Checklist

### Authentication

- [ ] Test valid and invalid credentials.
- [ ] Check protected pages before login and after logout.

### Student management

- [ ] Create, view, update, search for, and delete a fictional student.
- [ ] Attempt to register a duplicate Student ID.

### Subject management

- [ ] Create and edit a subject.
- [ ] Test duplicate codes, invalid semesters, and invalid maximum marks.
- [ ] Try lowering a maximum below an existing score.

### Result management

- [ ] Create, update, and delete a test result.
- [ ] Try duplicate entries and marks above the maximum.
- [ ] Verify automatic percentages.

### Analytics

- [ ] Check dashboard totals and grade distribution.
- [ ] Verify top performers and overall percentages across different subject maximums.

### PHP syntax validation

Check one PHP file using a terminal with PHP on the system path.

```bash
php -l filename.php
```

From the project root, check all PHP files using Windows PowerShell and XAMPP.

```powershell
Get-ChildItem -Path . -Recurse -Filter *.php |
    ForEach-Object {
        & "C:\xampp\php\php.exe" -l $_.FullName
    }
```

On Linux or macOS, run the following command.

```bash
find . -type f -name "*.php" -exec php -l {} \;
```

A successful check returns a message like `No syntax errors detected in filename.php`. Test functionality, database operations, and security separately.

## 🔧 Troubleshooting

| Symptom | What to check |
| --- | --- |
| Localhost does not open | Confirm Apache is running and use the HTTP port shown in XAMPP. |
| The project URL returns 404 | Match the URL to the folder under `htdocs` and check for a nested extraction folder. |
| The database connection fails | Check the MySQL service, database name, host, port, username, and password. |
| The import reports existing tables | Stop and inspect the selected database. Back up existing data before making changes. |
| The demo login fails | Check the email and password casing. Verify that the application uses the database you imported. An existing installation may have different credentials. |
| A profile percentage looks unexpected | Check each recorded score and maximum, then divide the two totals as shown above. |
| Marks cannot be saved | Verify the student and subject, the maximum marks, and whether a result already exists. |
| Styles are missing | Check stylesheet paths, refresh with Ctrl + F5, and inspect the browser network panel for missing files. |

If an operation keeps failing, check your local PHP and Apache error logs. Remove credentials and student information before sharing any diagnostic output.

## 🎯 Learning Roadmap

| Step | Topic | Exercise |
| ---: | --- | --- |
| 1 | Authentication | Trace a sign-in request from password verification to session creation and logout. |
| 2 | Database design | Find the unique keys and foreign keys in `database.sql`. |
| 3 | Student records | Follow a student through create, read, update, and delete operations (CRUD). |
| 4 | Subject records | Test how changing maximum marks affects existing results. |
| 5 | Result entry | Trace the duplicate check and the link to the existing result. |
| 6 | Search | Follow a search term from the form to a prepared SQL statement. |
| 7 | Analytics | Reproduce the walkthrough calculations by hand and compare them with the profile. |
| 8 | Deployment review | Check session handling, credentials, error reporting, and database permissions before sharing the application. |

## 🔄 Updating an Existing Installation

1. Back up the entire application folder and export the current database through phpMyAdmin.
2. Preserve the local database settings and review the updated files.
3. Replace the relevant PHP and frontend files while retaining the existing compatible `student_result_db` schema.
4. Verify connectivity, login, and access to existing records.
5. Test creation, updates, and deletion using fictional records.

> [!WARNING]
> Review the SQL script and verify your backup before importing anything into an existing database.

## 🗺 Future Enhancements

These are possible additions for future releases.

### Authentication and Security

- [ ] Role-based access control
- [ ] Student and faculty portals
- [ ] Password reset and two-factor authentication
- [ ] Administrator activity logs and login monitoring

### Academic Management

- [ ] Department and course management
- [ ] Academic years and multiple examination categories
- [ ] Attendance management
- [ ] Semester-wise result history
- [ ] GPA and CGPA calculations
- [ ] Configurable grading systems

### Reporting and Analytics

- [ ] Downloadable PDF marksheets and printable reports
- [ ] Excel and CSV exports
- [ ] Bulk student import
- [ ] Interactive charts and subject rankings
- [ ] Semester comparisons and pass/fail statistics

### User Experience

- [ ] Dark and light themes
- [ ] Advanced filters and pagination
- [ ] Notifications
- [ ] Student photographs
- [ ] AJAX-based updates

### Infrastructure

- [ ] REST API integration
- [ ] Automated backups and testing
- [ ] Docker support
- [ ] Continuous integration workflows
- [ ] Cloud deployment support

## 🤝 Contributing

Fork the repository, clone your fork, and create a branch.

```bash
git checkout -b feature/your-feature-name
```

Implement your changes, test the affected features, and review the files you intend to commit.

```bash
git add -p
git commit -m "Describe your change"
git push origin feature/your-feature-name
```

Open a pull request explaining the change and how you tested it. Follow the existing project structure, validate input on the server, use prepared statements, preserve database relationships, and update relevant documentation. Keep credentials and personal data out of commits.

## 🐛 Bug Reports and Feature Requests

Open a GitHub issue with a brief description, steps to reproduce the problem, expected and actual behaviour, and your PHP, database, operating system, and browser versions. Remove credentials and personal student information from screenshots and logs.

For feature requests, describe the task you want to accomplish and how the proposed change would help.

## 📚 Educational Purpose

ResultFlow gives BCA, MCA, and Computer Science students practical experience with PHP, MySQL, and full-stack development. Use it for database exercises, academic mini-projects, and practical exam preparation. Trace GET and POST requests through form processing, validation, database operations, and reporting.

## 👨‍💻 Author

### Snehashis Dalui

**Aspiring Software Engineer | Java Backend Developer | Full-Stack Web Developer**

Bachelor of Computer Applications (BCA)  
NSHM College of Management & Technology, Kolkata

[![GitHub](https://img.shields.io/badge/GitHub-181717?style=for-the-badge&logo=github&logoColor=white)](https://github.com/theSnehashis)
[![LinkedIn](https://img.shields.io/badge/LinkedIn-0A66C2?style=for-the-badge&logo=linkedin&logoColor=white)](https://www.linkedin.com/in/snehashis-portfolio)
[![Portfolio](https://img.shields.io/badge/Portfolio-2563EB?style=for-the-badge&logo=googlechrome&logoColor=white)](https://snehashis-portfolio-dev.netlify.app/)

## ⭐ Support the Project

If ResultFlow helps you, consider starring or forking the repository, reporting bugs, sharing suggestions, or contributing improvements.

---

<div align="center">

### 🎓 ResultFlow

**Simplifying Academic Records. Empowering Better Insights.**

Developed with ❤️ by [Snehashis Dalui](https://github.com/theSnehashis)

© 2026 Snehashis Dalui

[⬆ Back to Top](#-resultflow)

</div>
