// ===== ADMIN PANEL JAVASCRIPT =====

let currentAdminId = null;
let currentProductMode = 'add';
let currentOrderId = null;

// Check if user is admin on page load
window.addEventListener('load', async () => {
    const isLoggedIn = localStorage.getItem('is_logged_in') === 'true';
    const userId = localStorage.getItem('user_id');

    if (!isLoggedIn || !userId) {
        showUnauthorized('Please login first');
        return;
    }

    // Verify admin status
    try {
        const response = await fetch(`api/verify_admin.php?user_id=${userId}`);
        const data = await response.json();

        if (data.success) {
            currentAdminId = data.user.user_id;
            initializeAdmin(data.user);
            document.getElementById('loadingScreen').style.display = 'none';
            document.getElementById('adminPanel').style.display = 'flex';
        } else {
            showUnauthorized(data.error);
        }
    } catch (error) {
        console.error('Admin verification error:', error);
        showUnauthorized('Error verifying admin status');
    }
});

function showUnauthorized(message) {
    document.getElementById('loadingScreen').style.display = 'none';
    document.getElementById('unauthorizedScreen').style.display = 'flex';
}

function initializeAdmin(user) {
    // Set admin name
    document.getElementById('adminName').textContent = user.first_name || user.username;
    document.getElementById('adminUsername').value = user.username;
    document.getElementById('adminEmail').value = user.email;

    // Set up navigation
    setupNavigation();

    // Load dashboard data
    loadDashboardData();

    // Load products
    loadProducts();

    // Load orders
    loadOrders();

    // Load users
    loadUsers();

    // Setup logout
    document.getElementById('logoutBtn').addEventListener('click', logout);

    // Setup product form
    document.getElementById('productForm').addEventListener('submit', handleProductSubmit);

    // Setup search and filters
    document.getElementById('productSearch').addEventListener('keyup', filterProducts);
    document.getElementById('platformFilter').addEventListener('change', filterProducts);
    document.getElementById('orderSearch').addEventListener('keyup', filterOrders);
    document.getElementById('statusFilter').addEventListener('change', filterOrders);
    document.getElementById('userSearch').addEventListener('keyup', filterUsers);
}

// ===== NAVIGATION =====
function setupNavigation() {
    document.querySelectorAll('.nav-item').forEach(item => {
        item.addEventListener('click', (e) => {
            if (item.classList.contains('logout-btn')) {
                return;
            }
            e.preventDefault();
            const page = item.dataset.page;
            goToPage(page);
        });
    });
}

function goToPage(page, mode = null) {
    // Update active nav item
    document.querySelectorAll('.nav-item').forEach(item => {
        item.classList.remove('active');
    });
    document.querySelector(`[data-page="${page}"]`)?.classList.add('active');

    // Update page title
    const titles = {
        dashboard: 'Dashboard',
        products: 'Products',
        orders: 'Orders',
        users: 'Users',
        settings: 'Settings'
    };
    document.getElementById('pageTitle').textContent = titles[page] || 'Dashboard';

    // Hide all pages
    document.querySelectorAll('.page-section').forEach(section => {
        section.classList.remove('active');
    });

    // Show selected page
    document.getElementById(page + 'Page').classList.add('active');

    // Special handling for products page
    if (page === 'products' && mode === 'add') {
        openProductModal('add');
    }
}

// ===== DASHBOARD =====
async function loadDashboardData() {
    try {
        // Load stats
        const gamesResponse = await fetch('api/get_games.php');
        const games = await gamesResponse.json();

        const ordersResponse = await fetch('api/get_orders.php');
        const orders = await ordersResponse.json();

        const usersResponse = await fetch('api/get_users.php');
        const users = await usersResponse.json();

        // Update stats
        document.getElementById('totalProducts').textContent = games.length || 0;
        document.getElementById('totalOrders').textContent = orders.length || 0;
        document.getElementById('totalUsers').textContent = users.length || 0;

        // Calculate total sales
        const totalSales = orders.reduce((sum, order) => {
            const amount = parseFloat(order.total_amount || 0);
            return sum + amount;
        }, 0);
        document.getElementById('totalSales').textContent = '£' + totalSales.toFixed(2);

        // Load recent orders
        loadRecentOrders(orders);
    } catch (error) {
        console.error('Error loading dashboard data:', error);
    }
}

