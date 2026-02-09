import { createRouter, createWebHistory } from 'vue-router';
import { useAuthStore } from '@/stores/auth';

// Layouts
import WebLayout from '../components/Layouts/Web/WebLayout.vue';

// Public Pages
import Home from '../pages/Web/Home.vue';
// import Category from '../pages/Web/Category.vue'; // We will create this next
// import ArticleDetail from '../pages/Web/ArticleDetail.vue';

// Auth & Dashboard
import Login from '../components/Auth/Login.vue';
import Register from '../components/Auth/Register.vue';
import ForgotPassword from '../components/Auth/ForgotPassword.vue';
import ResetPassword from '../components/Auth/ResetPassword.vue';
import Dashboard from '../components/Dashboard.vue';

const routes = [
    // --- PUBLIC WEB ROUTES (The Mpasho/Tuko Side) ---
    {
        path: '/',
        component: WebLayout,
        children: [
            {
                path: '',
                name: 'home',
                component: Home,
            },
            // {
            //     path: 'category/:slug',
            //     name: 'category',
            //     component: () => import('../pages/Web/Category.vue'), // Lazy loaded for speed
            //     props: true
            // },
            // {
            //     path: 'article/:slug',
            //     name: 'article.show',
            //     component: () => import('../pages/Web/ArticleDetail.vue'), // Lazy loaded
            //     props: true
            // },
        ]
    },

    // --- AUTH ROUTES ---
    {
        path: '/login',
        name: 'login',
        component: Login,
        meta: { guest: true }
    },
    {
        path: '/register',
        name: 'register',
        component: Register,
        meta: { guest: true }
    },
    {
        path: '/forgot-password',
        name: 'forgot-password',
        component: ForgotPassword,
        meta: { guest: true }
    },
    {
        path: '/reset-password',
        name: 'reset-password',
        component: ResetPassword,
        meta: { guest: true }
    },

    // --- PROTECTED ADMIN ROUTES ---
    {
        path: '/dashboard',
        name: 'dashboard',
        component: Dashboard,
        meta: { auth: true }
    },

    {
        path: '/dashboard/permissions',
        name: 'permissions.index',
        component: () => import('../pages/Backackend/Permissions/Index.vue'),
        meta: { auth: true }
    },
];

const router = createRouter({
    history: createWebHistory(),
    routes,
    scrollBehavior(to, from, savedPosition) {
        // If there's a saved position (like clicking 'back'), use it, otherwise top
        return savedPosition || { top: 0, behavior: 'smooth' };
    },
});

router.beforeEach(async (to, from, next) => {
    const auth = useAuthStore();

    // 1. Validate session if token exists but user is missing
    if (auth.token && !auth.user) {
        try {
            await auth.fetchUser();
        } catch (error) {
            auth.logout();
            return next('/login');
        }
    }

    // 2. Protect Authenticated Routes
    if (to.meta.auth && !auth.isAuthenticated) {
        if (window.toast) window.toast('Access denied. Please login.', 'error');
        return next('/login');
    }

    // 3. Prevent Logged-in users from seeing Login/Register
    if (to.meta.guest && auth.isAuthenticated) {
        return next('/dashboard');
    }

    next();
});

export default router;
