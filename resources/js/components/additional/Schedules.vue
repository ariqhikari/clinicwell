<template>
    <div class="block my-10">
        <div class="flex justify-end mb-4">
            <button
                @click="addSchedule"
                type="button"
                class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 me-2 mb-2"
            >
                Tambah Jadwal
            </button>
        </div>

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
                        <th scope="col" class="px-6 py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr
                        v-for="(schedule, index) in schedules"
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
                            <div class="w-full">
                                <fwb-select
                                    v-model="schedule.hari"
                                    :options="hariOptions"
                                    placeholder="Pilih hari"
                                />
                            </div>
                        </td>
                        <td class="px-6">
                            <fwb-select
                                v-model="schedule.ruangan"
                                :options="ruanganOptions"
                                placeholder="Pilih ruangan"
                            />
                        </td>
                        <td class="px-6">
                            <fwb-select
                                v-model="schedule.waktu_mulai"
                                :options="scheduleTimeHours"
                                placeholder="Pilih Waktu Mulai"
                            />
                        </td>
                        <td class="px-6">
                            <fwb-select
                                v-model="schedule.waktu_selesai"
                                :options="scheduleTimeHours"
                                placeholder="Pilih Waktu Selesai"
                            />
                        </td>
                        <td class="flex items-center px-6 py-4">
                            <button
                                @click="removeschedule(index)"
                                type="button"
                                class="text-white bg-red-700 hover:bg-red-800 focus:ring-4 focus:outline-none focus:ring-red-300 font-medium rounded-lg text-sm p-2.5 text-center inline-flex items-center me-2 dark:bg-red-600 dark:hover:bg-red-700 dark:focus:ring-red-800"
                            >
                                <TrashIcon class="w-4 h-4" />
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>

<script setup>
import { defineProps, computed, defineEmits, watch } from "vue";
import { FwbSelect } from "flowbite-vue";
import TrashIcon from "@/assets/svg/o-trash.svg?component";

const hariOptions = [
    { value: "Senin", name: "Senin" },
    { value: "Selasa", name: "Selasa" },
    { value: "Rabu", name: "Rabu" },
    { value: "Kamis", name: "Kamis" },
    { value: "Jumat", name: "Jumat" },
    { value: "Sabtu", name: "Sabtu" },
    { value: "Minggu", name: "Minggu" },
];

const ruanganOptions = [
    { value: "A", name: "Ruangan A" },
    { value: "B", name: "Ruangan B" },
    { value: "C", name: "Ruangan C" },
];

const scheduleTimeHours = [
    { value: "08:00:00", name: "08:00:00" },
    { value: "09:00:00", name: "09:00:00" },
    { value: "10:00:00", name: "10:00:00" },
    { value: "11:00:00", name: "11:00:00" },
    { value: "12:00:00", name: "12:00:00" },
    { value: "13:00:00", name: "13:00:00" },
    { value: "14:00:00", name: "14:00:00" },
    { value: "15:00:00", name: "15:00:00" },
    { value: "16:00:00", name: "16:00:00" },
    { value: "17:00:00", name: "17:00:00" },
    { value: "18:00:00", name: "18:00:00" },
];

const props = defineProps({
    modelValue: {
        type: Array,
        default: () => [],
    },
});

const emit = defineEmits(["update: modelValue"]);

// Membuat computed properti writable untuk memungkinkan manipulasi nilai input
const schedules = computed({
    get: () => props.modelValue,
    set: (value) => {
        emit("update:modelValue", value);
    },
});

const addSchedule = () => {
    schedules.value.push({
        hari: null,
        ruangan: null,
        waktu_mulai: null,
        waktu_selesai: null,
    });
};

const removeschedule = (index) => {
    schedules.value.splice(index, 1);
};
</script>
