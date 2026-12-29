import { defineStore } from 'pinia'
import { ref } from 'vue'

export const useAppStore = defineStore('app', () => {
  const mobileNavigationOpen = ref(false)
  function closeNavigation() { mobileNavigationOpen.value = false }
  function toggleNavigation() { mobileNavigationOpen.value = !mobileNavigationOpen.value }
  return { mobileNavigationOpen, closeNavigation, toggleNavigation }
})
