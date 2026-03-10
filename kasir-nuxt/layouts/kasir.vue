<template>
  <div class="flex h-screen bg-gray-100 overflow-hidden">
    <Sidebar v-if="admin" :admin="admin" />
    
    <div class="flex-1 flex flex-col overflow-hidden">
      <slot />
    </div>
  </div>
</template>

<script setup>
import Sidebar from '~/components/Sidebar.vue'
const admin = ref(null)

onMounted(() => {
  const data = sessionStorage.getItem('admin')
  if (data) {
    admin.value = JSON.parse(data)
  }
  // Tidak perlu redirect ke login di sini karena sudah ditangani Middleware atau Page
})
</script>