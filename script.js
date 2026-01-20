document.addEventListener('DOMContentLoaded', function() {
    const loginForm = document.getElementById('loginForm');
    if (loginForm) {
        loginForm.addEventListener('submit', function(e) {
            const username = document.getElementById('username').value.trim();
            const password = document.getElementById('password').value.trim();

            if (!username || !password) {
                e.preventDefault();
                showNotification('Please fill in all fields', 'error');
                return false;
            }

            if (username.length < 3) {
                e.preventDefault();
                showNotification('Username must be at least 3 characters', 'error');
                return false;
            }

            if (password.length < 3) {
                e.preventDefault();
                showNotification('Password must be at least 3 characters', 'error');
                return false;
            }

            showLoading(true);
        });
    }
});

// Logout confirmation
function confirmLogout() {
    return confirm('Are you sure you want to logout?');
}

// Search recipes
function searchRecipes() {
    const input = document.getElementById('searchInput');
    const filter = input.value.toLowerCase();
    const recipes = document.querySelectorAll('.recipe');

    recipes.forEach(recipe => {
        const title = recipe.getAttribute('data-title');
        if (title.includes(filter)) {
            recipe.style.display = '';
        } else {
            recipe.style.display = 'none';
        }
    });
}

// Show loading spinner
function showLoading(show) {
    let loading = document.querySelector('.loading');
    if (!loading) {
        loading = document.createElement('div');
        loading.className = 'loading';
        loading.innerHTML = '<div class="spinner"></div><p>Loading...</p>';
        document.body.appendChild(loading);
    }

    if (show) {
        loading.style.display = 'block';
    } else {
        loading.style.display = 'none';
    }
}

// Show notification
function showNotification(message, type = 'info') {
    // Remove existing notifications
    const existingNotifications = document.querySelectorAll('.notification');
    existingNotifications.forEach(notification => notification.remove());

    const notification = document.createElement('div');
    notification.className = `notification ${type}`;
    notification.innerHTML = `
        <span>${message}</span>
        <button onclick="this.parentElement.remove()">×</button>
    `;

    // Add styles
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 15px 20px;
        border-radius: 8px;
        color: white;
        font-weight: 500;
        z-index: 1000;
        box-shadow: 0 4px 12px rgba(0,0,0,0.3);
        animation: slideIn 0.3s ease-out;
    `;

    if (type === 'error') {
        notification.style.background = 'linear-gradient(135deg, #ff6b6b 0%, #ee5a52 100%)';
    } else if (type === 'success') {
        notification.style.background = 'linear-gradient(135deg, #4CAF50 0%, #45a049 100%)';
    } else {
        notification.style.background = 'linear-gradient(135deg, #2196F3 0%, #1976D2 100%)';
    }

    document.body.appendChild(notification);

    // Auto remove after 5 seconds
    setTimeout(() => {
        if (notification.parentElement) {
            notification.remove();
        }
    }, 5000);
}

// Add notification styles
const style = document.createElement('style');
style.textContent = `
    @keyframes slideIn {
        from {
            transform: translateX(100%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }

    .notification button {
        background: none;
        border: none;
        color: white;
        font-size: 20px;
        cursor: pointer;
        margin-left: 10px;
    }
`;
document.head.appendChild(style);
// Form validation
document.addEventListener('DOMContentLoaded', function() {
    const loginForm = document.getElementById('loginForm');
    if (loginForm) {
        loginForm.addEventListener('submit', function(e) {
            const username = document.getElementById('username').value.trim();
            const password = document.getElementById('password').value.trim();

            if (!username || !password) {
                e.preventDefault();
                showNotification('Please fill in all fields', 'error');
                return false;
            }

            if (username.length < 3) {
                e.preventDefault();
                showNotification('Username must be at least 3 characters', 'error');
                return false;
            }

            if (password.length < 3) {
                e.preventDefault();
                showNotification('Password must be at least 3 characters', 'error');
                return false;
            }

            showLoading(true);
        });
    }
});

// Logout confirmation
function confirmLogout() {
    return confirm('🚪 Are you sure you want to logout?');
}

// Search recipes
function searchRecipes() {
    const input = document.getElementById('searchInput');
    const filter = input.value.toLowerCase();
    const recipes = document.querySelectorAll('.recipe');

    recipes.forEach(recipe => {
        const title = recipe.getAttribute('data-title');
        if (title.includes(filter)) {
            recipe.style.display = '';
            recipe.style.animation = 'fadeIn 0.3s ease-out';
        } else {
            recipe.style.display = 'none';
        }
    });
}

// Admin functions
function refreshUsers() {
    showLoading(true);
    showNotification('🔄 Refreshing user data...', 'info');
    setTimeout(() => {
        location.reload();
    }, 1000);
}

function exportUsers() {
    showNotification('📥 Export feature coming soon!', 'info');
}

function editUser(userId) {
    showNotification('✏️ Edit user feature coming soon!', 'info');
}

function deleteUser(userId) {
    if (confirm('🗑️ Are you sure you want to delete this user? This action cannot be undone.')) {
        showNotification('🗑️ Delete feature coming soon!', 'info');
    }
}

// Show loading spinner
function showLoading(show) {
    let loading = document.querySelector('.loading');
    if (!loading) {
        loading = document.createElement('div');
        loading.className = 'loading';
        loading.innerHTML = '<div class="spinner"></div><p>Loading...</p>';
        document.body.appendChild(loading);
    }

    if (show) {
        loading.style.display = 'block';
    } else {
        loading.style.display = 'none';
    }
}

// Show notification
function showNotification(message, type = 'info') {
    // Remove existing notifications
    const existingNotifications = document.querySelectorAll('.notification');
    existingNotifications.forEach(notification => notification.remove());

    const notification = document.createElement('div');
    notification.className = `notification ${type}`;
    notification.innerHTML = `
        <span>${message}</span>
        <button onclick="this.parentElement.remove()">×</button>
    `;

    // Add styles
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 15px 20px;
        border-radius: 8px;
        color: white;
        font-weight: 500;
        z-index: 1000;
        box-shadow: 0 4px 12px rgba(0,0,0,0.3);
        animation: slideIn 0.3s ease-out;
        backdrop-filter: blur(10px);
    `;

    if (type === 'error') {
        notification.style.background = 'linear-gradient(135deg, #ff6b6b 0%, #ee5a52 100%)';
    } else if (type === 'success') {
        notification.style.background = 'linear-gradient(135deg, #4CAF50 0%, #45a049 100%)';
    } else {
        notification.style.background = 'linear-gradient(135deg, #2196F3 0%, #1976D2 100%)';
    }

    document.body.appendChild(notification);

    // Auto remove after 5 seconds
    setTimeout(() => {
        if (notification.parentElement) {
            notification.remove();
        }
    }, 5000);
}

// Add notification styles
const style = document.createElement('style');
style.textContent = `
    @keyframes slideIn {
        from {
            transform: translateX(100%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .notification button {
        background: none;
        border: none;
        color: white;
        font-size: 20px;
        cursor: pointer;
        margin-left: 10px;
    }

    .option-card:hover {
        transform: translateY(-10px) !important;
        box-shadow: 0 8px 25px rgba(0,0,0,0.2) !important;
    }
`;
document.head.appendChild(style);
