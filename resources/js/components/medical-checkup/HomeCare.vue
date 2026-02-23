<template>
    <div class="rounded-md bg-white p-6 border border-gray-300">
        <div class="items-center flex justify-between">
            <div class="w-full flex flex-col gap-y-6">
                <div class="rounded-md bg-white">
                    <fwb-tabs v-model="activeTab" variant="pills" class="p-5">
                        <fwb-tab name="anamnesa" title="Anamnesa">
                            <div class="flex flex-col gap-y-6">
                                <div class="mt-1 relative">
                                    <h2 class="text-md font-medium">Keluhan</h2>
                                    <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                        {{ medicalCheckup.complaint }}
                                    </p>
                                </div>

                                <div class="mt-1 relative">
                                    <h2 class="text-md font-medium">Riwayat Penyakit Dahulu</h2>
                                    <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                        {{ medicalCheckup.past_medical_history }}
                                    </p>
                                </div>

                                <div class="mt-1 relative">
                                    <h2 class="text-md font-medium">Riwayat Penyakit Keluarga</h2>
                                    <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                        {{ medicalCheckup.current_medical_history }}
                                    </p>
                                </div>

                                <div class="mt-1 relative">
                                    <h2 class="text-md font-medium">Riwayat Alergi</h2>
                                    <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                        {{ medicalCheckup.allergy_history }}
                                    </p>
                                </div>
                            </div>
                        </fwb-tab>

                        <fwb-tab name="fisik" title="Pemeriksaan Fisik">
                            <div class="flex flex-col gap-y-6">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div class="mt-1 relative">
                                        <h2 class="text-md font-medium">Tekanan Darah</h2>
                                        <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                            {{ medicalCheckup.tension }}
                                        </p>
                                    </div>

                                    <div class="mt-1 relative">
                                        <h2 class="text-md font-medium">Nadi</h2>
                                        <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                            {{ medicalCheckup.pulse }}
                                        </p>
                                    </div>

                                    <div class="mt-1 relative">
                                        <h2 class="text-md font-medium">RR</h2>
                                        <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                            {{ medicalCheckup.respiratory_rate }}
                                        </p>
                                    </div>

                                    <div class="mt-1 relative">
                                        <h2 class="text-md font-medium">Suhu</h2>
                                        <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                            {{ medicalCheckup.temperature }}
                                        </p>
                                    </div>
                                </div>

                                <div class="mt-1 relative">
                                    <h2 class="text-md font-medium">Sistem Penafasan</h2>
                                    <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                        {{ medicalCheckup.home_care.respiratory_system }}
                                    </p>
                                </div>

                                <div class="mt-1 relative">
                                    <h2 class="text-md font-medium">Sistem Pencernaan</h2>
                                    <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                        {{ medicalCheckup.home_care.digestive_system }}
                                    </p>
                                </div>

                                <div class="mt-1 relative">
                                    <h2 class="text-md font-medium">Sistem Kardiovaskuler</h2>
                                    <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                        {{ medicalCheckup.home_care.cardiovascular_system }}
                                    </p>
                                </div>

                                <div class="mt-1 relative">
                                    <h2 class="text-md font-medium">Sistem Persyarafan</h2>
                                    <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                        {{ medicalCheckup.home_care.neural_system }}
                                    </p>
                                </div>

                                <div class="mt-1 relative">
                                    <h2 class="text-md font-medium">Sistem Musculoskeletal</h2>
                                    <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                        {{ medicalCheckup.home_care.musculoskeletal_system }}
                                    </p>
                                </div>

                                <div class="mt-1 relative">
                                    <h2 class="text-md font-medium">Sistem Integument</h2>
                                    <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                        {{ medicalCheckup.home_care.integument_system }}
                                    </p>
                                </div>

                                <div class="mt-1 relative">
                                    <h2 class="text-md font-medium">Sistem Endokrin</h2>
                                    <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                        {{ medicalCheckup.home_care.endocrine_system }}
                                    </p>
                                </div>

                                <div class="mt-1 relative">
                                    <h2 class="text-md font-medium">Sistem Perkemihan</h2>
                                    <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                        {{ medicalCheckup.home_care.urinary_system }}
                                    </p>
                                </div>

                                <div class="mt-1 relative">
                                    <h2 class="text-md font-medium">Sistem Penginderaan</h2>
                                    <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                        {{ medicalCheckup.home_care.sensory_system }}
                                    </p>
                                </div>

                                <div class="mt-1 relative">
                                    <h2 class="text-md font-medium">Sistem Reproduksi</h2>
                                    <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                        {{ medicalCheckup.home_care.reproduction_system }}
                                    </p>
                                </div>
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
</template>

<script setup>
import { ref, defineProps } from 'vue'
import { FwbTab, FwbTabs, FwbInput, FwbTextarea } from 'flowbite-vue'
import FormGroup from '@/components/form/FormGroup.vue'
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
