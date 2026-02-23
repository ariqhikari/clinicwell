<template>
    <div class="px-4 pt-6">
        <div
            class="items-center p-5 rounded-md bg-white flex justify-between border border-gray-300"
        >
            <h2
                class="text-xl leading-8 font-bold text-secondary-900 dark:text-white sm:leading-9 sm:truncate"
            >
                Tambah Data Pegawai
            </h2>
            <router-link
                :to="{ name: 'officers.index' }"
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
                            label="Nama Pegawai"
                            noShadow
                        >
                            <fwb-input
                                v-model="officer.nama"
                                placeholder="Nama Pegawai"
                                :validation-status="`${
                                    $vCreate.nama.$error ? 'error' : ''
                                }`"
                            >
                                <template #validationMessage>
                                    {{ $vCreate.nama.$errors[0]?.$message }}
                                </template>
                            </fwb-input>
                        </FormGroup>

                        <FormGroup
                            for="sip"
                            isRequired
                            label="Nomor SIP (Surat Izin Praktek)"
                            noShadow
                        >
                            <fwb-input
                                v-model="officer.sip"
                                placeholder="SIP"
                                type="number"
                                :validation-status="`${
                                    $vCreate.sip.$error ? 'error' : ''
                                }`"
                            >
                                <template #validationMessage>
                                    {{ $vCreate.sip.$errors[0]?.$message }}
                                </template>
                            </fwb-input>
                        </FormGroup>

                        <FormGroup
                            for="str"
                            isRequired
                            label="STR (Surat Tanda Registrasi)"
                            noShadow
                        >
                            <fwb-input
                                v-model="officer.str"
                                placeholder="STR"
                                type="number"
                                :validation-status="`${
                                    $vCreate.str.$error ? 'error' : ''
                                }`"
                            >
                                <template #validationMessage>
                                    {{ $vCreate.str.$errors[0]?.$message }}
                                </template>
                            </fwb-input>
                        </FormGroup>

                        <FormGroup
                            for="no_telepon"
                            isRequired
                            label="Nomor Telepon"
                            noShadow
                        >
                            <fwb-input
                                v-model="officer.no_telepon"
                                placeholder="0812-345-678"
                                :validation-status="`${
                                    $vCreate.no_telepon.$error ? 'error' : ''
                                }`"
                            >
                                <template #validationMessage>
                                    {{
                                        $vCreate.no_telepon.$errors[0]?.$message
                                    }}
                                </template>
                            </fwb-input>
                        </FormGroup>

                        <FormGroup
                            for="alamat"
                            isRequired
                            label="Alamat"
                            noShadow
                        >
                            <fwb-textarea
                                v-model="officer.alamat"
                                id="alamat"
                                type="text"
                                autocomplete="off"
                                placeholder="Alamat"
                                label=""
                                :rows="5"
                                :class="`${
                                    $vCreate.alamat.$error
                                        ? 'bg-red-50 border-red-500 text-red-900 placeholder-red-700 focus:ring-red-500 focus:border-red-500 dark:text-red-500 dark:placeholder-red-500 dark:border-red-50'
                                        : ''
                                }`"
                            >
                            </fwb-textarea>
                            <p
                                class="mt-1 text-sm text-red-600 dark:text-red-500"
                            >
                                {{ $vCreate.alamat.$errors[0]?.$message }}
                            </p>
                        </FormGroup>
                    </div>

                    <div class="w-full md:w-1/2 px-3 mb-6 md:mb-0 space-y-5">
                        <FormGroup
                            for="email"
                            isRequired
                            label="Email"
                            noShadow
                        >
                            <fwb-input
                                v-model="officer.email"
                                type="email"
                                :placeholder="`pegawai@mail.com`"
                                :validation-status="`${
                                    $vCreate.email.$error ? 'error' : ''
                                }`"
                            >
                                <template #validationMessage>
                                    {{ $vCreate.email.$errors[0]?.$message }}
                                </template>
                            </fwb-input>
                        </FormGroup>

                        <FormGroup
                            for="password"
                            isRequired
                            label="Password"
                            noShadow
                        >
                            <fwb-input
                                v-model="officer.password"
                                type="password"
                                placeholder="Password"
                                :validation-status="`${
                                    $vCreate.password.$error ? 'error' : ''
                                }`"
                            >
                                <template #validationMessage>
                                    {{ $vCreate.password.$errors[0]?.$message }}
                                </template>
                            </fwb-input>
                        </FormGroup>

                        <FormGroup
                            for="password_konfirmasi"
                            isRequired
                            label="Konfirmasi Password"
                            noShadow
                        >
                            <fwb-input
                                v-model="officer.password_konfirmasi"
                                type="password"
                                placeholder="Konfirmasi Password"
                                :validation-status="`${
                                    $vCreate.password_konfirmasi.$error
                                        ? 'error'
                                        : ''
                                }`"
                            >
                                <template #validationMessage>
                                    {{
                                        $vCreate.password_konfirmasi.$errors[0]
                                            ?.$message
                                    }}
                                </template>
                            </fwb-input>
                        </FormGroup>

                        <FormGroup for="role" isRequired label="Role" noShadow>
                            <div class="flex items-center space-x-6 mt-4">
                                <fwb-radio
                                    v-model="officer.role"
                                    name="radio"
                                    label="Petugas Administrasi"
                                    :value="'Petugas Administrasi'"
                                />
                                <fwb-radio
                                    v-model="officer.role"
                                    name="radio"
                                    label="Dokter"
                                    :value="'Dokter'"
                                />
                            </div>
                            <p
                                class="mt-1 text-sm text-red-600 dark:text-red-500"
                            >
                                {{ $vCreate.role.$errors[0]?.$message }}
                            </p>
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
import "@vuepic/vue-datepicker/dist/main.css";

import { onMounted, ref, watchEffect, inject, computed } from "vue";
import FormGroup from "@/components/form/FormGroup.vue";
import {
    FwbFileInput,
    FwbInput,
    FwbTextarea,
    FwbSelect,
    FwbRadio,
} from "flowbite-vue";
import useOfficers from "@/composables/officers";
import Loading from "@/components/Loading.vue";
import VueDatePicker from "@vuepic/vue-datepicker";
import { useRoute } from "vue-router";

const swal = inject("$swal");
const route = useRoute();
const { officer, storeOfficer, isLoading, $vCreate } = useOfficers();
let specializationOptions = ref([]);

const submitData = () => {
    swal({
        title: "Apakah anda yakin?",
        showCancelButton: true,
        confirmButtonText: "Ya",
        cancelButtonText: "Tidak",
    }).then((result) => {
        if (result.isConfirmed) {
            storeOfficer();
        }
    });
};
</script>
