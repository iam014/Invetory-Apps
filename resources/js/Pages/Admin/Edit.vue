<script setup>
import { Head } from '@inertiajs/vue3'
import { useForm } from '@inertiajs/vue3'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'

// Ambil props dari Inertia (pastikan controller mengirimkan item)
const props = defineProps({
  item: {
    type: Object,
    required: true,
  },
})

// Inisialisasi form dengan data item
const form = useForm({
  name: props.item.name,
  unit: props.item.unit,
})
</script>

<template>
  <Head title="Edit Item" />
  <AuthenticatedLayout>
    <template #header>
      <h2 class="text-xl font-semibold leading-tight text-gray-800">
        Edit Item
      </h2>
    </template>

    <div class="py-12">
      <div class="mx-auto max-w-2xl sm:px-6 lg:px-8">
        <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
          <div class="p-6 text-gray-900">
            <form
              @submit.prevent="form.put(`/items-update/${props.item.id}`)"
              class="space-y-5"
            >
              <h3 class="text-4xl font-bold mb-6 text-gray-800 mt-6 text-center">
                Ubah Data
              </h3>
              <!-- Nama Barang -->
              <div>
                <label class="block text-gray-700 mb-1">Nama Barang</label>
                <input
                  type="text"
                  v-model="form.name"
                  class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                />
                <div v-if="form.errors.name" class="text-red-500 text-sm mt-1">
                  {{ form.errors.name }}
                </div>
              </div>
              <!-- unit -->
              <div>
                <label class="block text-gray-700 mb-1">Unit</label>
                <input
                  type="text"
                  v-model="form.unit"
                  class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                />
                <div v-if="form.errors.unit" class="text-red-500 text-sm mt-1">
                  {{ form.errors.unit }}
                </div>
              </div>
              <!-- Submit -->
              <button
                type="submit"
                :disabled="form.processing"
                class="w-80 bg-black text-white py-2 rounded hover:text-blue-700  hover:bg-gray-700 rounded-lg transition disabled:opacity-50"
              >
                Simpan Perubahan
              </button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>
