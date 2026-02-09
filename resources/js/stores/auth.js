import { defineStore } from 'pinia';
import api from '../services/api';

export const useAuthStore = defineStore('auth', {
    state: () => ({
        user: null,
        token: localStorage.getItem('token') || null,
        isAuthenticated: !!localStorage.getItem('token'),
        loading: false, // Useful for global loading states
    }),

    actions: {
        /**
         * Core Auth Logic
         */
        async register(data) {
            this.loading = true;
            try {
                const res = await api.post('/auth/register', data);
                // Synchronized with your Controller's return ['token' => ..., 'user' => ...]
                this.setAuth(res.data.token, res.data.user);
                return res.data;
            } finally {
                this.loading = false;
            }
        },

        async login(data) {
            this.loading = true;
            try {
                const res = await api.post('/auth/login', data);
                this.setAuth(res.data.token, res.data.user);
                return res.data;
            } finally {
                this.loading = false;
            }
        },

        async logout() {
            try {
                await api.post('/auth/logout');
            } catch (error) {
                console.error("Logout heartbeat failed on server, clearing locally.");
            } finally {
                this.clearAuth();
            }
        },

        /**
         * Missing specialized methods for your AuthController
         */
        async forgotPassword(email) {
            // Synchronized with ForgotPasswordRequest
            return await api.post('/auth/forgot-password', { email });
        },

        async resetPassword(data) {
            // Synchronized with ResetPasswordRequest
            return await api.post('/auth/reset-password', data);
        },

        async updateProfile(data) {
            const res = await api.put('/auth/profile', data);
            this.user = res.data.user; // Update state with fresh UserResource
            return res.data;
        },

        /**
         * State Persistence Helpers
         */
        setAuth(token, user) {
            this.token = token;
            this.user = user;
            this.isAuthenticated = true;
            localStorage.setItem('token', token);
            // Veteran Tip: Keep the token in the API header immediately
            api.defaults.headers.common['Authorization'] = `Bearer ${token}`;
        },

        clearAuth() {
            this.token = null;
            this.user = null;
            this.isAuthenticated = false;
            localStorage.removeItem('token');
            delete api.defaults.headers.common['Authorization'];
        },

        async fetchUser() {
            if (!this.token) return;
            try {
                const res = await api.get('/auth/user');
                // Laravel Resource logic: res.data.data
                this.user = res.data.data;
                this.isAuthenticated = true;
            } catch (error) {
                this.clearAuth();
                throw error;
            }
        },

        async checkAuth() {
            if (this.token && !this.user) {
                await this.fetchUser();
            }
        },
    },
});
