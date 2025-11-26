// Shopping cart
let cart = [];
let currentFilter = 'all';
let allGames = []; // Store games fetched from database

// Fetch games from database
async function fetchGamesFromDatabase() {
    try {
        const response = await fetch('api/get_games.php');
        const data = await response.json();
        allGames = data;
        renderGames(allGames);
    } catch (error) {
        console.error('Error loading games:', error);
        // Fallback to empty games if fetch fails
        allGames = [];
        renderGames(allGames);
    }
}

// Initialize the page
document.addEventListener('DOMContentLoaded', () => {
    fetchGamesFromDatabase();
    setupEventListeners();
    loadCartFromStorage();
});

// Setup event listeners
function setupEventListeners() {
    // Filter buttons
    document.querySelectorAll('.filter-btn').forEach(btn => {
        btn.addEventListener('click', (e) => {
            document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
            e.target.classList.add('active');
            currentFilter = e.target.dataset.filter;
            filterGames();
        });
    });

    // Search input
    document.getElementById('searchInput').addEventListener('input', (e) => {
        searchGames(e.target.value);
    });

    // Cart button
    document.getElementById('cartBtn').addEventListener('click', () => {
        openCart();
    });

    // Close cart button
    document.getElementById('closeCart').addEventListener('click', () => {
        closeCart();
    });

    // Close modal when clicking outside
    document.getElementById('cartModal').addEventListener('click', (e) => {
        if (e.target.id === 'cartModal') {
            closeCart();
        }
    });

    // Checkout button
    document.querySelector('.checkout-btn').addEventListener('click', () => {
        if (cart.length > 0) {
            alert('Order placed successfully! Thank you for your purchase.');
            cart = [];
            saveCartToStorage();
            updateCartDisplay();
            closeCart();
        }
    });
}

// Render games
function renderGames(gamesToRender) {
    const gamesGrid = document.getElementById('gamesGrid');
    gamesGrid.innerHTML = '';

    gamesToRender.forEach(game => {
        const gameCard = createGameCard(game);
        gamesGrid.appendChild(gameCard);
    });
}

// Create game card element
function createGameCard(game) {
    const card = document.createElement('div');
    card.className = 'game-card';
    
    // Handle image - use a gradient background if no image or empty string
    const hasImage = game.image && game.image.trim() !== '';
    const imageHTML = hasImage ? 
        `<img src="${game.image}" alt="${game.title}" onerror="this.parentElement.innerHTML='<div style=\"background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; text-align: center; padding: 20px; font-size: 14px;\">${game.title.substring(0, 25)}</div>'">` :
        `<div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; text-align: center; padding: 20px; font-size: 14px;">${game.title.substring(0, 25)}</div>`;
    
    card.innerHTML = `
        <div class="game-image">
            ${imageHTML}
            <div class="discount-badge">${game.discount || 0}% OFF</div>
            <div class="platform-badge">${game.platform}</div>
        </div>
        <div class="game-info">
            <h3 class="game-title">${game.title}</h3>
            <div class="game-price">
                £${parseFloat(game.price).toFixed(2)}
                <span class="original-price">£${game.original_price ? parseFloat(game.original_price).toFixed(2) : parseFloat(game.price).toFixed(2)}</span>
            </div>
            <div class="game-actions">
                <button class="add-btn" onclick="addToCart(${game.id})">ADD</button>
                <button class="buy-btn" onclick="buyNow(${game.id})">BUY</button>
            </div>
        </div>
    `;
    return card;
}

// Add to cart
function addToCart(gameId) {
    const game = allGames.find(g => g.id === gameId);
    if (game) {
        const existingItem = cart.find(item => item.id === gameId);
        if (existingItem) {
            existingItem.quantity += 1;
        } else {
            cart.push({
                ...game,
                quantity: 1
            });
        }
        saveCartToStorage();
        updateCartDisplay();
        showNotification('Added to cart!');
    }
}

// Buy now
function buyNow(gameId) {
    addToCart(gameId);
    openCart();
}

// Remove from cart
function removeFromCart(gameId) {
    cart = cart.filter(item => item.id !== gameId);
    saveCartToStorage();
    updateCartDisplay();
}

// Open cart
function openCart() {
    document.getElementById('cartModal').classList.add('show');
    updateCartDisplay();
}

// Close cart
function closeCart() {
    document.getElementById('cartModal').classList.remove('show');
}

// Update cart display
function updateCartDisplay() {
    const cartItemsContainer = document.getElementById('cartItems');
    const cartCountElement = document.getElementById('cartCount');
    
    if (cart.length === 0) {
        cartItemsContainer.innerHTML = '<div class="empty-cart">Your cart is empty</div>';
        document.querySelector('.cart-summary').style.display = 'none';
        cartCountElement.textContent = '0';
    } else {
        cartItemsContainer.innerHTML = '';
        cart.forEach(item => {
            const cartItem = document.createElement('div');
            cartItem.className = 'cart-item';
            cartItem.innerHTML = `
                <div class="cart-item-image">
                    <img src="${item.image}" alt="${item.title}" onerror="this.src='https://via.placeholder.com/80x80'">
                </div>
                <div class="cart-item-details">
                    <div class="cart-item-title">${item.title}</div>
                    <div class="cart-item-price">£${item.price.toFixed(2)}</div>
                    <button class="cart-item-remove" onclick="removeFromCart(${item.id})">Remove</button>
                </div>
            `;
            cartItemsContainer.appendChild(cartItem);
        });
        document.querySelector('.cart-summary').style.display = 'block';
        cartCountElement.textContent = cart.length;
        updateCartSummary();
    }
}

