<template>
  <Transition name="slide">
    <div v-if="isOpen" class="fixed inset-0 z-[100] flex">
      <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm" @click="$emit('close')"></div>

      <div class="relative w-full max-w-xs bg-white dark:bg-[#06162d] h-full shadow-2xl flex flex-col">
        <div class="p-6 border-b dark:border-white/5 flex justify-between items-center">
          <span class="font-black dark:text-white uppercase">Navigation</span>
          <button @click="$emit('close')" class="text-slate-500"><i class="fas fa-times"></i></button>
        </div>

        <nav class="flex-1 overflow-y-auto p-6 space-y-2">
          <router-link v-for="link in links" :key="link.path" :to="link.path"
            class="flex items-center gap-4 p-4 rounded-2xl text-slate-600 dark:text-slate-400 hover:bg-brand-red/10 hover:text-brand-red transition-all font-bold">
            <i :class="link.icon" class="w-5"></i>
            {{ link.name }}
          </router-link>
        </nav>
      </div>
    </div>
  </Transition>
</template>

<script setup>
defineProps(['isOpen']);
const links = [
  { name: 'Home', path: '/', icon: 'fas fa-home' },
  { name: 'Technology', path: '/category/tech', icon: 'fas fa-laptop-code' },
  { name: 'Politics', path: '/category/politics', icon: 'fas fa-landmark' },
  { name: 'Business', path: '/category/business', icon: 'fas fa-chart-line' },
];
</script>

<style scoped>
.slide-enter-active, .slide-leave-active { transition: transform 0.3s ease; }
.slide-enter-from, .slide-leave-to { transform: translateX(-100%); }
</style>
