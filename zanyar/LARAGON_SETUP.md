# Laragon Setup Guide - Game Store

Complete step-by-step guide for setting up the game store with Laragon.

## What You Need
✓ Laragon (you have this!)
✓ MySQL Workbench (optional)
✓ Your `zanyar` project folder

---

## Step 1: Create Database (2 minutes)

### Using MySQL Workbench:
1. Open **MySQL Workbench**
2. Connect to: `localhost` (username: `root`, no password)
3. Click **File → Open SQL Script**
4. Select `database.sql` from your project
5. In the schema dropdown, select or create `game_store_db`
6. Click the **lightning bolt icon** or press **Ctrl + Enter**
7. Done! You'll see "X queries executed successfully"

### Using Laragon's Database Manager (Alternative):
1. Right-click Laragon tray icon → **Database**
2. MySQL will open
3. Create new database: `game_store_db`
4. Import `database.sql` file

---

## Step 2: Set Up Project in Laragon (5 minutes)

### Method 1: Using Laragon WWW Folder
1. Open Laragon app
2. Click **WWW** button (opens `C:\laragon\www`)
3. Create new folder: `game_store`
4. Copy files into `game_store`:
   ```
   index.html
   styles.css
   script.js
   config.php
   api/
   ```

5. Laragon automatically detects the project
6. It will appear in Laragon's project list

### Method 2: Drag & Drop
1. In Laragon, drag your `game_store` folder into the WWW folder
2. Laragon will auto-detect it

---

## Step 3: Start Laragon & Access Site (1 minute)

1. Open Laragon application
2. Click **Start All** button
3. Wait for Apache & MySQL to show green ✓

### Access Your Site:
- **Primary URL:** `http://game-store.test/`
- **Alternative:** `http://localhost/game_store/`

### Direct Project Access in Laragon:
1. Right-click `game_store` in project list
2. Click **Open in Browser**

---

## Database Connection Details for Laragon

If you need to check settings:

```php
// config.php should have:
$servername = "localhost";
$username = "root";
$password = ""; // Empty for Laragon
$database = "game_store_db";
```

---

## Verify Everything Works

### Test 1: Database
- [ ] MySQL Workbench connects without errors
- [ ] `game_store_db` appears in Schemas
- [ ] Can see tables: `games`, `users`, `orders`, etc.

### Test 2: Laragon
- [ ] Both Apache & MySQL show green status
- [ ] Project appears in Laragon list
- [ ] Clicking "Open in Browser" works

### Test 3: Website
- [ ] Goes to `http://game-store.test/`
- [ ] Games display on page
- [ ] Can add items to cart
- [ ] Search and filters work

---

## Project Structure in Laragon

```
C:\laragon\www\
├── game_store/          ← Your project
│   ├── index.html
│   ├── styles.css
│   ├── script.js
│   ├── config.php
│   ├── database.sql
│   └── api/
│       ├── get_games.php
│       ├── add_to_cart.php
│       ├── get_cart.php
│       ├── remove_from_cart.php
│       └── checkout.php
```

---

## Common Tasks in Laragon

### View Database in Workbench
```bash
# MySQL connection:
Host: localhost
Port: 3306
Username: root
Password: (empty)
```

### View Project Logs
1. Right-click Laragon → **Logs**
2. Check Apache or MySQL logs

### Stop/Start Services
- Click **Start All** / **Stop All** in Laragon
- Or click individual service buttons

### Access phpMyAdmin
1. In Laragon, click **Database** menu
2. Or visit: `http://localhost/phpmyadmin`
3. Database: `game_store_db`
4. Username: `root`
5. No password

---

## Troubleshooting Laragon

### Project doesn't appear in Laragon
**Solution:**
- Folder must be directly in `C:\laragon\www\`
- Restart Laragon: Click tray icon → Exit
- Reopen Laragon

### Cannot connect to database
**Solution:**
```php
// Verify in config.php:
$servername = "localhost"; // or "127.0.0.1"
$username = "root";
$password = ""; // EMPTY for Laragon
$database = "game_store_db";
```

### Website shows blank page
**Solution:**
1. Check browser console (F12)
2. Check Apache logs in Laragon
3. Make sure `index.html` is in correct folder
4. Try hard refresh: **Ctrl + Shift + R**

### Apache/MySQL won't start
**Solution:**
1. Right-click Laragon → **Preferences**
2. Check port settings (usually fine)
3. Make sure no other service uses ports 80, 3306
4. Restart Laragon completely

### 404 Error on website
**Solution:**
- Make sure `index.html` is in root of `game_store` folder
- Check URL is correct: `http://game-store.test/`
- Click "Open in Browser" from Laragon instead

---

## Database Management

### Check Tables in Workbench
```sql
USE game_store_db;
SHOW TABLES;
SELECT * FROM games;
```

### Add Sample Data
The SQL file already includes 8 sample games. They should appear automatically.

### View Your Data
In MySQL Workbench:
```sql
-- See all games
SELECT * FROM games;

-- See all orders
SELECT * FROM orders;

-- See shopping carts
SELECT * FROM shopping_cart;

-- See users
SELECT * FROM users;
```

---

## Performance Tips

### Clear Laragon Cache
1. Right-click Laragon → **Preferences**
2. Click **Purge** button

### Optimize Database
In MySQL Workbench:
```sql
USE game_store_db;
OPTIMIZE TABLE games;
OPTIMIZE TABLE orders;
OPTIMIZE TABLE shopping_cart;
```

### Monitor Laragon Status
- Check the colored dots next to Apache/MySQL
- Green = Running ✓
- Red = Error ✗
- Yellow = Starting

---

## Next Steps

1. ✅ Database created
2. ✅ Project in Laragon
3. ✅ Services running
4. 🎮 Start using the website!

### Test Features:
- Browse games from database ✓
- Search and filter ✓
- Add to cart ✓
- Checkout ✓
- View orders in database ✓

---

## Support Resources

- **Laragon Docs:** https://laragon.org/docs/
- **MySQL Docs:** https://dev.mysql.com/doc/
- **PHP Docs:** https://www.php.net/manual/
- **Browser Console:** Press F12 to see errors

---

**Your game store is ready! Enjoy!** 🎮
