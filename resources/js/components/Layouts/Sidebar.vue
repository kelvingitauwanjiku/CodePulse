<template>
  <aside
    class="fixed inset-y-0 left-0 z-50 w-[290px] bg-[#040d1a] border-r border-white/5 transform transition-all duration-300 lg:translate-x-0"
    :class="[isMobileOpen ? 'translate-x-0 shadow-2xl' : '-translate-x-full']"
  >
    <div class="flex flex-col h-full">

      <div class="p-6">
        <div class="flex items-center gap-3 mb-6">
          <div class="w-10 h-10 bg-brand-red rounded-xl flex items-center justify-center shadow-lg shadow-brand-red/40">
            <i class="fas fa-bolt text-white animate-pulse"></i>
          </div>
          <div>
            <h1 class="text-lg font-black text-white tracking-tighter uppercase leading-none">Code<span class="text-brand-red">Pulse</span></h1>
            <p class="text-[8px] text-brand-red font-bold tracking-[0.4em] uppercase">Control v2.0</p>
          </div>
        </div>
      </div>

      <div class="flex-1 px-4 space-y-7 overflow-y-auto custom-scrollbar pb-10">

        <div v-for="group in commandGroups" :key="group.title">
          <h4 class="text-[9px] font-black text-slate-500 uppercase tracking-[0.3em] px-4 mb-3 flex items-center justify-between">
            {{ group.title }}
            <span class="w-8 h-px bg-white/5"></span>
          </h4>
          <div class="space-y-1">
            <router-link v-for="link in group.links" :key="link.name" :to="link.path"
              class="flex items-center gap-3 px-4 py-2.5 rounded-xl transition-all group relative border border-transparent"
              :class="[$route.path === link.path ? 'bg-white/5 border-white/5 text-white shadow-xl' : 'text-slate-400 hover:text-white hover:bg-white/5']"
            >
              <div :class="['w-8 h-8 rounded-lg flex items-center justify-center bg-white/5 group-hover:bg-brand-red transition-colors', $route.path === link.path ? 'bg-brand-red' : '']">
                <i :class="[link.icon, 'text-xs', $route.path === link.path ? 'text-white' : 'group-hover:text-white']"></i>
              </div>
              <span class="text-sm font-bold tracking-tight">{{ link.name }}</span>
              <span v-if="link.badge" class="ml-auto text-[8px] px-2 py-0.5 rounded-md bg-white/10 text-slate-300 font-black">{{ link.badge }}</span>
            </router-link>
          </div>
        </div>

        <div class="px-4">
          <h4 class="text-[9px] font-black text-slate-500 uppercase tracking-[0.3em] mb-4">Live Connect</h4>
          <div class="p-4 rounded-2xl bg-gradient-to-br from-white/5 to-transparent border border-white/5 space-y-4">
            <div class="flex items-center justify-between text-[10px] font-bold">
              <span class="text-blue-400"><i class="fab fa-twitter mr-2"></i>Twitter Feed</span>
              <span class="text-green-500">Live</span>
            </div>
            <div class="flex items-center justify-between text-[10px] font-bold">
              <span class="text-pink-500"><i class="fab fa-instagram mr-2"></i>Insta Stories</span>
              <span class="text-slate-500">Syncing</span>
            </div>
          </div>
        </div>

      </div>

      <div class="p-4 bg-black/40 border-t border-white/5">
        <div class="bg-white/5 rounded-2xl p-3 flex items-center gap-3 border border-white/5">
          <img src="https://ui-avatars.com/api/?name=Admin" class="w-10 h-10 rounded-xl" />
          <div class="flex flex-col flex-1">
            <span class="text-xs font-black text-white">System Admin</span>
            <div class="flex items-center gap-2">
               <span class="w-1.5 h-1.5 rounded-full bg-green-500 animate-pulse"></span>
               <span class="text-[9px] text-slate-500 uppercase font-bold">Online</span>
            </div>
          </div>
          <button class="text-slate-500 hover:text-brand-red transition-colors"><i class="fas fa-cog"></i></button>
        </div>
      </div>

    </div>
  </aside>
</template>

<script setup>
const commandGroups = [
  {
    title: 'Content Engine',
    links: [
      { name: 'News Stories', path: '/posts', icon: 'fas fa-feather-alt' },
      { name: 'Video Pulse (Vlogs)', path: '/vlogs', icon: 'fas fa-video', badge: 'LIVE' },
      { name: 'Media Library', path: '/media', icon: 'fas fa-folder-open' },
      { name: 'Global Tags', path: '/tags', icon: 'fas fa-hashtag' },
    ]
  },
  {
    title: 'Website Architect',
    links: [
      { name: 'Navigation Menus', path: '/menus', icon: 'fas fa-stream' },
      { name: 'Slider Banners', path: '/sliders', icon: 'fas fa-layer-group' },
      { name: 'Ad Placements', path: '/ads', icon: 'fas fa-dollar-sign' },
      { name: 'Social Feeds', path: '/social-sync', icon: 'fas fa-share-alt' },
    ]
  },
  {
    title: 'Pulse Systems',
    links: [
      { name: 'PWA Settings', path: '/pwa', icon: 'fas fa-mobile-alt' },
      { name: 'SEO & Analytics', path: '/seo', icon: 'fas fa-chart-bar' },
      { name: 'User Access', path: '/users', icon: 'fas fa-user-lock' },
    ]
  }
];
</script>
