<template>
    <div class="block my-10">
        <div class="relative overflow-x-auto">
            <table
                class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400"
            >
                <thead
                    class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400"
                >
                    <tr>
                        <th scope="col" class="p-4">No</th>
                        <th scope="col" class="px-6 py-3">Hari</th>
                        <th scope="col" class="px-6 py-3">Ruangan</th>
                        <th scope="col" class="px-6 py-3">Waktu Mulai</th>
                        <th scope="col" class="px-6 py-3">Waktu Selesai</th>
                    </tr>
                </thead>
                <tbody>
                    <tr
                        v-for="(schedule, index) in jadwal"
                        :key="index"
                        class="odd:bg-white odd:hover:bg-gray-50 odd:dark:bg-gray-900 even:bg-gray-50 even:hover:bg-gray-100 even:dark:bg-gray-800 bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600"
                    >
                        <th
                            scope="row"
                            class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white"
                        >
                            {{ index + 1 }}
                        </th>
                        <td class="px-6">
                            {{ schedule.hari }}
                        </td>
                        <td class="px-6">Ruangan {{ schedule.ruangan }}</td>
                        <td class="px-6">
                            {{ schedule.waktu_mulai }}
                        </td>
                        <td class="px-6">
                            {{ schedule.waktu_selesai }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>

<script setup>
import { defineProps } from "vue";

defineProps({
    jadwal: {
        type: Object,
        required: true,
    },
});
</script>
