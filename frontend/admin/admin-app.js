// Smart Canteen Admin Dashboard - JavaScript

const API_URL = window.location.origin + (window.location.pathname.match(/\/frontend\/.*$/) ? window.location.pathname.replace(/\/frontend\/.*$/, '/backend/api.php') : '/backend/api.php');
let currentAdmin = null;
let authToken = null;
let allOrders = [];

// Initialize
document.addEventListener('DOMContentLoaded', () => {
    loadAuthState();
    updateTime();
    setInterval(updateTime, 60000);
    setInterval(refreshDashboard, 30000); // Auto-refresh every 30 seconds
});

// Load auth state
function loadAuthState() {
    authToken = localStorage.getItem('admin_token');
    const adminData = localStorage.getItem('admin_data');
    
    if (authToken && adminData) {
        currentAdmin = JSON.parse(adminData);
        document.getElementById('admin-name').textContent = currentAdmin.name;
        document.getElementById('auth-modal').classList.remove('active');
        refreshDashboard();
    } else {
        document.getElementById('auth-modal').classList.add('active');
    }
}

// Admin Login
async function handleAdminLogin(e) {
    e.preventDefault();
    
    const email = document.getElementById('admin-email').value;
    const password = document.getElementById('admin-password').value;
    
    try {
        const response = await fetch(`${API_URL}/admin/login`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ email, password })
        });
        
        const result = await response.json();
        
        if (result.success) {
            authToken = result.data.token;
            currentAdmin = {
                admin_id: result.data.admin_id,
                name: result.data.name,
                email: email
            };
            
            localStorage.setItem('admin_token', authToken);
            localStorage.setItem('admin_data', JSON.stringify(currentAdmin));
            
            document.getElementById('admin-name').textContent = currentAdmin.name;
            document.getElementById('auth-modal').classList.remove('active');
            showMessage('Login successful!');
            refreshDashboard();
        } else {
            showMessage(result.message, 'error');
        }
    } catch (error) {
        showMessage('Login failed: ' + error.message, 'error');
    }
}

// Update time
function updateTime() {
    const now = new Date().toLocaleString();
    document.getElementById('current-time').textContent = now;
}

// Dashboard
function showDashboard(page) {
    const pages = document.querySelectorAll('.page');
    pages.forEach(p => p.classList.remove('active'));
    
    const selectedPage = document.getElementById(page);
    if (selectedPage) {
        selectedPage.classList.add('active');
        document.getElementById('page-title').textContent = 
            page.charAt(0).toUpperCase() + page.slice(1);
        
        if (page === 'orders') {
            loadPendingOrders();
        } else if (page === 'menu') {
            loadMenuItems();
        } else if (page === 'reports') {
            loadTodaysSalesReport();
        } else if (page === 'feedback') {
            loadFeedback();
        }
    }
    
    // Update sidebar
    document.querySelectorAll('.nav-item').forEach(item => item.classList.remove('active'));
    event.target.closest('.nav-item').classList.add('active');
}

// Refresh dashboard
async function refreshDashboard() {
    if (!authToken) return;
    
    try {
        const response = await fetch(`${API_URL}/admin/pending-orders`, {
            headers: { 'Authorization': `Bearer ${authToken}` }
        });
        
        const result = await response.json();
        
        if (result.success) {
            allOrders = result.data;
            updateDashboardStats();
        }
    } catch (error) {
        console.error('Dashboard refresh failed:', error);
    }
}

// Update dashboard stats
function updateDashboardStats() {
    const stats = {
        pending: 0,
        preparing: 0,
        ready: 0,
        revenue: 0
    };
    
    allOrders.forEach(order => {
        if (order.status === 'Pending') stats.pending++;
        else if (order.status === 'Preparing') stats.preparing++;
        else if (order.status === 'Ready') stats.ready++;
    });
    
    document.getElementById('stat-pending').textContent = stats.pending;
    document.getElementById('stat-preparing').textContent = stats.preparing;
    document.getElementById('stat-ready').textContent = stats.ready;
}

// Load pending orders
async function loadPendingOrders() {
    if (!authToken) return;
    
    try {
        const response = await fetch(`${API_URL}/admin/pending-orders`, {
            headers: { 'Authorization': `Bearer ${authToken}` }
        });
        
        const result = await response.json();
        
        if (result.success) {
            allOrders = result.data;
            displayOrders(allOrders);
        }
    } catch (error) {
        console.error('Failed to load orders:', error);
    }
}