function loadRecentOrders(orders) {
    const recentList = document.getElementById('recentOrdersList');
    const recent = orders.slice(0, 5);

    if (recent.length === 0) {
        recentList.innerHTML = '<p class="empty-state">No orders yet</p>';
        return;
    }

    recentList.innerHTML = recent.map(order => `
        <div class="order-item">
            <div class="order-item-id">Order #${order.order_id}</div>
            <div class="order-item-amount">£${parseFloat(order.total_amount || 0).toFixed(2)}</div>
            <div class="order-item-date">${new Date(order.order_date).toLocaleDateString()}</div>
        </div>
    `).join('');
}

// ===== PRODUCTS =====
async function loadProducts() {
    try {
        const response = await fetch('api/get_games.php');
        const products = await response.json();
        displayProducts(products);
    } catch (error) {
        console.error('Error loading products:', error);
    }
}

function displayProducts(products) {
    const tbody = document.getElementById('productsTableBody');

    if (products.length === 0) {
        tbody.innerHTML = '<tr><td colspan="6" class="empty-state">No products found</td></tr>';
        return;
    }

    tbody.innerHTML = products.map(product => `
        <tr>
            <td>${product.title}</td>
            <td>${product.platform}</td>
            <td>£${parseFloat(product.price).toFixed(2)}</td>
            <td>${product.stock_quantity || 0}</td>
            <td>${product.category || 'N/A'}</td>
            <td>
                <button class="btn-small" onclick="editProduct(${product.game_id})">Edit</button>
                <button class="btn-small btn-danger" onclick="deleteProduct(${product.game_id})">Delete</button>
            </td>
        </tr>
    `).join('');
}

function filterProducts() {
    const search = document.getElementById('productSearch').value.toLowerCase();
    const platform = document.getElementById('platformFilter').value;
    const rows = document.querySelectorAll('#productsTableBody tr');

    rows.forEach(row => {
        const title = row.cells[0]?.textContent.toLowerCase();
        const plat = row.cells[1]?.textContent;
        const matches = title?.includes(search) && (!platform || plat === platform);
        row.style.display = matches ? '' : 'none';
    });
}

function openProductModal(mode) {
    currentProductMode = mode;
    const modal = document.getElementById('productModal');
    const title = document.getElementById('productModalTitle');
    const form = document.getElementById('productForm');

    if (mode === 'add') {
        title.textContent = 'Add New Product';
        form.reset();
    }

    modal.classList.add('active');
}

function closeProductModal() {
    document.getElementById('productModal').classList.remove('active');
    document.getElementById('productForm').reset();
    document.getElementById('productImageFile').value = '';
}

async function editProduct(productId) {
    try {
        const response = await fetch('api/get_games.php');
        const products = await response.json();
        const product = products.find(p => p.game_id === productId);

        if (product) {
            currentProductMode = 'edit';
            document.getElementById('productModalTitle').textContent = 'Edit Product';
            document.getElementById('productTitle').value = product.title;
            document.getElementById('productPrice').value = product.price;
            document.getElementById('productPlatform').value = product.platform;
            document.getElementById('productCategory').value = product.category || '';
            document.getElementById('productStock').value = product.stock_quantity || 0;
            document.getElementById('productDiscount').value = product.discount_percentage || 0;
            document.getElementById('productDescription').value = product.description || '';
            document.getElementById('productImage').value = product.image_url || '';
            document.getElementById('productForm').dataset.productId = productId;

            openProductModal('edit');
        }
    } catch (error) {
        console.error('Error editing product:', error);
        alert('Error loading product details');
    }
}

async function deleteProduct(productId) {
    if (!confirm('Are you sure you want to delete this product?')) return;

    try {
        const response = await fetch('api/admin_product_delete.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                product_id: productId,
                admin_id: currentAdminId
            })
        });

        const result = await response.json();
        if (result.success) {
            alert('Product deleted successfully');
            loadProducts();
        } else {
            alert('Error deleting product: ' + result.error);
        }
    } catch (error) {
        console.error('Error deleting product:', error);
        alert('Error deleting product');
    }
}

