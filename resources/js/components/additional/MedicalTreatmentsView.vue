<template>
    <div class="flex flex-col gap-y-6">
        <div class="block">
            <div class="relative overflow-x-auto shadow-md sm:rounded-lg">
                <table
                    class="w-full text-sm text-left rtl:text-right text-black dark:text-gray-400"
                >
                    <thead
                        class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400"
                    >
                        <tr>
                            <th scope="col" class="px-6 py-3">No</th>
                            <th scope="col" class="px-6 py-3">Kode Tindakan</th>
                            <th scope="col" class="px-6 py-3">Nama Tindakan</th>
                            <th scope="col" class="px-6 py-3">Harga</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr
                            v-for="(treatment, index) in treatments"
                            :key="index"
                            class="odd:bg-white odd:hover:bg-gray-50 odd:dark:bg-gray-900 even:bg-gray-50 even:hover:bg-gray-100 even:dark:bg-gray-800 border-b dark:border-gray-700"
                        >
                            <th
                                scope="row"
                                class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white"
                            >
                                {{ index + 1 }}
                            </th>
                            <td class="px-6 py-4">
                                {{ treatment.tindakan.id }}
                            </td>
                            <td class="px-6 py-4">
                                {{ treatment.tindakan.nama }}
                            </td>
                            <td class="px-6 py-4">
                                {{ moneyFormat(treatment.tindakan.biaya) }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</template>

<script setup>
import { defineProps } from "vue";
import { moneyFormat } from "@/services/helper";

defineProps({
    treatments: {
        type: Object,
        required: true,
    },
});
</script>
