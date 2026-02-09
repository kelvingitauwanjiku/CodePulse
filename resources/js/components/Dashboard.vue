<template>
  <div class="min-h-screen bg-[#040d1a] flex overflow-hidden selection:bg-brand-red/30">
    <Sidebar />

    <div class="flex-1 flex flex-col lg:ml-[290px] relative min-h-screen">
      <div class="fixed inset-0 pointer-events-none overflow-hidden opacity-40">
        <div class="absolute top-[-10%] right-[-10%] w-[500px] h-[500px] bg-brand-red/10 blur-[120px] rounded-full animate-pulse-slow"></div>
        <div class="absolute bottom-[-5%] left-[-5%] w-[400px] h-[400px] bg-blue-600/10 blur-[100px] rounded-full"></div>
      </div>

      <Topbar />

      <main class="flex-1 p-4 lg:p-8 space-y-8 relative z-10 overflow-y-auto custom-scrollbar">

        <section class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
          <div class="reveal-content">
            <div class="flex items-center gap-3">
               <div class="h-8 w-[2px] bg-brand-red"></div>
               <h1 class="text-3xl font-black text-white uppercase tracking-tighter italic">
                 Command <span class="text-brand-red">Center</span>
               </h1>
            </div>
            <p class="text-slate-500 text-[10px] font-black uppercase tracking-[0.4em] mt-2 ml-4">
              Intelligence Stream <span class="text-brand-red inline-flex items-center gap-1 ml-2"><span class="w-1 h-1 rounded-full bg-brand-red animate-ping"></span> Live</span>
            </p>
          </div>

          <div class="flex items-center gap-3">
            <div class="glass-card px-4 py-2 rounded-xl flex items-center gap-4 border-white/5">
              <div class="text-right">
                <p class="text-[8px] text-slate-500 font-black uppercase leading-none">Global Server</p>
                <p class="text-[10px] text-green-500 font-bold uppercase">Optimal 14ms</p>
              </div>
              <div class="w-8 h-8 rounded-lg bg-green-500/10 flex items-center justify-center">
                 <i class="fas fa-microchip text-green-500 text-xs"></i>
              </div>
            </div>
            <button class="btn-pulse px-6 py-3 rounded-2xl text-[10px] font-black uppercase tracking-widest">
              <i class="fas fa-bolt mr-2"></i> Deploy News
            </button>
          </div>
        </section>

        <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-6">
          <div
            v-for="(card, index) in stats"
            :key="card.label"
            class="glass-card group rounded-[2rem] p-6 border border-white/5 relative overflow-hidden transition-all duration-500 hover:-translate-y-2"
            :style="{ transitionDelay: `${index * 100}ms` }"
          >
            <div :class="['absolute -right-4 -top-4 w-20 h-20 blur-3xl opacity-0 group-hover:opacity-40 transition-opacity duration-700', card.glow]"></div>

            <div class="relative z-10">
              <div class="flex items-center justify-between">
                <div :class="['w-12 h-12 rounded-2xl flex items-center justify-center shadow-2xl transition-transform group-hover:rotate-12', card.bg]">
                  <i :class="[card.icon, 'text-white']"></i>
                </div>
                <div class="text-right">
                   <p :class="['text-[10px] font-black uppercase tracking-tighter', card.trendColor]">{{ card.trend }}</p>
                   <div class="h-[1px] w-8 bg-white/10 ml-auto mt-1"></div>
                </div>
              </div>

              <div class="mt-8">
                <h3 class="text-3xl font-black text-white tracking-tighter group-hover:text-brand-red transition-colors">
                  {{ card.value }}
                </h3>
                <p class="text-slate-500 text-[9px] font-black uppercase tracking-[0.2em] mt-1">
                  {{ card.label }}
                </p>
              </div>
            </div>
          </div>
        </section>

        <section class="grid grid-cols-1 xl:grid-cols-3 gap-6">

          <div class="xl:col-span-2 glass-card rounded-[2.5rem] p-8 border border-white/5 relative group">
            <div class="flex items-center justify-between mb-8">
              <h3 class="text-xs font-black text-white uppercase tracking-widest flex items-center gap-3">
                <span class="w-2 h-2 rounded-full bg-brand-red animate-pulse"></span>
                Traffic Engine Velocity
              </h3>
              <select class="bg-white/5 border-none text-[10px] text-slate-400 font-bold uppercase rounded-lg px-3 focus:ring-0">
                <option>Last 24 Hours</option>
                <option>Last 7 Days</option>
              </select>
            </div>

            <div class="relative h-48 w-full">
              <div class="absolute inset-0 flex flex-col justify-between opacity-10">
                <div v-for="i in 4" :key="i" class="w-full h-[1px] bg-white"></div>
              </div>

              <svg viewBox="0 0 500 160" class="w-full h-full drop-shadow-[0_0_15px_rgba(227,27,35,0.3)]">
                <defs>
                  <linearGradient id="chartGrad" x1="0" y1="0" x2="0" y2="1">
                    <stop offset="0%" stop-color="#e31b23" stop-opacity="0.3" />
                    <stop offset="100%" stop-color="#e31b23" stop-opacity="0" />
                  </linearGradient>
                </defs>
                <path
                  d="M0,120 Q50,90 100,100 T200,70 T300,55 T400,45 T500,30 V160 H0 Z"
                  fill="url(#chartGrad)"
                  class="animate-draw"
                />
                <path
                  d="M0,120 Q50,90 100,100 T200,70 T300,55 T400,45 T500,30"
                  fill="none"
                  stroke="#e31b23"
                  stroke-width="3"
                  class="heartbeat-path"
                />
              </svg>
            </div>
          </div>

          <div class="glass-card rounded-[2.5rem] p-8 border border-white/5">
            <h3 class="text-xs font-black text-white uppercase tracking-widest mb-8">Media Distribution</h3>
            <div class="space-y-6">
              <div v-for="item in distribution" :key="item.label" class="space-y-2 group">
                <div class="flex justify-between text-[10px] font-black uppercase">
                  <span class="text-slate-400 group-hover:text-white transition-colors">{{ item.label }}</span>
                  <span class="text-white">{{ item.percent }}%</span>
                </div>
                <div class="h-1.5 w-full bg-white/5 rounded-full overflow-hidden">
                  <div
                    class="h-full rounded-full transition-all duration-1000 group-hover:brightness-125"
                    :class="item.color"
                    :style="{ width: item.percent + '%' }"
                  ></div>
                </div>
              </div>
            </div>
            <div class="mt-10 p-4 rounded-2xl bg-brand-red/5 border border-brand-red/10">
               <p class="text-[9px] text-brand-red font-black uppercase tracking-widest text-center">Engine Performance: Elite</p>
            </div>
          </div>
        </section>

        <section class="grid grid-cols-1 xl:grid-cols-3 gap-6">
          <div class="xl:col-span-2 glass-card rounded-[2.5rem] p-8 border border-white/5">
            <h3 class="text-xs font-black text-white uppercase tracking-widest mb-6">Live Intelligence Stream</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div
                v-for="item in activity"
                :key="item.title"
                class="flex items-center gap-4 p-4 rounded-2xl bg-white/[0.03] border border-white/5 hover:bg-white/[0.06] transition-all group cursor-pointer"
              >
                <div class="w-10 h-10 rounded-xl bg-brand-navy flex items-center justify-center border border-white/10 group-hover:border-brand-red transition-colors">
                  <i :class="[item.icon, 'text-xs transition-colors', item.color]"></i>
                </div>
                <div class="flex-1 min-w-0">
                  <p class="text-xs text-white font-black truncate uppercase">{{ item.title }}</p>
                  <p class="text-[9px] text-slate-500 font-bold uppercase mt-1">{{ item.meta }}</p>
                </div>
                <span class="text-[8px] text-slate-600 font-black">{{ item.time }}</span>
              </div>
            </div>
          </div>

          <div class="glass-card rounded-[2.5rem] p-8 border border-white/5">
            <h3 class="text-xs font-black text-white uppercase tracking-widest mb-6">System Nodes</h3>
            <div class="space-y-3">
              <div v-for="sys in systems" :key="sys.name"
                   class="flex items-center justify-between p-3 rounded-xl bg-white/[0.02] border border-white/5 group hover:border-white/20 transition-all">
                <div class="flex items-center gap-3">
                  <span class="w-1 h-1 rounded-full bg-green-500 animate-pulse"></span>
                  <span class="text-[10px] font-black text-slate-400 uppercase group-hover:text-white">{{ sys.name }}</span>
                </div>
                <span :class="['text-[8px] font-black px-2 py-0.5 rounded uppercase', sys.badge]">{{ sys.status }}</span>
              </div>
            </div>
          </div>
        </section>

      </main>

      <Footer />
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import Sidebar from './Layouts/Sidebar.vue'
import Topbar from './Layouts/Topbar.vue'
import Footer from './Layouts/Footer.vue'

