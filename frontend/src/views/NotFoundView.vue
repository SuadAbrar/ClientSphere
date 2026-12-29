<script setup lang="ts">
import EmptyState from '../components/ui/EmptyState.vue'
import AppButton from '../components/ui/AppButton.vue'
</script>
<template>
  <main class="content-wrap"><div class="surface-card"><EmptyState title="Page not found" description="The page you requested could not be found." />
    <div class="flex justify-center pb-8"><RouterLink to="/staff/dashboard"><AppButton label="Go to dashboard" /></RouterLink></div>
  </div></main>
</template>
