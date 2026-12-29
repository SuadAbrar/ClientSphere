<script setup lang="ts">
import InputText from 'primevue/inputtext'
defineProps<{ id: string; label: string; placeholder?: string }>()
const model = defineModel<string>({ default: '' })
</script>
<template>
  <div class="form-field"><label :for="id">{{ label }}</label><InputText :id="id" v-model="model" :placeholder="placeholder" /></div>
</template>
