// Smart Canteen Student App - JavaScript

const API_URL = window.location.origin + (window.location.pathname.match(/\/frontend\/.*$/) ? window.location.pathname.replace(/\/frontend\/.*$/, '/backend/api.php') : '/backend/api.php');
let currentUser = null;
let cart = [];
let authToken = null;

// Initialize app
document.addEventListener('DOMContentLoaded', () => {
    loadAuthState();
    setupEventListeners();
    loadMenuItems();
});

// Load authentication state
function loadAuthState() {
    authToken = localStorage.getItem('student_token');
    const studentData = localStorage.getItem('student_data');
    
    if (authToken && studentData) {
        currentUser = JSON.parse(studentData);
        showPage('menu');
        loadNotifications();
        setInterval(loadNotifications, 30000); // Poll for new notifications
    } else {
        showPage('auth');
    }
}

// Setup event listeners
function setupEventListeners() {
    // Auth forms
    document.getElementById('login-form').addEventListener('submit', handleLogin);
    document.getElementById('register-form').addEventListener('submit', handleRegister);
    
    // Profile form
    document.getElementById('profile-form').addEventListener('submit', handleProfileUpdate);
    
    // Notification badge
    document.querySelector('.notification-badge').addEventListener('click', openNotificationModal);
}

// Login
async function handleLogin(e) {
    e.preventDefault();
    
    const email = document.getElementById('login-email').value;
    const password = document.getElementById('login-password').value;
    
    try {
        const response = await fetch(`${API_URL}/students/login`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ email, password })
        });
        
        const result = await response.json();
        
        if (result.success) {
            authToken = result.data.token;
            currentUser = {
                student_id: result.data.student_id,
                name: result.data.name,
                email: email
            };
            
            localStorage.setItem('student_token', authToken);
            localStorage.setItem('student_data', JSON.stringify(currentUser));
            
            showMessage('Login successful!');
            setTimeout(() => {
                showPage('menu');
                loadNotifications();
                setInterval(loadNotifications, 30000);
            }, 1000);
        } else {
            showMessage(result.message, 'error');
        }
    } catch (error) {
        showMessage('Login failed: ' + error.message, 'error');
    }
}

// Register
async function handleRegister(e) {
    e.preventDefault();
    
    const name = document.getElementById('register-name').value;
    const email = document.getElementById('register-email').value;
    const phone = document.getElementById('register-phone').value;
    const roll_number = document.getElementById('register-roll').value;
    const department = document.getElementById('register-dept').value;
    const password = document.getElementById('register-password').value;
    
    try {
        const response = await fetch(`${API_URL}/students/register`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                name, email, phone, roll_number, department, password
            })
        });
        
        const result = await response.json();
        
        if (result.success) {
            authToken = result.data.token;
            currentUser = {
                student_id: result.data.student_id,
                name: name,
                email: email
            };
            
            localStorage.setItem('student_token', authToken);
            localStorage.setItem('student_data', JSON.stringify(currentUser));
            
            showMessage('Registration successful!');
            setTimeout(() => {
                showPage('menu');
                loadNotifications();
                setInterval(loadNotifications, 30000);
            }, 1000);
        } else {
            showMessage(result.message, 'error');
        }
    } catch (error) {
        showMessage('Registration failed: ' + error.message, 'error');
    }
}

// Load menu items
async function loadMenuItems() {
    try {
        const response = await fetch(`${API_URL}/menu/items`);
        const result = await response.json();
        
        if (result.success) {
            const items = result.data;
            const grid = document.getElementById('items-grid');
            grid.innerHTML = '';
            
            // Load categories
            const categories = [...new Set(items.map(item => item.category))];
            loadCategories(categories);
            
            // Display items
            items.forEach(item => {
                const itemCard = createItemCard(item);
                grid.appendChild(itemCard);
            });
        }
    } catch (error) {
        console.error('Failed to load menu items:', error);
    }
}

// Load categories
function loadCategories(categories) {
    const categoryList = document.getElementById('category-list');
    categoryList.innerHTML = '';
    
    categories.forEach(cat => {
        const btn = document.createElement('button');
        btn.className = 'category-btn';
        btn.textContent = cat;
        btn.onclick = () => filterByCategory(cat);
        categoryList.appendChild(btn);
    });
}