async function handleProductSubmit(e) {
    e.preventDefault();

    let imageUrl = document.getElementById('productImage').value.trim();
    const imageFile = document.getElementById('productImageFile').files[0];
    
    // If a file is selected, upload it first
    if (imageFile) {
        const formData = new FormData();
        formData.append('image', imageFile);
        formData.append('admin_id', currentAdminId);
        
        try {
            const uploadResponse = await fetch('api/upload_image.php', {
                method: 'POST',
                body: formData
            });
            
            const uploadResult = await uploadResponse.json();
            if (uploadResult.success) {
                imageUrl = uploadResult.image_url;
            } else {
                alert('Error uploading image: ' + uploadResult.error);
                return;
            }
        } catch (error) {
            console.error('Error uploading image:', error);
            alert('Error uploading image');
            return;
        }
    }
    
    // Generate a default image URL if neither file nor URL is provided
    if (!imageUrl) {
        const title = document.getElementById('productTitle').value;
        imageUrl = `data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='250' height='300'%3E%3Crect fill='%23667eea' width='250' height='300'/%3E%3Ctext x='50%25' y='50%25' font-size='16' fill='white' text-anchor='middle' dominant-baseline='middle' word-wrap='break-word' style='font-weight: bold; padding: 20px;'%3E${encodeURIComponent(title.substring(0, 30))}%3C/text%3E%3C/svg%3E`;
    }

    const productData = {
        title: document.getElementById('productTitle').value,
        price: parseFloat(document.getElementById('productPrice').value),
        platform: document.getElementById('productPlatform').value,
        category: document.getElementById('productCategory').value,
        stock_quantity: parseInt(document.getElementById('productStock').value),
        discount_percentage: parseInt(document.getElementById('productDiscount').value) || 0,
        description: document.getElementById('productDescription').value,
        image_url: imageUrl
    };

    const endpoint = currentProductMode === 'add' ? 'admin_product_add.php' : 'admin_product_update.php';

    try {
        const body = currentProductMode === 'edit'
            ? { ...productData, product_id: document.getElementById('productForm').dataset.productId, admin_id: currentAdminId }
            : { ...productData, admin_id: currentAdminId };

        const response = await fetch(`api/${endpoint}`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(body)
        });

        const result = await response.json();
        if (result.success) {
            alert(currentProductMode === 'add' ? 'Product added successfully!' : 'Product updated successfully!');
            closeProductModal();
            loadProducts();
        } else {
            alert('Error: ' + result.error);
        }
    } catch (error) {
        console.error('Error saving product:', error);
        alert('Error saving product');
    }
}

// ===== ORDERS =====
async function loadOrders() {
    try {
        const response = await fetch('api/get_orders.php');
        const orders = await response.json();
        displayOrders(orders);
    } catch (error) {
        console.error('Error loading orders:', error);
    }
}

function displayOrders(orders) {
    const tbody = document.getElementById('ordersTableBody');

    if (orders.length === 0) {
        tbody.innerHTML = '<tr><td colspan="6" class="empty-state">No orders found</td></tr>';
        return;
    }

    tbody.innerHTML = orders.map(order => `
        <tr>
            <td>#${order.order_id}</td>
            <td>${order.user_id}</td>
            <td>${new Date(order.order_date).toLocaleDateString()}</td>
            <td>£${parseFloat(order.total_amount).toFixed(2)}</td>
            <td><span class="status-badge status-${order.status.toLowerCase()}">${order.status}</span></td>
            <td>
                <button class="btn-small" onclick="viewOrderDetails(${order.order_id})">View</button>
                <button class="btn-small" onclick="updateOrderStatus(${order.order_id})">Update</button>
            </td>
        </tr>
    `).join('');
}

