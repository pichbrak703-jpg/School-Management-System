# School Management System Workflow

This document outlines the main workflow for a school management system with role-based access for Admin, Teacher, and Student users.

## 1. Login Process

1. User opens the login page.
2. User enters email and password.
3. System checks credentials in the database.
4. If valid, the system authenticates the user.
5. The user is redirected to the dashboard based on role:
   - Admin
   - Teacher
   - Student

## 2. Student Management Process

Admin can manage students through the Student Module:

- Add Student
- Edit Student
- Delete Student
- View Student

The data is handled through:

- Controller
- Model
- MySQL Database
- Student List View

## 3. Teacher Management Process

Admin can manage teachers through the Teacher Module:

- Add Teacher
- Update Teacher
- Delete Teacher
- View Teacher

Data is stored in the `teachers` table.

## 4. Class Management Process

Admin can create and manage classes:

1. Create Class
2. Assign Teacher
3. Assign Students
4. Save data

Related tables:

- `classes`
- `teachers`
- `students`

## 5. Subject Management

Admin can create and assign subjects:

1. Create Subject
2. Assign Teacher
3. Assign Class
4. Save data

Related tables:

- `subjects`
- `teachers`
- `classes`

## 6. Attendance Process

Teacher can mark attendance for a class:

1. Choose Class
2. Choose Date
3. Mark Attendance
4. Record Present / Absent / Late
5. Save data

Attendance data is stored in the `attendance` table.

## 7. Examination Process

Admin can create examinations:

1. Create Exam
2. Select Class
3. Select Subject
4. Set Exam Date
5. Save data

Related tables:

- `exams`
- `classes`
- `subjects`

## 8. Marks Process

Teacher can enter student marks:

1. Choose Exam
2. Choose Subject
3. Choose Student
4. Enter Marks
5. Save data

Marks are stored in the `marks` table.

Example:

- Student: John
- Math: 85
- English: 90
- Science: 80

## 9. Fee Collection Process

Admin can manage student fees:

1. Select Student
2. Enter Amount
3. Choose Payment Method
4. Mark as Paid or Pending
5. Save data

Fees are stored in the `fees` table.

## 10. Timetable Process

Admin can create timetable schedules:

1. Create Timetable
2. Choose Class
3. Choose Subject
4. Choose Teacher
5. Set Day and Time
6. Save data

Timetable data is stored in the `timetable` table.

## 11. Notice Board Process

Admin can publish notices:

1. Create Notice
2. Publish Notice
3. Send to Students, Teachers, and Parents

Notices are stored in the `notices` table.

## Overall System Workflow

The system starts with login and authentication, then directs users to their role-based dashboard.

- Admin can manage students, teachers, classes, subjects, exams, fees, timetable, and notices.
- Teacher can manage attendance, marks, and related class activities.
- Student can view profile information, attendance, marks, fees, and notices.

## Database Schema

A starter MySQL schema for this workflow has been added in [school_management_schema.sql](school_management_schema.sql).

It includes tables for:

- users and role-based profiles
- teachers
- students
- classes and class enrollments
- subjects
- attendance
- exams and marks
- fees
- timetable
- notices

## Workflow Diagram

```mermaid
flowchart TD
    A[User Login] --> B{Valid Credentials?}
    B -- Yes --> C[Redirect by Role]
    C --> D[Admin Dashboard]
    C --> E[Teacher Dashboard]
    C --> F[Student Dashboard]
    D --> G[Manage Students]
    D --> H[Manage Teachers]
    D --> I[Manage Classes]
    D --> J[Manage Subjects]
    D --> K[Manage Exams]
    D --> L[Manage Fees]
    D --> M[Manage Timetable]
    D --> N[Publish Notices]
    E --> O[Mark Attendance]
    E --> P[Enter Marks]
    F --> Q[View Profile]
    F --> R[View Attendance]
    F --> S[View Marks]
    F --> T[View Fees]
```