// Display orders
function displayOrders(orders) {
    const ordersList = document.getElementById('orders-list');
    ordersList.innerHTML = '';
    
    if (orders.length === 0) {
        ordersList.innerHTML = '<p style="text-align: center; color: #999;">No pending orders</p>';
        return;
    }
    
    orders.forEach(order => {
        const orderDiv = document.createElement('div');
        orderDiv.className = `order-item order-status-${order.status.toLowerCase()}`;
        
        const orderTime = new Date(order.order_time).toLocaleTimeString();
        const estimatedTime = new Date(order.estimated_ready_time).toLocaleTimeString();
        
        let actions = '';
        if (order.status === 'Pending') {
            actions = `<button class="btn btn-success" onclick="acceptOrder(${order.order_id})">Start Preparing</button>`;
        }
        if (order.status === 'Preparing') {
            actions += `<button class="btn btn-warning" onclick="markOrderReady(${order.order_id})">Mark Ready</button>`;
        }
        if (order.status === 'Ready') {
            actions += `<button class="btn btn-primary" onclick="markOrderCompleted(${order.order_id})">Mark Completed</button>`;
        }
        
        orderDiv.innerHTML = `
            <div class="order-header">
                <div>
                    <div class="order-id">Order #${order.order_id}</div>
                    <div class="order-student">${order.name} (${order.roll_number})</div>
                </div>
                <span class="order-status ${order.status.toLowerCase()}">${order.status}</span>
            </div>
            <div class="order-info">
                <div class="info-row">
                    <span class="info-label">Amount</span>
                    <span class="info-value">₹${parseFloat(order.total_price).toFixed(2)}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Ordered</span>
                    <span class="info-value">${orderTime}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Est. Ready</span>
                    <span class="info-value">${estimatedTime}</span>
                </div>
            </div>
            <div class="order-items-list">${order.items || 'Items loading...'}</div>
            <div class="order-actions">
                ${actions}
            </div>
        `;
        
        ordersList.appendChild(orderDiv);
    });
}

// Filter orders
function filterOrders() {
    const filter = document.getElementById('status-filter').value;
    const filtered = filter ? allOrders.filter(o => o.status === filter) : allOrders;
    displayOrders(filtered);
}

// Refresh orders
function refreshOrders() {
    loadPendingOrders();
    showMessage('Orders refreshed');
}

// Accept order
async function acceptOrder(orderId) {
    if (!confirm('Accept this order?')) return;
    
    try {
        const response = await fetch(`${API_URL}/admin/accept-order/${orderId}`, {
            method: 'POST',
            headers: { 'Authorization': `Bearer ${authToken}` }
        });
        
        const result = await response.json();
        
        if (result.success) {
            showMessage('Order accepted. Notification sent to student.');
            loadPendingOrders();
            refreshDashboard();
        } else {
            showMessage(result.message, 'error');
        }
    } catch (error) {
        showMessage('Failed: ' + error.message, 'error');
    }
}

// Mark order ready
async function markOrderReady(orderId) {
    if (!confirm('Mark order as ready?')) return;
    
    try {
        const response = await fetch(`${API_URL}/admin/ready-order/${orderId}`, {
            method: 'POST',
            headers: { 'Authorization': `Bearer ${authToken}` }
        });
        
        const result = await response.json();
        
        if (result.success) {
            showMessage('Order marked ready. Notification sent to student.');
            loadPendingOrders();
            refreshDashboard();
        } else {
            showMessage(result.message, 'error');
        }
    } catch (error) {
        showMessage('Failed: ' + error.message, 'error');
    }
}

// Mark order completed
async function markOrderCompleted(orderId) {
    if (!confirm('Mark order as completed?')) return;
    
    try {
        const response = await fetch(`${API_URL}/admin/complete-order/${orderId}`, {
            method: 'POST',
            headers: { 'Authorization': `Bearer ${authToken}` }
        });
        
        const result = await response.json();
        
        if (result.success) {
            showMessage('Order marked as completed.');
            loadPendingOrders();
            refreshDashboard();
        } else {
            showMessage(result.message, 'error');
        }
    } catch (error) {
        showMessage('Failed: ' + error.message, 'error');
    }
}

// Load menu items
async function loadMenuItems() {
    try {
        const response = await fetch(`${API_URL}/menu/items`);
        const result = await response.json();
        
        if (result.success) {
            displayMenuItems(result.data);
        }
    } catch (error) {
        console.error('Failed to load menu items:', error);
    }
}

