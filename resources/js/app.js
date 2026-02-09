import './bootstrap';
import '../css/app.css';

import { createApp } from 'vue';
import { createPinia } from 'pinia';
import router from './router/index.js';
import App from './App.vue';
import { useAuthStore } from './stores/auth';

// 1. Create the Vue Instance
const app = createApp(App);

// 2. Initialize Pinia first (Mandatory for Store-Router dependency)
const pinia = createPinia();
app.use(pinia);

// 3. Optional: Sync Auth State before mounting
// This prevents a "flash" of the login page if the user is already authenticated
const authStore = useAuthStore();
authStore.checkAuth().finally(() => {
    // 4. Attach Router and Mount once auth status is known
    app.use(router);
    app.mount('#app');
});