// Create item card
function createItemCard(item) {
    const card = document.createElement('div');
    card.className = 'menu-item';
    
    const emoji = ['☕', '🥗', '🍕', '🍔', '🌮', '🥙', '🍜', '🍱', '🥘', '🍲'][Math.floor(Math.random() * 10)];
    
    card.innerHTML = `
        <div class="item-image">${emoji}</div>
        <div class="item-details">
            <div class="item-name">${item.item_name}</div>
            <div class="item-category">${item.category}</div>
            <div class="item-description">${item.description || 'Delicious food'}</div>
            <div class="item-prep-time">⏱️ ${item.preparation_time} mins</div>
            <div class="item-price">₹${parseFloat(item.price).toFixed(2)}</div>
            <div class="item-actions">
                <div class="qty-control">
                    <button onclick="decrementQty(this)">−</button>
                    <input type="number" value="1" min="1" readonly>
                    <button onclick="incrementQty(this)">+</button>
                </div>
                <button class="add-btn" onclick="addToCart(${item.item_id}, '${item.item_name}', ${item.price})">Add</button>
            </div>
        </div>
    `;
    
    return card;
}

// Filter by category
function filterByCategory(category) {
    const btns = document.querySelectorAll('.category-btn');
    btns.forEach(btn => btn.classList.remove('active'));
    event.target.classList.add('active');
    
    const items = document.querySelectorAll('.menu-item');
    items.forEach(item => {
        const itemCategory = item.querySelector('.item-category').textContent;
        item.style.display = category === 'All' || itemCategory === category ? 'block' : 'none';
    });
}

// Quantity controls
function incrementQty(btn) {
    const input = btn.parentElement.querySelector('input');
    input.value = parseInt(input.value) + 1;
}

function decrementQty(btn) {
    const input = btn.parentElement.querySelector('input');
    if (parseInt(input.value) > 1) {
        input.value = parseInt(input.value) - 1;
    }
}

// Add to cart
function addToCart(itemId, itemName, price) {
    const qtyInput = event.target.parentElement.querySelector('input[type="number"]');
    const quantity = parseInt(qtyInput.value);
    
    const existingItem = cart.find(item => item.item_id === itemId);
    
    if (existingItem) {
        existingItem.quantity += quantity;
    } else {
        cart.push({ item_id: itemId, item_name: itemName, price, quantity });
    }
    
    updateCart();
    showMessage(`${itemName} added to cart!`);
    qtyInput.value = 1;
}

// Update cart display
function updateCart() {
    const cartItemsDiv = document.getElementById('cart-items');
    const cartCount = document.getElementById('cart-count');
    const subtotal = document.getElementById('subtotal');
    const tax = document.getElementById('tax');
    const total = document.getElementById('total');
    
    cartItemsDiv.innerHTML = '';
    let subtotalAmount = 0;
    let totalQty = 0;
    
    cart.forEach((item, index) => {
        const itemTotal = item.price * item.quantity;
        subtotalAmount += itemTotal;
        totalQty += item.quantity;
        
        const cartItem = document.createElement('div');
        cartItem.className = 'cart-item';
        cartItem.innerHTML = `
            <div class="cart-item-info">
                <div class="cart-item-name">${item.item_name}</div>
                <div class="cart-item-qty">${item.quantity} × ₹${item.price.toFixed(2)}</div>
            </div>
            <div class="cart-item-price">₹${itemTotal.toFixed(2)}</div>
            <button class="cart-item-remove" onclick="removeFromCart(${index})">✕</button>
        `;
        cartItemsDiv.appendChild(cartItem);
    });
    
    const taxAmount = subtotalAmount * 0.05;
    const totalAmount = subtotalAmount + taxAmount;
    
    cartCount.textContent = totalQty;
    subtotal.textContent = '₹' + subtotalAmount.toFixed(2);
    tax.textContent = '₹' + taxAmount.toFixed(2);
    total.textContent = '₹' + totalAmount.toFixed(2);
}

// Remove from cart
function removeFromCart(index) {
    cart.splice(index, 1);
    updateCart();
}

// Clear cart
function clearCart() {
    if (confirm('Clear cart?')) {
        cart = [];
        updateCart();
        showMessage('Cart cleared');
    }
}

// Place order
async function placeOrder() {
    if (cart.length === 0) {
        showMessage('Cart is empty', 'error');
        return;
    }
    
    try {
        const response = await fetch(`${API_URL}/orders/place`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Authorization': `Bearer ${authToken}`
            },
            body: JSON.stringify({ items: cart })
        });
        
        const result = await response.json();
        
        if (result.success) {
            showMessage(`Order #${result.data.order_id} placed successfully!`);
            cart = [];
            updateCart();
            setTimeout(() => {
                showPage('orders');
                loadOrders();
                toggleCart();
            }, 1500);
        } else {
            showMessage(result.message, 'error');
        }
    } catch (error) {
        showMessage('Order placement failed: ' + error.message, 'error');
    }
}

