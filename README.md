# Event Management System – PHP + MySQL

A PHP + MySQL web application for managing events and registrations. Uses color palette **#2c3e50**, **#3498db**, **#1e293b**, **#f1f5f9**.

## Project Structure

```
/
├── README.md
├── add_event.php
├── delete_event.php
├── edit_event.php
├── fix_admin.php
├── index.php
├── login.php
├── logout.php
├── process_registration.php
├── register_event.php
├── search_ajax.php
├── view_details.php
├── assets/
│   ├── style.css
│   └── js/
│       └── search.js
├── includes/
│   ├── db.php
│   ├── footer.php
│   ├── functions.php
│   └── header.php
```

## Setup

1. **Database**  
   Create a MySQL database (e.g. `event_system`). Import your schema using phpMyAdmin or MySQL CLI.

2. **Config**  
   Edit `includes/db.php`: set your database host, name, user, and password.

3. **Web server**  
   Place the project folder in your XAMPP `htdocs` directory. Start Apache and MySQL from the XAMPP control panel.

## Login (default)

| Role      | Username    | Password     |
|-----------|-------------|--------------|
| Admin     | admin       | admin123     |
| User      | user        | user123      |


## Features

- Session-based authentication
- CRUD for events (add, edit, delete, view)
- Event registration for users
- AJAX event search
- Simple admin/user flow

## Security Notes

- Change default database credentials in production
- Use HTTPS in production environment
- Regularly update PHP and MySQL versions
- Implement proper input validation and sanitization
- Use prepared statements for all database queries