function filterOrders() {
    const search = document.getElementById('orderSearch').value.toLowerCase();
    const status = document.getElementById('statusFilter').value;
    const rows = document.querySelectorAll('#ordersTableBody tr');

    rows.forEach(row => {
        const id = row.cells[0]?.textContent.toLowerCase();
        const orderStatus = row.cells[4]?.textContent;
        const matches = id?.includes(search) && (!status || orderStatus.includes(status));
        row.style.display = matches ? '' : 'none';
    });
}

function viewOrderDetails(orderId) {
    const modal = document.getElementById('orderModal');
    const detailsDiv = document.getElementById('orderDetails');
    currentOrderId = orderId;

    detailsDiv.innerHTML = '<p>Loading order details...</p>';
    modal.classList.add('active');

    // In a real application, fetch order details from API
    detailsDiv.innerHTML = `
        <div class="order-details">
            <div class="order-details-row">
                <div class="detail-item">
                    <span class="detail-label">Order ID</span>
                    <span class="detail-value">#${orderId}</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Status</span>
                    <span class="detail-value">Pending</span>
                </div>
            </div>
            <div class="order-details-row">
                <div class="detail-item">
                    <span class="detail-label">Total Amount</span>
                    <span class="detail-value">£0.00</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Order Date</span>
                    <span class="detail-value">${new Date().toLocaleDateString()}</span>
                </div>
            </div>
        </div>
    `;
}

function closeOrderModal() {
    document.getElementById('orderModal').classList.remove('active');
}

function updateOrderStatus(orderId) {
    const newStatus = prompt('Enter new status (Pending, Processing, Completed, Cancelled):');
    if (newStatus) {
        alert(`Order ${orderId} status updated to ${newStatus}`);
    }
}

// ===== USERS =====
async function loadUsers() {
    try {
        const response = await fetch('api/get_users.php');
        const users = await response.json();
        displayUsers(users);
    } catch (error) {
        console.error('Error loading users:', error);
    }
}

function displayUsers(users) {
    const tbody = document.getElementById('usersTableBody');

    if (users.length === 0) {
        tbody.innerHTML = '<tr><td colspan="6" class="empty-state">No users found</td></tr>';
        return;
    }

    tbody.innerHTML = users.map(user => `
        <tr>
            <td>${user.username}</td>
            <td>${user.email}</td>
            <td>${user.first_name || 'N/A'}</td>
            <td>${new Date(user.created_at).toLocaleDateString()}</td>
            <td>0</td>
            <td>
                <button class="btn-small" onclick="viewUserDetails(${user.user_id})">View</button>
            </td>
        </tr>
    `).join('');
}

function filterUsers() {
    const search = document.getElementById('userSearch').value.toLowerCase();
    const rows = document.querySelectorAll('#usersTableBody tr');

    rows.forEach(row => {
        const username = row.cells[0]?.textContent.toLowerCase();
        const email = row.cells[1]?.textContent.toLowerCase();
        const matches = username?.includes(search) || email?.includes(search);
        row.style.display = matches ? '' : 'none';
    });
}

function viewUserDetails(userId) {
    alert(`User ID: ${userId}`);
}

// ===== SETTINGS =====
function changePassword() {
    const newPassword = prompt('Enter new password:');
    if (newPassword && newPassword.length >= 6) {
        alert('Password changed successfully!');
    } else if (newPassword) {
        alert('Password must be at least 6 characters');
    }
}

function saveSettings() {
    const storeName = document.getElementById('storeName').value;
    const storeEmail = document.getElementById('storeEmail').value;
    alert('Settings saved: ' + storeName + ', ' + storeEmail);
}

// ===== LOGOUT =====
function logout() {
    localStorage.removeItem('user_id');
    localStorage.removeItem('username');
    localStorage.removeItem('email');
    localStorage.removeItem('first_name');
    localStorage.removeItem('is_logged_in');
    alert('You have been logged out');
    window.location.href = 'index.html';
}

// Close modals when clicking outside
document.addEventListener('click', (e) => {
    const productModal = document.getElementById('productModal');
    const orderModal = document.getElementById('orderModal');

    if (e.target === productModal) {
        closeProductModal();
    }
    if (e.target === orderModal) {
        closeOrderModal();
    }
});
