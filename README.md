# 🩸 Blood Donor Finder Website

A web-based mini project that helps connect blood donors with patients in need during emergencies. Built with HTML, CSS, Bootstrap, JavaScript, PHP, and MySQL.

---

## 📁 Project Structure

```
blood-donor-finder/
├── index.php        → Homepage with hero, features, awareness section
├── register.php     → Donor registration form with validation
├── search.php       → Search donors by blood group & location
├── db.php           → Database connection file
├── style.css        → Custom dark-themed CSS styles
├── script.js        → Client-side form validation & interactivity
├── database.sql     → SQL script to create database & table
└── README.md        → This file (setup instructions)
```

---

## ⚙️ Step-by-Step Setup Instructions (XAMPP)

### Step 1: Install XAMPP

1. Download XAMPP from [https://www.apachefriends.org](https://www.apachefriends.org)
2. Install it with default settings (make sure **Apache** and **MySQL** are selected)
3. Open **XAMPP Control Panel**

### Step 2: Start Apache & MySQL

1. In the XAMPP Control Panel, click **Start** next to **Apache**
2. Click **Start** next to **MySQL**
3. Both should show a green background indicating they're running

### Step 3: Copy Project Files

1. Navigate to your XAMPP installation folder:
   - Windows: `C:\xampp\htdocs\`
   - Mac: `/Applications/XAMPP/htdocs/`
2. Copy the entire `blood-donor-finder` folder into `htdocs`
3. Final path should be: `C:\xampp\htdocs\blood-donor-finder\`

### Step 4: Create the Database

**Option A: Using phpMyAdmin (Recommended)**
1. Open your browser and go to: `http://localhost/phpmyadmin`
2. Click on the **SQL** tab at the top
3. Open the `database.sql` file in a text editor, copy ALL the contents
4. Paste it into the SQL query box in phpMyAdmin
5. Click **Go** to execute
6. You should see a success message — the database and table are created!

**Option B: Using MySQL Command Line**
```bash
mysql -u root < database.sql
```

### Step 5: Run the Project

1. Open your browser
2. Go to: **`http://localhost/blood-donor-finder/`**
3. The homepage should load with the full UI!

### Step 6: Test the Features

1. **Register a Donor**: Click "Register Donor" → fill in the form → submit
2. **Search Donors**: Click "Search Donor" → select blood group or type location → search
3. **Contact Donor**: Click "Contact Donor" button on any result to see their details

---

## 🔧 Configuration

If your MySQL setup uses a different username/password, edit `db.php`:

```php
define('DB_HOST', 'localhost');      // Your database host
define('DB_USER', 'root');           // Your MySQL username
define('DB_PASS', '');               // Your MySQL password
define('DB_NAME', 'blood_donor_system');
```

---

## 🛡️ Security Features

- **Prepared Statements**: All SQL queries use prepared statements to prevent SQL injection
- **Input Sanitization**: All user inputs are sanitized with `htmlspecialchars()`
- **Client + Server Validation**: Forms are validated both in JavaScript (client) and PHP (server)

---

## 📌 Technologies Used

| Technology  | Purpose                        |
|-------------|--------------------------------|
| HTML5       | Page structure & semantics     |
| CSS3        | Custom dark theme styling      |
| Bootstrap 5 | Responsive layout & components |
| JavaScript  | Form validation & interactivity|
| PHP         | Backend logic & database ops   |
| MySQL       | Data storage                   |

---

## 📄 License

This project is created for educational purposes — college-level Web Development Lab mini project.
