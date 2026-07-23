/**
 * main.js
 * Global scripts for ROOM200 Static Frontend
 * Handles simulated authentication, navigation state, and common UI interactions.
 */

const Auth = {
    // Simulated "Database" of users (in a real app, this is on the server)
    users: [
        { email: 'admin@room200.com', password: 'admin', name: 'Admin User', role: 'admin' },
        { email: 'user@room200.com', password: 'user', name: 'John Doe', role: 'user' }
    ],

    // Key for localStorage
    STORAGE_KEY: 'room200_auth_user',

    /**
     * Attempt to log in with email and password
     */
    login: function (email, password) {
        const user = this.users.find(u => u.email === email && u.password === password);
        if (user) {
            this.setSession(user);
            return { success: true, role: user.role };
        }
        return { success: false, message: 'Invalid email or password.' };
    },

    /**
     * Register a new user (simulated)
     */
    register: function (name, email, password) {
        // basic check if exists
        const exists = this.users.find(u => u.email === email);
        if (exists) {
            return { success: false, message: 'Email already registered.' };
        }

        const newUser = { email, password, name, role: 'user' };
        // In a static local file setup, we can't persist this efficiently across reloads 
        // if we just modify the const 'users' array, but for the session we can.
        this.setSession(newUser);
        return { success: true, role: 'user' };
    },

    /**
     * Save user to localStorage (Simulate Session)
     */
    setSession: function (user) {
        localStorage.setItem(this.STORAGE_KEY, JSON.stringify(user));
    },

    /**
     * Get current logged in user
     */
    getUser: function () {
        const data = localStorage.getItem(this.STORAGE_KEY);
        return data ? JSON.parse(data) : null;
    },

    /**
     * Logout
     */
    logout: function () {
        localStorage.removeItem(this.STORAGE_KEY);
        window.location.href = '../index.html'; // Adjust path if needed, usually absolute relative to root works better but we are in file protocol often
    },

    /**
     * Update Navbar based on Auth state
     */
    updateNavigation: function () {
        const user = this.getUser();
        const navAuthContainer = document.getElementById('nav-auth-container'); // Need to add this ID to HTML

        if (!navAuthContainer) return; // Not found on this page

        if (user) {
            // User is logged in
            let dashboardLink = user.role === 'admin' ? 'admin/dashboard.html' : 'user/profile.html';

            // Fix path relative to current page location if we are in subfolder
            // Simple heuristic: if we are in /admin/ or /user/, path is just filename or ../admin/
            // For simplicity in this static task, we assume standard relative paths from root.
            // If we are in root (index.html), links are 'admin/...'
            // If we are in 'admin/', links are 'dashboard.html'

            const currentPath = window.location.pathname;
            const isInSubfolder = currentPath.includes('/admin/') || currentPath.includes('/user/');

            if (isInSubfolder) {
                // We typically use the specific admin/user navbars for those pages, 
                // so this function might primarily run on public pages.
                // But if used there:
                dashboardLink = user.role === 'admin' ? '../admin/dashboard.html' : '../user/profile.html';
            }

            navAuthContainer.innerHTML = `
                <a href="${dashboardLink}" class="text-sm font-bold uppercase tracking-widest text-black hover:text-red-600 border-b-2 border-transparent hover:border-black transition-all mr-4">
                    ${user.role === 'admin' ? 'DASHBOARD' : 'PROFILE'}
                </a>
                <button onclick="Auth.logout()" class="text-sm font-bold uppercase tracking-widest text-red-600 hover:text-black border-2 border-transparent hover:border-black px-2 py-1 transition-all">
                    LOGOUT
                </button>
            `;
        } else {
            // Guest
            // Check if we need ../ prefix
            const currentPath = window.location.pathname;
            const isInSubfolder = currentPath.includes('/admin/') || currentPath.includes('/user/');
            const prefix = isInSubfolder ? '../' : '';

            navAuthContainer.innerHTML = `
                <a href="${prefix}login.html" class="text-sm font-bold uppercase tracking-widest text-black hover:text-gray-600 border-b-2 border-transparent hover:border-black transition-all">LOGIN</a>
                <a href="${prefix}register.html" class="px-4 py-2 border-2 border-black text-sm font-bold uppercase tracking-widest text-black hover:bg-black hover:text-white transition-all">REGISTER</a>
            `;
        }
    }
};

// Auto-run on load
document.addEventListener('DOMContentLoaded', () => {
    Auth.updateNavigation();

    // Handle Login Form
    const loginForm = document.getElementById('login-form');
    if (loginForm) {
        loginForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;

            const result = Auth.login(email, password);
            if (result.success) {
                // Redirect
                if (result.role === 'admin') {
                    window.location.href = 'admin/dashboard.html';
                } else {
                    window.location.href = 'user/profile.html';
                }
            } else {
                alert(result.message);
            }
        });
    }

    // Handle Register Form
    const registerForm = document.getElementById('register-form');
    if (registerForm) {
        registerForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const name = document.getElementById('name').value;
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;
            const confirm = document.getElementById('password_confirmation').value;

            if (password !== confirm) {
                alert("Passwords do not match!");
                return;
            }

            const result = Auth.register(name, email, password);
            if (result.success) {
                alert("Registration successful! Redirecting...");
                window.location.href = 'user/profile.html';
            } else {
                alert(result.message);
            }
        });
    }
});
