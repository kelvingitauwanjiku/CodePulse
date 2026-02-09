<template>
  <header class="sticky top-0 z-40 flex items-center justify-between px-4 lg:px-8 py-3 backdrop-blur-xl bg-brand-navy/60 border-b border-white/5">
    <div class="flex items-center gap-6">
      <button @click="$emit('open-menu')" class="lg:hidden p-2 text-slate-400 hover:text-white transition-colors">
        <i class="fas fa-bars-staggered text-xl"></i>
      </button>

      <div class="relative hidden xl:block">
        <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-500 text-xs"></i>
        <input
          type="text"
          placeholder="Search articles or files..."
          class="bg-white/5 border border-white/10 rounded-full pl-9 pr-4 py-1.5 text-xs text-white focus:ring-1 focus:ring-brand-red outline-none w-64 transition-all"
        />
      </div>
    </div>

    <div class="flex items-center gap-2 lg:gap-6">

      <div class="flex items-center gap-1 sm:gap-3 pr-2 sm:pr-6 border-r border-white/10">

        <button class="relative p-2 text-slate-400 hover:text-white group transition-all">
          <i class="fas fa-envelope text-lg"></i>
          <span class="absolute top-1 right-1 flex h-4 w-4 items-center justify-center rounded-full bg-blue-500 text-[9px] font-bold text-white border-2 border-brand-navy">
            5
          </span>
          <div class="hidden group-hover:block absolute top-10 right-0 w-max bg-black/80 text-[10px] px-2 py-1 rounded">New Emails</div>
        </button>

        <button class="relative p-2 text-slate-400 hover:text-white group transition-all">
          <i class="fas fa-comment-dots text-lg"></i>
          <span class="absolute top-1 right-1 flex h-4 w-4 items-center justify-center rounded-full bg-green-500 text-[9px] font-bold text-white border-2 border-brand-navy">
            12
          </span>
          <div class="hidden group-hover:block absolute top-10 right-0 w-max bg-black/80 text-[10px] px-2 py-1 rounded">Team Chat</div>
        </button>

        <button class="relative p-2 text-slate-400 hover:text-white group transition-all">
          <i class="fas fa-bell text-lg"></i>
          <span class="absolute top-1 right-1 flex h-4 w-4">
            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-brand-red opacity-75"></span>
            <span class="relative inline-flex rounded-full h-4 w-4 bg-brand-red text-[9px] font-bold text-white border-2 border-brand-navy items-center justify-center">
              3
            </span>
          </span>
          <div class="hidden group-hover:block absolute top-10 right-0 w-max bg-black/80 text-[10px] px-2 py-1 rounded">Alerts</div>
        </button>

      </div>

      <div class="flex items-center gap-3 pl-2">
        <div class="flex flex-col items-end hidden md:flex">
          <span class="text-sm font-bold text-white leading-none">{{ auth.user?.name }}</span>
          <div class="flex items-center gap-1.5 mt-1">
            <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span>
            <span class="text-[10px] text-slate-500 font-bold uppercase tracking-wider">Editor Mode</span>
          </div>
        </div>

        <div class="relative group">
          <button class="w-10 h-10 rounded-xl bg-gradient-to-tr from-brand-red to-orange-600 p-[1px] shadow-lg shadow-brand-red/10">
            <div class="w-full h-full rounded-[11px] bg-brand-navy flex items-center justify-center">
              <span class="text-white font-black text-sm">{{ auth.user?.name?.charAt(0) }}</span>
            </div>
          </button>

          <div class="absolute right-0 mt-3 w-56 glass-card border-white/10 rounded-2xl p-2 opacity-0 translate-y-4 invisible group-hover:opacity-100 group-hover:translate-y-0 group-hover:visible transition-all duration-300 z-50 shadow-2xl">
            <div class="px-4 py-3 border-b border-white/5 mb-2">
              <p class="text-xs text-slate-500">Connected as</p>
              <p class="text-sm font-bold text-white truncate">{{ auth.user?.email }}</p>
            </div>

            <router-link to="/profile" class="flex items-center gap-3 px-4 py-2.5 text-xs text-slate-300 hover:bg-white/5 hover:text-white rounded-xl transition-all">
              <i class="fas fa-user-edit w-4"></i> My Profile
            </router-link>

            <router-link to="/settings" class="flex items-center gap-3 px-4 py-2.5 text-xs text-slate-300 hover:bg-white/5 hover:text-white rounded-xl transition-all">
              <i class="fas fa-cog w-4"></i> System Settings
            </router-link>

            <div class="my-2 border-t border-white/5"></div>

            <button @click="handleLogout" class="w-full flex items-center gap-3 px-4 py-2.5 text-xs text-brand-red hover:bg-brand-red/10 rounded-xl transition-all font-bold">
              <i class="fas fa-power-off w-4"></i> Terminate Session
            </button>
          </div>
        </div>
      </div>
    </div>
  </header>
</template>

<script setup>
import { useAuthStore } from '@/stores/auth';
import { useRouter } from 'vue-router';

const auth = useAuthStore();
const router = useRouter();
defineEmits(['open-menu']);

const handleLogout = async () => {
    await auth.logout();
    router.push('/login');
};
</script>
