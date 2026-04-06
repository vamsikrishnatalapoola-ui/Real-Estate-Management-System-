
## Setup Guide

### Step 1 — Install XAMPP
Download and install from https://www.apachefriends.org/download.html
Start **Apache** and **MySQL** from the XAMPP Control Panel.

### Step 2 — Import the Database
1. Open `http://localhost/phpmyadmin` in your browser
2. Click **New** → name the database `real_estate` → click **Create**
3. Select `real_estate` → click **Import**
4. Choose `real_estate/real_estate.sql` → click **Go**

### Step 3 — Copy Files
Copy the `real_estate/` folder into your XAMPP htdocs:
```
Windows : C:\xampp\htdocs\real_estate\
Mac     : /Applications/XAMPP/htdocs/real_estate/
Linux   : /opt/lampp/htdocs/real_estate/
```

### Step 4 — Configure DB (if needed)
Open `connect.php` and confirm:
```php
$host        = 'localhost';
$db_name     = 'real_estate';
$db_user_name = 'root';
$db_user_pass = '';        // blank for default XAMPP
```

### Step 5 — Open in Browser
```
http://localhost/real_estate/
```

---

## Login Credentials

| Role   | Username | Password |
|--------|----------|----------|
| Admin  | admin    | (MD5 stored — use phpMyAdmin to reset) |
| Client | ajay     | admin123      |
| Client | asdf     | 1234     |

New accounts can be created via the **Register** page.

---

## File Map

```
real_estate/
│
├── styles.css              ← PropVault theme (ALL styles live here)
├── connect.php             ← PDO database connection
├── real_estate.sql         ← Full database dump — import this first
│
├── index.php               ← Login page
├── register.php            ← Client registration
├── login.php               ← Auth handler
├── logout.php              ← Session destroy
│
├── client.php              ← Client home: browse + search
├── search.php              ← Filtered property results
├── property_details.php    ← Full property detail view
├── book_property.php       ← Booking initiation form
├── save_booking.php        ← Saves booking + marks sold
├── book.php                ← Quick booked=TRUE handler
├── my_bookings.php         ← Client's confirmed bookings
├── queries.php             ← Submit & view queries
├── user_queries.php        ← Query list view
├── book_appointments.php   ← Client appointment booking
│
├── admin.php               ← Admin dashboard + property CRUD
├── admin_queries.php       ← Respond to client queries
├── appointments.php        ← Manage appointment slots
├── customers.php           ← Customer CRUD + search
└── manage_users.php        ← Change user roles
```


