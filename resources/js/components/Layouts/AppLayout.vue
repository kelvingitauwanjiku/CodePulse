<template>
  <div class="min-h-screen bg-[#040d1a] selection:bg-brand-red/30">
    <div class="fixed inset-0 overflow-hidden pointer-events-none">
      <div class="absolute -top-[10%] -left-[10%] w-[40%] h-[40%] bg-brand-red/5 rounded-full blur-[120px] animate-pulse"></div>
      <div class="absolute top-[20%] -right-[10%] w-[30%] h-[30%] bg-blue-600/5 rounded-full blur-[120px]"></div>
    </div>

    <Sidebar :is-mobile-open="isMobileOpen" @close="isMobileOpen = false" />

    <div class="flex flex-col min-h-screen transition-all duration-500 lg:ml-[280px]">
      <Topbar @open-menu="isMobileOpen = true" />

      <main class="flex-1 px-4 lg:px-8 pb-8">
        <router-view v-slot="{ Component }">
          <transition
            enter-active-class="transition duration-300 ease-out"
            enter-from-class="transform translate-y-4 opacity-0"
            enter-to-class="transform translate-y-0 opacity-100"
            leave-active-class="transition duration-200 ease-in"
            leave-from-class="transform opacity-100"
            leave-to-class="transform opacity-0"
            mode="out-in"
          >
            <component :is="Component" />
          </transition>
        </router-view>
      </main>

      <Footer />
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue';
import Sidebar from './Sidebar.vue';
import Topbar from './Topbar.vue';
import Footer from './Footer.vue';

const isMobileOpen = ref(false);
</script>
