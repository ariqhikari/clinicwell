<template>
    <div class="flex flex-col space-y-4">
        <div class="rounded-md bg-white p-6 border border-gray-300">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-y-4 -mx-3">
                <div class="px-3 mb-6 md:mb-0 space-y-5">
                    <div class="mt-1 relative">
                        <h2 class="text-md font-medium">Nama Bayi</h2>
                        <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                            {{ medicalCheckup?.new_born?.baby_name }}
                        </p>
                    </div>
                </div>

                <div class="px-3 mb-6 md:mb-0 space-y-5">
                    <div class="mt-1 relative">
                        <h2 class="text-md font-medium">Nama Bapa</h2>
                        <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                            {{ medicalCheckup?.new_born?.father_name }}
                        </p>
                    </div>
                </div>

                <div class="px-3 mb-6 md:mb-0 space-y-5">
                    <div class="mt-1 relative">
                        <h2 class="text-md font-medium">Tgl. Lahir</h2>
                        <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                            {{ medicalCheckup?.new_born?.baby_birth_date }}
                        </p>
                    </div>
                </div>

                <div class="px-3 mb-6 md:mb-0 space-y-5">
                    <div class="mt-1 relative">
                        <h2 class="text-md font-medium">Jam Lahir</h2>
                        <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                            {{ medicalCheckup?.new_born?.baby_birth_time }}
                        </p>
                    </div>
                </div>

                <div class="px-3 mb-6 md:mb-0 space-y-5 col-span-2">
                    <div class="mt-1 relative">
                        <h2 class="text-md font-medium">Riwayat Penyulit Persalinan</h2>
                        <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                            {{ medicalCheckup?.new_born?.childbirth_complications }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="rounded-md bg-white p-6 border border-gray-300">
            <div class="items-center flex justify-between">
                <div class="w-full flex flex-col gap-y-6">
                    <div class="rounded-md bg-white">
                        <fwb-tabs v-model="activeTab" variant="pills" class="p-5">
                            <fwb-tab name="anamnesa" title="anamnesa" >
                                <div class="flex flex-col gap-y-6">
                                    <fieldset class="border border-solid border-gray-300 p-3">
                                        <legend class="text-lg font-bold">Subjektif</legend>

                                        <div class="mt-1 relative">
                                            <h2 class="text-md font-medium">Rincian</h2>
                                            <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                                {{ medicalCheckup?.new_born?.subjective }}
                                            </p>
                                        </div>
                                    </fieldset>

                                    <fieldset class="border border-solid border-gray-300 p-3">
                                        <legend class="text-lg font-bold">Objektif</legend>
                                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                            <div class="mt-1 relative">
                                                <h2 class="text-md font-medium">Berat Badan</h2>
                                                <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                                    {{ medicalCheckup?.new_born?.weight }}
                                                </p>
                                            </div>

                                            <div class="mt-1 relative">
                                                <h2 class="text-md font-medium">Panjang/Tinggi Badan</h2>
                                                <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                                    {{ medicalCheckup?.new_born?.height }}
                                                </p>
                                            </div>

                                            <div class="mt-1 relative">
                                                <h2 class="text-md font-medium">Lingkar Kepala</h2>
                                                <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                                    {{ medicalCheckup?.new_born?.head_circumference }}
                                                </p>
                                            </div>

                                            <div class="mt-1 relative">
                                                <h2 class="text-md font-medium">Denyut Jantung Bayi</h2>
                                                <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                                    {{ medicalCheckup?.new_born?.heart_rate }}
                                                </p>
                                            </div>

                                            <div class="mt-1 relative">
                                                <h2 class="text-md font-medium">Respirasi</h2>
                                                <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                                    {{ medicalCheckup?.respiratory_rate }}
                                                </p>
                                            </div>

                                            <div class="mt-1 relative">
                                                <h2 class="text-md font-medium">Suhu Tubuh (Celcius)</h2>
                                                <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                                    {{ medicalCheckup?.temperature }}
                                                </p>
                                            </div>

                                            <div class="mt-1 relative">
                                                <h2 class="text-md font-medium">IMD (YA/TDK)</h2>
                                                <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                                    {{ medicalCheckup?.new_born?.imd_status ? 'YA' : 'TIDAK' }}
                                                </p>
                                            </div>

                                            <div class="mt-1 relative">
                                                <h2 class="text-md font-medium">Caput Kepala (YA/TDK)</h2>
                                                <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                                    {{ medicalCheckup?.new_born?.head_caput ? 'YA' : 'TIDAK' }}
                                                </p>
                                            </div>

                                            <div class="mt-1 relative">
                                                <h2 class="text-md font-medium">Cephal Hematoma</h2>
                                                <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                                    {{ medicalCheckup?.new_born?.cephal_hematoma ? 'YA' : 'TIDAK' }}
                                                </p>
                                            </div>

                                            <div class="mt-1 relative">
                                                <h2 class="text-md font-medium">FRAKTUR</h2>
                                                <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                                    {{ medicalCheckup?.new_born?.fraktur ? 'YA' : 'TIDAK' }}
                                                </p>
                                            </div>

                                            <div class="mt-1 relative">
                                                <h2 class="text-md font-medium">SIANOSIS</h2>
                                                <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                                    {{ medicalCheckup?.new_born?.sianosis ? 'YA' : 'TIDAK' }}
                                                </p>
                                            </div>

                                            <div class="mt-1 relative">
                                                <h2 class="text-md font-medium">GENETALIA</h2>
                                                <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                                    {{ medicalCheckup?.new_born?.genetalia ? 'YA' : 'TIDAK' }}
                                                </p>
                                            </div>

                                            <div class="mt-1 relative">
                                                <h2 class="text-md font-medium">BUANG AIR KECIL</h2>
                                                <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                                    {{ medicalCheckup?.new_born?.urination ? 'YA' : 'TIDAK' }}
                                                </p>
                                            </div>

                                            <div class="mt-1 relative">
                                                <h2 class="text-md font-medium">BUANG AIR BESAR</h2>
                                                <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                                    {{ medicalCheckup?.new_born?.defecate ? 'YA' : 'TIDAK' }}
                                                </p>
                                            </div>

                                            <div class="mt-1 relative">
                                                <h2 class="text-md font-medium">REFLEKS HISAP</h2>
                                                <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                                    {{ medicalCheckup?.new_born?.suck_reflex ? 'YA' : 'TIDAK' }}
                                                </p>
                                            </div>

                                            <div class="mt-1 relative">
                                                <h2 class="text-md font-medium">KUNING 24 JAM</h2>
                                                <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                                    {{ medicalCheckup?.new_born?.yellow_24 ? 'YA' : 'TIDAK' }}
                                                </p>
                                            </div>

                                            <div class="mt-1 relative">
                                                <h2 class="text-md font-medium">PENYUNYIKAN VITAMIN K</h2>
                                                <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                                    {{ medicalCheckup?.new_born?.vit_k_injection ? 'YA' : 'TIDAK' }}
                                                </p>
                                            </div>

                                            <div class="mt-1 relative">
                                                <h2 class="text-md font-medium">IMUNISASI HEPATITIS B 0</h2>
                                                <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                                    {{ medicalCheckup?.new_born?.hepatitis_imunization ? 'YA' : 'TIDAK' }}
                                                </p>
                                            </div>
                                        </div>
                                    </fieldset>

                                    <fieldset class="border border-solid border-gray-300 p-3">
                                        <legend class="text-lg font-bold">Assesment</legend>

                                        <div class="mt-1 relative">
                                            <h2 class="text-md font-medium">Rincian</h2>
                                            <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                                {{ medicalCheckup?.new_born?.assesment }}
                                            </p>
                                        </div>
                                    </fieldset>

                                    <fieldset class="border border-solid border-gray-300 p-3">
                                        <legend class="text-lg font-bold">Perencanaan Pelayanan</legend>

                                        <div class="mt-1 relative">
                                            <h2 class="text-md font-medium">Rincian</h2>
                                            <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                                {{ medicalCheckup?.new_born?.service_planning }}
                                            </p>
                                        </div>
                                    </fieldset>

                                    <fieldset class="border border-solid border-gray-300 p-3">
                                        <legend class="text-lg font-bold">Konseling</legend>
                                        <div class="mt-1 relative">
                                            <h2 class="text-md font-medium">Rincian</h2>
                                            <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                                {{ medicalCheckup?.new_born?.counseling }}
                                            </p>
                                        </div>
                                    </fieldset>
                                </div>
                            </fwb-tab>
                            <fwb-tab name="tindakan" title="Tindakan">
                                <MedicalTreatmentsView :treatments="medicalCheckup.treatments" />
                            </fwb-tab>
                            <fwb-tab name="resep" title="Resep Obat">
                                <PrescriptionsView :prescriptions="medicalCheckup.prescriptions" />
                            </fwb-tab>
                        </fwb-tabs>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, defineProps } from 'vue'
import { FwbTab, FwbTabs } from 'flowbite-vue'
import MedicalTreatmentsView from '@/components/additional/MedicalTreatmentsView.vue'
import PrescriptionsView from '@/components/additional/PrescriptionsView.vue'

const activeTab = ref('anamnesa')

defineProps({
    medicalCheckup: {
        type: Object,
        required: true
    }
})
</script>
