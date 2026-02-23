<template>
    <div v-if="patient" class="rounded-md bg-white p-6 border border-gray-300">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-y-4 -mx-3">
            <div class="px-3 mb-6 md:mb-0 space-y-1">
                <div class="flex items-center justify-between">
                    <label class="block text-sm font-medium leading-5 text-black dark:text-white">
                        Nama Pasien
                    </label>
                </div>

                <div class="relative">
                    <p class="text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-gray-800 placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 pl-3 dark:border-gray-700 sm:text-sm">
                        {{ patient.name }}
                    </p>
                </div>
            </div>

            <div class="px-3 mb-6 md:mb-0 space-y-1">
                <div class="flex items-center justify-between">
                    <label class="block text-sm font-medium leading-5 text-black dark:text-white">
                        Nomor Rekam Medis
                    </label>
                </div>

                <div class="relative">
                    <p class="text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-gray-800 placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 pl-3 dark:border-gray-700 sm:text-sm">
                        {{ patient.medical_record_no }}
                    </p>
                </div>
            </div>

            <div class="px-3 mb-6 md:mb-0 space-y-1">
                <div class="flex items-center justify-between">
                    <label class="block text-sm font-medium leading-5 text-black dark:text-white">
                        Nomor Telepon/Handphone
                    </label>
                </div>

                <div class="relative">
                    <p class="text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-gray-800 placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 pl-3 dark:border-gray-700 sm:text-sm">
                        {{ patient.handphone }}
                    </p>
                </div>
            </div>

            <div class="px-3 mb-6 md:mb-0 space-y-1">
                <div class="flex items-center justify-between">
                    <label class="block text-sm font-medium leading-5 text-black dark:text-white">
                        Jenis Kelamin
                    </label>
                </div>

                <div class="relative">
                    <p class="text-sm capitalize block w-full py-2.5 dark:bg-gray-700 dark:text-white text-gray-800 placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 pl-3 dark:border-gray-700 sm:text-sm">
                        {{ patient.gender }}
                    </p>
                </div>
            </div>

            <div class="px-3 mb-6 md:mb-0 space-y-1">
                <div class="flex items-center justify-between">
                    <label class="block text-sm font-medium leading-5 text-black dark:text-white">
                        Tanggal Lahir
                    </label>
                </div>

                <div class="relative">
                    <p class="text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-gray-800 placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 pl-3 dark:border-gray-700 sm:text-sm">
                        {{ patient.birth_date }}
                    </p>
                </div>
            </div>

            <div class="px-3 mb-6 md:mb-0 space-y-1">
                <div class="flex items-center justify-between">
                    <label class="block text-sm font-medium leading-5 text-black dark:text-white">
                        Umur
                    </label>
                </div>

                <div class="relative">
                    <p class="text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-gray-800 placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 pl-3 dark:border-gray-700 sm:text-sm">
                        {{ patient.age }}
                    </p>
                </div>
            </div>

            <div class="px-3 mb-6 md:mb-0 space-y-1 col-span-2">
                <div class="flex items-center justify-between">
                    <label class="block text-sm font-medium leading-5 text-black dark:text-white">
                        Alamat
                    </label>
                </div>

                <div class="relative">
                    <p class="text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-gray-800 placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 pl-3 dark:border-gray-700 sm:text-sm">
                        {{ patient.address }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { defineProps } from 'vue'

defineProps(['patient'])
</script>
