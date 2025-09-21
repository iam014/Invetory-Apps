<template>
  <div class="relative" @click="toggleDropdown">
    <!-- Icon -->
    <div class="cursor-pointer relative">
      <span class="text-xl">🔔</span>
      <span
        v-if="notificationCount > 0"
        class="absolute -top-1 -right-1 bg-red-600 text-white text-xs rounded-full px-1.5"
      >
        {{ notificationCount }}
      </span>
    </div>

    <!-- Dropdown -->
    <div
      v-if="dropdownOpen"
      class="absolute right-0 mt-2 w-80 bg-white border border-gray-200 shadow-md rounded-lg z-50"
    >
      <div class="p-3 font-semibold border-b">Notifikasi</div>

      <ul class="max-h-60 overflow-y-auto divide-y">
        <li v-if="notifications.length === 0" class="p-4 text-gray-500">
          Tidak ada notifikasi baru.
        </li>
        <li
          v-for="notification in notifications"
          :key="notification.id"
          class="p-3 hover:bg-gray-50 cursor-pointer"
        >
          <div class="font-medium">{{ notification.data.title }}</div>
          <div class="text-sm text-gray-600">{{ notification.data.message }}</div>
        </li>
      </ul>

      <div v-if="notifications.length > 0" class="p-3 border-t text-center">
        <button
          @click.stop="markAllAsRead"
          class="text-sm text-blue-600 hover:underline"
        >
          Tandai semua sebagai dibaca
        </button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue'
import { usePage, router } from '@inertiajs/vue3'

const dropdownOpen = ref(false)
const page = usePage()

console.log('Page Props:', page.props) // debug props

const notifications = computed(() => page.props.auth.notifications || [])
const notificationCount = computed(() => page.props.auth.notification_count || 0)

function toggleDropdown() {
  dropdownOpen.value = !dropdownOpen.value
}

function markAllAsRead() {
  router.post('/notifications/read-all', {}, {
    preserveScroll: true,
    onSuccess: () => {
      // Biasanya server akan update notifikasi jadi sudah dibaca,
      // dan Inertia akan refresh page.props otomatis.
      dropdownOpen.value = false
    }
  })
}
</script>
