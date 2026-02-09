<template>
  <div class="header-container fixed top-0 w-full z-[100]">
    <div class="bg-brand-red py-1.5 px-4 overflow-hidden hidden md:block">
      <div class="max-w-7xl mx-auto flex items-center gap-4">
        <span class="bg-white text-brand-red text-[10px] font-black px-2 py-0.5 rounded uppercase shrink-0">
          Breaking
        </span>
        <div class="ticker-wrapper overflow-hidden whitespace-nowrap relative w-full">
          <p class="ticker-text inline-block text-white text-sm font-medium animate-marquee">
            • CodePulse Africa: Tech talent in Nairobi reaches new heights in 2026 • New AI regulations implemented across East Africa • Equity Bank announces record digital growth • Safaricom expands 6G trials in Mombasa
          </p>
        </div>
      </div>
    </div>

    <header class="bg-white/80 dark:bg-[#040d1a]/80 backdrop-blur-xl border-b border-slate-200/50 dark:border-white/5 transition-all duration-500">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-20">

          <div class="flex items-center gap-6">
            <button @click="$emit('toggleMenu')"
              class="group flex flex-col gap-1.5 p-3 hover:bg-slate-100 dark:hover:bg-white/5 rounded-2xl transition-all active:scale-90">
              <span class="w-6 h-0.5 bg-slate-800 dark:bg-slate-200 rounded-full group-hover:w-4 transition-all"></span>
              <span class="w-4 h-0.5 bg-brand-red rounded-full"></span>
              <span class="w-6 h-0.5 bg-slate-800 dark:bg-slate-200 rounded-full group-hover:w-5 transition-all"></span>
            </button>

            <router-link to="/" class="flex items-center gap-3 hover:opacity-80 transition-opacity">
              <div class="w-10 h-10 bg-gradient-to-br from-brand-red to-red-700 rounded-xl flex items-center justify-center shadow-lg shadow-red-500/20 rotate-3 group-hover:rotate-0 transition-transform">
                <i class="fas fa-bolt text-white text-lg"></i>
              </div>
              <div class="flex flex-col">
                <span class="text-2xl font-black text-slate-900 dark:text-white uppercase tracking-tighter leading-none">
                  Code<span class="text-brand-red">Pulse</span>
                </span>
                <span class="text-[9px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-widest mt-1">Africa's Tech Pulse</span>
              </div>
            </router-link>
          </div>

          <nav class="hidden lg:flex items-center gap-1">
            <router-link v-for="cat in quickLinks" :key="cat" to="#"
              class="px-4 py-2 text-sm font-bold text-slate-600 dark:text-slate-300 hover:text-brand-red dark:hover:text-white rounded-lg transition-colors">
              {{ cat }}
            </router-link>
          </nav>

          <div class="flex items-center gap-3">
            <button @click="toggleTheme"
              class="relative w-12 h-12 flex items-center justify-center rounded-2xl bg-slate-100 dark:bg-white/5 text-slate-600 dark:text-yellow-400 hover:ring-2 ring-slate-200 dark:ring-white/10 transition-all">
              <i :class="isDark ? 'fas fa-sun text-lg' : 'fas fa-moon text-lg'"></i>
            </button>

            <button class="w-12 h-12 flex items-center justify-center rounded-2xl text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-white/5 transition-colors">
              <i class="fas fa-search text-lg"></i>
            </button>

            <router-link to="/login"
              class="hidden sm:flex items-center gap-2 ml-2 px-6 py-3 bg-slate-900 dark:bg-white text-white dark:text-slate-900 text-sm font-black rounded-2xl hover:bg-brand-red dark:hover:bg-brand-red dark:hover:text-white transition-all shadow-xl shadow-slate-900/10 dark:shadow-none">
              <i class="fas fa-user-circle"></i>
              SIGN IN
            </router-link>
          </div>

        </div>
      </div>
    </header>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';

const isDark = ref(false);
const quickLinks = ['Startups', 'Gadgets', 'Dev Zone', 'AI', 'Economy'];

const toggleTheme = () => {
  isDark.value = !isDark.value;
  document.documentElement.classList.toggle('dark', isDark.value);
  localStorage.theme = isDark.value ? 'dark' : 'light';
};

onMounted(() => {
  const savedTheme = localStorage.theme;
  const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;

  if (savedTheme === 'dark' || (!savedTheme && prefersDark)) {
    isDark.value = true;
    document.documentElement.classList.add('dark');
  }
});
</script>

<style scoped>
@keyframes marquee {
  0% { transform: translateX(100%); }
  100% { transform: translateX(-100%); }
}
.animate-marquee {
  display: inline-block;
  animation: marquee 30s linear infinite;
}
/* Pause on hover for readability */
.ticker-wrapper:hover .animate-marquee {
  animation-play-state: paused;
}
</style>
