<template>
    <div>
        <div class="flex flex-col gap-y-6">
            <h1 class="text-lg font-bold">Kala 4 Persalinan</h1>
            <div class="mt-1 relative">
                <h2 class="text-md font-medium">Tgl./Jam Pemeriksaan</h2>
                <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                    {{ childbirth?.checkup_date }}
                </p>
            </div>
            <fieldset class="border border-solid border-gray-300 p-3">
                <legend class="text-lg font-bold">Subjektif</legend>
                <div class="mt-1 relative">
                    <h2 class="text-md font-medium">Rincian</h2>
                    <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                        {{ childbirth?.subjective }}
                    </p>
                </div>
            </fieldset>
            <fieldset class="border border-solid border-gray-300 p-3">
                <legend class="text-lg font-bold">Objektif</legend>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="mt-1 relative">
                        <h2 class="text-md font-medium">Tekanan Darah Sistole</h2>
                        <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                            {{ childbirth?.systolic }}
                        </p>
                    </div>
                    <div class="mt-1 relative">
                        <h2 class="text-md font-medium">Tekanan Darah Diastole</h2>
                        <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                            {{ childbirth?.diastolic }}
                        </p>
                    </div>
                    <div class="mt-1 relative">
                        <h2 class="text-md font-medium">Nadi</h2>
                        <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                            {{ childbirth?.pulse }}
                        </p>
                    </div>
                    <div class="mt-1 relative">
                        <h2 class="text-md font-medium">Respirasi</h2>
                        <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                            {{ childbirth?.respiratory_rate }}
                        </p>
                    </div>
                    <div class="mt-1 relative">
                        <h2 class="text-md font-medium">Suhu Tubuh (Celcius)</h2>
                        <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                            {{ childbirth?.temperature }}
                        </p>
                    </div>
                    <div class="mt-1 relative">
                        <h2 class="text-md font-medium">Kesadaran</h2>
                        <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                            {{ childbirth?.awareness }}
                        </p>
                    </div>
                    <div class="mt-1 relative">
                        <h2 class="text-md font-medium">Tinggi Fundus Uterus</h2>
                        <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                            {{ childbirth?.height_of_fundus }}
                        </p>
                    </div>
                    <div class="mt-1 relative">
                        <h2 class="text-md font-medium">Kontraksi Uterus</h2>
                        <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                            {{ childbirth?.uterine_contractions }}
                        </p>
                    </div>
                    <div class="mt-1 relative">
                        <h2 class="text-md font-medium">Kandung Kemih Kosong</h2>
                        <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                            {{ childbirth?.empty_bladder ? 'YA' : 'TIDAK' }}
                        </p>
                    </div>
                    <div class="mt-1 relative">
                        <h2 class="text-md font-medium">Luka Perineum</h2>
                        <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                            {{ childbirth?.perineal_wounds ? 'YA' : 'TIDAK' }}
                        </p>
                    </div>
                    <div class="mt-1 relative">
                        <h2 class="text-md font-medium">Derajat Luka Perineum</h2>
                        <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                            {{ childbirth?.degree_of_perineal_wound }}
                        </p>
                    </div>
                    <div class="mt-1 relative">
                        <h2 class="text-md font-medium">Penjahitan</h2>
                        <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                            {{ childbirth?.tailoring ? 'yA' : 'TIDAK' }}
                        </p>
                    </div>
                </div>
            </fieldset>
            <fieldset class="border border-solid border-gray-300 p-3">
                <legend class="text-lg font-bold">Assesment</legend>
                <div class="mt-1 relative">
                    <h2 class="text-md font-medium">Rincian</h2>
                    <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                        {{ childbirth?.assesment }}
                    </p>
                </div>
            </fieldset>
            <fieldset class="border border-solid border-gray-300 p-3">
                <legend class="text-lg font-bold">Penatalaksanaan Kala 4</legend>
                <div class="mt-1 relative">
                    <h2 class="text-md font-medium">Rincian</h2>
                    <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                        {{ childbirth?.stage_management }}
                    </p>
                </div>
            </fieldset>
            <div class="block my-2">
                <PrescriptionsView :prescriptions="childbirthPrescriptions" />
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted, defineProps } from 'vue'
import PrescriptionsView from '@/components/additional/PrescriptionsView.vue'

const props = defineProps({
    childbirth: {
        type: Object,
        required: true
    },
    prescriptions: {
        type: Array,
        default: () => []
    }
})

const childbirthPrescriptions = ref([])

onMounted(() => {
    childbirthPrescriptions.value = props.prescriptions.filter((val) => val.childbirth_key == 4)
})
</script>
