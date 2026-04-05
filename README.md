# CareerPilot – Smart Placement Preparation Dashboard

CareerPilot is a web-based placement preparation dashboard designed for students and job seekers to manage all their placement activities in one place.

It helps users track:
- DSA preparation
- Aptitude progress
- Company applications
- Personal notes and revision content

The system also provides a smart dashboard with analytics and a placement readiness score to help users stay organized and focused during placement season.

---

## 🚀 Features

- User Signup and Login
- Session-based Authentication
- Dynamic Dashboard with Analytics
- Placement Readiness Score
- DSA Progress Tracker
- Aptitude Progress Tracker
- Company Applications Tracker
- Notes Management System
- Search / Filter / Edit / Delete Functionality
- Clean and Modern UI

---

## 🛠️ Tech Stack

- **Frontend:** HTML, CSS
- **Backend:** PHP
- **Database:** MySQL
- **Server:** XAMPP
- **Tools:** VS Code, phpMyAdmin, Git, GitHub

---

## 📂 Modules Included

### 1. Dashboard
Displays:
- Total DSA Topics
- Total Company Applications
- Total Aptitude Topics
- Saved Notes
- Readiness Score
- Smart Insight

### 2. DSA Tracker
- Add DSA topics
- Set difficulty
- Track solved / unsolved status
- Search and filter topics

### 3. Aptitude Tracker
- Add aptitude topics
- Track completion status
- Save scores
- Search and manage progress

### 4. Company Tracker
- Add company applications
- Track role, date, and application status
- Update interview / selected / rejected states

### 5. Notes Section
- Save important notes
- Edit and delete notes
- Search notes quickly

---

## 🗄️ Database Tables

The project uses the following main tables:

- `users`
- `dsa_progress`
- `aptitude_progress`
- `company_applications`
- `notes`

---

## 📌 How to Run This Project

1. Install XAMPP
2. Start **Apache** and **MySQL**
3. Copy the project folder into:
   ```bash
   C:\xampp\htdocs\
   ```
4. Open phpMyAdmin and create database:
   ```sql
   placement_tracker_db
   ```
5. Import or create the required tables
6. Open browser and run:
   ```bash
   http://localhost/careerpilot-placement-dashboard/
   ```

---

## 🎯 Future Improvements

- Password hashing
- Prepared statements for better security
- Email verification
- Resume upload section
- Company-wise placement analytics
- Dark mode support

---

## 👨‍💻 Author

**Adarsh Chauhan**

Built as a practical placement-focused student productivity project.