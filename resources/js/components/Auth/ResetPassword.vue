<template>
  <div class="min-h-screen flex items-center justify-center bg-brand-navy p-6">
    <div class="w-full max-w-md glass-card p-10 rounded-3xl animate-fade-in-up">
      <div class="text-center mb-8">
        <div class="w-16 h-16 bg-brand-red/10 rounded-full flex items-center justify-center mx-auto mb-4">
          <i class="fas fa-shield-alt text-brand-red text-2xl"></i>
        </div>
        <h2 class="text-2xl font-bold text-white">New Pulse Credentials</h2>
        <p class="text-slate-400 mt-2 text-sm">Secure your account with a strong new password.</p>
      </div>

      <form @submit.prevent="handleReset" class="space-y-5">
        <div>
          <label class="text-sm font-medium text-slate-300 ml-1">New Password</label>
          <div class="relative">
            <input v-model="form.password" :type="showPass ? 'text' : 'password'" required placeholder="••••••••"
              class="w-full mt-1 px-4 py-3 bg-white/5 border border-white/10 rounded-xl focus:ring-2 focus:ring-brand-red outline-none transition-all text-white">
            <button type="button" @click="showPass = !showPass" class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 hover:text-white transition-colors">
              <i :class="['fas', showPass ? 'fa-eye-slash' : 'fa-eye']"></i>
            </button>
          </div>
        </div>

        <div>
          <label class="text-sm font-medium text-slate-300 ml-1">Confirm New Password</label>
          <input v-model="form.password_confirmation" type="password" required placeholder="••••••••"
            class="w-full mt-1 px-4 py-3 bg-white/5 border border-white/10 rounded-xl focus:ring-2 focus:ring-brand-red outline-none transition-all text-white">
        </div>

        <button :disabled="loading" type="submit" class="btn-pulse w-full py-4 rounded-xl font-bold text-white flex items-center justify-center gap-2">
          <svg v-if="loading" class="animate-spin h-5 w-5 text-white" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
          </svg>
          <span>{{ loading ? 'Updating Pulse...' : 'Reset Password' }}</span>
        </button>
      </form>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive, onMounted } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { useAuthStore } from '@/stores/auth';

const route = useRoute();
const router = useRouter();
const auth = useAuthStore();
const loading = ref(false);
const showPass = ref(false);

const form = reactive({
    token: '',
    email: '',
    password: '',
    password_confirmation: ''
});

onMounted(() => {
    // Automatically capture parameters from the Laravel-generated link
    form.token = route.query.token;
    form.email = route.query.email;

    if (!form.token || !form.email) {
        window.toast('Invalid or expired reset link.', 'error');
        router.push('/login');
    }
});

const handleReset = async () => {
    loading.value = true;
    try {
        const { data } = await auth.resetPassword(form);
        window.toast(data.message || 'Password updated successfully!', 'success');
        router.push('/login');
    } catch (error) {
        window.toast(error.response?.data?.message || 'Failed to reset password.', 'error');
    } finally {
        loading.value = false;
    }
};
</script>
