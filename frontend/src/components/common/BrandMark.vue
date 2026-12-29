<script setup lang="ts">
defineProps<{ compact?: boolean }>()
</script>
<template>
  <span class="brand-lockup">
    <svg class="brand-symbol" viewBox="0 0 40 40" fill="none" aria-hidden="true">
      <path d="M20 3 36 12.2 20 21.5 4 12.2 20 3Z" fill="currentColor"/>
      <path d="m4 19.2 16 9.3 16-9.3M4 26.5 20 36l16-9.5" stroke="currentColor" stroke-width="3.4" stroke-linecap="round" stroke-linejoin="round"/>
    </svg>
    <span v-if="!compact" class="brand-name">ClientSphere</span>
  </span>
</template>
