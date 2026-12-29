<script setup lang="ts">
import PageHeader from '../../components/ui/PageHeader.vue'
import AppCard from '../../components/ui/AppCard.vue'
import { ArrowUpRight } from 'lucide-vue-next'
import { portalNavigation } from '../../navigation'
</script>
<template>
  <div class="content-wrap">
    <PageHeader title="Portal Home" description="Your space for documents, billing and support." />
    <AppCard class="portal-welcome"><span class="eyebrow">CLIENT PORTAL</span><h2>Welcome to your portal</h2><p>Use the navigation below to explore your portal sections.</p></AppCard>
    <div class="portal-links"><RouterLink v-for="item in portalNavigation.slice(1)" :key="item.to" :to="item.to" class="quick-link">
      <span class="quick-icon"><component :is="item.icon" :size="20" /></span><span class="quick-title">{{ item.label }}</span><ArrowUpRight :size="17" class="quick-arrow" />
    </RouterLink></div>
  </div>
</template>
