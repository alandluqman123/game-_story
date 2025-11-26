# 🎮 Admin Panel Documentation - LOADED Game Store

## ✅ Admin Panel Complete!

Your LOADED game store now has a **professional admin panel** for managing products, orders, and users!

---

## 📋 What's Included

### Admin Panel Features:
- ✅ **Dashboard** - Sales metrics and key statistics
- ✅ **Product Management** - Add, edit, delete games
- ✅ **Order Management** - View and manage customer orders
- ✅ **User Management** - Manage registered users
- ✅ **Settings** - Admin account and store settings
- ✅ **Admin Authentication** - Role-based access control

### File Structure:
```
Admin Panel Files:
├── admin.html              - Main admin panel interface
├── admin-styles.css        - Professional dark theme styling
├── admin-script.js         - Frontend logic and interactions
├── setup_admin.php         - Database setup script
├── make_admin.php          - User to admin promotion script
└── api/
    ├── verify_admin.php    - Admin authentication check
    ├── get_orders.php      - Fetch all orders
    ├── get_users.php       - Fetch all users
    ├── admin_product_add.php      - Add new product
    ├── admin_product_update.php   - Update product
    └── admin_product_delete.php   - Delete product
```

---

## 🚀 Getting Started

### Step 1: Database Setup
The `is_admin` column has been automatically added to your users table. ✅

### Step 2: Create Your First Admin User

#### Option A: Using the Browser
1. Open: `http://localhost/zanyar/make_admin.php?user_id=1`
   - Replace `1` with your actual user ID
2. You'll see: `"User 'username' is now an admin"`

#### Option B: Using MySQL
```sql
UPDATE users SET is_admin = 1 WHERE user_id = 1;
```

### Step 3: Access Admin Panel
1. Login to the store with your admin account
2. Open: `http://localhost/zanyar/admin.html`
3. You'll be verified automatically
4. Welcome to the admin panel! 🎉

---

## 📊 Dashboard Features

### Key Metrics:
- **Total Sales** - Revenue for the month
- **Total Orders** - All orders in system
- **Products** - Total games in stock
- **Users** - Registered customers
- **Recent Orders** - Latest 5 orders display
- **Quick Actions** - Fast access to main tasks

---

## 🎮 Product Management

### Add New Product:
1. Click "Products" in sidebar
2. Click "+ Add New Product"
3. Fill in product details:
   - Title
   - Price (£)
   - Platform (PC, Xbox, PlayStation, Nintendo)
   - Category (Action, RPG, Puzzle, etc.)
   - Stock Quantity
   - Discount (%)
   - Description
   - Image URL
4. Click "Save Product"

### Edit Product:
1. Click "Products" in sidebar
2. Find product in table
3. Click "Edit" button
4. Update details
5. Click "Save Product"

### Delete Product:
1. Click "Products" in sidebar
2. Click "Delete" button on product
3. Confirm deletion
4. Product removed

### Search & Filter:
- **Search Box** - Find products by title
- **Platform Filter** - Filter by PC, Xbox, PlayStation, Nintendo

---

## 📦 Order Management

### View Orders:
1. Click "Orders" in sidebar
2. See all customer orders with:
   - Order ID
   - Customer info
   - Order date
   - Total amount
   - Status (Pending, Processing, Completed, Cancelled)

### View Order Details:
1. Click "View" button on order
2. See full order information
3. View items in order

### Update Order Status:
1. Click "Update" button
2. Change status
3. Status updated automatically

### Search & Filter:
- **Search Box** - Find orders by ID or customer
- **Status Filter** - Filter by order status

---

## 👥 User Management

### View Users:
1. Click "Users" in sidebar
2. See all registered users with:
   - Username
   - Email
   - Full name
   - Join date
   - Number of orders

### View User Details:
- Click "View" button to see user profile

### Search Users:
- Use search box to find by username or email

---

## ⚙️ Settings

### Admin Account Settings:
- View your admin username
- View your admin email
- Change your password

### Store Settings:
- Store name
- Store email address
- Save store configuration

---

## 🔑 Admin Authentication

### How It Works:
1. User logs in normally
2. Goes to `admin.html`
3. System checks if `is_logged_in = true`
4. Verifies `is_admin = 1` in database
5. Grants access if both conditions met
6. Shows error if not authorized

### Security Features:
- ✅ Role-based access control
- ✅ Admin verification on every visit
- ✅ Server-side admin checks
- ✅ Secure logout removes admin access
- ✅ No direct database access

---

## 📱 User Interface Design

