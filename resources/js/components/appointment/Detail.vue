<template>
    <div v-if="appointment" class="flex flex-col gap-y-6">
        <div class="rounded-md bg-white p-6 border border-gray-300">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-y-4 -mx-3">
                <div class="px-3 mb-6 md:mb-0 space-y-1">
                    <div class="flex items-center justify-between">
                        <label class="block text-sm font-medium leading-5 text-black dark:text-white">
                            Tanggal Periksa
                        </label>
                    </div>

                    <div class="relative">
                        <p
                            class="text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-gray-800 placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 pl-3 dark:border-gray-700 sm:text-sm">
                            {{ appointment.date }}
                        </p>
                    </div>
                </div>

                <div class="px-3 mb-6 md:mb-0 space-y-1">
                    <div class="flex items-center justify-between">
                        <label class="block text-sm font-medium leading-5 text-black dark:text-white">
                            Kode Pemeriksaan
                        </label>
                    </div>

                    <div class="relative">
                        <p
                            class="text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-gray-800 placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 pl-3 dark:border-gray-700 sm:text-sm">
                            {{ appointment.code }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <PatientDetail v-if="appointment.patient != undefined" :patient="appointment.patient" />

        <DoctorDetail v-if="appointment.doctor != undefined" :doctor="appointment.doctor" />

        <div v-if="appointment.note" class="relative rounded-md bg-white p-6 border border-gray-300">
            <label class="block text-sm font-medium leading-5 text-black dark:text-white">
                Deskripsi
            </label>
            <p
                class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                {{ appointment.note }}
            </p>
        </div>
    </div>
</template>

<script setup>
import { defineProps } from 'vue'
import PatientDetail from './PatientDetail.vue'
import DoctorDetail from './DoctorDetail.vue'

defineProps({
    appointment: {
        type: Object,
        required: true
    }
})
</script>
