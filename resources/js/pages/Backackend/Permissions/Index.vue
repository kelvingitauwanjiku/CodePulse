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
        <section class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6 reveal-content">
          <div>
            <div class="flex items-center gap-3">
              <div class="h-8 w-[2px] bg-brand-red"></div>
              <h1 class="text-3xl font-black text-white uppercase tracking-tighter italic">
                Permissions <span class="text-brand-red">Registry</span>
              </h1>
            </div>
            <p class="text-slate-500 text-[10px] font-black uppercase tracking-[0.4em] mt-2 ml-4">
              Intelligence Stream <span class="text-brand-red inline-flex items-center gap-1 ml-2">
                <span class="w-1 h-1 rounded-full bg-brand-red animate-ping"></span> Live
              </span>
            </p>
          </div>

          <div class="flex items-center gap-3">
            <button @click="openModal()" class="btn-pulse px-6 py-3 rounded-2xl text-[10px] font-black uppercase tracking-widest bg-brand-red text-white">
              <i class="fas fa-plus mr-2"></i> Add Node
            </button>
          </div>
        </section>

        <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-6">
          <div v-for="(kpi, index) in kpis" :key="kpi.label"
               class="glass-card group rounded-[2rem] p-6 border border-white/5 relative overflow-hidden transition-all duration-500 hover:-translate-y-2">
            <div :class="['absolute -right-4 -top-4 w-20 h-20 blur-3xl opacity-0 group-hover:opacity-40', kpi.glow]"></div>
            <div class="relative z-10">
              <div class="flex items-center justify-between">
                <div :class="['w-12 h-12 rounded-2xl flex items-center justify-center shadow-2xl transition-transform group-hover:rotate-12', kpi.bg]">
                  <i :class="[kpi.icon, 'text-white']"></i>
                </div>
                <div class="text-right">
                  <p :class="['text-[10px] font-black uppercase tracking-tighter', kpi.trendColor]">{{ kpi.trend }}</p>
                </div>
              </div>
              <div class="mt-8">
                <h3 class="text-3xl font-black text-white tracking-tighter group-hover:text-brand-red transition-colors">{{ kpi.value }}</h3>
                <p class="text-slate-500 text-[9px] font-black uppercase tracking-[0.2em] mt-1">{{ kpi.label }}</p>
              </div>
            </div>
          </div>
        </section>

        <section class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mt-6">
          <div class="relative flex-1 group">
            <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-slate-500 group-focus-within:text-brand-red transition-colors"></i>
            <input v-model="search" type="text" placeholder="Search Security Nodes..."
                   class="glass-card w-full pl-12 pr-4 py-4 rounded-2xl border border-white/10 bg-white/5 text-white placeholder:text-slate-600 focus:ring-2 focus:ring-brand-red outline-none transition-all font-bold uppercase text-xs" />
          </div>
        </section>

        <section class="glass-card p-6 rounded-3xl border border-white/5 overflow-hidden mt-6">
          <div class="overflow-x-auto">
            <table class="table-auto w-full text-white">
              <thead class="text-[10px] text-slate-500 uppercase tracking-[0.2em] border-b border-white/5">
                <tr>
                  <th class="pb-4 text-left px-4" width="40">
                    <input type="checkbox" @change="toggleAll" v-model="allSelected" class="accent-brand-red cursor-pointer">
                  </th>
                  <th class="pb-4 text-left">Security Node</th>
                  <th class="pb-4 text-left">Roles Assigned</th>
                  <th class="pb-4 text-left">Guard</th>
                  <th class="pb-4 text-right px-4">Registry Actions</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-white/[0.03]">
                <tr v-for="perm in filteredPermissions" :key="perm.id" class="group hover:bg-white/[0.02] transition-colors">
                  <td class="py-5 px-4">
                    <input type="checkbox" v-model="selected" :value="perm.id" class="accent-brand-red cursor-pointer">
                  </td>
                  <td class="py-5">
                    <div class="flex flex-col">
                      <span class="font-black text-white uppercase tracking-tight group-hover:text-brand-red transition-colors">{{ perm.name }}</span>
                      <span class="text-[9px] text-slate-500 font-bold uppercase tracking-widest mt-0.5">ID: #{{ perm.id }}</span>
                    </div>
                  </td>
                  <td class="py-5">
                    <div class="flex flex-wrap gap-1">
                      <span v-for="role in perm.roles" :key="role.id"
                            class="px-2 py-0.5 rounded-md text-[9px] font-black bg-blue-600/10 text-blue-400 border border-blue-600/20 uppercase tracking-tighter">
                        {{ role.name }}
                      </span>
                      <span v-if="!perm.roles || perm.roles.length === 0" class="text-[10px] text-slate-600 italic font-bold">Unassigned</span>
                    </div>
                  </td>
                  <td class="py-5">
                    <span class="text-[10px] font-black text-slate-400 uppercase bg-white/5 px-2 py-1 rounded-lg border border-white/5">{{ perm.guard_name }}</span>
                  </td>
                  <td class="py-5 px-4">
                    <div class="flex gap-2 justify-end">
                      <button @click="openModal(perm)" class="w-8 h-8 rounded-xl bg-blue-500/10 border border-blue-500/20 flex items-center justify-center text-blue-400 hover:bg-blue-500 hover:text-white transition-all">
                        <i class="fas fa-edit text-xs"></i>
                      </button>
                      <button @click="deletePermission(perm.id)" class="w-8 h-8 rounded-xl bg-brand-red/10 border border-brand-red/20 flex items-center justify-center text-brand-red hover:bg-brand-red hover:text-white transition-all">
                        <i class="fas fa-trash text-xs"></i>
                      </button>
                    </div>
                  </td>
                </tr>
                <tr v-if="filteredPermissions.length === 0">
                  <td colspan="5" class="py-20 text-center">
                    <i class="fas fa-database text-4xl text-slate-800 mb-4"></i>
                    <p class="text-slate-500 text-[10px] font-black uppercase tracking-widest">No Intelligence Nodes Found In Registry</p>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>

          <div v-if="selected.length > 0" class="mt-6 p-4 rounded-2xl bg-brand-red/5 border border-brand-red/20 flex justify-between items-center animate__animated animate__slideInUp">
            <span class="text-[10px] font-black text-brand-red uppercase tracking-widest italic">
              <i class="fas fa-shield-alt mr-2"></i> Locked: {{ selected.length }} Nodes Selected
            </span>
            <button @click="bulkDelete" class="px-6 py-2 bg-brand-red text-white text-[10px] font-black uppercase tracking-widest rounded-xl hover:shadow-[0_0_20px_rgba(237,29,36,0.4)] transition-all">
              Execute Bulk Wipe
            </button>
          </div>
        </section>
      </main>

      <Footer />

      <PermissionModal
        :show="modalVisible"
        :permission="currentPermission"
        @close="closeModal"
        @saved="fetchPermissions"
      />
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, watch } from 'vue'
import axios from '@/services/api'