const stats = [
  { label: 'Published Stories', value: '1,284', icon: 'fas fa-feather-alt', bg: 'bg-brand-red/20', glow: 'bg-brand-red', trend: '+12.5%', trendColor: 'text-green-500' },
  { label: 'Active Editors', value: '37', icon: 'fas fa-user-edit', bg: 'bg-blue-600/20', glow: 'bg-blue-600', trend: 'STABLE', trendColor: 'text-blue-400' },
  { label: 'Video Pulse', value: '214', icon: 'fas fa-video', bg: 'bg-purple-600/20', glow: 'bg-purple-600', trend: '+4.2%', trendColor: 'text-green-500' },
  { label: 'Concurrent User', value: '8.9K', icon: 'fas fa-bolt', bg: 'bg-orange-600/20', glow: 'bg-orange-600', trend: 'PEAK', trendColor: 'text-brand-red' }
]

const distribution = [
  { label: 'News Articles', percent: 45, color: 'bg-brand-red' },
  { label: 'Video Content', percent: 30, color: 'bg-blue-500' },
  { label: 'Social Sync', percent: 25, color: 'bg-purple-500' }
]

const activity = [
  { title: 'Market Crash Report', meta: 'Business Desk', time: '2m', icon: 'fas fa-newspaper', color: 'text-brand-red' },
  { title: 'Tech Pulse Vlog', meta: 'Video Production', time: '15m', icon: 'fas fa-video', color: 'text-purple-400' },
  { title: 'System Security Patch', meta: 'Cyber Unit', time: '28m', icon: 'fas fa-shield-alt', color: 'text-blue-400' },
  { title: 'New Editor Onboard', meta: 'Human Resources', time: '1h', icon: 'fas fa-user-plus', color: 'text-green-400' }
]

const systems = [
  { name: 'Core Engine', status: 'Optimal', badge: 'bg-green-500/10 text-green-500' },
  { name: 'Database Sync', status: 'Syncing', badge: 'bg-blue-500/10 text-blue-500' },
  { name: 'Edge CDN', status: 'Stable', badge: 'bg-purple-500/10 text-purple-500' },
  { name: 'Ad Server', status: 'High Load', badge: 'bg-brand-red/10 text-brand-red' }
]
</script>

<style scoped>
.animate-draw {
  stroke-dasharray: 1000;
  stroke-dashoffset: 1000;
  animation: draw 3s ease-in-out forwards;
}

@keyframes draw {
  to { stroke-dashoffset: 0; }
}

.animate-pulse-slow {
  animation: pulse 6s cubic-bezier(0.4, 0, 0.6, 1) infinite;
}

@keyframes pulse {
  0%, 100% { opacity: 0.1; transform: scale(1); }
  50% { opacity: 0.3; transform: scale(1.1); }
}

/* Custom Scrollbar */
.custom-scrollbar::-webkit-scrollbar {
  width: 4px;
}
.custom-scrollbar::-webkit-scrollbar-thumb {
  background: rgba(255, 255, 255, 0.1);
  border-radius: 10px;
}
</style>
