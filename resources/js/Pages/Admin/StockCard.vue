<script setup>
import { Head } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { format } from 'date-fns';

const props = defineProps({
    item: {
        type: Object,
        required: true,
    },
});
</script>

<template>
    <Head title="Stock Card" />
    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800 mb-5">
                Stock Card for: {{ item.name }}
            </h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="mb-4">
                        <p><strong>Nama Barang:</strong> {{ item.name }}</p>
                        <p><strong>Qty:</strong> {{ item.qty }}</p>
                        <p><strong>Unit:</strong> {{ item.unit }}</p>
                        <p><strong>Total Stock Card:</strong> {{ item.stock_cards.length }}</p>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm border border-gray-300">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="border px-4 py-2 text-center">No</th>
                                    <th class="border px-4 py-2 text-center">Date</th>
                                    <th class="border px-4 py-2 text-center">Description</th>
                                    <th class="border px-4 py-2 text-center">Type</th>
                                    <th class="border px-4 py-2 text-center">Qty</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr
                                    v-for="(card, index) in item.stock_cards"
                                    :key="card.id"
                                    class="hover:bg-gray-50"
                                >
                                    <td class="border px-4 py-2 text-center">{{ index + 1 }}</td>
                                    <td class="border px-4 py-2 text-center">{{ format(new Date(card.created_at), 'dd-MM-yyyy') }}</td>
                                    <td class="border px-4 py-2">{{ card.description }}</td>
                                    <td class="border px-4 py-2 text-center capitalize">{{ card.type }}</td>
                                    <td class="border px-4 py-2 text-center">{{ card.qty }}</td>
                                </tr>
                                <tr v-if="!item.stock_cards.length">
                                    <td colspan="6" class="text-center text-gray-500 py-4">
                                        Belum ada data stock card.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
