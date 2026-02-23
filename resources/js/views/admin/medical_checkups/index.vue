<template>
    <div class="md:px-4 pt-6">
        <div
            class="block items-center px-10 py-6 rounded-lg bg-white border border-gray-300"
        >
            <h2
                class="welcome text-3xl leading-8 font-bold text-secondary-900 sm:leading-9 sm:truncate"
            >
                Data Pelayanan Medis
            </h2>
            <div
                v-if="user.role == 'Dokter'"
                class="flex flex-col md:flex-row md:justify-end mt-4 md:space-x-2"
            >
                <router-link
                    :to="{ name: 'medical_checkups.create' }"
                    class="text-white bg-primary-500 hover:bg-primary-800 focus:ring-4 focus:ring-primary-300 font-medium rounded-lg text-sm px-5 py-2.5 me-2 mb-2 dark:bg-primary-600 dark:hover:bg-primary-500 focus:outline-none dark:focus:ring-primary-800 text-left"
                >
                    Tambah Data
                </router-link>
            </div>
        </div>

        <div
            class="block items-center p-4 mt-6 rounded-lg bg-white border border-gray-300"
        >
            <div class="flex justify-start items-center mb-4 w-full">
                <fwb-input
                    v-model="searchTable"
                    placeholder="Cari data"
                    class="min-w-80"
                />
            </div>

            <v-datatable
                v-model:server-options="metatable"
                :headers="headers"
                :items="medical_checkups"
                :server-items-length="totalItems"
                :loading="isLoading"
                buttons-pagination
                show-index
                show-index-symbol="No"
            >
                <template #item-created_at="item">
                    {{ moment(item.created_at).format("YYYY-MM-DD") }}
                </template>
                <template #item-keluhan="item">
                    {{
                        item.keluhan
                            ? item.keluhan.substring(0, 50) + "..."
                            : "-"
                    }}
                </template>
                <template #item-action="item">
                    <div class="flex justify-between">
                        <router-link
                            v-if="user.role == 'Petugas Administrasi'"
                            :to="{
                                name: 'medical_checkups.show',
                                params: { id: item.id },
                            }"
                            class="text-yellow-400 hover:text-yellow-600 focus:ring-4 focus:outline-none focus:ring-yellow-300 font-medium rounded-lg text-sm p-2.5 text-center inline-flex items-center"
                        >
                            <EyeIcon class="w-6 h-6 font-bold" />
                        </router-link>
                        <router-link
                            v-if="user.role == 'Dokter'"
                            :to="{
                                name: 'medical_checkups.edit',
                                params: { id: item.id },
                            }"
                            class="text-primary-400 hover:text-primary-600 focus:ring-4 focus:outline-none focus:ring-primary-300 font-medium rounded-lg text-sm p-2.5 text-center inline-flex items-center dark:text-primary-600 dark:hover:text-primary-400 dark:focus:ring-primary-600"
                        >
                            <EditIcon class="w-6 h-6 font-bold" />
                        </router-link>
                        <button
                            @click="deleteMedicalCheckup(item.id)"
                            class="text-danger-400 hover:text-danger-600 focus:ring-4 focus:outline-none focus:ring-danger-300 font-medium rounded-lg text-sm p-2.5 text-center inline-flex items-center dark:text-danger-600 dark:hover:text-danger-400 dark:focus:ring-danger-600"
                        >
                            <TrashIcon class="w-6 h-6 font-bold" />
                        </button>
                    </div>
                </template>
            </v-datatable>
        </div>
    </div>
</template>

<script setup>
import { onMounted, ref, watch, inject, computed } from "vue";
import { FwbInput } from "flowbite-vue";
import useMedicalCheckups from "@/composables/medical_checkups";
import EyeIcon from "@/assets/svg/o-eye.svg?component";
import EditIcon from "@/assets/svg/o-pencil-square.svg?component";
import TrashIcon from "@/assets/svg/o-trash.svg?component";
import useDebounce from "@/composables/useDebounce";

import useAuth from "@/composables/auth";
import moment from "moment";

const { user } = useAuth();

const swal = inject("$swal");
const {
    isLoading,
    medical_checkups,
    headers,
    metatable,
    totalItems,
    getMedicalCheckups,
    destroyMedicalCheckup,
} = useMedicalCheckups();
const searchTable = useDebounce("", 1000);

const deleteMedicalCheckup = (id) => {
    swal({
        title: "Hapus Data Pelayanan Medis?",
        text: "Pelayanan Medis yang kamu hapus tidak dapat dikembalikan kembali.",
        showCancelButton: true,
        confirmButtonText: "Ya",
        cancelButtonText: "Tidak",
    }).then((result) => {
        if (result.isConfirmed) {
            destroyMedicalCheckup(id).then(() => {
                getMedicalCheckups(
                    metatable.value.page,
                    metatable.value.rowsPerPage,
                    metatable.value.sortBy,
                    metatable.value.sortType,
                    searchTable.value
                );
            });
        }
    });
};

onMounted(() => {
    getMedicalCheckups(
        metatable.value.page,
        metatable.value.rowsPerPage,
        metatable.value.sortBy,
        metatable.value.sortType,
        searchTable.value
    );
});

watch(
    metatable,
    (value) => {
        getMedicalCheckups(
            value.page,
            value.rowsPerPage,
            value.sortBy,
            value.sortType,
            searchTable.value
        );
    },
    { deep: true }
);

watch(searchTable, (value) => {
    getMedicalCheckups(
        metatable.value.page,
        metatable.value.rowsPerPage,
        metatable.value.sortBy,
        metatable.value.sortType,
        value
    );
});
</script>
