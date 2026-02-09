<template>
  <div class="space-y-12 animate-fade-in pb-20">

    <section class="max-w-7xl mx-auto px-4">
      <div class="w-full h-[90px] md:h-[120px] bg-slate-100 dark:bg-white/5 rounded-2xl border border-slate-200 dark:border-white/5 flex flex-col items-center justify-center overflow-hidden">
        <span class="text-[9px] uppercase tracking-[0.5em] text-slate-400 mb-2">Advertisement</span>
        <ins class="adsbygoogle" style="display:inline-block;width:728px;height:90px" data-ad-client="ca-pub-XXX" data-ad-slot="XXX"></ins>
      </div>
    </section>

    <section class="max-w-7xl mx-auto px-4 lg:px-8">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

        <div class="lg:col-span-8 group relative overflow-hidden rounded-[2.5rem] bg-[#040d1a] h-[500px] lg:h-[650px] shadow-2xl">
          <div class="absolute inset-0 z-10 bg-gradient-to-t from-[#040d1a] via-transparent to-black/20"></div>

          <div v-if="currentSlide === 0" class="absolute inset-0 animate-scale-in">
            <video autoplay muted loop class="w-full h-full object-cover opacity-60">
              <source src="https://vjs.zencdn.net/v/oceans.mp4" type="video/mp4">
            </video>
            <div class="absolute bottom-0 p-8 md:p-12 z-20 space-y-4">
              <span class="bg-brand-red text-white text-[10px] font-black px-4 py-1.5 rounded-full uppercase tracking-widest">Live Report</span>
              <h1 class="text-3xl md:text-5xl font-black text-white leading-tight tracking-tighter">
                Nairobi's Tech Hub: A Deep Dive into the 2026 Innovation Wave
              </h1>
            </div>
          </div>

          <div class="absolute top-1/2 -translate-y-1/2 w-full flex justify-between px-6 z-30 opacity-0 group-hover:opacity-100 transition-opacity">
            <button @click="prevSlide" class="w-12 h-12 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-white hover:bg-brand-red transition-all">
              <i class="fas fa-chevron-left"></i>
            </button>
            <button @click="nextSlide" class="w-12 h-12 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-white hover:bg-brand-red transition-all">
              <i class="fas fa-chevron-right"></i>
            </button>
          </div>
        </div>

        <div class="lg:col-span-4 space-y-6">
          <div class="flex items-center gap-2 mb-2">
            <div class="w-2 h-2 bg-brand-red animate-ping rounded-full"></div>
            <h3 class="text-xs font-black uppercase tracking-[0.2em] text-slate-900 dark:text-white">Trending Now</h3>
          </div>

          <div v-for="i in 3" :key="i" class="flex gap-4 group cursor-pointer border-b border-slate-100 dark:border-white/5 pb-4">
            <div class="w-24 h-24 shrink-0 rounded-2xl overflow-hidden">
              <img :src="`https://picsum.photos/200/200?random=${i}`" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500" />
            </div>
            <div class="flex flex-col justify-center">
              <span class="text-brand-red text-[9px] font-black uppercase mb-1">Business</span>
              <h4 class="text-sm font-bold text-slate-800 dark:text-slate-200 line-clamp-2 group-hover:text-brand-red transition-colors">
                KCB Group announces a 25% profit surge in digital banking.
              </h4>
            </div>
          </div>

          <div class="w-full h-[250px] bg-slate-50 dark:bg-white/5 rounded-2xl border border-dashed border-slate-300 dark:border-white/10 flex items-center justify-center">
            <span class="text-[9px] text-slate-400 uppercase tracking-widest">Mid-Page Ad Zone</span>
          </div>
        </div>
      </div>
    </section>

    <section class="max-w-7xl mx-auto px-4 lg:px-8 bg-slate-50/50 dark:bg-white/[0.02] py-16 rounded-[3rem]">
      <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 mb-12">
        <h2 class="text-3xl font-black text-slate-900 dark:text-white uppercase tracking-tighter">What's <span class="text-brand-red">New</span></h2>

        <nav class="flex flex-wrap gap-2">
          <button v-for="tab in ['Tech', 'Politics', 'Business', 'Sports']" :key="tab"
            class="px-6 py-2.5 rounded-xl text-xs font-black uppercase tracking-widest transition-all"
            :class="activeTab === tab ? 'bg-brand-red text-white' : 'bg-white dark:bg-white/5 text-slate-500 hover:text-brand-red shadow-sm'">
            {{ tab }}
          </button>
        </nav>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
        <article v-for="n in 8" :key="n" class="group">
          <div class="relative h-48 rounded-3xl overflow-hidden mb-4 shadow-lg">
            <img :src="`https://picsum.photos/500/300?random=${n+10}`" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700" />
            <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
          </div>
          <div class="space-y-2">
            <div class="flex items-center gap-2 text-[9px] font-bold text-slate-400 uppercase tracking-tighter">
              <span>2 Hours Ago</span>
              <span class="w-1 h-1 bg-brand-red rounded-full"></span>
              <span>4 min read</span>
            </div>
            <h4 class="text-md font-black text-slate-900 dark:text-white group-hover:text-brand-red transition-colors leading-tight">
              Safaricom partners with Google to expand 5G infrastructure.
            </h4>
          </div>
        </article>
      </div>
    </section>

    <section class="max-w-7xl mx-auto px-4 lg:px-8">
      <div class="bg-[#040d1a] rounded-[3rem] p-8 md:p-12 overflow-hidden relative">
        <div class="absolute top-0 right-0 w-64 h-64 bg-brand-red/10 blur-[100px] rounded-full"></div>

        <div class="flex items-center gap-4 mb-10">
          <div class="w-12 h-12 bg-brand-red rounded-2xl flex items-center justify-center text-white">
            <i class="fas fa-play text-sm"></i>
          </div>
          <h2 class="text-2xl font-black text-white uppercase tracking-tighter">Video <span class="text-brand-red">Pulse</span></h2>
        </div>

        <div class="flex gap-6 overflow-x-auto pb-6 no-scrollbar">
          <div v-for="v in 5" :key="v" class="min-w-[300px] md:min-w-[400px] group cursor-pointer">
            <div class="relative h-56 rounded-[2rem] overflow-hidden mb-4 border border-white/5 shadow-2xl">
              <img :src="`https://picsum.photos/600/400?random=${v+50}`" class="w-full h-full object-cover group-hover:scale-110 transition-all duration-700" />
              <div class="absolute inset-0 flex items-center justify-center">
                <div class="w-14 h-14 rounded-full bg-brand-red/90 text-white flex items-center justify-center scale-90 group-hover:scale-110 transition-transform">
                  <i class="fas fa-play"></i>
                </div>
              </div>
              <div class="absolute bottom-4 right-4 bg-black/60 backdrop-blur-md px-2 py-1 rounded text-[10px] text-white font-bold">
                12:45
              </div>
            </div>
            <h4 class="text-white font-bold group-hover:text-brand-red transition-colors">Inside the African Startup Summit 2026</h4>
          </div>
        </div>
      </div>
    </section>

  </div>
</template>

<script setup>
import { ref } from 'vue';

const activeTab = ref('Tech');
const currentSlide = ref(0);

const nextSlide = () => {
  currentSlide.value = (currentSlide.value + 1) % 3;
};

const prevSlide = () => {
  currentSlide.value = (currentSlide.value - 1 + 3) % 3;
};
</script>

<style scoped>
.no-scrollbar::-webkit-scrollbar { display: none; }
.no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }

@keyframes scale-in {
  from { transform: scale(1.1); opacity: 0; }
  to { transform: scale(1); opacity: 1; }
}
.animate-scale-in { animation: scale-in 1.2s ease-out; }
</style>
