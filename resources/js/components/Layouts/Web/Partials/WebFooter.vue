<template>
  <footer class="bg-[#040d1a] pt-20 pb-10 border-t border-white/5 mt-20">
    <div class="max-w-7xl mx-auto px-4 lg:px-8">

      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-12 lg:gap-8 mb-20">

        <div class="lg:col-span-4 space-y-6">
          <router-link to="/" class="flex items-center gap-3">
            <div class="w-10 h-10 bg-brand-red rounded-xl flex items-center justify-center shadow-lg shadow-brand-red/20">
              <i class="fas fa-bolt text-white"></i>
            </div>
            <span class="text-2xl font-black text-white tracking-tighter uppercase">
              Code<span class="text-brand-red">Pulse</span>
            </span>
          </router-link>
          <p class="text-slate-400 text-sm leading-relaxed max-w-sm">
            Africa's leading digital news platform delivering real-time updates on technology, politics, and business. Empowering the continent through information.
          </p>
          <div class="flex gap-4">
            <a v-for="social in socials" :key="social.icon" :href="social.link"
               class="w-10 h-10 rounded-xl bg-white/5 border border-white/5 flex items-center justify-center text-slate-400 hover:bg-brand-red hover:text-white hover:-translate-y-1 transition-all duration-300">
              <i :class="social.icon"></i>
            </a>
          </div>
        </div>

        <div class="lg:col-span-2 space-y-6">
          <h4 class="text-white font-black text-xs uppercase tracking-[0.2em]">Platform</h4>
          <ul class="space-y-4">
            <li v-for="link in platformLinks" :key="link.name">
              <router-link :to="link.path" class="text-slate-400 hover:text-brand-red text-sm font-bold transition-colors">
                {{ link.name }}
              </router-link>
            </li>
          </ul>
        </div>

        <div class="lg:col-span-2 space-y-6">
          <h4 class="text-white font-black text-xs uppercase tracking-[0.2em]">Categories</h4>
          <ul class="space-y-4">
            <li v-for="cat in categories" :key="cat.name">
              <router-link :to="cat.path" class="text-slate-400 hover:text-brand-red text-sm font-bold transition-colors">
                {{ cat.name }}
              </router-link>
            </li>
          </ul>
        </div>

        <div class="lg:col-span-4 space-y-6">
          <h4 class="text-white font-black text-xs uppercase tracking-[0.2em]">Weekly Newsletter</h4>
          <p class="text-slate-400 text-sm">Join 50,000+ subscribers for the weekly pulse.</p>
          <form @submit.prevent="handleSubscribe" class="relative group">
            <input
              type="email"
              placeholder="Enter your email"
              class="w-full bg-white/5 border border-white/10 rounded-2xl py-4 pl-6 pr-16 text-sm text-white focus:ring-2 focus:ring-brand-red focus:bg-white/10 transition-all outline-none"
            >
            <button type="submit" class="absolute right-2 top-2 bottom-2 bg-brand-red text-white px-4 rounded-xl hover:scale-105 transition-transform">
              <i class="fas fa-paper-plane text-xs"></i>
            </button>
          </form>
        </div>

      </div>

      <div class="pt-10 border-t border-white/5 flex flex-col md:flex-row justify-between items-center gap-6">
        <p class="text-slate-500 text-[10px] font-black uppercase tracking-widest">
          © 2026 CodePulse Africa. All rights reserved.
        </p>
        <div class="flex gap-8">
          <a href="#" class="text-slate-500 hover:text-white text-[10px] font-black uppercase tracking-widest transition-colors">Privacy Policy</a>
          <a href="#" class="text-slate-500 hover:text-white text-[10px] font-black uppercase tracking-widest transition-colors">Terms of Service</a>
          <a href="#" class="text-slate-500 hover:text-white text-[10px] font-black uppercase tracking-widest transition-colors">Cookie Policy</a>
        </div>
      </div>

    </div>
  </footer>
</template>

<script setup>
const platformLinks = [
  { name: 'About Us', path: '/about' },
  { name: 'Our Team', path: '/team' },
  { name: 'Advertise', path: '/advertise' },
  { name: 'Contact', path: '/contact' }
];

const categories = [
  { name: 'Technology', path: '/category/tech' },
  { name: 'Politics', path: '/category/politics' },
  { name: 'Business', path: '/category/business' },
  { name: 'Sports', path: '/category/sports' }
];

const socials = [
  { icon: 'fab fa-facebook-f', link: '#' },
  { icon: 'fab fa-twitter', link: '#' },
  { icon: 'fab fa-instagram', link: '#' },
  { icon: 'fab fa-linkedin-in', link: '#' }
];

const handleSubscribe = () => {
  // Logic for newsletter subscription
  alert('Thank you for subscribing!');
};
</script>