// Load orders
async function loadOrders() {
    if (!authToken) return;
    
    try {
        const response = await fetch(`${API_URL}/orders/my-orders`, {
            headers: { 'Authorization': `Bearer ${authToken}` }
        });
        
        const result = await response.json();
        
        if (result.success) {
            const ordersList = document.getElementById('orders-list');
            ordersList.innerHTML = '';
            
            if (result.data.length === 0) {
                ordersList.innerHTML = '<p style="text-align: center; color: #999;">No orders yet</p>';
                return;
            }
            
            result.data.forEach(order => {
                const orderCard = document.createElement('div');
                orderCard.className = 'order-card';
                
                const statusClass = order.status.toLowerCase();
                const estimatedTime = new Date(order.estimated_ready_time).toLocaleTimeString();
                const readyTime = order.actual_ready_time ? new Date(order.actual_ready_time).toLocaleString() : '-';
                
                orderCard.innerHTML = `
                    <div class="order-header">
                        <div class="order-id">Order #${order.order_id}</div>
                        <span class="order-status ${statusClass}">${order.status}</span>
                    </div>
                    <div class="order-details">
                        <div class="order-detail">
                            <div class="order-detail-label">Amount</div>
                            <div class="order-detail-value">₹${parseFloat(order.total_price).toFixed(2)}</div>
                        </div>
                        <div class="order-detail">
                            <div class="order-detail-label">Ordered At</div>
                            <div class="order-detail-value">${new Date(order.order_time).toLocaleString()}</div>
                        </div>
                        <div class="order-detail">
                            <div class="order-detail-label">Est. Ready</div>
                            <div class="order-detail-value">${estimatedTime}</div>
                        </div>
                        <div class="order-detail">
                            <div class="order-detail-label">Ready At</div>
                            <div class="order-detail-value">${readyTime}</div>
                        </div>
                    </div>
                    <div class="order-items">
                        <div class="order-items-title">Items</div>
                        <div class="order-items-list">${order.items || 'Loading items...'}</div>
                    </div>
                    <div class="order-actions">
                        ${order.status === 'Pending' || order.status === 'Preparing' ? 
                            `<button class="btn btn-danger" onclick="cancelOrder(${order.order_id})">Cancel Order</button>` : 
                            ''}
                        ${order.status === 'Ready' ? 
                            `<button class="btn btn-success" onclick="showMessage('Show this order ID at pickup counter')">Ready for Pickup</button>` : 
                            ''}
                    </div>
                `;
                
                ordersList.appendChild(orderCard);
            });
        }
    } catch (error) {
        console.error('Failed to load orders:', error);
    }
}

// Cancel order
async function cancelOrder(orderId) {
    if (!confirm('Cancel this order?')) return;
    
    try {
        const response = await fetch(`${API_URL}/orders/cancel/${orderId}`, {
            method: 'POST',
            headers: { 'Authorization': `Bearer ${authToken}` }
        });
        
        const result = await response.json();
        
        if (result.success) {
            showMessage('Order cancelled');
            loadOrders();
        } else {
            showMessage(result.message, 'error');
        }
    } catch (error) {
        showMessage('Cancellation failed: ' + error.message, 'error');
    }
}

// Load notifications
async function loadNotifications() {
    if (!authToken) return;
    
    try {
        const response = await fetch(`${API_URL}/notifications/unread-count`, {
            headers: { 'Authorization': `Bearer ${authToken}` }
        });
        
        const result = await response.json();
        
        if (result.success) {
            const badge = document.getElementById('notif-count');
            badge.textContent = result.data.unread_count;
            badge.style.display = result.data.unread_count > 0 ? 'flex' : 'none';
        }
    } catch (error) {
        console.error('Failed to load notifications:', error);
    }
}

// Open notification modal
async function openNotificationModal() {
    const modal = document.getElementById('notification-modal');
    modal.classList.add('active');
    
    try {
        const response = await fetch(`${API_URL}/notifications/get`, {
            headers: { 'Authorization': `Bearer ${authToken}` }
        });
        
        const result = await response.json();
        
        if (result.success) {
            const list = document.getElementById('notifications-list');
            list.innerHTML = '';
            
            if (result.data.length === 0) {
                list.innerHTML = '<p style="text-align: center; color: #999;">No notifications</p>';
                return;
            }
            
            result.data.forEach(notif => {
                const item = document.createElement('div');
                item.className = `notification-item ${notif.is_read ? '' : 'unread'}`;
                item.innerHTML = `
                    <div class="notification-type">${notif.notification_type}</div>
                    <div class="notification-message">${notif.message}</div>
                    <div class="notification-time">${new Date(notif.created_at).toLocaleString()}</div>
                `;
                list.appendChild(item);
                
                if (!notif.is_read) {
                    item.addEventListener('click', () => markNotificationRead(notif.notification_id));
                }
            });
        }
    } catch (error) {
        console.error('Failed to load notifications:', error);
    }
}

