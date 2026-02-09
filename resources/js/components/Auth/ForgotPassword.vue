<template>
  <div class="min-h-screen flex items-center justify-center bg-brand-navy p-6">
    <div class="w-full max-w-md glass-card p-10 rounded-3xl animate-fade-in-up">
      <div class="text-center mb-8">
        <div class="w-16 h-16 bg-brand-red/10 rounded-full flex items-center justify-center mx-auto mb-4">
          <i class="fas fa-key text-brand-red text-2xl"></i>
        </div>
        <h2 class="text-2xl font-bold text-white">Reset Pulse Access</h2>
        <p class="text-slate-400 mt-2 text-sm">Enter your email to receive a recovery link.</p>
      </div>

      <form @submit.prevent="handleForgot" class="space-y-6">
        <div>
          <label class="text-sm font-medium text-slate-300 ml-1">Registered Email</label>
          <input v-model="email" type="email" required placeholder="name@codepulse.africa"
            class="w-full mt-1 px-4 py-3 bg-white/5 border border-white/10 rounded-xl focus:ring-2 focus:ring-brand-red outline-none transition-all text-white">
        </div>

        <button :disabled="loading" type="submit" class="btn-pulse w-full py-4 rounded-xl font-bold text-white">
          {{ loading ? 'Sending Link...' : 'Send Recovery Email' }}
        </button>

        <p class="text-center text-sm text-slate-400">
          Remembered? <router-link to="/login" class="text-white font-bold hover:text-brand-red transition-all">Back to Login</router-link>
        </p>
      </form>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue';
import { useAuthStore } from '@/stores/auth';

const auth = useAuthStore();
const email = ref('');
const loading = ref(false);

const handleForgot = async () => {
  loading.value = true;
  try {
    const { data } = await auth.forgotPassword(email.value);
    window.toast(data.message, 'success');
  } catch (error) {
    window.toast(error.response?.data?.message || 'Email not found', 'error');
  } finally {
    loading.value = false;
  }
};
</script>
