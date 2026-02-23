<template>
    <div v-if="doctor" class="rounded-md bg-white p-6 border border-gray-300">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-y-4 -mx-3">
            <div class="px-3 mb-6 md:mb-0 space-y-1">
                <div class="flex items-center justify-between">
                    <label class="block text-sm font-medium leading-5 text-black dark:text-white">
                        Nama Dokter
                    </label>
                </div>

                <div class="relative">
                    <p class="text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-gray-800 placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 pl-3 dark:border-gray-700 sm:text-sm">
                        {{ doctor.user.name }}
                    </p>
                </div>
            </div>

            <div class="px-3 mb-6 md:mb-0 space-y-1">
                <div class="flex items-center justify-between">
                    <label class="block text-sm font-medium leading-5 text-black dark:text-white">
                        Nomor SIP
                    </label>
                </div>

                <div class="relative">
                    <p class="text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-gray-800 placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 pl-3 dark:border-gray-700 sm:text-sm">
                        {{ doctor.doctor_license }}
                    </p>
                </div>
            </div>

            <div class="px-3 mb-6 md:mb-0 space-y-1">
                <div class="flex items-center justify-between">
                    <label class="block text-sm font-medium leading-5 text-black dark:text-white">
                        Spesialisasi
                    </label>
                </div>

                <div class="relative">
                    <p class="text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-gray-800 placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 pl-3 dark:border-gray-700 sm:text-sm">
                        {{ doctor.specialization.name }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { defineProps } from 'vue'

defineProps(['doctor'])
</script>