// Update cart summary
function updateCartSummary() {
    const subtotal = cart.reduce((total, item) => total + (item.price * item.quantity), 0);
    const tax = subtotal * 0.20;
    const total = subtotal + tax;

    document.getElementById('subtotal').textContent = '£' + subtotal.toFixed(2);
    document.getElementById('tax').textContent = '£' + tax.toFixed(2);
    document.getElementById('total').textContent = '£' + total.toFixed(2);
}

// Filter games
function filterGames() {
    let filtered = allGames;

    if (currentFilter !== 'all') {
        if (currentFilter === 'sale') {
            filtered = allGames.filter(game => game.discount >= 30);
        } else {
            // Match platform by lowercase comparison
            const filterMap = {
                'pc': 'PC',
                'xbox': 'Xbox',
                'playstation': 'PlayStation',
                'nintendo': 'Nintendo'
            };
            const platformFilter = filterMap[currentFilter];
            if (platformFilter) {
                filtered = allGames.filter(game => game.platform === platformFilter);
            }
        }
    }

    renderGames(filtered);
}

// Search games
function searchGames(query) {
    if (query.trim() === '') {
        filterGames();
    } else {
        const searchResults = allGames.filter(game =>
            game.title.toLowerCase().includes(query.toLowerCase())
        );
        renderGames(searchResults);
    }
}

// Save cart to localStorage
function saveCartToStorage() {
    localStorage.setItem('gameStoreCart', JSON.stringify(cart));
}

// Load cart from localStorage
function loadCartFromStorage() {
    const savedCart = localStorage.getItem('gameStoreCart');
    if (savedCart) {
        cart = JSON.parse(savedCart);
        updateCartDisplay();
    }
}

// Show notification
function showNotification(message) {
    const notification = document.createElement('div');
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        background-color: #2ecc71;
        color: white;
        padding: 15px 20px;
        border-radius: 5px;
        z-index: 2000;
        animation: slideIn 0.3s ease;
    `;
    notification.textContent = message;
    document.body.appendChild(notification);

    setTimeout(() => {
        notification.remove();
    }, 2000);
}

// Add animation to page
const style = document.createElement('style');
style.textContent = `
    @keyframes slideIn {
        from {
            transform: translateX(400px);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
`;
document.head.appendChild(style);

// ===== AUTHENTICATION FUNCTIONALITY =====

// Check user login status on page load
function initializeAuth() {
    const isLoggedIn = localStorage.getItem('is_logged_in') === 'true';
    const accountBtn = document.getElementById('accountBtn');
    const accountDropdown = document.getElementById('accountDropdown');
    const loggedOutMenu = document.getElementById('loggedOutMenu');
    const loggedInMenu = document.getElementById('loggedInMenu');
    const userDisplayName = document.getElementById('userDisplayName');
    const logoutBtn = document.getElementById('logoutBtn');

    // Toggle dropdown on account button click
    if (accountBtn) {
        accountBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            accountDropdown.style.display = 
                accountDropdown.style.display === 'none' ? 'block' : 'none';
        });
    }

    // Close dropdown when clicking elsewhere
    document.addEventListener('click', (e) => {
        if (accountDropdown && !accountDropdown.contains(e.target) && e.target !== accountBtn) {
            accountDropdown.style.display = 'none';
        }
    });

    // Update menu based on login status
    updateAuthMenu(isLoggedIn, loggedOutMenu, loggedInMenu, userDisplayName);

    // Logout handler
    if (logoutBtn) {
        logoutBtn.addEventListener('click', logout);
    }
}

function updateAuthMenu(isLoggedIn, loggedOutMenu, loggedInMenu, userDisplayName) {
    if (isLoggedIn) {
        loggedOutMenu.style.display = 'none';
        loggedInMenu.style.display = 'block';
        
        // Display user's first name or full name
        const firstName = localStorage.getItem('first_name');
        const username = localStorage.getItem('username');
        const displayName = firstName || username || 'User';
        userDisplayName.textContent = `Hi, ${displayName}!`;
    } else {
        loggedOutMenu.style.display = 'block';
        loggedInMenu.style.display = 'none';
    }
}

function logout() {
    // Clear user data from localStorage
    localStorage.removeItem('user_id');
    localStorage.removeItem('username');
    localStorage.removeItem('email');
    localStorage.removeItem('first_name');
    localStorage.removeItem('is_logged_in');

    // Hide dropdown
    const accountDropdown = document.getElementById('accountDropdown');
    accountDropdown.style.display = 'none';

    // Show notification
    showNotification('You have been logged out successfully');

    // Refresh page to update UI
    setTimeout(() => {
        window.location.href = 'index.html';
    }, 1000);
}

// Initialize auth on page load
document.addEventListener('DOMContentLoaded', () => {
    initializeAuth();
});

