<template>
    <div class="px-4 pt-6">
        <div
            class="items-center p-5 rounded-md bg-white flex justify-between border border-gray-300"
        >
            <h2
                class="text-xl leading-8 font-bold text-secondary-900 dark:text-white sm:leading-9 sm:truncate"
            >
                Ubah Data Pasien
            </h2>
            <router-link
                :to="{ name: 'patients.index' }"
                class="flex items-center text-sm leading-5 text-white bg-info-700 hover:bg-info-800 focus:ring-4 focus:ring-info-300 font-medium rounded-lg px-5 py-2.5 me-2 mb-2 dark:bg-info-600 dark:hover:bg-info-700 focus:outline-none dark:focus:ring-info-800"
            >
                Kembali
            </router-link>
        </div>

        <div
            class="items-center p-5 rounded-md bg-white border border-gray-300 flex justify-between mt-10"
        >
            <div class="w-full p-4">
                <div class="flex flex-wrap -mx-3 mb-6">
                    <div class="w-full md:w-1/2 px-3 mb-6 md:mb-0 space-y-5">
                        <FormGroup
                            for="nama"
                            isRequired
                            label="Nama Pasien"
                            noShadow
                            :error="$v.nama.$errors[0]?.$message"
                        >
                            <fwb-input
                                v-model="patient.nama"
                                id="nama"
                                type="text"
                                autocomplete="off"
                                placeholder="Nama Pasien"
                                :validation-status="`${
                                    $v.nama.$error ? 'error' : ''
                                }`"
                            />
                        </FormGroup>

                        <FormGroup
                            for="nik"
                            isRequired
                            label="NIK (Nomor Induk Kependudukan)"
                            noShadow
                            :error="$v.nik.$errors[0]?.$message"
                        >
                            <fwb-input
                                v-model="patient.nik"
                                id="nik"
                                type="text"
                                autocomplete="off"
                                placeholder="NIK"
                                :validation-status="`${
                                    $v.nik.$error ? 'error' : ''
                                }`"
                            />
                        </FormGroup>

                        <FormGroup
                            for="alamat"
                            isRequired
                            noShadow
                            :error="$v.alamat.$errors[0]?.$message"
                        >
                            <fwb-textarea
                                v-model="patient.alamat"
                                id="alamat"
                                type="text"
                                autocomplete="off"
                                label="Alamat"
                                :rows="5"
                                placeholder="Alamat"
                                :class="`${
                                    $v.alamat.$error
                                        ? 'bg-red-50 border-red-500 text-red-900 placeholder-red-700 focus:ring-red-500 focus:border-red-500 dark:text-red-500 dark:placeholder-red-500 dark:border-red-50'
                                        : ''
                                }`"
                            />
                        </FormGroup>
                    </div>

                    <div class="w-full md:w-1/2 px-3 mb-6 md:mb-0 space-y-5">
                        <FormGroup
                            for="tanggal_lahir"
                            isRequired
                            label="Tanggal Lahir"
                            noShadow
                            :error="$v.tanggal_lahir.$errors[0]?.$message"
                        >
                            <fwb-input
                                v-model="patient.tanggal_lahir"
                                id="tanggal_lahir"
                                type="date"
                                autocomplete="off"
                                placeholder="Tanggal Lahir"
                                :validation-status="`${
                                    $v.tanggal_lahir.$error ? 'error' : ''
                                }`"
                            />
                        </FormGroup>

                        <FormGroup
                            for="no_telepon"
                            isRequired
                            label="Nomor Telepon"
                            noShadow
                            :error="$v.no_telepon.$errors[0]?.$message"
                        >
                            <fwb-input
                                v-model="patient.no_telepon"
                                placeholder="0812-345-678"
                                :validation-status="`${
                                    $v.no_telepon.$error ? 'error' : ''
                                }`"
                            />
                        </FormGroup>

                        <FormGroup
                            for="jenis_kelamin"
                            isRequired
                            label="Jenis Kelamin"
                            noShadow
                            :error="$v.jenis_kelamin.$errors[0]?.$message"
                        >
                            <div class="flex items-center space-x-6 mt-4">
                                <fwb-radio
                                    v-model="patient.jenis_kelamin"
                                    id="male"
                                    value="L"
                                    name="male"
                                    label="Laki-laki"
                                />
                                <fwb-radio
                                    v-model="patient.jenis_kelamin"
                                    id="female"
                                    value="P"
                                    name="female"
                                    label="Perempuan"
                                />
                            </div>
                        </FormGroup>
                    </div>
                </div>

                <div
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
import { onMounted, inject } from "vue";
import { useRoute } from "vue-router";
import FormGroup from "@/components/form/FormGroup.vue";
import { FwbInput, FwbTextarea, FwbRadio } from "flowbite-vue";
import usePatients from "@/composables/patients";
import Loading from "@/components/Loading.vue";

const swal = inject("$swal");
const route = useRoute();
const { patient, updatePatient, viewPatient, isLoading, $v } = usePatients();

onMounted(() => {
    viewPatient(route.params.id);
});

const submitData = () => {
    swal({
        title: "Apakah anda yakin?",
        showCancelButton: true,
        confirmButtonText: "Ya",
        cancelButtonText: "Tidak",
    }).then((result) => {
        if (result.isConfirmed) {
            updatePatient();
        }
    });
};
</script>
