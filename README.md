# Programming Club Management Platform

A full-stack management system designed for the Programming Club to
organize members, committees, activities, and internal data with
accuracy and efficiency. The platform provides an integrated dashboard
for managing member records, analyzing club statistics, and supporting
decision-making through clean interfaces and optimized workflows.

## 📌 Features

### 👥 Member Management

-   Add, edit, view, and delete members securely.
-   Store and manage personal data (name, student ID, major, committee).
-   Search members instantly using a smart search bar.
-   Filter members by committee.

### 🗂 Committee Management

-   View available committees within the club.
-   Organize members under each committee.
-   Assign and manage committee roles.

### 📊 Data Analysis Dashboard

-   Visualize activity statistics and member distribution.
-   Support decision-making using summarized and structured club data.

### 📝 Authentication & Role Management

-   User registration and login system.
-   Access control for committee leaders and admins.
-   Secure session handling and data validation.

### 🔍 Clean & Responsive UI

-   Fully responsive layout compatible with all screen sizes.
-   Consistent and intuitive design across all pages.

## 🛠 Technologies Used

**Front-End:**\
HTML, CSS, JavaScript

**Back-End:**\
PHP, Laravel

**Database:**\
MySQL

**Other:**\
Blade Templating, Laravel Authentication, Responsive UI Components

## 📂 Project Structure (Overview)

    project/
    │── app/
    │   ├── Http/Controllers/
    │   ├── Models/
    │   └── ...
    │── resources/
    │   ├── views/
    │   ├── layouts/
    │   └── components/
    │── public/
    │   ├── css/
    │   ├── js/
    │   └── images/
    │── routes/
    │   └── web.php
    │── database/
    │   └── migrations/
    │── .env.example
    └── README.md

## ⚙️ Installation & Setup

### 1️⃣ Clone the Repository

    git clone https://github.com/mamoun-tabak/pclub-platform.git
    cd pclub-platform

### 2️⃣ Install Dependencies

    composer install
    npm install
    npm run build

### 3️⃣ Configure Environment

Copy `.env.example`:

    cp .env.example .env

Update MySQL database credentials inside `.env`:

    DB_DATABASE=pclub
    DB_USERNAME=root
    DB_PASSWORD=

Generate the app key:

    php artisan key:generate

### 4️⃣ Migrate the Database

    php artisan migrate

### 5️⃣ Start the Development Server

    php artisan serve

## 🚀 Future Enhancements

-   Activity tracking module\
-   Notifications for committee leaders\
-   Advanced analytics and insights\
-   API endpoints for mobile integration

## 📜 License

This project is developed as part of the Programming Club and is
intended for academic and student community use.

## ✉️ Contact

**Developer:** Mamoun Turki Tabak\
Email: mamountabak64@gmail.com\
GitHub: https://github.com/mamoun-tabak
