<template>
    <div class="px-4 pt-6">
        <div
            class="items-center p-5 rounded-md bg-white flex justify-between border border-gray-300"
        >
            <h2
                class="text-xl leading-8 font-bold text-secondary-900 dark:text-white sm:leading-9 sm:truncate"
            >
                Ubah Data Pelayanan Medis
            </h2>
            <router-link
                :to="{ name: 'medical_checkups.index' }"
                class="flex items-center text-sm leading-5 text-white bg-info-700 hover:bg-info-800 focus:ring-4 focus:ring-info-300 font-medium rounded-lg px-5 py-2.5 me-2 mb-2 dark:bg-info-600 dark:hover:bg-info-700 focus:outline-none dark:focus:ring-info-800"
            >
                Kembali
            </router-link>
        </div>

        <div
            class="items-center p-5 rounded-md bg-white border border-gray-300 flex justify-between mt-10"
        >
            <div class="w-full p-4">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-y-4 -mx-3">
                    <div class="px-3 mb-6 md:mb-0 space-y-5">
                        <FormGroup
                            forLabel="id_pasien"
                            isRequired
                            label="Pasien"
                            :error="$vUpdate.id_pasien.$errors[0]?.$message"
                            noShadow
                        >
                            <fwb-select
                                v-model="medical_checkup.id_pasien"
                                :options="patientOptions"
                                placeholder="Pilih Pasien"
                                @change="onChangePatient"
                                :validation-status="`${
                                    $vUpdate.id_pasien.$error ? 'error' : ''
                                }`"
                            />
                        </FormGroup>
                    </div>

                    <div class="px-3 mb-6 md:mb-0 space-y-5">
                        <FormGroup
                            forLabel="id_pegawai"
                            isRequired
                            label="Dokter"
                            :error="$vUpdate.id_pegawai.$errors[0]?.$message"
                            noShadow
                        >
                            <fwb-select
                                v-model="medical_checkup.id_pegawai"
                                :options="doctorOptions"
                                placeholder="Pilih Dokter"
                                @change="onChangeDoctor"
                                :validation-status="`${
                                    $vUpdate.id_pegawai.$error ? 'error' : ''
                                }`"
                            />
                        </FormGroup>
                    </div>

                    <div class="px-3 mb-6 md:mb-0 space-y-5">
                        <FormGroup
                            for="tanggal_pemeriksaan"
                            isRequired
                            label="Tanggal Pemeriksaan"
                            noShadow
                        >
                            <fwb-input
                                v-model="medical_checkup.tanggal_pemeriksaan"
                                id="tanggal_pemeriksaan"
                                type="date"
                                placeholder="Tanggal Pemeriksaan"
                                disabled
                            />
                        </FormGroup>
                    </div>
                </div>

                <div class="flex flex-wrap -mx-3 mt-6">
                    <div class="w-full md:w-1/2 px-3 mb-6 md:mb-0 space-y-5">
                        <div v-if="selectedPatient">
                            <div class="flex items-center justify-between">
                                <label
                                    class="block text-sm font-medium leading-5 text-black dark:text-white"
                                >
                                    Data Pasien
                                </label>
                            </div>
                            <hr class="my-2" />
                            <div class="mt-1 relative">
                                <p
                                    class="mt-1 text-sm block w-full dark:bg-secondary-700 dark:text-white text-gray-500 placeholder-secondary-500 dark:placeholder-secondary-400 sm:text-sm"
                                >
                                    Nama Pasien: {{ selectedPatient.nama }}
                                </p>
                                <p
                                    class="text-sm block w-full dark:bg-secondary-700 dark:text-white text-gray-500 placeholder-secondary-500 dark:placeholder-secondary-400 sm:text-sm"
                                >
                                    Nomor Telepon:
                                    {{ selectedPatient.nomor_telepon }}
                                </p>
                                <p
                                    class="text-sm block w-full dark:bg-secondary-700 dark:text-white text-gray-500 placeholder-secondary-500 dark:placeholder-secondary-400 sm:text-sm"
                                >
                                    Jenis Kelamin:
                                    {{ selectedPatient.jenis_kelamin }}
                                </p>
                                <p
                                    class="text-sm block w-full dark:bg-secondary-700 dark:text-white text-gray-500 placeholder-secondary-500 dark:placeholder-secondary-400 sm:text-sm"
                                >
                                    Tanggal Lahir:
                                    {{ selectedPatient.tanggal_lahir }}
                                </p>
                                <p
                                    class="text-sm block w-full dark:bg-secondary-700 dark:text-white text-gray-500 placeholder-secondary-500 dark:placeholder-secondary-400 sm:text-sm"
                                >
                                    Alamat: {{ selectedPatient.alamat }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="w-full md:w-1/2 px-3 mb-6 md:mb-0 space-y-5">
                        <div v-if="selectedDoctor">
                            <div class="flex items-center justify-between">
                                <label
                                    class="block text-sm font-medium leading-5 text-black dark:text-white"
                                >
                                    Data Dokter
                                </label>
                            </div>
                            <hr class="my-2" />
                            <div class="mt-1 relative">
                                <p
                                    class="mt-1 text-sm block w-full dark:bg-secondary-700 dark:text-white text-gray-500 placeholder-secondary-500 dark:placeholder-secondary-400 sm:text-sm"
                                >
                                    Nama Dokter: {{ selectedDoctor.nama }}
                                </p>
                                <p
                                    class="text-sm block w-full dark:bg-secondary-700 dark:text-white text-gray-500 placeholder-secondary-500 dark:placeholder-secondary-400 sm:text-sm"
                                >
                                    Nomor SIP: {{ selectedDoctor.SIP }}
                                </p>
                                <p
                                    class="text-sm block w-full dark:bg-secondary-700 dark:text-white text-gray-500 placeholder-secondary-500 dark:placeholder-secondary-400 sm:text-sm"
                                >
                                    Nomor STR: {{ selectedDoctor.STR }}
                                </p>
                            </div>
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
                    <div class="w-full px-3 mb-6 md:mb-0 space-y-5">
                        <h2
                            class="inline-flex items-center text-sm leading-5 text-white bg-gray-600 hfont-medium rounded-lg px-12 py-2.5 me-2 mb-2"
                        >
                            Subjective
                        </h2>
                        <FormGroup
                            forLabel="Keluhan"
                            :error="$vUpdate.keluhan.$errors[0]?.$message"
                        >
                            <fwb-textarea
                                v-model="medical_checkup.keluhan"
                                id="Keluhan"
                                type="text"
                                label="Keluhan"
                                placeholder="Keluhan"
                                :validation-status="`${
                                    $vUpdate.keluhan.$error ? 'error' : ''
                                }`"
                            />
                        </FormGroup>

                        <FormGroup
                            forLabel="Konsumsi Obat Saat Ini"
                            :error="
                                $vUpdate.konsumsi_obat_saat_ini.$errors[0]
                                    ?.$message
                            "
                        >
                            <fwb-textarea
                                v-model="medical_checkup.konsumsi_obat_saat_ini"
                                id="Konsumsi Obat Saat Ini"
                                type="text"
                                label="Konsumsi Obat Saat Ini"
                                placeholder="Konsumsi Obat Saat Ini"
                                :validation-status="`${
                                    $vUpdate.konsumsi_obat_saat_ini.$error
                                        ? 'error'
                                        : ''
                                }`"
                            />
                        </FormGroup>

                        <FormGroup
                            forLabel="Alergi Obat"
                            :error="$vUpdate.alergi_obat.$errors[0]?.$message"
                        >
                            <fwb-textarea
                                v-model="medical_checkup.alergi_obat"
                                id="Alergi Obat"
                                type="text"
                                label="Alergi Obat"
                                placeholder="Alergi Obat"
                                :validation-status="`${
                                    $vUpdate.alergi_obat.$error ? 'error' : ''
                                }`"
                            />
                        </FormGroup>

                        <FormGroup
                            forLabel="Riwayat Penyakit Dahulu"
                            :error="
                                $vUpdate.riwayat_penyakit_dahulu.$errors[0]
                                    ?.$message
                            "
                        >
                            <fwb-textarea
                                v-model="
                                    medical_checkup.riwayat_penyakit_dahulu
                                "
                                id="Riwayat Penyakit Dahulu"
                                type="text"
                                label="Riwayat Penyakit Dahulu"
                                placeholder="Riwayat Penyakit Dahulu"
                                :validation-status="`${
                                    $vUpdate.riwayat_penyakit_dahulu.$error
                                        ? 'error'
                                        : ''
                                }`"
                            />
                        </FormGroup>

                        <h2
                            class="inline-flex items-center text-sm leading-5 text-white bg-gray-600 hfont-medium rounded-lg px-12 py-2.5 me-2 mb-2"
                        >
                            Objective
                        </h2>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <FormGroup
                                for="kesadaran"
                                label="Kesadaran"
                                :error="$vUpdate.kesadaran.$errors[0]?.$message"
                            >
                                <fwb-input
                                    v-model="medical_checkup.kesadaran"
                                    id="kesadaran"
                                    placeholder="Kesadaran"
                                    :validation-status="`${
                                        $vUpdate.kesadaran.$error ? 'error' : ''
                                    }`"
                                />
                            </FormGroup>

                            <FormGroup
                                for="tekanan_darah"
                                label="Tekanan Darah (mmHg)"
                                :error="
                                    $vUpdate.tekanan_darah.$errors[0]?.$message
                                "
                            >
                                <fwb-input
                                    v-model="medical_checkup.tekanan_darah"
                                    id="tekanan_darah"
                                    placeholder="Tekanan Darah"
                                    :validation-status="`${
                                        $vUpdate.tekanan_darah.$error
                                            ? 'error'
                                            : ''
                                    }`"
                                />
                            </FormGroup>

                            <FormGroup
                                for="nadi"
                                label="Nadi (x/mnt)"
                                :error="$vUpdate.nadi.$errors[0]?.$message"
                            >
                                <fwb-input
                                    v-model="medical_checkup.nadi"
                                    id="nadi"
                                    type="number"
                                    placeholder="Nadi"
                                    :validation-status="`${
                                        $vUpdate.nadi.$error ? 'error' : ''
                                    }`"
                                />
                            </FormGroup>

                            <FormGroup
                                for="pernafasan"
                                label="Pernafasan (x/mnt)"
                                :error="
                                    $vUpdate.pernafasan.$errors[0]?.$message
                                "
                            >
                                <fwb-input
                                    v-model="medical_checkup.pernafasan"
                                    id="pernafasan"
                                    type="number"
                                    placeholder="Pernafasan"
                                    :validation-status="`${
                                        $vUpdate.pernafasan.$error
                                            ? 'error'
                                            : ''
                                    }`"
                                />
                            </FormGroup>

                            <FormGroup
                                for="suhu"
                                label="Suhu (C)"
                                :error="$vUpdate.suhu.$errors[0]?.$message"
                            >
                                <fwb-input
                                    v-model="medical_checkup.suhu"
                                    id="suhu"
                                    type="number"
                                    placeholder="Suhu"
                                    :validation-status="`${
                                        $vUpdate.suhu.$error ? 'error' : ''
                                    }`"
                                />
                            </FormGroup>

                            <FormGroup
                                for="saturasi O2"
                                label="Saturasi O2 (%)"
                                :error="$vUpdate.saturasi.$errors[0]?.$message"
                            >
                                <fwb-input
                                    v-model="medical_checkup.saturasi"
                                    id="saturasi O2"
                                    type="number"
                                    placeholder="Saturasi O2"
                                    :validation-status="`${
                                        $vUpdate.saturasi.$error ? 'error' : ''
                                    }`"
                                />
                            </FormGroup>
                        </div>

                        <FormGroup
                            forLabel="Fisik"
                            :error="$vUpdate.fisik.$errors[0]?.$message"
                        >
                            <fwb-textarea
                                v-model="medical_checkup.fisik"
                                id="Fisik"
                                type="text"
                                label="Fisik"
                                placeholder="Fisik"
                                :error="$vUpdate.fisik.$errors[0]?.$message"
                            />
                        </FormGroup>

                        <h2
                            class="inline-flex items-center text-sm leading-5 text-white bg-gray-600 hfont-medium rounded-lg px-12 py-2.5 me-2 mb-2"
                        >
                            Assesment
                        </h2>
                        <FormGroup
                            forLabel="Assesment"
                            :error="$vUpdate.assesment.$errors[0]?.$message"
                        >
                            <fwb-textarea
                                v-model="medical_checkup.assesment"
                                id="Assesment"
                                type="text"
                                label="Assesment"
                                placeholder="Assesment"
                                :error="$vUpdate.assesment.$errors[0]?.$message"
                            />
                        </FormGroup>

                        <h2
                            class="inline-flex items-center text-sm leading-5 text-white bg-gray-600 hfont-medium rounded-lg px-12 py-2.5 me-2 mb-2"
                        >
                            Plan
                        </h2>
                        <FormGroup
                            forLabel="Plan"
                            :error="$vUpdate.plan.$errors[0]?.$message"
                        >
                            <fwb-textarea
                                v-model="medical_checkup.plan"
                                id="Plan"
                                type="text"
                                label="Plan"
                                placeholder="Plan"
                                :error="$vUpdate.plan.$errors[0]?.$message"
                            />
                        </FormGroup>

                        <h2
                            class="inline-flex items-center text-sm leading-5 text-white bg-gray-600 hfont-medium rounded-lg px-12 py-2.5 me-2 mb-2"
                        >
                            Tindakan
                        </h2>
                        <MedicalTreatments
                            v-model="medical_checkup.tindakan"
                            :treatmentOptions="treatmentOptions"
                        />

                        <h2
                            class="inline-flex items-center text-sm leading-5 text-white bg-gray-600 hfont-medium rounded-lg px-12 py-2.5 me-2 mb-2"
                        >
                            Resep Obat
                        </h2>
                        <Prescriptions
                            v-model="medical_checkup.obat"
                            :medicineOptions="medicineOptions"
                        />
                    </div>
                </div>

                <div
                    v-if="user.role == 'Dokter'"
                    class="flex items-center justify-end p-4 md:p-5 border-t border-gray-200 rounded-b dark:border-gray-600"
                >
                    <button
                        type="button"
                        @click="submitData"
                        data-modal-target="confirm-modal"
                        data-modal-toggle="confirm-modal"
                        class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800"
                        :disabled="isLoading"
                    >
                        <Loading v-if="isLoading" />
                        <span v-else>Simpan</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import "@vuepic/vue-datepicker/dist/main.css";

import MedicalTreatments from "@/components/additional/MedicalTreatments.vue";
import Prescriptions from "@/components/additional/Prescriptions.vue";

import { onMounted, ref, watchEffect, inject, computed } from "vue";
import FormGroup from "@/components/form/FormGroup.vue";
import {
    FwbFileInput,
    FwbInput,
    FwbSelect,
    FwbRadio,
    FwbTextarea,
} from "flowbite-vue";
import useMedicalCheckups from "@/composables/medical_checkups";
import { useRoute } from "vue-router";

import useAuth from "@/composables/auth";

const { user } = useAuth();

const swal = inject("$swal");
const route = useRoute();
const {
    medical_checkup,
    updateMedicalCheckup,
    isLoading,
    $vUpdate,
    patientOptions,
    doctorOptions,
    getPatientOptions,
    getDoctorOptions,
    viewMedicalCheckup,
    treatmentOptions,
    medicineOptions,
    getTreatmentOptions,
    getMedicineOptions,
} = useMedicalCheckups();

const selectedDoctor = ref(null);
const selectedPatient = ref(null);

// const onChangeDate = () => {
//     if (medical_checkup.value.date && medical_checkup.value.id_pegawai) getSchedules(medical_checkup.value.doctor_id, medical_checkup.value.date)
// }

const onChangePatient = () => {
    const patient = patientOptions.value.find(
        (val) => val.value == medical_checkup.value.id_pasien
    );
    selectedPatient.value = patient.patient;
};

const onChangeDoctor = () => {
    const doctor = doctorOptions.value.find(
        (val) => val.value == medical_checkup.value.id_pegawai
    );
    console.log(doctor);
    selectedDoctor.value = doctor.doctor;
};

const submitData = () => {
    swal({
        title: "Apakah anda yakin?",
        showCancelButton: true,
        confirmButtonText: "Ya",
        cancelButtonText: "Tidak",
    }).then((result) => {
        if (result.isConfirmed) {
            updateMedicalCheckup();
        }
    });
};

onMounted(() => {
    viewMedicalCheckup(route.params.id);
    getPatientOptions();
    getDoctorOptions();
    getTreatmentOptions();
    getMedicineOptions();
});

// Compute the total cost
const totalBiayaTindakan = computed(() => {
    const total = medical_checkup.value.tindakan.reduce((acc, tindakan) => {
        return acc + tindakan.biaya;
    }, 0);

    if (isNaN(total)) {
        if (medical_checkup.value.total_tindakan) {
            return medical_checkup.value.total_tindakan;
        }
        return 0;
    }

    return total;
});

const totalHargaObat = computed(() => {
    const total = medical_checkup.value.obat.reduce((acc, obat) => {
        return acc + obat.harga;
    }, 0);

    if (isNaN(total)) {
        if (medical_checkup.value.total_obat) {
            return medical_checkup.value.total_obat;
        }
        return 0;
    }

    return total;
});

const totalBiaya = computed(() => {
    return (totalBiayaTindakan.value || 0) + (totalHargaObat.value || 0);
});
</script>
