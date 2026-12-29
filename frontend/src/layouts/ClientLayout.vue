<script setup lang="ts">
import { ref, watch } from 'vue'
import { useRoute } from 'vue-router'
import { Menu, X } from 'lucide-vue-next'
import BrandMark from '../components/common/BrandMark.vue'
import { portalNavigation } from '../navigation'
const menuOpen = ref(false)
const route = useRoute()
watch(() => route.fullPath, () => { menuOpen.value = false })
</script>
<template>
  <div class="portal-shell">
    <header class="portal-header">
      <div class="portal-header-inner">
        <RouterLink to="/portal" class="portal-brand"><BrandMark /><span class="portal-brand-divider"></span><span class="portal-label">Client portal</span></RouterLink>
        <button class="mobile-menu" :aria-expanded="menuOpen" aria-label="Toggle portal navigation" @click="menuOpen = !menuOpen"><X v-if="menuOpen" :size="22" /><Menu v-else :size="22" /></button>
        <nav class="portal-nav" :class="{ 'portal-nav-open': menuOpen }" aria-label="Client portal navigation">
          <RouterLink v-for="item in portalNavigation" :key="item.to" :to="item.to" :exact="true" class="portal-nav-link" active-class="portal-nav-active">
            <component :is="item.icon" :size="16" /><span>{{ item.label }}</span>
          </RouterLink>
        </nav>
      </div>
    </header>
    <main class="portal-main"><RouterView /></main>
  </div>
</template>