// Mark notification as read
async function markNotificationRead(notifId) {
    try {
        await fetch(`${API_URL}/notifications/read/${notifId}`, {
            method: 'POST',
            headers: { 'Authorization': `Bearer ${authToken}` }
        });
        
        loadNotifications();
        openNotificationModal();
    } catch (error) {
        console.error('Failed to mark notification as read:', error);
    }
}

// Close notification modal
function closeNotificationModal() {
    document.getElementById('notification-modal').classList.remove('active');
}

// Load profile
async function loadProfile() {
    if (!authToken) return;
    
    try {
        const response = await fetch(`${API_URL}/students/profile`, {
            headers: { 'Authorization': `Bearer ${authToken}` }
        });
        
        const result = await response.json();
        
        if (result.success) {
            const student = result.data;
            document.getElementById('profile-name').value = student.name;
            document.getElementById('profile-email').value = student.email;
            document.getElementById('profile-phone').value = student.phone;
            document.getElementById('profile-roll').value = student.roll_number;
            document.getElementById('profile-dept').value = student.department || '';
        }
    } catch (error) {
        console.error('Failed to load profile:', error);
    }
}

// Update profile
async function handleProfileUpdate(e) {
    e.preventDefault();
    
    const name = document.getElementById('profile-name').value;
    const phone = document.getElementById('profile-phone').value;
    const department = document.getElementById('profile-dept').value;
    
    try {
        const response = await fetch(`${API_URL}/students/profile`, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
                'Authorization': `Bearer ${authToken}`
            },
            body: JSON.stringify({ name, phone, department })
        });
        
        const result = await response.json();
        
        if (result.success) {
            currentUser.name = name;
            localStorage.setItem('student_data', JSON.stringify(currentUser));
            showMessage('Profile updated successfully!');
        } else {
            showMessage(result.message, 'error');
        }
    } catch (error) {
        showMessage('Update failed: ' + error.message, 'error');
    }
}

// Search items
function searchItems() {
    const searchTerm = document.getElementById('search-items').value.toLowerCase();
    const items = document.querySelectorAll('.menu-item');
    
    items.forEach(item => {
        const name = item.querySelector('.item-name').textContent.toLowerCase();
        const category = item.querySelector('.item-category').textContent.toLowerCase();
        const match = name.includes(searchTerm) || category.includes(searchTerm);
        item.style.display = match ? 'block' : 'none';
    });
}

// Page navigation
function showPage(pageName) {
    const pages = document.querySelectorAll('.page');
    pages.forEach(page => page.classList.remove('active'));
    
    const page = document.getElementById(pageName + '-page');
    if (page) {
        page.classList.add('active');
        
        if (pageName === 'menu') {
            loadMenuItems();
        } else if (pageName === 'orders') {
            loadOrders();
        } else if (pageName === 'profile') {
            loadProfile();
        }
    }
}

// Tab switching
function switchTab(tab) {
    const forms = document.querySelectorAll('.tab-content');
    const btns = document.querySelectorAll('.tab-btn');
    
    forms.forEach(form => form.classList.remove('active'));
    btns.forEach(btn => btn.classList.remove('active'));
    
    document.getElementById(tab + '-form').classList.add('active');
    event.target.classList.add('active');
}

// Toggle cart
function toggleCart() {
    document.querySelector('.cart-sidebar').classList.toggle('active');
}

// Show message
function showMessage(message, type = 'success') {
    const modal = document.getElementById('message-modal');
    const text = document.getElementById('message-text');
    
    text.innerHTML = `<p style="color: ${type === 'error' ? '#ff4757' : '#2ed573'}; font-weight: 600;">${message}</p>`;
    modal.classList.add('active');
}

// Close message modal
function closeMessageModal() {
    document.getElementById('message-modal').classList.remove('active');
}

// Logout
function logout() {
    if (confirm('Logout?')) {
        localStorage.removeItem('student_token');
        localStorage.removeItem('student_data');
        authToken = null;
        currentUser = null;
        cart = [];
        updateCart();
        showPage('auth');
        document.getElementById('login-form').reset();
        document.getElementById('register-form').reset();
    }
}
