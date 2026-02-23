<template>
    <div class="flex flex-col gap-y-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="mt-1 relative">
                <h2 class="text-md font-medium">Tgl./Jam Pemeriksaan</h2>
                <p
                    class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm"
                >
                    {{ childbed.checkup_date }}
                </p>
            </div>
            <div class="mt-1 relative">
                <h2 class="text-md font-medium">Kesadaran</h2>
                <p
                    class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm"
                >
                    {{ childbed.consciousness }}
                </p>
            </div>
        </div>
        <fieldset class="border border-solid border-gray-300 p-3">
            <legend class="text-lg font-bold">Subjektif</legend>
            <div class="mt-1 relative">
                <h2 class="text-md font-medium">Rincian</h2>
                <p
                    class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm"
                >
                    {{ childbed.subjective }}
                </p>
            </div>
        </fieldset>
        <fieldset class="border border-solid border-gray-300 p-3">
            <legend class="text-lg font-bold">Objektif</legend>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="mt-1 relative">
                    <h2 class="text-md font-medium">Tekanan Darah Sistole</h2>
                    <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                        {{ childbed.systolic }}
                    </p>
                </div>
                <div class="mt-1 relative">
                    <h2 class="text-md font-medium">Tekanan Darah Diastole</h2>
                    <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                        {{ childbed.systolic }}
                    </p>
                </div>
                <div class="mt-1 relative">
                    <h2 class="text-md font-medium">Nadi</h2>
                    <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                        {{ childbed.pulse }}
                    </p>
                </div>
                <div class="mt-1 relative">
                    <h2 class="text-md font-medium">Respirasi</h2>
                    <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                        {{ childbed.respiratory_rate }}
                    </p>
                </div>
                <div class="mt-1 relative">
                    <h2 class="text-md font-medium">Suhu Tubuh (Celcius)</h2>
                    <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                        {{ childbed.temperature }}
                    </p>
                </div>
                <div class="mt-1 relative">
                    <h2 class="text-md font-medium">Kesadaran</h2>
                    <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                        {{ childbed.awareness }}
                    </p>
                </div>
                <div class="mt-1 relative">
                    <h2 class="text-md font-medium">Tinggi Fundus Uterus</h2>
                    <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                        {{ childbed.height_of_uterine_fundus }}
                    </p>
                </div>
                <div class="mt-1 relative">
                    <h2 class="text-md font-medium">Kontraksi Uterus</h2>
                    <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                        {{ childbed.uterine_contractions }}
                    </p>
                </div>
                <div class="mt-1 relative">
                    <h2 class="text-md font-medium">Kandung Kemih Kosong</h2>
                    <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                        {{ childbed.empty_bladder }}
                    </p>
                </div>
                <div class="mt-1 relative">
                    <h2 class="text-md font-medium">Pendarahan (CC)</h2>
                    <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                        {{ childbed.bleeding }}
                    </p>
                </div>
            </div>
        </fieldset>
    </div>
</template>

<script setup>
import { defineProps } from 'vue'

defineProps({
    childbed: {
        type: Object,
        required: true
    }
})
</script>
