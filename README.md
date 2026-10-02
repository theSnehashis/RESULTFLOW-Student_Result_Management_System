# ResultFlow — Complete Student Result Management System

A complete beginner-to-intermediate PHP + MySQL project designed to teach practical web development fundamentals.

## Features
- Admin login/logout with password hashing
- Session-based authentication
- Dashboard with live statistics
- Student CRUD
- Subject CRUD
- Result CRUD
- Search
- Student profiles
- Subject-level result recording
- Automatic percentage calculations
- Analytics and grade distribution
- Top performer view
- Responsive modern UI
- Prepared SQL statements
- Foreign keys and cascading deletes

## Stack
PHP 8+ · MySQL · HTML5 · CSS3 · XAMPP

## Installation
1. Extract to `C:\xampp\htdocs\resultflow`
2. Start Apache and MySQL in XAMPP.
3. Open phpMyAdmin.
4. Import `database.sql`.
5. Open `http://localhost/resultflow/`

If you keep the folder name `student_result_manager`, use:
`http://localhost/student_result_manager/`

## Demo login
Email: `admin@resultflow.local`
Password: `Admin@123`

Change the demo password before deploying anywhere public.

## Suggested learning order
1. Login/session flow
2. Database relationships
3. Student CRUD
4. Subject CRUD
5. Result CRUD
6. Search
7. Analytics
8. Security and deployment


## Validation and Error Handling

ResultFlow handles common database constraint violations through user-friendly messages instead of exposing raw MySQL/PHP fatal errors.

Examples:
- Duplicate Student ID → clear duplicate Student ID message
- Duplicate Subject Code → clear duplicate Subject Code message
- Duplicate Student + Subject Result → instructs the user to edit the existing result
- Invalid marks → validation message
- Invalid semester / subject maximum → validation message
- Delete failures → safe error message
- Database connection failures → generic safe message

The database still keeps its UNIQUE and FOREIGN KEY constraints as the final integrity layer.

### Demo Login
- Email: `admin@resultflow.local`
- Password: `Admin@123`


## Stability & Error-Handling Update

This build has been audited for common CRUD and database failure paths.

- Duplicate Student IDs show a friendly validation message.
- Duplicate Subject Codes show a friendly validation message.
- Duplicate Student + Subject results are detected before insertion and link directly to the existing result for editing.
- Marks above a subject's maximum are rejected with a friendly message.
- Subject maximum marks cannot be reduced below marks already recorded.
- Missing/deleted students, subjects, and results are handled safely.
- Database query/prepare failures no longer fall through to `fetch_assoc()`/method-call errors.
- Student profiles calculate overall percentage from total marks versus total maximum marks.
- Analytics use percentages relative to each subject's maximum marks.
- The demo administrator password hash in `database.sql` matches `Admin@123`.
- All PHP files pass `php -l` syntax validation.

### Demo Login

- Email: `admin@resultflow.local`
- Password: `Admin@123`

If you already have an existing `student_result_db`, keep your current data. The updated PHP files are designed to work with the existing schema.
