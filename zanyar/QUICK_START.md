# Quick Start Guide - Game Store Setup with Laragon

## Prerequisites
- **Laragon installed** ✓ (You have this!)
- MySQL installed (comes with Laragon) ✓
- MySQL Workbench (optional but recommended)

---

## Using Laragon (EASIEST & RECOMMENDED FOR YOU!)

### Step 1: Create Database in MySQL Workbench

1. Open **MySQL Workbench**
2. Connect to Laragon's MySQL server:
   - Host: `localhost` or `127.0.0.1`
   - Port: `3306`
   - Username: `root`
   - Password: (usually empty)
3. Open SQL Editor
4. Go to **File → Open SQL Script** → Select `database.sql`
5. Select `game_store_db` in the schema dropdown
6. Click **lightning bolt (Execute)** or press **Ctrl + Enter**
7. Wait for "X queries executed successfully" ✅

### Step 2: Move Project to Laragon's WWW Folder

1. Open **Laragon** application
2. Click **WWW** button (opens `C:\laragon\www`)
3. Create new folder: `game_store`
4. Copy these from your `zanyar` folder:
   - `index.html`
   - `styles.css`
   - `script.js`
   - `config.php`
   - `api/` folder (all PHP files)

### Step 3: Start and Run

1. In Laragon, click **Start All** button
2. Wait for Apache & MySQL to turn green ✓
3. Project `game_store` will appear in the list
4. Right-click `game_store` → **Open in Browser**

**Website URL:** `http://game-store.test/`

✅ **DONE! Your game store is live with database!**

---

## Alternative Option: Node.js

### Step 1: Create Database in MySQL Workbench

1. Open **MySQL Workbench**
2. Connect to your local MySQL server
3. Open the SQL Editor
4. Go to **File → Open SQL Script** and select `database.sql` from your project folder
5. Make sure `game_store_db` schema is selected in the dropdown at the top
6. Click the **lightning bolt icon (Execute)** or press **Ctrl + Enter**
7. Wait for "X queries executed successfully" message

### Step 2: Install Dependencies

Open PowerShell in your `zanyar` folder and run:

```powershell
npm install
```

This will download and install:
- `express` - Web server framework
- `mysql2` - MySQL connection library
- `cors` - Enable cross-origin requests
- `body-parser` - Parse JSON requests

### Step 3: Start the Server

In the same PowerShell window, run:

```powershell
npm start
```

You should see:
```
✓ Server running on http://localhost:3000
✓ Connected to MySQL database successfully!
```

### Step 4: Open in Browser

Go to: **http://localhost:3000**

✅ **DONE!** The website is now running with database connection!

---

## Alternative Option: XAMPP

### Step 1: Install XAMPP

1. Download XAMPP from: https://www.apachefriends.org/download.html
2. Install it (default location is fine)
3. Open **XAMPP Control Panel**
4. Start **Apache** and **MySQL** by clicking Start buttons

### Step 2: Create Database

1. Open MySQL Workbench
2. Open the SQL Editor
3. Go to **File → Open SQL Script** and select `database.sql`
4. Execute it (lightning bolt icon)
5. Verify tables are created

### Step 3: Move Project Folder

1. Copy your `zanyar` folder to: `C:\xampp\htdocs\`
2. Your path should be: `C:\xampp\htdocs\zanyar\`

### Step 4: Update config.php (if needed)

Edit `config.php` and change the MySQL password if you have one:

```php
$password = ""; // or your MySQL password
```

### Step 5: Open in Browser

Go to: **http://localhost/zanyar/**

✅ **DONE!** The website is running!

---

## Troubleshooting

### "Cannot connect to database"
- ✓ Make sure MySQL is running in XAMPP Control Panel or separately
- ✓ Check username/password in `config.php` or `server.js`
- ✓ Verify database name is `game_store_db`

### "Module not found" (Node.js)
- Run `npm install` again
- Make sure you're in the correct folder (where `package.json` is)

### "Port 3000 already in use"
- Change port in `server.js`:
  ```javascript
  const PORT = 4000; // Change to 4000 or another port
  ```
- Then visit: `http://localhost:4000`

### "Cannot GET /"
- Make sure server is running
- Use the correct port in your browser URL
- For Node.js: `http://localhost:3000`
- For PHP: `http://localhost/zanyar/`

### Tables not showing up
- Open MySQL Workbench
- In the left panel, right-click **Schemas** and click **Refresh All**
- Expand `game_store_db` → **Tables**
- You should see: users, games, shopping_cart, orders, etc.

---

## Project Structure

```
zanyar/
├── index.html              # Main webpage
├── styles.css              # Styling
├── script.js               # Frontend JavaScript
├── server.js               # Node.js server (for Node.js option)
├── config.php              # Database config (for PHP option)
├── database.sql            # Database schema
├── package.json            # Node.js dependencies
├── SETUP_GUIDE.md          # Detailed setup guide
├── QUICK_START.md          # This file
└── api/
    ├── get_games.php       # Fetch games
    ├── get_cart.php        # Get user's cart
    ├── add_to_cart.php     # Add item to cart
    ├── remove_from_cart.php # Remove from cart
    └── checkout.php        # Process order
```

---

## Testing the Website

1. **View Games** - Games should load from database
2. **Add to Cart** - Click ADD button on any game
3. **View Cart** - Click shopping cart icon (🛒)
4. **Remove Item** - Click Remove in cart
5. **Checkout** - Click CHECKOUT button
6. **Search** - Use search bar to find games
7. **Filter** - Click filter buttons (PC, Xbox, PlayStation, etc.)

---

## Database Users

To check your data in MySQL Workbench:

```sql
SELECT * FROM games;
SELECT * FROM orders;
SELECT * FROM shopping_cart;
SELECT * FROM users;
```

---

## Need Help?

If something doesn't work:

1. **Check console errors** - Press F12 in browser, go to Console tab
2. **Check terminal output** - Look for error messages in PowerShell
3. **Verify MySQL is running** - Check XAMPP Control Panel or services
4. **Check database exists** - Run in MySQL Workbench:
   ```sql
   SHOW DATABASES;
   ```

---

## 🆕 Authentication System (NEW!)

Your game store now has a complete authentication system!

### Create Account:
1. Click account button (👤) in header
2. Select "Create Account"
3. Fill in form (first name, last name, username, email, password)
4. Click "CREATE ACCOUNT"

### Login:
1. Click account button (👤)
2. Select "Login"
3. Enter email/username and password
4. Click "LOGIN"

### Features:
✅ Secure password hashing (bcrypt)
✅ Unique username/email validation
✅ Remember me option
✅ Persistent sessions
✅ Personalized greeting
✅ Responsive design

### New Pages:
- **login.html** - User login page
- **signup.html** - Account creation page
- **auth_test.html** - Testing dashboard

### API Endpoints:
- **POST /api/login.php** - Authenticate user
- **POST /api/create_account.php** - Register new user

### Documentation:
- **AUTHENTICATION_COMPLETE.md** - Complete feature documentation
- **AUTH_SETUP_GUIDE.md** - API endpoints and setup details

---

**Your game store is fully functional with authentication! 🎮**
