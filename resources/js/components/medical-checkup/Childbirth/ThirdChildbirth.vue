<template>
    <div>
        <div class="flex flex-col gap-y-6">
            <h1 class="text-lg font-bold">Kala 3 Persalinan</h1>
            <div class="mt-1 relative">
                <h2 class="text-md font-medium">Tgl./Jam Pemeriksaan</h2>
                <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                    {{ childbirth?.checkup_date }}
                </p>
            </div>
            <div class="mt-1 relative">
                <h2 class="text-md font-medium">Kesadaran</h2>
                <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                    {{ childbirth?.awareness }}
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
                        <h2 class="text-md font-medium">Pemberian Oksitosin (Kali)</h2>
                        <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                            {{ childbirth?.administration_of_oxytocin }}
                        </p>
                    </div>
                    <div class="mt-1 relative">
                        <h2 class="text-md font-medium">Pelepasan Plasenta</h2>
                        <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                            {{ childbirth?.removal_of_the_placenta ? 'YA' : 'TIDAK' }}
                        </p>
                    </div>
                    <div class="mt-1 relative">
                        <h2 class="text-md font-medium">Pengeluaran Plasenta (Menit)</h2>
                        <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                            {{ childbirth?.expulsion_of_the_placenta }}
                        </p>
                    </div>
                    <div class="mt-1 relative">
                        <h2 class="text-md font-medium">Jam Plasenta Lahir</h2>
                        <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                            {{ childbirth?.time_of_placenta_birth }}
                        </p>
                    </div>
                    <div class="mt-1 relative">
                        <h2 class="text-md font-medium">Manual Plasenta</h2>
                        <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                            {{ childbirth?.placenta_manual ? 'YA' : 'TIDAK' }}
                        </p>
                    </div>
                    <div class="mt-1 relative">
                        <h2 class="text-md font-medium">Kotiledon Utuh</h2>
                        <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                            {{ childbirth?.intact_cotyledons ? 'YA' : 'TIDAK' }}
                        </p>
                    </div>
                    <div class="mt-1 relative">
                        <h2 class="text-md font-medium">Selaput Utuh</h2>
                        <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                            {{ childbirth?.intact_membranes ? 'YA' : 'TIDAK' }}
                        </p>
                    </div>
                    <div class="mt-1 relative">
                        <h2 class="text-md font-medium">Pendarahan (CC)</h2>
                        <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                            {{ childbirth?.bleeding }}
                        </p>
                    </div>
                    <div class="mt-1 relative">
                        <h2 class="text-md font-medium">Lama Kala 3</h2>
                        <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                            {{ childbirth?.long_time }}
                        </p>
                    </div>
                    <div class="mt-1 relative">
                        <h2 class="text-md font-medium">Kontraksi Uterus</h2>
                        <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                            {{ childbirth?.uterine_contractions ? 'YA' : 'TIDAK' }}
                        </p>
                    </div>
                </div>
            </fieldset>
            <fieldset class="border border-solid border-gray-300 p-3">
                <legend class="text-lg font-bold">Assesment</legend>
                <div class="mt-1 relative">
                    <h2 class="text-md font-medium">Rincian</h2>
                    <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                        {{ childbirth?.stage_management }}
                    </p>
                </div>
            </fieldset>
            <fieldset class="border border-solid border-gray-300 p-3">
                <legend class="text-lg font-bold">Penatalaksanaan Kala 3</legend>
                <div class="mt-1 relative">
                    <h2 class="text-md font-medium">Rincian</h2>
                    <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                        {{ childbirth?.assesment }}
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
    childbirthPrescriptions.value = props.prescriptions.filter((val) => val.childbirth_key == 3)
})
</script>
