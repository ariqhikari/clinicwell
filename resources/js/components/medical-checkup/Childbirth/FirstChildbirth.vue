<template>
    <div>
        <div class="flex flex-col gap-y-6">
            <h1 class="text-lg font-bold">Kala 1 Persalinan (Fase Aktif)</h1>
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
                        <h2 class="text-md font-medium">Respirasi</h2>
                        <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                            {{ childbirth?.pulse }}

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
                        <h2 class="text-md font-medium">Tinggi Fundus</h2>
                        <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                            {{ childbirth?.height_of_fundus }}

                        </p>
                    </div>
                    <div class="mt-1 relative">
                        <h2 class="text-md font-medium">Taksiran Berat Janin</h2>
                        <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                            {{ childbirth?.estimated_fetal_weight }}

                        </p>
                    </div>
                    <div class="mt-1 relative">
                        <h2 class="text-md font-medium">Denyut Jantung Janin/Menit</h2>
                        <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                            {{ childbirth?.fetal_heart_rate }}

                        </p>
                    </div>
                    <div class="mt-1 relative">
                        <h2 class="text-md font-medium">Letak Janin</h2>
                        <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                            {{ childbirth?.location_of_the_fetus }}

                        </p>
                    </div>
                    <div class="mt-1 relative">
                        <h2 class="text-md font-medium">Presentasi</h2>
                        <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                            {{ childbirth?.presentation }}

                        </p>
                    </div>
                    <div class="mt-1 relative">
                        <h2 class="text-md font-medium">Jumlah Janin</h2>
                        <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                            {{ childbirth?.number_of_fetuses }}

                        </p>
                    </div>
                    <div class="mt-1 relative">
                        <h2 class="text-md font-medium">Mulai HIS</h2>
                        <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                            {{ childbirth?.start_his }}

                        </p>
                    </div>
                    <div class="mt-1 relative">
                        <h2 class="text-md font-medium">HIS Saat Ini</h2>
                        <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                            {{ childbirth?.current_his }}

                        </p>
                    </div>
                    <div class="mt-1 relative">
                        <h2 class="text-md font-medium">Pemeriksaan Dalam</h2>
                        <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                            {{ childbirth?.internal_examination }}

                        </p>
                    </div>
                    <div class="mt-1 relative">
                        <h2 class="text-md font-medium">Genitalia Eksterna</h2>
                        <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                            {{ childbirth?.external_genitalia }}

                        </p>
                    </div>
                    <div class="mt-1 relative">
                        <h2 class="text-md font-medium">Portio</h2>
                        <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                            {{ childbirth?.portio }}

                        </p>
                    </div>
                    <div class="mt-1 relative">
                        <h2 class="text-md font-medium">Pembukaan</h2>
                        <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                            {{ childbirth?.fetal_opening }}

                        </p>
                    </div>
                    <div class="mt-1 relative">
                        <h2 class="text-md font-medium">Ketuban</h2>
                        <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                            {{ childbirth?.amniotic_fluid }}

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
                <legend class="text-lg font-bold">Penatalaksanaan Kala 1</legend>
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
    childbirthPrescriptions.value = props.prescriptions.filter((val) => val.childbirth_key == 1)
})
</script>
