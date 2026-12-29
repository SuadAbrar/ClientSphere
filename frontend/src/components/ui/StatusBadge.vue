<script setup lang="ts">
withDefaults(defineProps<{ label: string; tone?: 'neutral' | 'success' | 'warning' | 'error' }>(), { tone: 'neutral' })
</script>
<template><span class="status-badge" :class="'status-' + tone"><span class="status-dot"></span>{{ label }}</span></template>