import Sidebar from '@/Components/Layouts/Sidebar.vue'
import Topbar from '@/Components/Layouts/Topbar.vue'
import Footer from '@/Components/Layouts/Footer.vue'
import PermissionModal from './PermissionModal.vue'

// KPI Data Structure
const kpis = ref([
  { label: 'Total Nodes', value: '0', icon: 'fas fa-lock', bg: 'bg-brand-red/20', glow: 'bg-brand-red', trend: '+5%', trendColor: 'text-green-500' },
  { label: 'Role Linkages', value: '0', icon: 'fas fa-users-cog', bg: 'bg-blue-600/20', glow: 'bg-blue-600', trend: 'STABLE', trendColor: 'text-blue-400' },
  { label: 'Orphaned Nodes', value: '0', icon: 'fas fa-user-slash', bg: 'bg-purple-600/20', glow: 'bg-purple-600', trend: 'OPTIMIZED', trendColor: 'text-green-500' },
  { label: 'Guard Protocol', value: 'API', icon: 'fas fa-shield-alt', bg: 'bg-orange-600/20', glow: 'bg-orange-600', trend: 'SECURE', trendColor: 'text-brand-red' },
])

const permissions = ref([])
const search = ref('')
const selected = ref([])
const allSelected = ref(false)
const modalVisible = ref(false)
const currentPermission = ref(null)

/**
 * Fetch Data from Laravel API
 */
const fetchPermissions = async () => {
  try {
    const res = await axios.get('/auth/permissions')
    permissions.value = res.data.data

    // Sync KPIs from the backend logic
    kpis.value[0].value = res.data.kpis.total_nodes
    kpis.value[1].value = res.data.kpis.active_assignments
    kpis.value[2].value = res.data.kpis.orphaned_nodes
  } catch (err) {
    console.error("Registry Sync Failure:", err)
  }
}

/**
 * Search Logic
 */
const filteredPermissions = computed(() => {
  return permissions.value.filter(p =>
    p.name.toLowerCase().includes(search.value.toLowerCase())
  )
})

/**
 * Modal Logic
 */
const openModal = (perm = null) => {
  currentPermission.value = perm
  modalVisible.value = true
}

const closeModal = () => {
  modalVisible.value = false
  currentPermission.value = null
}

/**
 * Delete Individual Node
 */
const deletePermission = async (id) => {
  if (!confirm('Warning: Deleting this node will revoke all associated access. Proceed?')) return

  try {
    await axios.delete(`/auth/permissions/${id}`)
    fetchPermissions()
  } catch (err) {
    alert(err.response?.data?.message || "Protocol Error: Access Denied")
  }
}

/**
 * Bulk Action Logic
 */
const toggleAll = () => {
  if (allSelected.value) {
    selected.value = filteredPermissions.value.map(p => p.id)
  } else {
    selected.value = []
  }
}

const bulkDelete = async () => {
  if (!confirm(`Execute purge of ${selected.value.length} nodes?`)) return

  try {
    await axios.post('/auth/permissions/bulk-delete', { ids: selected.value })
    selected.value = []
    allSelected.value = false
    fetchPermissions()
  } catch (err) {
    alert("Bulk operation failed. Some nodes may be protected.")
  }
}

// Watch for changes in selection to sync the "Select All" checkbox
watch(selected, (val) => {
  allSelected.value = val.length === filteredPermissions.value.length && val.length > 0
})

onMounted(fetchPermissions)
</script>
