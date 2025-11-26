# ⚡ Admin Panel Quick Reference

## 🎯 3-Step Setup

### 1. Database Setup (Already Done ✅)
```
is_admin column added to users table
```

### 2. Make User Admin
**Visit in browser:**
```
http://localhost/zanyar/make_admin.php?user_id=1
```
*(Replace 1 with your actual user ID)*

**Or run in MySQL:**
```sql
UPDATE users SET is_admin = 1 WHERE user_id = 1;
```

### 3. Access Admin Panel
**Login to store, then visit:**
```
http://localhost/zanyar/admin.html
```

---

## 🎮 Admin Panel Features

### Dashboard
- Sales metrics & stats
- Recent orders
- Quick action buttons

### Products (🎮)
- ✅ Add new products
- ✅ Edit existing products
- ✅ Delete products
- ✅ Search products
- ✅ Filter by platform

### Orders (📦)
- View all orders
- See order details
- Update order status
- Search & filter orders

### Users (👥)
- View all users
- User details
- Search users
- User statistics

### Settings (⚙️)
- Admin account settings
- Store configuration
- Save settings

---

## 📋 Product Fields

When adding/editing products, you can set:
- **Title** - Game name
- **Price** - £ amount
- **Platform** - PC, Xbox, PlayStation, Nintendo
- **Category** - Action, RPG, Sports, etc.
- **Stock Quantity** - Number in inventory
- **Discount** - % off (0-100)
- **Description** - Game info
- **Image URL** - Link to game image

---

## 🔐 Who Can Access?

### Requirements:
1. ✅ Must be logged in to the store
2. ✅ Must have `is_admin = 1` in database

### If you see "Access Denied":
- Promote your user: `make_admin.php?user_id=1`
- Check database: `SELECT is_admin FROM users WHERE user_id = 1;`
- Refresh page and try again

---

## 📱 URLs Quick Links

| Page | URL |
|------|-----|
| Store Home | `/zanyar/index.html` |
| Admin Panel | `/zanyar/admin.html` |
| Make Admin | `/zanyar/make_admin.php?user_id=1` |
| Products API | `/zanyar/api/get_games.php` |
| Orders API | `/zanyar/api/get_orders.php` |
| Users API | `/zanyar/api/get_users.php` |

---

## 🎨 Admin Panel Design

**Color Scheme:**
- Dark blue background: `#0a0e27`
- Red accents: `#e94560`
- Light text: `#ecf0f1`
- Gray secondary: `#a0a0a0`

**Layout:**
- Sidebar navigation (left)
- Top bar with page title (top)
- Main content area (right)
- Professional dark theme
- Fully responsive (mobile-friendly)

---

## ⚙️ Files Reference

| File | Purpose |
|------|---------|
| `admin.html` | Admin panel interface |
| `admin-styles.css` | Styling (800+ lines) |
| `admin-script.js` | Frontend logic |
| `api/verify_admin.php` | Auth check |
| `api/admin_product_add.php` | Add product |
| `api/admin_product_update.php` | Edit product |
| `api/admin_product_delete.php` | Delete product |
| `api/get_orders.php` | Get orders |
| `api/get_users.php` | Get users |
| `make_admin.php` | Promote user |

---

## 🚀 Common Tasks

### Add a Product:
1. Click 🎮 Products
2. Click "+ Add New Product"
3. Fill form
4. Click "Save Product"
✅ Done!

### View Orders:
1. Click 📦 Orders
2. See all orders in table
3. Click "View" for details
4. Click "Update" to change status

### Search Products:
1. Click 🎮 Products
2. Type in search box
3. Results filter automatically

### Filter by Platform:
1. Click 🎮 Products
2. Select platform from dropdown
3. Table updates instantly

### Logout:
1. Click 🚪 Logout in sidebar
2. Returned to home page
3. Session cleared

---

## 🐛 Troubleshooting

| Issue | Solution |
|-------|----------|
| "Access Denied" | Run: `make_admin.php?user_id=1` |
| Can't see products | Click Products tab first |
| Logout not working | Clear browser cache |
| Seeing old data | Refresh page (Ctrl+F5) |
| API error | Check browser console (F12) |

---

## 💾 Database Check

### View Your Admin Status:
```sql
SELECT user_id, username, email, is_admin 
FROM users WHERE user_id = 1;
```

### List All Admins:
```sql
SELECT * FROM users WHERE is_admin = 1;
```

### Make Someone Admin:
```sql
UPDATE users SET is_admin = 1 WHERE user_id = 2;
```

### Demote Admin:
```sql
UPDATE users SET is_admin = 0 WHERE user_id = 2;
```

---

## 📊 What Admin Panel Can Do

✅ **Add Products** - New games to inventory
✅ **Edit Products** - Update prices, stock, details
✅ **Delete Products** - Remove games
✅ **View Orders** - See customer purchases
✅ **Manage Orders** - Change status
✅ **View Users** - See registered customers
✅ **Settings** - Configure store
✅ **Dashboard** - See sales stats
✅ **Search/Filter** - Find data quickly
✅ **Real-time Updates** - Changes show immediately

---

## 🎉 You're Ready!

1. **Promote yourself to admin** (if not already)
2. **Visit admin.html** in your browser
3. **Start managing** your game store!

---

**Need help?**
- Check: `ADMIN_PANEL_GUIDE.md` (full documentation)
- Check: `ADMIN_IMPLEMENTATION_SUMMARY.md` (overview)
- Check browser console (F12) for errors

---

*Created: November 25, 2025*  
*Status: ✅ Ready to Use*  
*Last Updated: Today*
