/**
 * API Client for Inventory Management System
 * Handles all backend API calls
 */

const API = {
    BASE_URL: 'http://localhost/ajijul/api/v1',
    
    /**
     * Generic fetch wrapper
     */
    async request(endpoint, method = 'GET', data = null) {
        const options = {
            method: method,
            headers: {
                'Content-Type': 'application/json',
            },
            credentials: 'include' // Include cookies for session
        };
        
        if (data && (method === 'POST' || method === 'PUT')) {
            options.body = JSON.stringify(data);
        }
        
        try {
            const response = await fetch(endpoint, options);
            const result = await response.json();
            
            if (!response.ok) {
                console.error('API Error:', result.message);
                throw new Error(result.message || 'API Error');
            }
            
            return result;
        } catch (error) {
            console.error('Request Error:', error);
            throw error;
        }
    },
    
    /**
     * AUTHENTICATION API
     */
    auth: {
        async login(username, password) {
            return await API.request(`${API.BASE_URL}/auth.php?action=login`, 'POST', { username, password });
        },
        
        async logout() {
            return await API.request(`${API.BASE_URL}/auth.php?action=logout`, 'GET');
        },
        
        async checkAuth() {
            return await API.request(`${API.BASE_URL}/auth.php?action=check`, 'GET');
        },
        
        async register(userData) {
            return await API.request(`${API.BASE_URL}/auth.php?action=register`, 'POST', userData);
        }
    },
    
    /**
     * PRODUCTS API
     */
    products: {
        // Get all products
        async list(page = 1, limit = 10, search = '', category = 0) {
            let url = `${API.BASE_URL}/products.php?action=list&page=${page}&limit=${limit}`;
            if (search) url += `&search=${encodeURIComponent(search)}`;
            if (category > 0) url += `&category=${category}`;
            return await API.request(url);
        },
        
        // Get single product
        async get(id) {
            return await API.request(`${API.BASE_URL}/products.php?action=get&id=${id}`);
        },
        
        // Create product
        async create(data) {
            return await API.request(`${API.BASE_URL}/products.php`, 'POST', data);
        },
        
        // Update product
        async update(id, data) {
            return await API.request(`${API.BASE_URL}/products.php?id=${id}`, 'PUT', data);
        },
        
        // Delete product
        async delete(id) {
            return await API.request(`${API.BASE_URL}/products.php?id=${id}`, 'DELETE');
        }
    },
    
    /**
     * CATEGORIES API
     */
    categories: {
        // Get all categories
        async list() {
            return await API.request(`${API.BASE_URL}/categories.php?action=list`);
        },
        
        // Get single category
        async get(id) {
            return await API.request(`${API.BASE_URL}/categories.php?action=get&id=${id}`);
        },
        
        // Create category
        async create(data) {
            return await API.request(`${API.BASE_URL}/categories.php`, 'POST', data);
        },
        
        // Update category
        async update(id, data) {
            return await API.request(`${API.BASE_URL}/categories.php?id=${id}`, 'PUT', data);
        },
        
        // Delete category
        async delete(id) {
            return await API.request(`${API.BASE_URL}/categories.php?id=${id}`, 'DELETE');
        }
    },
    
    /**
     * SALES API
     */
    sales: {
        // Get all sales
        async list(page = 1, limit = 10, date_from = '', date_to = '') {
            let url = `${API.BASE_URL}/sales.php?action=list&page=${page}&limit=${limit}`;
            if (date_from) url += `&date_from=${encodeURIComponent(date_from)}`;
            if (date_to) url += `&date_to=${encodeURIComponent(date_to)}`;
            return await API.request(url);
        },
        
        // Get single sale
        async get(id) {
            return await API.request(`${API.BASE_URL}/sales.php?action=get&id=${id}`);
        },
        
        // Record sale
        async create(data) {
            return await API.request(`${API.BASE_URL}/sales.php`, 'POST', data);
        },
        
        // Update sale
        async update(id, data) {
            return await API.request(`${API.BASE_URL}/sales.php?id=${id}`, 'PUT', data);
        },
        
        // Delete sale
        async delete(id) {
            return await API.request(`${API.BASE_URL}/sales.php?id=${id}`, 'DELETE');
        }
    }
};

/**
 * Notification Helper
 */
function showNotification(message, type = 'success', duration = 3000) {
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type}`;
    alertDiv.style.position = 'fixed';
    alertDiv.style.top = '20px';
    alertDiv.style.right = '20px';
    alertDiv.style.zIndex = '9999';
    alertDiv.style.maxWidth = '400px';
    alertDiv.textContent = message;
    
    document.body.appendChild(alertDiv);
    
    setTimeout(() => {
        alertDiv.remove();
    }, duration);
}

/**
 * Loading Spinner
 */
function showLoading(show = true) {
    let loader = document.getElementById('loader');
    if (!loader) {
        loader = document.createElement('div');
        loader.id = 'loader';
        loader.style.cssText = 'position:fixed;top:50%;left:50%;transform:translate(-50%,-50%);background:rgba(0,0,0,0.7);padding:40px;border-radius:8px;color:white;display:flex;flex-direction:column;align-items:center;gap:10px;z-index:9998;';
        loader.innerHTML = '<div style="font-size:32px;">⏳</div><div>Loading...</div>';
        document.body.appendChild(loader);
    }
    loader.style.display = show ? 'flex' : 'none';
}
