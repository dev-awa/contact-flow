📇 ContactFlow

A lightweight contact management system built with PHP, featuring multi-group categorization, real-time search, and CSV export capabilities.

---

✨ Features

· User Authentication - Secure registration, login, and session management

· Contact CRUD Operations - Create, read, update, and delete contacts

· Multi-Group Categorization - Organize contacts with flexible group assignments

· Real-Time Search - Instant filtering across all contact fields

· CSV Export - Data backup and migration support

· Birthday Reminders - Automated email notifications for upcoming birthdays

· Responsive Design - Works seamlessly on desktop and mobile devices

---

🛠️ Technologies

· PHP 7.4+ - Backend logic and server-side processing

· MySQL 5.7+ - Relational database for data persistence

· PDO - Secure database interactions with prepared statements

· HTML5 & CSS3 - Clean, modern user interface

· Vanilla JavaScript - Enhanced interactivity without framework bloat

---

📁 Project Structure

```
contactflow/
├── config/
│   └── database.php          # Database configuration
├── controllers/
│   ├── AuthController.php    # Authentication logic
│   └── ContactController.php # Contact management logic
├── models/
│   ├── User.php              # User model
│   └── Contact.php           # Contact model
├── views/
│   ├── login.php             # Login page
│   ├── register.php          # Registration page
│   ├── dashboard.php         # User dashboard
│   ├── contacts.php          # Contact list
│   ├── contact_add.php       # Add contact form
│   ├── contact_edit.php      # Edit contact form
│   └── contact_view.php      # Contact details
├── database/
│   └── schema.sql            # Database schema
├── index.php                 # Front controller
├── .gitignore                # Git ignore rules
└── LICENSE                   # MIT License
```

---

🚀 Installation

1. Clone the Repository

```bash
git clone https://github.com/dev-awa/contact-flow.git
cd contact-flow
```

2. Database Setup

Create a MySQL database and import the schema:

```bash
mysql -u root -p contactflow_db < database/schema.sql
```

3. Configure Database

Update config/database.php with your credentials:

```php
$host = 'localhost';
$dbname = 'contactflow_db';
$user = 'root';
$pass = '';
```

4. Web Server Configuration

· Set your web server document root to the project folder

· Ensure .htaccess is enabled (if using Apache)

· Or use the built-in PHP server:

```bash
php -S localhost:8000
```

5. Access the Application

Open your browser and navigate to:

```
http://localhost/contactflow/index.php?page=login
```

---

📝 Usage

1. Register a new account
2. Login with your credentials
3. Add contacts with first name, last name, phone, email, address, and birthday
4. View all contacts in a sortable list
5. Edit or Delete existing contacts
6. Search contacts by name, phone, or email

---

🔄 Workflow

Development Workflow

1. Feature Branches - Create a new branch for each feature
   ```bash
   git checkout -b feature/your-feature-name
   ```
2. Commit Changes - Write clear commit messages
   ```bash
   git add .
   git commit -m "feat: add your feature description"
   ```
3. Push Changes - Push to GitHub and create a Pull Request
   ```bash
   git push origin feature/your-feature-name
   ```
4. Code Review - Submit a Pull Request for review
5. Merge - After approval, merge into main branch
6. Clean Up - Delete the feature branch after merging

Git Flow

```
main
  └── develop
       └── feature/contact-crud
       └── feature/user-auth
       └── feature/group-categorization
       └── hotfix/bug-fix
```

---

📈 Roadmap

Version 1.0.0 (Current)

· ✅ User authentication (register, login, logout)

· ✅ Contact CRUD operations

· ✅ Basic contact listing

Version 1.1.0 (Planned)

· ⬜ Multi-group categorization

· ⬜ Real-time search functionality

· ⬜ CSV export feature

Version 1.2.0 (Future)

· ⬜ Birthday reminder system

· ⬜ Email notifications

· ⬜ API endpoints for mobile apps

· ⬜ Unit testing with PHPUnit

---

🤝 Contributing

Contributions are welcome! Please follow these steps:

1. Fork the repository
2. Create a feature branch
   ```bash
   git checkout -b feature/AmazingFeature
   ```
3. Commit your changes
   ```bash
   git commit -m 'Add some AmazingFeature'
   ```
4. Push to your branch
   ```bash
   git push origin feature/AmazingFeature
   ```
5. Open a Pull Request

Pull Request Guidelines

· Provide a clear description of the changes

· Include any relevant issue numbers

· Update documentation if needed

· Ensure tests pass (if applicable)

· Keep changes focused and atomic

---

🛡️ Security

· Passwords are hashed using bcrypt

· Database queries use prepared statements to prevent SQL injection

· Input validation and XSS protection with htmlspecialchars()

· Sessions are used for authentication

---

## 📄 License

This project is licensed under the **MIT License** - see the [LICENSE](https://github.com/dev-awa/contact-flow/blob/main/LICENSE) file for details.

---

## 🌟 Support

If you find this project helpful, please give it a ⭐️ on [GitHub](https://github.com/dev-awa/contact-flow/stargazers)!

---

📬 Contact

Milad Zadeh Soltani (dev-awa)

· GitHub: @dev-awa

· Email: miladzadehsoltani@gmail.com

---

## 📊 Status

[![Github last commit](https://img.shields.io/github/last-commit/dev-awa/contact-flow?style=flat-square)](https://github.com/dev-awa/contact-flow/commits/main)
[![PHP Version](https://img.shields.io/badge/PHP-7.4+-blue?style=flat-square&logo=php)](https://php.net)
[![License: MIT](https://img.shields.io/badge/License-MIT-yellow?style=flat-square)](https://github.com/dev-awa/contact-flow/blob/main/LICENSE)

---

Built with ❤️ using PHP