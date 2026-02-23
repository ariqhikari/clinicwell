<template>
    <div class="w-full flex flex-col gap-y-6">
        <DentistColorIndicator />

        <div class="rounded-md bg-white p-6 border border-gray-300">
            <fwb-tabs v-model="activeTab" variant="pills" class="p-5">
                <fwb-tab name="odontogram" title="Odontogram">
                    <div class="flex flex-col gap-y-6">
                        <div class="w-full overflow-x-auto">
                            <DestistOdontogram />

                            <template v-if="medicalCheckup && medicalCheckup.intra_orally.length">
                                <div v-for="intraOral in medicalCheckup.intra_orally">
                                    <input type="hidden" :id="`${intraOral.position}-color`"
                                        :value="intraOral.dental_condition.color">
                                    <input type="hidden" :id="`${intraOral.position}-condition`"
                                        :value="intraOral.dental_condition.name">
                                </div>
                            </template>

                            <h2 class="text-lg font-bold mt-10 mb-5">Riwayat Pemeriksaan</h2>

                            <div class="relative overflow-x-auto sm:rounded-lg">
                                <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
                                    <thead
                                        class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                                        <tr>
                                            <th scope="col" class="px-6 py-3">
                                                Tanggal
                                            </th>
                                            <th scope="col" class="px-6 py-3">
                                                Posisi Gigi
                                            </th>
                                            <th scope="col" class="px-6 py-3">
                                                Kondisi
                                            </th>
                                            <th scope="col" class="px-6 py-3">
                                                ICD
                                            </th>
                                            <th scope="col" class="px-6 py-3">
                                                Diagnosa
                                            </th>
                                            <th scope="col" class="px-6 py-3">
                                                Anamnesa
                                            </th>
                                            <th scope="col" class="px-6 py-3">
                                                Tindakan
                                            </th>
                                            <th scope="col" class="px-6 py-3">
                                                Pemeriksa
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <template v-if="medicalCheckup && medicalCheckup.intra_orally.length">
                                            <tr v-for="intraOral in medicalCheckup.intra_orally"
                                                class="odd:bg-white odd:hover:bg-gray-50 odd:dark:bg-gray-900 even:bg-gray-50 even:hover:bg-gray-100 even:dark:bg-gray-800 border-b dark:border-gray-700">
                                                <td class="px-6 py-4">
                                                    {{ toDatetimeFormat(intraOral.created_at) }}
                                                </td>
                                                <td class="px-6 py-4">
                                                    {{ intraOral.position }}
                                                </td>
                                                <td class="px-6 py-4">
                                                    <div class="flex items-center gap-2">
                                                        <div class="border border-black"
                                                            :style="`width: 16px; height: 16px; background-color: ${intraOral.dental_condition.color}`">
                                                        </div>
                                                        {{ intraOral.dental_condition.name }}
                                                    </div>
                                                </td>
                                                <td class="px-6 py-4">
                                                    {{ intraOral.dental_icd.name }}
                                                </td>
                                                <td class="px-6 py-4">
                                                    {{ intraOral.diagnosa }}
                                                </td>
                                                <td class="px-6 py-4">
                                                    {{ intraOral.anamnesa }}
                                                </td>
                                                <td class="px-6 py-4">
                                                    {{ intraOral.action }}
                                                </td>
                                                <td class="px-6 py-4">
                                                    {{ intraOral.user.name }}
                                                </td>
                                            </tr>
                                        </template>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </fwb-tab>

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

                <fwb-tab name="tambahan" title="Keterangan Tambahan">
                    <div>
                        <fieldset class="border border-solid border-gray-300 p-3 mb-5">
                            <legend class="text-lg font-bold">Occlusi</legend>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                    {{ medicalCheckup.odontogram.occlusi_option }}
                                </p>

                                <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                    {{ medicalCheckup.odontogram.occlusi_value }}
                                </p>
                            </div>
                        </fieldset>

                        <fieldset class="border border-solid border-gray-300 p-3 mb-5">
                            <legend class="text-lg font-bold">Torus Palatinus</legend>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                    {{ medicalCheckup.odontogram.torus_palatinus_option }}
                                </p>

                                <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                    {{ medicalCheckup.odontogram.torus_palatinus_value }}
                                </p>
                            </div>
                        </fieldset>

                        <fieldset class="border border-solid border-gray-300 p-3 mb-5">
                            <legend class="text-lg font-bold">Torus Mandibularis</legend>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                    {{ medicalCheckup.odontogram.torus_mandibularis_option }}
                                </p>

                                <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                    {{ medicalCheckup.odontogram.torus_mandibularis_value }}
                                </p>
                            </div>
                        </fieldset>

                        <fieldset class="border border-solid border-gray-300 p-3 mb-5">
                            <legend class="text-lg font-bold">Palatum</legend>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                    {{ medicalCheckup.odontogram.palatum_option }}
                                </p>

                                <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                    {{ medicalCheckup.odontogram.palatum_value }}
                                </p>
                            </div>
                        </fieldset>

                        <fieldset class="border border-solid border-gray-300 p-3 mb-5">
                            <legend class="text-lg font-bold">Diastema</legend>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                    {{ medicalCheckup.odontogram.diastema_option }}
                                </p>

                                <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                    {{ medicalCheckup.odontogram.diastema_value }}
                                </p>
                            </div>
                        </fieldset>

                        <fieldset class="border border-solid border-gray-300 p-3 mb-5">
                            <legend class="text-lg font-bold">Gigi Anomali</legend>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                    {{ medicalCheckup.odontogram.anomaly_option }}
                                </p>

                                <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                    {{ medicalCheckup.odontogram.anomaly_value }}
                                </p>
                            </div>
                        </fieldset>

                        <fieldset class="border border-solid border-gray-300 p-3 mb-5">
                            <legend class="text-lg font-bold">Lain-lain</legend>

                            <div class="grid grid-cols-1 gap-6">
                                <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                    {{ medicalCheckup.odontogram.others }}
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
</template>

<script setup>
import { ref, defineProps } from 'vue'
import { FwbTab, FwbTabs, FwbInput, FwbTextarea } from 'flowbite-vue'
import MedicalTreatmentsView from '@/components/additional/MedicalTreatmentsView.vue'
import PrescriptionsView from '@/components/additional/PrescriptionsView.vue'
import DentistColorIndicator from './dentist/ColorIndicator.vue'
import DestistOdontogram from './dentist/Odontogram.vue'
import { toDatetimeFormat } from '@/helpers/date'

const activeTab = ref('odontogram')

defineProps({
    medicalCheckup: {
        type: Object,
        required: true
    }
})
</script>