### Professional Dark Theme:
- Dark blue/gray color scheme
- Red accent color (#e94560)
- Smooth animations and transitions
- Responsive design (works on all devices)

### Navigation:
- **Sidebar** - Easy navigation between sections
- **Top Bar** - Shows current section and admin info
- **Quick Actions** - Fast access to common tasks
- **Data Tables** - View all data with sorting/filtering

### Visual Feedback:
- Status badges (Pending, Processing, Completed, Cancelled)
- Hover effects on buttons
- Loading indicators
- Success/error messages
- Modal dialogs for forms

---

## 🔧 API Endpoints

### Admin Verification:
```
GET /api/verify_admin.php?user_id={id}
Response: {success: true/false, user: {...}}
```

### Get Orders:
```
GET /api/get_orders.php
Response: [{order_id, user_id, total_amount, status, ...}]
```

### Get Users:
```
GET /api/get_users.php
Response: [{user_id, username, email, first_name, ...}]
```

### Add Product:
```
POST /api/admin_product_add.php
Body: {
  title, price, platform, category, 
  stock_quantity, discount_percentage, 
  description, image_url, admin_id
}
Response: {success: true/false, product_id}
```

### Update Product:
```
POST /api/admin_product_update.php
Body: {
  product_id, title, price, platform, 
  category, stock_quantity, discount_percentage, 
  description, image_url, admin_id
}
Response: {success: true/false}
```

### Delete Product:
```
POST /api/admin_product_delete.php
Body: {product_id, admin_id}
Response: {success: true/false}
```

---

## 🎯 Common Tasks

### Make Someone Admin:
Visit: `make_admin.php?user_id={USER_ID}`

### View Database Changes:
```sql
-- Check if user is admin
SELECT user_id, username, is_admin FROM users WHERE user_id = 1;

-- List all admins
SELECT * FROM users WHERE is_admin = 1;

-- Change admin status
UPDATE users SET is_admin = 1 WHERE user_id = 2;
UPDATE users SET is_admin = 0 WHERE user_id = 2;
```

### Access Admin Panel:
1. Login to store: `http://localhost/zanyar/index.html`
2. Go to admin: `http://localhost/zanyar/admin.html`
3. If authorized, you'll see the dashboard

### Logout from Admin:
- Click "Logout" in sidebar
- Redirected to home page
- All session data cleared

---

## 🐛 Troubleshooting

### "Access Denied" Error?
- Make sure you're logged in
- Check if your user_id has `is_admin = 1` in database
- Run `make_admin.php?user_id=1` to promote user

### Can't Access Admin Panel?
- Verify you're a registered user
- Check browser console (F12) for errors
- Verify database connection
- Check `verify_admin.php` response

### Product Not Showing?
- Wait a moment for refresh
- Clear browser cache (Ctrl+F5)
- Check browser console for errors
- Verify product saved in database

### API Not Working?
- Check if product has required fields
- Verify admin_id is correct
- Check error message in response
- Look at browser Network tab

---

## 📚 Database Schema

### users table additions:
```sql
ALTER TABLE users ADD COLUMN is_admin TINYINT(1) DEFAULT 0;
```

### Admin Check:
```sql
-- Get admin user
SELECT * FROM users 
WHERE user_id = ? AND is_admin = 1;
```

---

## 🎓 Future Enhancements

### Ready to Add:
- [ ] Bulk product import (CSV)
- [ ] Advanced product filtering
- [ ] Order tracking/status updates
- [ ] Customer support tickets
- [ ] Sales reports and analytics
- [ ] Inventory management
- [ ] Admin activity logs
- [ ] Email notifications
- [ ] Backup/restore functions
- [ ] Store analytics

---

## 🔒 Security Notes

### Best Practices Implemented:
✅ Admin role stored in database
✅ Role verification on every admin request
✅ Server-side validation of admin status
✅ Prepared statements prevent SQL injection
✅ CORS headers configured
✅ Error logging for audit trail

### Additional Security (Recommended for Production):
- [ ] HTTPS/SSL encryption
- [ ] CSRF tokens on forms
- [ ] Rate limiting on API
- [ ] Admin activity logging
- [ ] Session timeout
- [ ] IP whitelisting
- [ ] Two-factor authentication
- [ ] Admin password changes required

---

## 📞 Quick Reference

| Action | File | URL |
|--------|------|-----|
| Access Admin | admin.html | /zanyar/admin.html |
| Make Admin | make_admin.php | /zanyar/make_admin.php?user_id=1 |
| Setup Admin | setup_admin.php | /zanyar/setup_admin.php |
| Verify Admin | verify_admin.php | /zanyar/api/verify_admin.php |
| Get Products | get_games.php | /zanyar/api/get_games.php |
| Add Product | admin_product_add.php | /zanyar/api/admin_product_add.php |
| Edit Product | admin_product_update.php | /zanyar/api/admin_product_update.php |
| Delete Product | admin_product_delete.php | /zanyar/api/admin_product_delete.php |

---

## 🎉 You're Ready!

Your admin panel is fully functional! You can now:
- ✅ Manage products (add, edit, delete)
- ✅ View and manage orders
- ✅ Manage user accounts
- ✅ Configure store settings
- ✅ Monitor sales and metrics

**Next Steps:**
1. Login with your account
2. Make yourself an admin: `make_admin.php?user_id={YOUR_ID}`
3. Visit `admin.html`
4. Start adding products!

---

*Created: November 25, 2025*
*Status: ✅ Complete & Ready to Use*
*Version: 1.0*
