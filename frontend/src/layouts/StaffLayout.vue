<script setup lang="ts">
import { computed, ref, watch } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { ChevronDown, Menu, Search, Bell, PanelLeftClose, ArrowUpRight, CircleUserRound, Layers3 } from 'lucide-vue-next'
import BrandMark from '../components/common/BrandMark.vue'
import { staffNavigation } from '../navigation'
import { useAppStore } from '../stores/app'

const route = useRoute()
const router = useRouter()
const app = useAppStore()
const expanded = ref<string[]>(['Workspace'])
const query = ref('')
const searchFocused = ref(false)
const results = computed(() => {
  const term = query.value.trim().toLowerCase()
  if (!term) return []
  return staffNavigation.flatMap(group => group.items).filter(item => item.label.toLowerCase().includes(term)).slice(0, 8)
})
watch(() => route.meta.group, group => {
  if (typeof group === 'string' && !expanded.value.includes(group)) expanded.value.push(group)
}, { immediate: true })
function toggleGroup(label: string) {
  expanded.value = expanded.value.includes(label) ? expanded.value.filter(item => item !== label) : [...expanded.value, label]
}
function openResult(path: string) {
  query.value = ''
  searchFocused.value = false
  void router.push(path)
}
function handleSearchEnter() {
  if (results.value[0]) openResult(results.value[0].to)
}
</script>
<template>
  <div class="staff-shell">
    <button v-if="app.mobileNavigationOpen" class="sidebar-backdrop" aria-label="Close navigation" @click="app.closeNavigation" />
    <aside class="staff-sidebar" :class="{ 'sidebar-open': app.mobileNavigationOpen }" aria-label="Staff navigation">
      <div class="sidebar-brand"><RouterLink to="/staff/dashboard" aria-label="ClientSphere dashboard"><BrandMark /></RouterLink>
        <button class="sidebar-close" aria-label="Close navigation" @click="app.closeNavigation"><PanelLeftClose :size="20" /></button>
      </div>
      <div class="workspace-label"><Layers3 :size="15" /><span>Staff workspace</span></div>
      <nav class="sidebar-nav">
        <section v-for="group in staffNavigation" :key="group.label" class="nav-group">
          <button class="group-toggle" :aria-expanded="expanded.includes(group.label)" @click="toggleGroup(group.label)">
            <span>{{ group.label }}</span><ChevronDown :size="15" :class="{ 'chevron-closed': !expanded.includes(group.label) }" />
          </button>
          <div v-if="expanded.includes(group.label)" class="group-items">
            <RouterLink v-for="item in group.items" :key="item.to" :to="item.to" class="sidebar-link" active-class="sidebar-link-active">
              <component :is="item.icon" :size="19" :stroke-width="1.8" /><span>{{ item.label }}</span>
            </RouterLink>
          </div>
        </section>
      </nav>
      <div class="sidebar-footer"><RouterLink to="/portal"><span>Client portal</span><ArrowUpRight :size="17" /></RouterLink></div>
    </aside>
    <div class="staff-body">
      <header class="topbar">
        <div class="topbar-location">
          <button class="mobile-menu" aria-label="Open navigation" @click="app.toggleNavigation"><Menu :size="22" /></button>
          <span class="breadcrumb-group">{{ route.meta.group }}</span><span class="breadcrumb-divider">/</span><strong>{{ route.meta.title }}</strong>
        </div>
        <div class="topbar-actions">
          <div class="search-wrap" @focusin="searchFocused = true" @focusout="searchFocused = false">
            <Search :size="18" class="search-icon" />
            <input v-model="query" aria-label="Search navigation" placeholder="Search navigation..." @keydown.enter.prevent="handleSearchEnter" @keydown.esc="query = ''; searchFocused = false" />
            <div v-if="searchFocused && query.trim()" class="search-results">
              <button v-for="item in results" :key="item.to" @mousedown.prevent @click="openResult(item.to)">
                <component :is="item.icon" :size="17" />{{ item.label }}
              </button>
              <p v-if="!results.length">No matching sections</p>
            </div>
          </div>
          <RouterLink class="icon-button" to="/staff/notifications" aria-label="Notifications"><Bell :size="20" /></RouterLink>
          <div class="profile-area"><span class="profile-icon"><CircleUserRound :size="23" /></span><span class="profile-label">Staff workspace</span></div>
        </div>
      </header>
      <main class="staff-main"><RouterView /></main>
    </div>
  </div>
</template>
