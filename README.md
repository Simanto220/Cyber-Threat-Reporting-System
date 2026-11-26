# 🔐 Cyber Threat Reporting & Incident Tracking System

A full-stack web-based **Cyber Threat Reporting & Incident Tracking System** developed with **PHP**, **Python (Flask)**, **SQLite**, **HTML5**, and **CSS3** to help citizens report and manage cyber threats efficiently.

---

## 📌 Project Purpose

This system provides a friction-free, centralized incident reporting platform where ordinary internet users can report cyber incidents such as:
- 🎣 Phishing Websites & Fake Links
- 🦠 Malware & Suspicious Downloads
- 📧 Fraudulent Emails & SMS
- 🎭 Fake Login & Spoofed Portals
- ⚠️ Unknown Cyber Attacks

---

## 🚀 Key Features

✅ **Frictionless Public Incident Submission**: Citizens can report incidents without forced sign-up.  
✅ **Direct Evidence Ingestion**: Paste suspicious URLs and upload screenshots / PDF proof documents.  
✅ **Public Report Tracking (`/track.php`)**: Users can look up case resolution in real-time by **Tracking ID (#ID)** or **Email**.  
✅ **SOC-Style Admin Dashboard (`/dashboard.php`)**:
- Multi-parameter keyword search & severity filters.
- Live screenshot evidence preview & safe link inspection with `noopener noreferrer`.
- One-click **Resolve** and **Delete** actions.  
✅ **Secure File Upload Handling**: Sanitized filenames with unique timestamps and file size limits.  
✅ **Zero-Setup SQLite Storage**: Structured relational storage with automatic schema migration.

---

## 🛠️ Technologies Used

- **Backend**: PHP 8.x (PDO SQLite) *[Also available in Python 3.11 / Flask]*
- **Database**: SQLite3 (`cyber_reports.db`)
- **Frontend**: HTML5, Modern CSS3 with Flexbox (Custom Dark Theme)
- **Environment**: VS Code, Git, GitHub

---

## ⚙️ How to Run This Project

### 🌟 Option 1: Run with PHP (Recommended)

1. Make sure **PHP** is installed on your computer.
2. In the project folder, start the built-in PHP web server:
   ```bash
   php -S 127.0.0.1:5000
   ```
3. Open your browser and navigate to:
   - **Home / Report Form**: `http://127.0.0.1:5000`
   - **Track Report Status**: `http://127.0.0.1:5000/track.php`
   - **Admin Login**: `http://127.0.0.1:5000/login.php`  
     *(Admin: `admin` / Password: `12345`)*
   - **Admin Dashboard**: `http://127.0.0.1:5000/dashboard.php`

---

### 🐍 Option 2: Run with Python (Flask)

If you prefer to run the Python Flask version:
```bash
pip install -r requirements.txt
python app.py
```
Open `http://127.0.0.1:5000` in your browser.

---

## 👨‍💻 Course Information
- **Course Code**: CSE 458
- **Faculty**: Ms. Sabiha Firdaus (Assistant Professor, Department of CSE, BUBT)
- **Team Members**:
  1. Faiza Hassan (ID: 22235103280)
  2. Md. Rahad (ID: 22235103285)
  3. Nazifa Tabasshum (ID: 22235103304)
  4. Md. Atiqur Rahman (ID: 22235103653)
  5. Nur Mohammed Simanto (ID: 22235103656)
