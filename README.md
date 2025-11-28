# PAW_AttendanceSystem

Step 02 : DONE 
		"Step 2: JavaScript Implementation
1. Count the number of absences for each student.
2. Count the number of participations for each student.
3. Highlight the student’s row according to the number of absences:
 Green for fewer than 3 absences
 Yellow for 3 to 4 absences
 Red for 5 or more absences
4. Display a message in the “Message” column summarizing attendance and 
participation, such as:
 “Good attendance – Excellent participation”
 “Warning – attendance low – You need to participate more”
 “Excluded – too many absences – You need to participate more”"

Dim 09/11/2025 TD 04 : (avec groupe 04)
Exo 02 : 
Exercise 2
1. Reuse the Add Student form from Tutorial 1.
2. Add JavaScript validation to ensure:
 Student ID is not empty and contains only numbers.
 Last Name and First Name contain only letters.
 Email follows a valid format (e.g., name@example.com).
3. Display an error message under each field if validation fails.
4. Prevent the form from being submitted if there are validation errors

JEUDI 27/11/2025 : (A La Maison)
Reorganisations du dossier sur vscode
Integration dans Github
Debut du projet final

Project Title:
Design and Implementation of a Web-Based Student Attendance Management System for 
Algiers University
Project Description:
This project requires designing and implementing a web-based Attendance Management 
System to streamline and automate student attendance tracking at Algiers University. 
Traditional manual attendance methods are time-consuming, error-prone, and inefficient 
for large classes. The proposed system will provide a digital platform for professors, 
administrators, and students to record, access, and analyze attendance data in real time.
Objectives:
- Replace manual attendance procedures with a reliable digital system.
- Provide role-based access for students, professors, and administrators.
- Support automated analytics and reporting.
- Allow secure submission and management of absence justifications.
- Enable import/export of student lists compatible with Progres Excel format.
Expected Deliverables (Design, Frontend, Backend)
1. Design Deliverables
- Figma prototype (mobile-first approach).
- Database Design (ER diagram + schema + constraints).
2. Frontend Deliverables
- Use of jQuery.
- Responsive/mobile-first design.
Professor Pages: (3 pages minimum)
1. Home page showing list of sessions per course
2. Session page to mark attendance
3. Attendance summary table (per group/per course)
Student Pages (2 pages minimum)
1. Home page with list of enrolled courses
2. Attendance page per course (view status, submit justifications)
Administrator Pages (3 pages minimum)
1. Admin Home Page
2. Statistics Page (charts)
3. Student List Management Page
 Import/export student lists (Progres Excel format)
 Add/remove students
3. Backend Deliverables
PHP backend.
Authentication + roles.
Attendance session management.
Justification workflow.
Participation and behavior tracking.
Reporting logic (attendance/participation).
Import/export handling.
Connection to MariaDB/MySQL
Handling connection errors properly (try/catch, error logging)
Data storage and CRUD operations for:
 Users (students, professors, administrators)
 Courses and groups
 Attendance sessions (create/open/close)
 Attendance records (insert/update)
 Justification requests (store request + file path)
Technologies:
Frontend: must include jQuery
Backend: PHP
Database: MariaDB/MySQL