// Display menu items
function displayMenuItems(items) {
    const menuItems = document.getElementById('menu-items');
    menuItems.innerHTML = '';
    
    items.forEach(item => {
        const itemCard = document.createElement('div');
        itemCard.className = 'menu-item-card';
        
        const emojis = ['☕', '🥗', '🍕', '🍔', '🌮', '🥙', '🍜', '🍱', '🥘', '🍲'];
        const emoji = emojis[Math.floor(Math.random() * emojis.length)];
        
        itemCard.innerHTML = `
            <div class="menu-item-image">${emoji}</div>
            <div class="menu-item-details">
                <div class="menu-item-name">${item.item_name}</div>
                <div class="menu-item-category">${item.category}</div>
                <div class="menu-item-price">₹${parseFloat(item.price).toFixed(2)}</div>
                <div class="menu-item-prep">⏱️ ${item.preparation_time} mins</div>
                <div class="menu-item-actions">
                    <button class="btn btn-secondary" onclick="editMenuItem(${item.item_id})">Edit</button>
                    <button class="btn btn-danger" onclick="deleteMenuItem(${item.item_id})">Delete</button>
                </div>
            </div>
        `;
        
        menuItems.appendChild(itemCard);
    });
}

// Search menu items
function searchMenuItems() {
    const searchTerm = document.getElementById('menu-search').value.toLowerCase();
    const items = document.querySelectorAll('.menu-item-card');
    
    items.forEach(item => {
        const name = item.querySelector('.menu-item-name').textContent.toLowerCase();
        const category = item.querySelector('.menu-item-category').textContent.toLowerCase();
        const match = name.includes(searchTerm) || category.includes(searchTerm);
        item.style.display = match ? 'block' : 'none';
    });
}

// Show add item modal
function showAddItemModal() {
    document.getElementById('menu-modal').classList.add('active');
    document.getElementById('menu-form').reset();
}

// Close menu modal
function closeMenuModal() {
    document.getElementById('menu-modal').classList.remove('active');
}

// Add menu item
async function handleAddMenuItem(e) {
    e.preventDefault();
    
    const itemData = {
        item_name: document.getElementById('item-name').value,
        description: document.getElementById('item-description').value,
        category: document.getElementById('item-category').value,
        price: parseFloat(document.getElementById('item-price').value),
        preparation_time: parseInt(document.getElementById('item-prep-time').value)
    };
    
    try {
        const response = await fetch(`${API_URL}/menu/add`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Authorization': `Bearer ${authToken}`
            },
            body: JSON.stringify(itemData)
        });
        
        const result = await response.json();
        
        if (result.success) {
            showMessage('Menu item added successfully!');
            closeMenuModal();
            loadMenuItems();
        } else {
            showMessage(result.message, 'error');
        }
    } catch (error) {
        showMessage('Failed: ' + error.message, 'error');
    }
}

// Load today's sales report
async function loadTodaysSalesReport() {
    if (!authToken) return;
    
    try {
        const response = await fetch(`${API_URL}/admin/sales-report-today`, {
            headers: { 'Authorization': `Bearer ${authToken}` }
        });
        
        const result = await response.json();
        
        if (result.success) {
            const report = result.data;
            document.getElementById('report-total-orders').textContent = report.total_orders || 0;
            document.getElementById('report-completed-orders').textContent = report.completed_orders || 0;
            document.getElementById('report-total-revenue').textContent = '₹' + (parseFloat(report.total_revenue) || 0).toFixed(2);
            document.getElementById('report-avg-value').textContent = '₹' + (parseFloat(report.average_order_value) || 0).toFixed(2);
            document.getElementById('report-most-ordered').textContent = report.most_ordered_item || 'N/A';
        }
    } catch (error) {
        console.error('Failed to load report:', error);
    }
}

// Generate custom report
async function generateCustomReport() {
    const date = document.getElementById('report-date').value;
    
    if (!date) {
        showMessage('Please select a date', 'error');
        return;
    }
    
    if (!authToken) return;
    
    try {
        const response = await fetch(`${API_URL}/admin/sales-report-daily/${date}`, {
            headers: { 'Authorization': `Bearer ${authToken}` }
        });
        
        const result = await response.json();
        
        if (result.success) {
            const report = result.data;
            const html = `
                <div class="report-content">
                    <div class="report-row">
                        <span>Date:</span>
                        <span>${report.order_date}</span>
                    </div>
                    <div class="report-row">
                        <span>Total Orders:</span>
                        <span>${report.total_orders}</span>
                    </div>
                    <div class="report-row">
                        <span>Completed:</span>
                        <span>${report.completed_orders}</span>
                    </div>
                    <div class="report-row">
                        <span>Total Revenue:</span>
                        <span>₹${parseFloat(report.total_revenue).toFixed(2)}</span>
                    </div>
                    <div class="report-row">
                        <span>Average Order:</span>
                        <span>₹${parseFloat(report.average_order_value).toFixed(2)}</span>
                    </div>
                </div>
            `;
            document.getElementById('custom-report-content').innerHTML = html;
            showMessage('Report generated');
        } else {
            showMessage(result.message, 'error');
        }
    } catch (error) {
        showMessage('Failed: ' + error.message, 'error');
    }
}

