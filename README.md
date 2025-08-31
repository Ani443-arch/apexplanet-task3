# Blog Application (ApexPlanet Task 3)

## 👋 Introduction
Hello! This is a simple **Blog Application** developed in PHP and MySQL as part of ApexPlanet tasks.  
It allows users to **create, read, update, and delete (CRUD)** blog posts, along with **user authentication**.  
Later, we enhanced the app with **search functionality, pagination, and UI improvements**.

---

## ✨ Features
- User Registration & Login (with password hashing)
- Create new blog posts
- Read and view all posts
- Update existing posts
- Delete posts
- Search posts by title or content
- Pagination for better navigation
- Improved UI with CSS & Bootstrap

---

## 🛠️ System Requirements
- XAMPP (Apache + MySQL + PHP)
- PHP 7.4 or above
- MySQL 5.7 or above
- Web browser (Chrome, Edge, Firefox, etc.)

---

## ⚙️ Setup Instructions
1. Install **XAMPP** and start Apache & MySQL.
2. Copy the project folder into `htdocs` inside XAMPP directory.
3. Open browser and go to:
   ```
   http://localhost/apexplanet task-2/
   ```
4. Create the database:
   ```sql
   CREATE DATABASE blog;
   ```
5. Create the tables:
   ```sql
   CREATE TABLE users (
       id INT AUTO_INCREMENT PRIMARY KEY,
       username VARCHAR(50) NOT NULL UNIQUE,
       password VARCHAR(255) NOT NULL
   );

   CREATE TABLE posts (
       id INT AUTO_INCREMENT PRIMARY KEY,
       title VARCHAR(255) NOT NULL,
       content TEXT NOT NULL,
       created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
   );
   ```
6. Import sample posts (optional) or create your own using `create.php`.

---

## 📂 Project Structure
```
blog-app/
│── index.php        # Homepage with post listing + search + pagination
│── create.php       # Add new blog post
│── edit.php         # Edit blog post
│── delete.php       # Delete blog post
│── login.php        # User login
│── register.php     # User registration
│── logout.php       # Logout user
│── style.css        # Custom styles
│── db.php           # Database connection file
```

---

## 👨‍💻 Author
- Name: **J Venkata Anil Karthik**
- Project: ApexPlanet Task 3
- Technology: PHP, MySQL, HTML, CSS, Bootstrap

---

## ✅ Outcome
At the end of this project, we successfully created a **functional blog platform** with login system, CRUD operations, search, pagination, and a simple user interface.

---

## 🚀 Future Improvements
- Add image upload support for blogs
- Rich text editor for better writing experience
- Admin dashboard for managing users and posts
- Dark mode for better UX
