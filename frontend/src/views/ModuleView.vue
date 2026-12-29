<script setup lang="ts">
import { useRoute } from 'vue-router'
import PageHeader from '../components/ui/PageHeader.vue'
import AppCard from '../components/ui/AppCard.vue'
import EmptyState from '../components/ui/EmptyState.vue'
const route = useRoute()
</script>
<template>
  <div class="content-wrap"><PageHeader :title="String(route.meta.title)" />
    <AppCard><EmptyState title="Coming soon" description="This section is ready for future development." /></AppCard>
  </div>
</template>