// Generate monthly report
async function generateMonthlyReport() {
    const month = document.getElementById('report-month').value;
    
    if (!month) {
        showMessage('Please select a month', 'error');
        return;
    }
    
    if (!authToken) return;
    
    try {
        const response = await fetch(`${API_URL}/admin/sales-report-monthly/${month}`, {
            headers: { 'Authorization': `Bearer ${authToken}` }
        });
        
        const result = await response.json();
        
        if (result.success) {
            const report = result.data;
            const html = `
                <div class="report-content">
                    <div class="report-row">
                        <span>Month:</span>
                        <span>${report.month}</span>
                    </div>
                    <div class="report-row">
                        <span>Total Orders:</span>
                        <span>${report.total_orders}</span>
                    </div>
                    <div class="report-row">
                        <span>Completed:</span>
                        <span>${report.completed_orders}</span>
                    </div>
                    <div class="report-row">
                        <span>Total Revenue:</span>
                        <span>₹${parseFloat(report.total_revenue).toFixed(2)}</span>
                    </div>
                    <div class="report-row">
                        <span>Average Order:</span>
                        <span>₹${parseFloat(report.average_order_value).toFixed(2)}</span>
                    </div>
                </div>
            `;
            document.getElementById('monthly-report-content').innerHTML = html;
            showMessage('Report generated');
        } else {
            showMessage(result.message, 'error');
        }
    } catch (error) {
        showMessage('Failed: ' + error.message, 'error');
    }
}

// Load feedback
async function loadFeedback() {
    if (!authToken) return;
    
    try {
        const [feedbackRes, ratingsRes] = await Promise.all([
            fetch(`${API_URL}/feedback/get`, {
                headers: { 'Authorization': `Bearer ${authToken}` }
            }),
            fetch(`${API_URL}/feedback/ratings`, {
                headers: { 'Authorization': `Bearer ${authToken}` }
            })
        ]);
        
        const feedbackResult = await feedbackRes.json();
        const ratingsResult = await ratingsRes.json();
        
        if (ratingsResult.success) {
            const ratings = ratingsResult.data;
            document.getElementById('feedback-avg-rating').textContent = 
                (parseFloat(ratings.average_rating) || 0).toFixed(1) + '/5';
            document.getElementById('feedback-total').textContent = ratings.total_feedback || 0;
        }
        
        if (feedbackResult.success) {
            displayFeedback(feedbackResult.data);
        }
    } catch (error) {
        console.error('Failed to load feedback:', error);
    }
}

// Display feedback
function displayFeedback(feedbackList) {
    const container = document.getElementById('feedback-list');
    container.innerHTML = '';
    
    if (feedbackList.length === 0) {
        container.innerHTML = '<p style="text-align: center; color: #999;">No feedback yet</p>';
        return;
    }
    
    feedbackList.forEach(feedback => {
        const feedbackDiv = document.createElement('div');
        feedbackDiv.className = 'feedback-item';
        
        const stars = '⭐'.repeat(feedback.rating);
        
        feedbackDiv.innerHTML = `
            <div class="feedback-header">
                <div>
                    <div class="feedback-student">${feedback.name}</div>
                    <div class="feedback-time">Order #${feedback.order_id} • ${new Date(feedback.created_at).toLocaleDateString()}</div>
                </div>
                <div class="feedback-rating">${stars}</div>
            </div>
            ${feedback.comments ? `<div class="feedback-comment">"${feedback.comments}"</div>` : ''}
        `;
        
        container.appendChild(feedbackDiv);
    });
}

// Show message
function showMessage(message, type = 'success') {
    const modal = document.getElementById('message-modal');
    const text = document.getElementById('message-text');
    
    text.innerHTML = `<p style="color: ${type === 'error' ? '#e74c3c' : '#27ae60'}; font-weight: 600;">${message}</p>`;
    modal.classList.add('active');
}

// Close message modal
function closeMessageModal() {
    document.getElementById('message-modal').classList.remove('active');
}

// Logout
function logout() {
    if (confirm('Logout?')) {
        localStorage.removeItem('admin_token');
        localStorage.removeItem('admin_data');
        authToken = null;
        currentAdmin = null;
        location.reload();
    }
}

// Stub functions (for edit/delete which can be expanded)
function editMenuItem(itemId) {
    showMessage('Edit feature coming soon');
}

function deleteMenuItem(itemId) {
    showMessage('Delete feature coming soon');
}
