<template>
  <div class="min-h-screen bg-white dark:bg-[#06162d] text-slate-700 dark:text-slate-300 font-sans selection:bg-brand-red/30 selection:text-white transition-colors duration-500">

    <div class="fixed inset-0 overflow-hidden pointer-events-none z-0 hidden dark:block">
      <div class="absolute -top-[10%] -left-[10%] w-[40%] h-[40%] bg-brand-red/5 rounded-full blur-[120px] animate-pulse"></div>
      <div class="absolute bottom-[10%] -right-[10%] w-[30%] h-[30%] bg-blue-600/5 rounded-full blur-[120px]"></div>
    </div>

    <Transition name="slide-up">
      <div v-if="needRefresh" class="fixed bottom-6 right-6 z-[100] glass-card p-6 rounded-2xl border border-brand-red/20 shadow-2xl flex flex-col gap-4 max-w-sm">
        <p class="text-sm font-bold text-slate-900 dark:text-white">A new version of CodePulse is available!</p>
        <button @click="updateServiceWorker()" class="bg-brand-red text-white text-[10px] font-black py-2 px-4 rounded-lg uppercase tracking-widest hover:scale-105 transition-all">
          Update Now
        </button>
      </div>
    </Transition>

    <MobileMenu :is-open="isMobileMenuOpen" @close="isMobileMenuOpen = false" />

    <div class="flex flex-col min-h-screen relative z-10">

      <PublicTopbar @toggle-menu="isMobileMenuOpen = !isMobileMenuOpen" />

      <div class="max-w-7xl mx-auto w-full px-4 pt-6 hidden md:block">
        <div class="adsense-top-container w-full h-[100px] bg-slate-100 dark:bg-white/5 rounded-2xl border border-slate-200 dark:border-white/5 flex items-center justify-center overflow-hidden">
          <span class="text-[10px] uppercase tracking-[0.4em] text-slate-400 italic">Advertisement</span>
          </div>
      </div>

      <main class="flex-1 w-full max-w-7xl mx-auto px-4 lg:px-8 py-8">
        <router-view v-slot="{ Component }">
          <transition
            enter-active-class="transition duration-400 ease-out"
            enter-from-class="opacity-0 translate-y-4"
            enter-to-class="opacity-100 translate-y-0"
            leave-active-class="transition duration-200 ease-in"
            leave-from-class="opacity-100"
            leave-to-class="opacity-0 scale-95"
            mode="out-in"
          >
            <component :is="Component" />
          </transition>
        </router-view>
      </main>

      <WebFooter />

    </div>

    <button
      @click="scrollToTop"
      :class="[showScrollTop ? 'translate-y-0 opacity-100' : 'translate-y-20 opacity-0']"
      class="fixed bottom-8 right-8 z-50 w-12 h-12 bg-brand-red text-white rounded-full shadow-2xl shadow-brand-red/40 transition-all duration-300 hover:scale-110 active:scale-95 flex items-center justify-center"
    >
      <i class="fas fa-chevron-up"></i>
    </button>
  </div>
</template>

<script setup>
import { ref, onMounted, watch } from 'vue';
import { useRoute } from 'vue-router';
import { useRegisterSW } from 'virtual:pwa-register/vue';
import MobileMenu from '@/components/Layouts/Web/Partials/MobileMenu.vue'; // Corrected import
import PublicTopbar from '@/components/Layouts/Web/Partials/PublicTopbar.vue';
import WebFooter from '@/components/Layouts/Web/Partials/WebFooter.vue';

const route = useRoute();
const isMobileMenuOpen = ref(false);
const showScrollTop = ref(false);

const { needRefresh, updateServiceWorker } = useRegisterSW();

onMounted(() => {
  window.addEventListener('scroll', () => {
    showScrollTop.value = window.scrollY > 500;
  });
});

// Watch route changes to close mobile menu
watch(() => route.path, () => {
  isMobileMenuOpen.value = false;
  if (window.gtag) {
    window.gtag('event', 'page_view', { page_path: route.path });
  }
});

const scrollToTop = () => {
  window.scrollTo({ top: 0, behavior: 'smooth' });
};
</script>

<style scoped>
.glass-card {
  background: rgba(255, 255, 255, 0.03);
  backdrop-filter: blur(16px);
  -webkit-backdrop-filter: blur(16px);
}

.slide-up-enter-active, .slide-up-leave-active { transition: all 0.5s ease; }
.slide-up-enter-from { transform: translateY(100px); opacity: 0; }
.slide-up-leave-to { transform: translateY(100px); opacity: 0; }
</style>
