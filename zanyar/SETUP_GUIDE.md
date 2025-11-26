# Game Store - Database Setup & Connection Guide

## Part 1: Create Database in MySQL Workbench

### Step 1: Open MySQL Workbench
1. Launch **MySQL Workbench** on your computer
2. Double-click on your **local connection** (usually named "Local instance MySQL80" or similar)
3. Enter your MySQL root password if prompted

### Step 2: Create the Database
1. In the left panel, you'll see the **Navigator** with different tabs
2. Click on the **Schemas** tab (if not already selected)
3. Right-click in the empty area and select **"Create Schema"**
4. Enter the name: `game_store_db`
5. Click **Apply**

### Step 3: Import the SQL File
1. Go to **File** → **Open SQL Script**
2. Navigate to and select **database.sql** from your project folder
3. Click **Open**
4. A new tab will open with all the SQL code
5. Make sure `game_store_db` is selected in the Schema dropdown at the top
6. Click the **lightning bolt icon** (Execute) or press **Ctrl+Enter**
7. Wait for the script to complete (you'll see "X queries executed successfully")

### Step 4: Verify the Tables
1. In the left panel under **Schemas**, expand **game_store_db**
2. Expand **Tables** folder
3. You should see all these tables:
   - users
   - games
   - shopping_cart
   - orders
   - order_items
   - wishlist
   - reviews
   - payment_info

✅ Database is ready!

---

## Part 2: Connect Website to Database (Using PHP)

### Step 1: Install Requirements
You need a local server to run PHP and connect to MySQL.

**Option A: Laragon (RECOMMENDED - You have this!)**
1. Laragon is already installed ✓
2. Open **Laragon** application
3. Click **Start All** to start Apache and MySQL
4. Proceed to Step 2

**Option B: XAMPP (Alternative)**
1. Download XAMPP from: https://www.apachefriends.org/
2. Install it
3. Open XAMPP Control Panel
4. Start **Apache** and **MySQL**

**Option C: Using Node.js**
Skip to Part 3 if you prefer Node.js

### Step 2: Create PHP Connection File
Create a new file called `config.php` in your project folder:

```php
<?php
$servername = "localhost";
$username = "root";
$password = ""; // Leave empty if no password, or enter your MySQL password
$database = "game_store_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set charset
$conn->set_charset("utf8");

// Enable error reporting
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

echo "Connected successfully!";
?>
```

### Step 3: Create API Files
Create these PHP files to handle requests from your JavaScript:

**`api/get_games.php`**
```php
<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../config.php';

try {
    $sql = "SELECT game_id, title, price, original_price, discount_percentage, platform, category, image_url FROM games";
    $result = $conn->query($sql);
    
    $games = [];
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $games[] = $row;
        }
    }
    
    echo json_encode($games);
} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>
```

**`api/add_to_cart.php`**
```php
<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../config.php';

try {
    $data = json_decode(file_get_contents("php://input"), true);
    
    if (!isset($data['user_id']) || !isset($data['game_id'])) {
        throw new Exception("Missing required fields");
    }
    
    $user_id = $data['user_id'];
    $game_id = $data['game_id'];
    $quantity = $data['quantity'] ?? 1;
    
    $sql = "INSERT INTO shopping_cart (user_id, game_id, quantity) 
            VALUES (?, ?, ?)
            ON DUPLICATE KEY UPDATE quantity = quantity + ?";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iiii", $user_id, $game_id, $quantity, $quantity);
    $stmt->execute();
    
    echo json_encode(['success' => true, 'message' => 'Added to cart']);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>
```

**`api/get_cart.php`**
```php
<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../config.php';

try {
    $user_id = $_GET['user_id'] ?? null;
    
    if (!$user_id) {
        throw new Exception("User ID required");
    }
    
    $sql = "SELECT g.game_id, g.title, g.price, g.image_url, sc.quantity
            FROM shopping_cart sc
            JOIN games g ON sc.game_id = g.game_id
            WHERE sc.user_id = ?";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $items = [];
    while ($row = $result->fetch_assoc()) {
        $items[] = $row;
    }
    
    echo json_encode($items);
} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>
```

**`api/checkout.php`**
```php
<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../config.php';

try {
    $data = json_decode(file_get_contents("php://input"), true);
    
    if (!isset($data['user_id']) || !isset($data['items'])) {
        throw new Exception("Missing required fields");
    }
    
    $user_id = $data['user_id'];
    $items = $data['items'];
    $total_amount = $data['total_amount'];
    $tax_amount = $data['tax_amount'];
    $subtotal_amount = $data['subtotal_amount'];
    
    // Create order
    $sql = "INSERT INTO orders (user_id, total_amount, tax_amount, subtotal_amount, payment_method, status)
            VALUES (?, ?, ?, ?, ?, 'Completed')";
    
    $stmt = $conn->prepare($sql);
    $payment_method = 'Credit Card';
    $stmt->bind_param("iddds", $user_id, $total_amount, $tax_amount, $subtotal_amount, $payment_method);
    $stmt->execute();
    
    $order_id = $conn->insert_id;
    
    // Add order items
    foreach ($items as $item) {
        $game_id = $item['id'];
        $quantity = $item['quantity'];
        $unit_price = $item['price'];
        
        $sql = "INSERT INTO order_items (order_id, game_id, quantity, unit_price)
                VALUES (?, ?, ?, ?)";
        
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("iiii", $order_id, $game_id, $quantity, $unit_price);
        $stmt->execute();
    }
    
    // Clear cart
    $sql = "DELETE FROM shopping_cart WHERE user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    
    echo json_encode(['success' => true, 'order_id' => $order_id]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>
```

### Step 4: Update JavaScript to Use the API
Update your `script.js` to call these PHP files instead of using local data:

```javascript
// Fetch games from database
async function fetchGamesFromDB() {
    try {
        const response = await fetch('api/get_games.php');
        const data = await response.json();
        return data;
    } catch (error) {
        console.error('Error fetching games:', error);
        return games; // Fallback to local data
    }
}

// Call on page load
document.addEventListener('DOMContentLoaded', async () => {
    const dbGames = await fetchGamesFromDB();
    renderGames(dbGames.length > 0 ? dbGames : games);
    setupEventListeners();
    loadCartFromStorage();
});
```

### Step 5: Set Up Your Project Folder Structure
Your folder should look like this:

```
zanyar/
├── index.html
├── styles.css
├── script.js
├── config.php
├── database.sql
├── SETUP_GUIDE.md
└── api/
    ├── get_games.php
    ├── add_to_cart.php
    ├── get_cart.php
    └── checkout.php
```

### Step 6: Run Your Website

**If using Laragon:**
1. In Laragon, click **WWW** button (opens the www folder)
2. Create a folder named `game_store` inside the www folder
3. Copy all files from your `zanyar` project into `game_store` folder
4. In Laragon, the project will appear in the project list
5. Right-click on `game_store` and select **Open in Browser**
   - Or directly go to: `http://game-store.test/` (Laragon auto-generates .test domain)
6. Done! ✅

**If using XAMPP:**
   - Place your `zanyar` folder in `C:\xampp\htdocs\`
   - Go to: `http://localhost/zanyar/`

**If using Node.js:**
   - Use a simple HTTP server
   - Run: `npx http-server` in your project folder
   - Go to: `http://localhost:8080/`

---

## Part 3: Alternative - Use Node.js + Express (More Modern)

### Step 1: Install Node.js
Download from: https://nodejs.org/

### Step 2: Initialize Project
1. Open PowerShell in your project folder
2. Run:
```powershell
npm init -y
npm install express cors mysql2 body-parser
```

### Step 3: Create `server.js`
```javascript
const express = require('express');
const mysql = require('mysql2');
const cors = require('cors');
const bodyParser = require('body-parser');

const app = express();
app.use(cors());
app.use(bodyParser.json());
app.use(express.static('./'));

// MySQL Connection
const connection = mysql.createConnection({
    host: 'localhost',
    user: 'root',
    password: '',
    database: 'game_store_db'
});

connection.connect((err) => {
    if (err) throw err;
    console.log('Connected to MySQL!');
});

// Get all games
app.get('/api/games', (req, res) => {
    const sql = 'SELECT game_id, title, price, original_price, discount_percentage, platform, category, image_url FROM games';
    connection.query(sql, (err, results) => {
        if (err) throw err;
        res.json(results);
    });
});

// Checkout
app.post('/api/checkout', (req, res) => {
    const { user_id, items, total_amount, tax_amount, subtotal_amount } = req.body;
    
    const sql = 'INSERT INTO orders (user_id, total_amount, tax_amount, subtotal_amount, payment_method, status) VALUES (?, ?, ?, ?, ?, ?)';
    connection.query(sql, [user_id, total_amount, tax_amount, subtotal_amount, 'Credit Card', 'Completed'], (err, result) => {
        if (err) throw err;
        res.json({ success: true, order_id: result.insertId });
    });
});

app.listen(3000, () => {
    console.log('Server running on http://localhost:3000');
});
```

### Step 4: Run Server
```powershell
node server.js
```

Then go to: `http://localhost:3000`

---

## Troubleshooting

### Can't Connect to MySQL?
- Check MySQL is running in XAMPP Control Panel
- Verify username and password in `config.php`
- Check database name is correct: `game_store_db`

### CORS Errors?
- Make sure to include CORS headers in PHP files:
```php
header('Access-Control-Allow-Origin: *');
```

### Tables not created?
- Make sure you selected `game_store_db` in Workbench before running the SQL script
- Check the Schemas panel to verify tables exist

### Port already in use?
- Change port in Node.js: `app.listen(4000, ...)`
- Change port in browser: `http://localhost:4000`

---

## Summary

✅ Create database in Workbench  
✅ Run database.sql script  
✅ Create API files (PHP or Node.js)  
✅ Update JavaScript to fetch from database  
✅ Run local server  
✅ Visit website in browser  

You're done! The website is now connected to your database.
