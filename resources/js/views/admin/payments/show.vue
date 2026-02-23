<template>
    <div class="px-4 pt-6">
        <div
            class="items-center p-5 rounded-md bg-white flex justify-between border border-gray-300"
        >
            <h2
                class="text-xl leading-8 font-bold text-secondary-900 dark:text-white sm:leading-9 sm:truncate"
            >
                Detail Pembayaran
            </h2>
            <router-link
                :to="{ name: 'medical_checkups.index' }"
                class="flex items-center text-sm leading-5 text-white bg-info-700 hover:bg-info-800 focus:ring-4 focus:ring-info-300 font-medium rounded-lg px-5 py-2.5 me-2 mb-2 dark:bg-info-600 dark:hover:bg-info-700 focus:outline-none dark:focus:ring-info-800"
            >
                Kembali
            </router-link>
        </div>

        <div class="p-5 rounded-md bg-white border border-gray-300 mt-10">
            <div class="mb-10">
                <div class="grid grid-cols-2 items-end gap-4">
                    <FormGroup
                        forLabel="id_rekam_medis"
                        isRequired
                        label="Rekam Medis"
                        noShadow
                        :error="$vCreate.id_rekam_medis.$errors[0]?.$message"
                    >
                        <fwb-select
                            v-model="payment.id_rekam_medis"
                            :options="medicalCheckupOptions"
                            placeholder="Pilih Rekam Medis"
                            @change="onChangeMedicalCheckup"
                            :validation-status="`${
                                $vCreate.id_rekam_medis.$error ? 'error' : ''
                            }`"
                            disabled
                        />
                    </FormGroup>

                    <div class="flex justify-end">
                        <router-link
                            :to="{
                                name: 'payments.medical_checkup',
                                params: { id: payment.id_rekam_medis },
                            }"
                            target="_blank"
                            class="inline-flex items-center text-sm leading-5 text-white bg-info-700 hover:bg-info-800 focus:ring-4 focus:ring-info-300 font-medium rounded-lg px-5 py-2.5 dark:bg-info-600 dark:hover:bg-info-700 focus:outline-none dark:focus:ring-info-800"
                        >
                            Lihat Rekam Medis
                        </router-link>
                    </div>
                </div>
            </div>

            <div
                v-if="payment.rekam_medis"
                class="grid grid-cols-1 md:grid-cols-3 gap-y-4 -mx-3 w-full"
            >
                <div class="px-3 mb-6 md:mb-0 space-y-5">
                    <div>
                        <div class="flex items-center justify-between">
                            <label
                                class="block text-md font-medium leading-5 text-black dark:text-white"
                            >
                                Data Pasien
                            </label>
                        </div>
                        <hr class="my-2" />
                        <div class="mt-1 relative">
                            <p
                                class="mt-1 text-sm block w-full dark:bg-secondary-700 dark:text-white text-gray-500 placeholder-secondary-500 dark:placeholder-secondary-400 sm:text-sm"
                            >
                                Nama Pasien:
                                {{ payment.rekam_medis.pasien.nama }}
                            </p>
                            <p
                                class="text-sm block w-full dark:bg-secondary-700 dark:text-white text-gray-500 placeholder-secondary-500 dark:placeholder-secondary-400 sm:text-sm"
                            >
                                Nomor Telepon:
                                {{ payment.rekam_medis.pasien.nomor_telepon }}
                            </p>
                            <p
                                class="text-sm block w-full dark:bg-secondary-700 dark:text-white text-gray-500 placeholder-secondary-500 dark:placeholder-secondary-400 sm:text-sm"
                            >
                                Jenis Kelamin:
                                {{ payment.rekam_medis.pasien.jenis_kelamin }}
                            </p>
                            <p
                                class="text-sm block w-full dark:bg-secondary-700 dark:text-white text-gray-500 placeholder-secondary-500 dark:placeholder-secondary-400 sm:text-sm"
                            >
                                Tanggal Lahir:
                                {{ payment.rekam_medis.pasien.tanggal_lahir }}
                            </p>
                            <p
                                class="text-sm block w-full dark:bg-secondary-700 dark:text-white text-gray-500 placeholder-secondary-500 dark:placeholder-secondary-400 sm:text-sm"
                            >
                                Alamat:
                                {{ payment.rekam_medis.pasien.alamat }}
                            </p>
                        </div>
                    </div>
                </div>

                <div class="px-3 mb-6 md:mb-0 space-y-5">
                    <div>
                        <div class="flex items-center justify-between">
                            <label
                                class="block text-md font-medium leading-5 text-black dark:text-white"
                            >
                                Data Dokter
                            </label>
                        </div>
                        <hr class="my-2" />
                        <div class="mt-1 relative">
                            <p
                                class="mt-1 text-sm block w-full dark:bg-secondary-700 dark:text-white text-gray-500 placeholder-secondary-500 dark:placeholder-secondary-400 sm:text-sm"
                            >
                                Nama Dokter:
                                {{ payment.rekam_medis.pegawai.nama }}
                            </p>
                            <p
                                class="text-sm block w-full dark:bg-secondary-700 dark:text-white text-gray-500 placeholder-secondary-500 dark:placeholder-secondary-400 sm:text-sm"
                            >
                                Nomor SIP:
                                {{ payment.rekam_medis.pegawai.sip }}
                            </p>
                            <p
                                class="text-sm block w-full dark:bg-secondary-700 dark:text-white text-gray-500 placeholder-secondary-500 dark:placeholder-secondary-400 sm:text-sm"
                            >
                                Nomor STR:
                                {{ payment.rekam_medis.pegawai.str }}
                            </p>
                        </div>
                    </div>
                </div>

                <div class="px-3 mb-6 md:mb-0 space-y-5">
                    <div>
                        <div class="flex items-center justify-between">
                            <label
                                class="block text-md font-medium leading-5 text-black dark:text-white"
                            >
                                Tanggal Pemeriksaan
                            </label>
                        </div>
                        <hr class="my-2" />
                        <div class="mt-1 relative">
                            <p
                                class="mt-1 text-sm block w-full dark:bg-secondary-700 dark:text-white text-gray-500 placeholder-secondary-500 dark:placeholder-secondary-400 sm:text-sm"
                            >
                                {{
                                    moment(
                                        payment.rekam_medis.created_at
                                    ).format("YYYY-MM-DD")
                                }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div
            class="items-center p-5 rounded-md bg-white border border-gray-300 flex justify-between mt-10"
        >
            <div class="w-full p-4">
                <div class="flex flex-wrap -mx-3 mb-6">
                    <div class="w-full px-3 mb-6 md:mb-0 space-y-10">
                        <div>
                            <FormGroup
                                forLabel="bpjs"
                                label="Dengan BPJS"
                                noShadow
                            >
                                <fwb-toggle
                                    v-model="payment.bpjs"
                                    placeholder="Dengan BPJS"
                                    disabled
                                />
                            </FormGroup>

                            <div class="my-5"></div>

                            <FormGroup
                                forLabel="Teraphy"
                                :error="$vCreate.teraphy.$errors[0]?.$message"
                            >
                                <fwb-textarea
                                    v-model="payment.teraphy"
                                    id="teraphy"
                                    type="text"
                                    label="Teraphy"
                                    placeholder="Teraphy"
                                    :validation-status="`${
                                        $vCreate.teraphy.$error ? 'error' : ''
                                    }`"
                                    disabled
                                />
                            </FormGroup>
                        </div>

                        <div v-if="payment.rekam_medis">
                            <h2 class="font-bold mb-3">Tindakan</h2>
                            <MedicalTreatmentsView
                                :treatments="payment.rekam_medis.tindakan"
                            />

                            <h2 class="font-bold mt-5 mb-3">Resep Obat</h2>
                            <PrescriptionsView
                                :prescriptions="payment.rekam_medis.obat"
                            />
                        </div>
                    </div>
                </div>

                <div
                    class="my-5 flex items-center justify-end p-4 md:p-5 border-t border-gray-200 rounded-b dark:border-gray-600"
                >
                    <table>
                        <tr>
                            <td>Total Biaya Tindakan</td>
                            <td class="px-5">:</td>
                            <td>
                                {{ moneyFormat(payment.total_tindakan || 0) }}
                            </td>
                        </tr>
                        <tr>
                            <td>Total Harga Obat</td>
                            <td class="px-5">:</td>
                            <td>
                                {{ moneyFormat(payment.total_obat || 0) }}
                            </td>
                        </tr>
                        <tr>
                            <td>Total</td>
                            <td class="px-5">:</td>
                            <td>
                                {{ moneyFormat(payment.total_biaya) }}
                            </td>
                        </tr>
                        <tr>
                            <td>Uang Dibayar</td>
                            <td class="px-5">:</td>
                            <td>
                                {{ moneyFormat(payment.uang_dibayar) }}
                            </td>
                        </tr>

                        <tr>
                            <td>Uang Kembali</td>
                            <td class="px-5">:</td>
                            <td>
                                {{ moneyFormat(payment.uang_kembali) }}
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import "@vuepic/vue-datepicker/dist/main.css";

import moment from "moment";
import MedicalTreatmentsView from "@/components/additional/MedicalTreatmentsView.vue";
import PrescriptionsView from "@/components/additional/PrescriptionsView.vue";

import { onMounted, ref, watchEffect, inject, computed, watch } from "vue";
import FormGroup from "@/components/form/FormGroup.vue";
import {
    FwbFileInput,
    FwbInput,
    FwbSelect,
    FwbRadio,
    FwbTextarea,
    FwbToggle,
} from "flowbite-vue";
import usePayments from "@/composables/payments";

const swal = inject("$swal");
const {
    payment,
    storePayment,
    isLoading,
    $vCreate,
    medicalCheckupOptions,
    getOfficerOptions,
    viewPayment,
} = usePayments();

const props = defineProps(["modelValue"]);
import { moneyFormat } from "@/services/helper";
import { useRoute } from "vue-router";

const emit = defineEmits(["update: modelValue"]);
const route = useRoute();

onMounted(() => {
    viewPayment(route.params.id);
});
</script>
