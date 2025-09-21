<script setup>
import { Head } from "@inertiajs/vue3";
import { Link } from "@inertiajs/vue3";
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";

// Ambil props dari Inertia (pastikan controller mengirimkan items)
const props = defineProps({
    items: {
        type: Array,
        default: () => [],
    },
});
</script>

<template>
    <Head title="Admin Page" />
    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800 mb-5">
                Items Page
            </h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                    <h3 class="text-3xl font-bold text-center text-black mt-5">
                        List Items
                    </h3>

                    <div class="p-4 text-gray-900">
                        <Link
                            :href="route('items.create')"
                            class="text-white bg-black hover:bg-gray-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800"
                        >
                            Tambah data
                        </Link>
                    </div>

                    <div class="overflow-x-auto m-4">
                        <table
                            class="min-w-full text-sm border border-gray-300"
                        >
                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="border px-4 py-2 text-center">
                                        ID
                                    </th>
                                    <th class="border px-4 py-2 text-center">
                                        Nama Barang
                                    </th>
                                    <th class="border px-4 py-2 text-center">
                                        Qty
                                    </th>
                                    <th class="border px-4 py-2 text-center">
                                        Unit
                                    </th>
                                    <th class="border px-4 py-2 text-center">
                                        Action
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr
                                    v-for="(item, index) in props.items"
                                    :key="item.id"
                                    class="hover:bg-gray-50"
                                >
                                    <td
                                        class="border px-4 py-2 text-center w-10"
                                    >
                                        {{ index + 1 }}
                                    </td>
                                    <td
                                        class="border px-4 py-2 break-words max-w-[200px] capitalize"
                                    >
                                        {{ item.name }}
                                    </td>
                                    <td
                                        class="border px-4 py-2 text-center w-10"
                                    >
                                        {{ item.qty }}
                                    </td>
                                    <td
                                        class="border px-4 py-2 text-center w-10 capitalize"
                                    >
                                        {{ item.unit }}
                                    </td>
                                    <td
                                        class="border px-4 py-2 text-center w-[430px]"
                                    >
                                        <div
                                            class="flex flex-col sm:flex-row sm:justify-center gap-2"
                                        >
                                            <Link
                                                :href="
                                                    route('items.edit', item.id)
                                                "
                                                class="bg-transparent text-blue-700 hover:text-blue-900 font-medium text-sm px-4 py-1.5 sm:bg-blue-700 sm:text-white sm:hover:bg-blue-800 sm:hover:text-white rounded-lg focus:outline-none"
                                            >
                                                Edit
                                            </Link>
                                            <Link
                                                :href="
                                                    route(
                                                        'items.stockCard',
                                                        item.id
                                                    )
                                                "
                                                class="bg-transparent text-blue-700 hover:text-blue-900 font-medium text-sm px-4 py-1.5 sm:bg-green-700 sm:text-white sm:hover:bg-blue-800 sm:hover:text-white rounded-lg focus:outline-none"
                                            >
                                                Stock card
                                            </Link>
                                            <Link
                                                :href="
                                                    route(
                                                        'items.editStock',
                                                        item.id
                                                    )
                                                "
                                                class="bg-transparent text-blue-700 hover:text-blue-900 font-medium text-sm px-4 py-1.5 sm:bg-gray-700 sm:text-white sm:hover:bg-blue-800 sm:hover:text-white rounded-lg focus:outline-none"
                                            >
                                                Edit stock card
                                            </Link>
                                            <Link
                                                :href="
                                                    route(
                                                        'items.delete',
                                                        item.id
                                                    )
                                                "
                                                class="bg-transparent text-blue-700 hover:text-blue-900 font-medium text-sm px-4 py-1.5 sm:bg-red-700 sm:text-white sm:hover:bg-blue-800 sm:hover:text-white rounded-lg focus:outline-none"
                                            >
                                                Delete
                                            </Link>
                                        </div>
                                    </td>
                                </tr>
                                <tr v-if="!props.items.length">
                                    <td
                                        colspan="4"
                                        class="border px-4 py-2 text-center text-gray-500"
                                    >
                                        Data tidak ditemukan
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
