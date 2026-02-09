import axios from 'axios';

const api = axios.create({
    baseURL: import.meta.env.VITE_API_URL || 'http://localhost:8000/api',
    withCredentials: true, // Crucial for Sanctum cookies/CSRF
    headers: {
        'Accept': 'application/json',
        'Content-Type': 'application/json',
    },
});

/**
 * Request Interceptor: Attach Token
 * Every "pulse" sent to the server needs the latest auth token.
 */
api.interceptors.request.use(config => {
    const token = localStorage.getItem('token');
    if (token) {
        config.headers.Authorization = `Bearer ${token}`;
    }
    return config;
}, error => {
    return Promise.reject(error);
});

/**
 * Response Interceptor: Handle Session Expiry
 * If the server says "Unauthorized" (401), we kill the pulse and send them to login.
 */
api.interceptors.response.use(
    (response) => response,
    (error) => {
        // Handle 401 (Unauthenticated) or 419 (CSRF Token Mismatch)
        if (error.response && [401, 419].includes(error.response.status)) {
            localStorage.removeItem('token');
            localStorage.removeItem('user');

            // Only redirect if we aren't already on the login page
            if (!window.location.pathname.includes('/login')) {
                window.location.href = '/login';
            }
        }
        return Promise.reject(error);
    }
);

export default api;
