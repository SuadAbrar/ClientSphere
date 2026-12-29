<script setup lang="ts">
import Button from 'primevue/button'
withDefaults(defineProps<{ label: string; severity?: 'primary' | 'secondary'; disabled?: boolean }>(), { severity: 'primary' })
</script>
<template><Button :label="label" :disabled="disabled" :severity="severity === 'secondary' ? 'secondary' : undefined" :outlined="severity === 'secondary'" class="app-button" /></template>
