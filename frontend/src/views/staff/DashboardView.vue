<script setup lang="ts">
import { ArrowUpRight, ArrowRight, Compass } from 'lucide-vue-next'
import PageHeader from '../../components/ui/PageHeader.vue'
import { staffNavigation } from '../../navigation'
const quickLinks = [
  { ...staffNavigation[0]!.items[1]!, description: 'Client and contact workspace' },
  { ...staffNavigation[0]!.items[3]!, description: 'Lead workspace' },
  { ...staffNavigation[0]!.items[5]!, description: 'Deal workspace' },
  { ...staffNavigation[3]!.items[0]!, description: 'Service and support workspace' }
]
</script>
<template>
  <div class="content-wrap dashboard-content">
    <PageHeader title="Dashboard" description="Your starting point for the ClientSphere workspace." />
    <section class="welcome-banner">
      <div class="welcome-copy">
        <div class="banner-label"><span></span> STAFF WORKSPACE</div>
        <h2>Welcome to ClientSphere</h2>
        <p>Explore your workspace and navigate to the tools you need from one place.</p>
        <a href="#quick-access" class="banner-link">Explore workspace <ArrowRight :size="17" /></a>
      </div>
      <svg class="banner-art" viewBox="0 0 340 260" fill="none" aria-hidden="true">
        <g stroke="#A7DCD2" stroke-width="1.2">
          <ellipse cx="183" cy="130" rx="126" ry="48" transform="rotate(-34 183 130)" opacity=".45"/>
          <ellipse cx="183" cy="130" rx="126" ry="48" transform="rotate(34 183 130)" opacity=".45"/>
          <circle cx="183" cy="130" r="91" opacity=".48"/><circle cx="183" cy="130" r="70" opacity=".55"/>
          <circle cx="183" cy="130" r="49" opacity=".65"/>
          <path d="M183 39v182M92 130h182" opacity=".24"/>
        </g>
        <path d="m183 96 33 19-33 19-33-19 33-19Z" fill="#A7DCD2"/>
        <path d="m150 129 33 19 33-19m-66 13 33 19 33-19" stroke="#A7DCD2" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"/>
        <circle cx="106" cy="82" r="5" fill="#A7DCD2"/><circle cx="263" cy="165" r="4" fill="#A7DCD2"/>
      </svg>
    </section>
    <section id="quick-access" class="quick-section">
      <div class="section-heading"><div><div class="eyebrow">WORKSPACE NAVIGATION</div><h2>Quick access</h2></div><span class="section-icon"><Compass :size="20" /></span></div>
      <div class="quick-grid">
        <RouterLink v-for="item in quickLinks" :key="item.to" :to="item.to" class="quick-card">
          <div class="quick-card-top"><span class="quick-icon"><component :is="item.icon" :size="22" :stroke-width="1.8" /></span><ArrowUpRight :size="18" class="quick-arrow" /></div>
          <h3>{{ item.label }}</h3><p>{{ item.description }}</p>
        </RouterLink>
      </div>
    </section>
    <div class="workspace-note"><span class="note-line"></span><span>ClientSphere workspace</span></div>
  </div>
</template>
