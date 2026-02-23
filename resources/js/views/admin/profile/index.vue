<template>
    <div class="px-4 pt-6">
        <div
            class="items-center p-5 rounded-md bg-white flex justify-between border border-gray-300"
        >
            <h2
                class="text-xl leading-8 font-bold text-secondary-900 dark:text-white sm:leading-9 sm:truncate"
            >
                Profil
            </h2>
        </div>

        <div
            class="items-center p-5 rounded-md bg-white border border-gray-300 flex justify-between mt-10"
        >
            <div class="w-full p-4">
                <div class="flex flex-wrap -mx-3 mb-6">
                    <div class="w-full md:w-1/2 px-3 mb-6 md:mb-0 space-y-5">
                        <FormGroup
                            for="sip"
                            label="Nomor SIP (Surat Izin Praktek)"
                            noShadow
                        >
                            <fwb-input
                                v-model="profile.SIP"
                                placeholder="SIP"
                                type="number"
                                disabled
                            >
                            </fwb-input>
                        </FormGroup>

                        <FormGroup
                            for="str"
                            label="STR (Surat Tanda Registrasi)"
                            noShadow
                        >
                            <fwb-input
                                v-model="profile.STR"
                                placeholder="STR"
                                type="number"
                                disabled
                            >
                            </fwb-input>
                        </FormGroup>

                        <FormGroup
                            for="nama"
                            isRequired
                            label="Nama Pegawai"
                            noShadow
                        >
                            <fwb-input
                                v-model="profile.nama"
                                placeholder="Nama Pegawai"
                                :validation-status="`${
                                    $v.nama.$error ? 'error' : ''
                                }`"
                            >
                                <template #validationMessage>
                                    {{ $v.nama.$errors[0]?.$message }}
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
                                v-model="profile.no_telepon"
                                placeholder="0812-345-678"
                                :validation-status="`${
                                    $v.no_telepon.$error ? 'error' : ''
                                }`"
                            >
                                <template #validationMessage>
                                    {{ $v.no_telepon.$errors[0]?.$message }}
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
                                v-model="profile.alamat"
                                id="alamat"
                                type="text"
                                autocomplete="off"
                                placeholder="Alamat"
                                label=""
                                :rows="5"
                                :class="`${
                                    $v.alamat.$error
                                        ? 'bg-red-50 border-red-500 text-red-900 placeholder-red-700 focus:ring-red-500 focus:border-red-500 dark:text-red-500 dark:placeholder-red-500 dark:border-red-50'
                                        : ''
                                }`"
                            >
                            </fwb-textarea>
                            <p
                                class="mt-1 text-sm text-red-600 dark:text-red-500"
                            >
                                {{ $v.alamat.$errors[0]?.$message }}
                            </p>
                        </FormGroup>
                    </div>

                    <div class="w-full md:w-1/2 px-3 mb-6 md:mb-0 space-y-5">
                        <FormGroup for="email" label="Email" noShadow>
                            <fwb-input
                                v-model="profile.email"
                                type="email"
                                :placeholder="`pegawai@mail.com`"
                                disabled
                            >
                            </fwb-input>
                        </FormGroup>

                        <FormGroup for="password" label="Password" noShadow>
                            <fwb-input
                                v-model="profile.password"
                                type="password"
                                placeholder="Password"
                            >
                            </fwb-input>
                        </FormGroup>

                        <FormGroup
                            for="password_konfirmasi"
                            label="Konfirmasi Password"
                            noShadow
                        >
                            <fwb-input
                                v-model="profile.password_konfirmasi"
                                type="password"
                                placeholder="Konfirmasi Password"
                            >
                            </fwb-input>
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

        <div
            v-if="profile.role == 'Dokter'"
            class="items-center p-5 rounded-md bg-white border border-gray-300 flex justify-between mt-10"
        >
            <div class="w-full p-4">
                <h2 class="font-bold">Jadwal</h2>
                <SchedulesView :jadwal="profile.jadwal" />
            </div>
        </div>
    </div>
</template>

<script setup>
import "@vuepic/vue-datepicker/dist/main.css";

import { onMounted, ref, watchEffect, inject } from "vue";
import { useRoute } from "vue-router";
import FormGroup from "@/components/form/FormGroup.vue";
import { FwbInput, FwbTextarea, FwbSelect } from "flowbite-vue";
import useProfile from "@/composables/profile";
import Loading from "@/components/Loading.vue";
import SchedulesView from "@/components/additional/SchedulesView.vue";

const swal = inject("$swal");
const { profile, getProfile, updateProfile, isLoading, $v } = useProfile();

const ruanganOptions = [
    { value: "A", name: "Ruangan A" },
    { value: "B", name: "Ruangan B" },
    { value: "C", name: "Ruangan C" },
];

const scheduleTimeHours = [
    { value: "08:00:00", name: "08:00:00" },
    { value: "09:00:00", name: "09:00:00" },
    { value: "10:00:00", name: "10:00:00" },
    { value: "11:00:00", name: "11:00:00" },
    { value: "12:00:00", name: "12:00:00" },
    { value: "13:00:00", name: "13:00:00" },
    { value: "14:00:00", name: "14:00:00" },
    { value: "15:00:00", name: "15:00:00" },
    { value: "16:00:00", name: "16:00:00" },
    { value: "17:00:00", name: "17:00:00" },
    { value: "18:00:00", name: "18:00:00" },
];

const submitData = () => {
    swal({
        title: "Apakah anda yakin?",
        showCancelButton: true,
        confirmButtonText: "Ya",
        cancelButtonText: "Tidak",
    }).then((result) => {
        if (result.isConfirmed) {
            updateProfile();
        }
    });
};

onMounted(() => {
    getProfile();
});
</script>
