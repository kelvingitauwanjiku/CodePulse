<template>
  <Transition name="modal-fade">
    <div v-if="show" class="fixed inset-0 z-[100] flex items-center justify-center p-4">
      <div class="absolute inset-0 bg-[#040d1a]/80 backdrop-blur-sm" @click="$emit('close')"></div>

      <div class="glass-card w-full max-w-lg rounded-[2.5rem] border border-white/10 relative overflow-hidden shadow-2xl reveal-content">

        <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-transparent via-brand-red to-transparent"></div>

        <div class="p-8">
          <div class="flex justify-between items-start mb-8">
            <div>
              <h2 class="text-xl font-black text-white uppercase tracking-tighter italic">
                {{ permission ? 'Reconfigure' : 'Initialize' }} <span class="text-brand-red">Node</span>
              </h2>
              <p class="text-[9px] text-slate-500 font-black uppercase tracking-[0.3em] mt-1">
                Security Protocol 0.{{ permission ? '2' : '1' }}
              </p>
            </div>
            <button @click="$emit('close')" class="w-8 h-8 rounded-full flex items-center justify-center bg-white/5 text-slate-400 hover:text-white transition-colors">
              <i class="fas fa-times"></i>
            </button>
          </div>

          <form @submit.prevent="submitForm" class="space-y-6">
            <div class="space-y-2">
              <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Node Identifier</label>
              <div class="relative group">
                <div class="absolute inset-y-0 left-4 flex items-center pointer-events-none">
                  <i class="fas fa-fingerprint text-brand-red text-xs group-focus-within:animate-pulse"></i>
                </div>
                <input
                  v-model="form.name"
                  type="text"
                  placeholder="e.g., users.create"
                  class="w-full bg-black/40 border border-white/5 rounded-2xl py-4 pl-12 pr-4 text-sm font-bold text-white placeholder:text-slate-700 focus:border-brand-red/50 focus:ring-0 transition-all"
                  required
                />
              </div>
              <p class="text-[8px] text-slate-600 font-bold uppercase ml-1 italic">Format: category.action (e.g., posts.delete)</p>
            </div>

            <div class="p-4 rounded-2xl bg-brand-red/5 border border-brand-red/10 flex items-start gap-4">
              <div class="w-8 h-8 rounded-lg bg-brand-red/20 flex items-center justify-center flex-shrink-0">
                <i class="fas fa-shield-alt text-brand-red text-xs"></i>
              </div>
              <div class="flex-1">
                <p class="text-[10px] text-white font-black uppercase tracking-tight">Access Propagation</p>
                <p class="text-[9px] text-brand-red/70 font-bold leading-tight mt-1 uppercase">
                  This node will be immediately available for role assignment across the Intelligence Stream.
                </p>
              </div>
            </div>

            <div class="flex flex-col sm:flex-row gap-3 pt-4">
              <button
                type="button"
                @click="$emit('close')"
                class="flex-1 px-6 py-4 rounded-2xl text-[10px] font-black uppercase tracking-widest text-slate-400 bg-white/5 hover:bg-white/10 transition-all"
              >
                Abort
              </button>
              <button
                type="submit"
                :disabled="loading"
                class="flex-[2] btn-pulse px-6 py-4 rounded-2xl text-[10px] font-black uppercase tracking-widest flex items-center justify-center gap-2"
              >
                <i v-if="loading" class="fas fa-spinner animate-spin"></i>
                <i v-else class="fas fa-bolt"></i>
                {{ permission ? 'Update Registry' : 'Deploy Node' }}
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </Transition>
</template>

<script setup>
import { ref, watch, reactive } from 'vue';
import axios from '@/services/api';

const props = defineProps({
  show: Boolean,
  permission: Object
});

const emit = defineEmits(['close', 'saved']);
const loading = ref(false);

const form = reactive({
  name: ''
});

// Sync form with permission data when editing
watch(() => props.permission, (newVal) => {
  if (newVal) {
    form.name = newVal.name;
  } else {
    form.name = '';
  }
}, { immediate: true });

const submitForm = async () => {
  loading.value = true;
  try {
    if (props.permission) {
      await axios.put(`/auth/permissions/${props.permission.id}`, form);
      window.toast('Node Reconfigured Successfully', 'success');
    } else {
      await axios.post('/auth/permissions', form);
      window.toast('New Node Deployed to Registry', 'success');
    }
    emit('saved');
    emit('close');
  } catch (err) {
    const msg = err.response?.data?.message || 'Protocol Error';
    window.toast(msg, 'error');
  } finally {
    loading.value = false;
  }
};
</script>

<style scoped>
.modal-fade-enter-active,
.modal-fade-leave-active {
  transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
}

.modal-fade-enter-from,
.modal-fade-leave-to {
  opacity: 0;
  transform: scale(0.95) translateY(10px);
}

/* Redefining glass here for modal isolation */
.glass-card {
  background: rgba(6, 22, 45, 0.95);
  backdrop-filter: blur(24px);
}

/* Pulsing red border effect for the input when active */
input:focus {
  box-shadow: 0 0 15px rgba(227, 27, 35, 0.2);
}
</style>
