<script setup>
import { Head } from '@inertiajs/vue3'
import { useForm } from '@inertiajs/vue3'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

const form = useForm({
  name: '',
  qty: 0,
  unit: '',
})
</script>

<template>
    <Head title="Admin Page" />
    <AuthenticatedLayout>
        <template #header>
            <h2
            class="text-xl font-semibold leading-tight text-gray-800"
            >
            Admin Page
        </h2>
    </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div
                    class="overflow-hidden bg-white shadow-sm sm:rounded-lg"
                >
                    <div class="p-6 text-gray-900">
                                    <!-- form -->
                    <form @submit.prevent="form.post('/items-created')" class="space-y-5">
                        <h3 class="text-4xl font-bold mb-6 text-gray-800 mt-6 text-center">Tambah Data</h3>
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
                    <!-- Deskripsi -->
                    <!-- <div>
                        <label class="block text-gray-700 mb-1">Deskripsi</label>
                        <input
                        type="text"
                        v-model="form.deskripsi"
                        class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                        />
                        <div v-if="form.errors.deskripsi" class="text-red-500 text-sm mt-1">
                        {{ form.errors.deskripsi }}
                        </div>
                    </div> -->
                    <!-- Harga -->
                    <!-- <div>
                        <label class="block text-gray-700 mb-1">Harga</label>
                        <input
                        type="number"
                        v-model="form.harga"
                        class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                        />
                        <div v-if="form.errors.harga" class="text-red-500 text-sm mt-1">
                        {{ form.errors.harga }}
                        </div>
                    </div> -->
                    <!-- Stok -->
                    <div>
                        <label class="block text-gray-700 mb-1">Qty</label>
                        <input
                        type="number"
                        v-model="form.qty"
                        class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                        />
                        <div v-if="form.errors.qty" class="text-red-500 text-sm mt-1">
                        {{ form.errors.qty }}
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
                        class="w-80 bg-red text-white py-2 rounded-lg hover:text-blue-700 bg-gray-700 transition disabled:opacity-50"
                    >
                        Tambah Data
                    </button>
                    </form>
                    </div>
                </div>
            </div>
        </div>
</AuthenticatedLayout>
</template>
