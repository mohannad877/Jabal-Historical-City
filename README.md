# Jabal Historical City

A comprehensive digital archive and educational platform showcasing the rich heritage of **Jabal city in Yemen**, with a special focus on the era of **Queen Arwa**, who ruled Yemen for approximately half a century (1067–1138 CE).

---

## 📌 Table of Contents
- [Overview](#overview)
- [Features](#features)
- [Technologies Used](#technologies-used)
- [Project Structure](#project-structure)
- [Installation](#installation)
- [Database Setup](#database-setup)
- [Authentication System](#authentication-system)
- [Gallery Sections](#gallery-sections)
- [Responsive Design](#responsive-design)
- [Security Features](#security-features)
- [Contributing](#contributing)
- [License](#license)
- [Contact](#contact)

---

## 🏛️ Overview

This project serves as a **digital museum** dedicated to preserving and sharing the historical significance of **Jabal city**, which flourished as a cultural and intellectual center during the reign of **Queen Arwa**.

### Key attractions featured:
- Historical Castle of Jabal  
- Queen Arwa Mosque  
- The Old Market  
- Palace of Queen Arwa  

---

## ⭐ Features

- **User Authentication System** (secure login/signup)
- **Multi-layered Gallery** for historical artifacts and categories
- **Responsive Design** for all devices
- **RTL Language Support** for Arabic
- **Admin Dashboard** for content management
- **Modern Password Security** with automatic rehashing
- **Session Management** with “Remember Me”
- **Legacy User Migration** to upgraded hashing system

---

## 🛠️ Technologies Used

- **Backend:** PHP 7+
- **Frontend:** HTML5, CSS3, JavaScript
- **Database:** MySQL
- **Security:** PDO, Prepared Statements, PHP Password Hashing API
- **Authentication:** Session-based + Cookies

---

## 📁 Project Structure

├── Clothes/home/
├── Currencies/home/
│   └── More_information/
├── Inscriptions/
├── admin/
├── arms/home/
├── auth/
├── config/
├── css/
├── house/home/
├── includes/
├── img/
├── index.php
├── more.php
└── jablh.sql

---

## ⚙️ Installation

1. Clone or download the repository to your web server.
2. Ensure your server supports **PHP 7+** and **MySQL**.
3. Configure database credentials in:  
   `config/database.php`
4. Import the database file:  
   `jablh.sql`  
5. Set proper permissions for your web directory.

---

## 🗄️ Database Setup

Import `jablh.sql` into MySQL to create tables for:

- User authentication: `signupdata`
- Legacy users: `logindata`
- Gallery content (various categories)

---

## 🔐 Authentication System

Key security and usability features:

- Secure password hashing (PHP native API)
- Automatic password rehashing if algorithm changes
- Session + persistent cookie authentication
- Legacy user migration to secure hashing
- Admin role detection and restricted access
- Protected content requiring login

---

## 🖼️ Gallery Sections

The digital museum features multiple historical categories:

1. **Historical Inscriptions**
2. **Traditional Clothing**
3. **Historical Weapons**
4. **Historical Buildings**
5. **Ancient Currencies**

Each section includes descriptions and high-quality images.

---

## 📱 Responsive Design

Optimized for:

- Desktops  
- Tablets  
- Mobile Phones  

The layout uses media queries to adjust interface behavior and content flow.

---

## 🛡️ Security Features

- SQL Injection protection (PDO + prepared statements)
- XSS protection via output encoding
- Password hashing with auto-rehashing
- Session fixation protection
- Secure cookie handling
- Input validation and sanitization

---

## 🤝 Contributing

We welcome contributions:

1. Fork the repo  
2. Create a feature branch  
3. Commit your changes  
4. Push and submit a pull request  

Ensure code follows existing style guidelines and includes documentation.

---

## 📜 License

This project is **proprietary** and intended for educational and cultural preservation purposes.  
All historical images and artifacts must comply with cultural heritage laws.

---

## 📞 Contact

**Developer:**  
**Mohannad Nabil Ahmed Mohammed Abdullah**

- 📱 Phone: +967 777 354 821  
- ✉️ Email: mohannad.nabil.it@gmail.com  
- 🔗 LinkedIn: https://linkedin.com/in/mohannadnabil  
- 💻 GitHub: https://github.com/mohannad877  

---

_This digital archive was created to preserve the rich historical heritage of Jabal city and honor the remarkable legacy of Queen Arwa._

