const express = require('express');
const mysql = require('mysql2');
const cors = require('cors');
const bodyParser = require('body-parser');
const path = require('path');

const app = express();

// Middleware
app.use(cors());
app.use(bodyParser.json());
app.use(bodyParser.urlencoded({ extended: true }));
app.use(express.static(path.join(__dirname)));

// MySQL Connection Pool
const pool = mysql.createPool({
    host: 'localhost',
    user: 'root',
    password: '', // Enter your MySQL password if you have one
    database: 'game_store_db',
    waitForConnections: true,
    connectionLimit: 10,
    queueLimit: 0
});

const promisePool = pool.promise();

// Test database connection
pool.getConnection((err, connection) => {
    if (err) {
        console.error('Database connection error:', err.message);
        return;
    }
    if (connection) {
        connection.release();
        console.log('✓ Connected to MySQL database successfully!');
    }
});

// Routes

// Get all games
app.get('/api/games', async (req, res) => {
    try {
        const [games] = await promisePool.query(
            'SELECT game_id as id, title, price, original_price, discount_percentage as discount, platform, category, image_url as image FROM games ORDER BY game_id'
        );
        res.json(games);
    } catch (error) {
        console.error('Error fetching games:', error);
        res.status(500).json({ error: error.message });
    }
});

// Get shopping cart for a user
app.get('/api/cart', async (req, res) => {
    try {
        const userId = req.query.user_id;
        
        if (!userId) {
            return res.status(400).json({ error: 'User ID is required' });
        }
        
        const [items] = await promisePool.query(
            `SELECT g.game_id as id, g.title, g.price, g.image_url as image, sc.quantity
             FROM shopping_cart sc
             JOIN games g ON sc.game_id = g.game_id
             WHERE sc.user_id = ?
             ORDER BY sc.added_at DESC`,
            [userId]
        );
        
        res.json(items);
    } catch (error) {
        console.error('Error fetching cart:', error);
        res.status(500).json({ error: error.message });
    }
});

// Add item to cart
app.post('/api/add-to-cart', async (req, res) => {
    try {
        const { user_id, game_id, quantity = 1 } = req.body;
        
        if (!user_id || !game_id) {
            return res.status(400).json({ error: 'Missing required fields' });
        }
        
        // Check if item already in cart
        const [existing] = await promisePool.query(
            'SELECT cart_id FROM shopping_cart WHERE user_id = ? AND game_id = ?',
            [user_id, game_id]
        );
        
        if (existing.length > 0) {
            // Update quantity
            await promisePool.query(
                'UPDATE shopping_cart SET quantity = quantity + ? WHERE user_id = ? AND game_id = ?',
                [quantity, user_id, game_id]
            );
        } else {
            // Insert new item
            await promisePool.query(
                'INSERT INTO shopping_cart (user_id, game_id, quantity) VALUES (?, ?, ?)',
                [user_id, game_id, quantity]
            );
        }
        
        res.json({ success: true, message: 'Item added to cart' });
    } catch (error) {
        console.error('Error adding to cart:', error);
        res.status(500).json({ success: false, error: error.message });
    }
});

// Remove from cart
app.post('/api/remove-from-cart', async (req, res) => {
    try {
        const { user_id, game_id } = req.body;
        
        if (!user_id || !game_id) {
            return res.status(400).json({ error: 'Missing required fields' });
        }
        
        await promisePool.query(
            'DELETE FROM shopping_cart WHERE user_id = ? AND game_id = ?',
            [user_id, game_id]
        );
        
        res.json({ success: true, message: 'Item removed from cart' });
    } catch (error) {
        console.error('Error removing from cart:', error);
        res.status(500).json({ success: false, error: error.message });
    }
});

// Checkout - Create order
app.post('/api/checkout', async (req, res) => {
    const connection = await promisePool.getConnection();
    
    try {
        const { user_id = 1, items, total_amount, tax_amount = 0, subtotal_amount = 0, payment_method = 'Credit Card' } = req.body;
        
        if (!items || !total_amount) {
            return res.status(400).json({ error: 'Missing required fields' });
        }
        
        // Start transaction
        await connection.beginTransaction();
        
        // Create order
        const [orderResult] = await connection.query(
            `INSERT INTO orders (user_id, total_amount, tax_amount, subtotal_amount, payment_method, status)
             VALUES (?, ?, ?, ?, ?, 'Completed')`,
            [user_id, total_amount, tax_amount, subtotal_amount, payment_method]
        );
        
        const orderId = orderResult.insertId;
        
        // Add order items
        for (const item of items) {
            await connection.query(
                `INSERT INTO order_items (order_id, game_id, quantity, unit_price)
                 VALUES (?, ?, ?, ?)`,
                [orderId, item.id, item.quantity, item.price]
            );
        }
        
        // Clear user's cart
        await connection.query(
            'DELETE FROM shopping_cart WHERE user_id = ?',
            [user_id]
        );
        
        // Commit transaction
        await connection.commit();
        
        res.json({
            success: true,
            order_id: orderId,
            message: 'Order placed successfully!'
        });
    } catch (error) {
        await connection.rollback();
        console.error('Error processing checkout:', error);
        res.status(500).json({ success: false, error: error.message });
    } finally {
        await connection.release();
    }
});

// Serve index.html for root path
app.get('/', (req, res) => {
    res.sendFile(path.join(__dirname, 'index.html'));
});

// 404 Handler
app.use((req, res) => {
    res.status(404).json({ error: 'Route not found' });
});

// Start server
const PORT = process.env.PORT || 3000;
app.listen(PORT, () => {
    console.log(`\n=================================`);
    console.log(`✓ Server running on http://localhost:${PORT}`);
    console.log(`=================================\n`);
});

// Handle server errors
process.on('uncaughtException', (error) => {
    console.error('Uncaught Exception:', error);
    process.exit(1);
});
