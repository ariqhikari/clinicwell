<template>
    <div class="md:px-4 pt-6">
        <div
            class="block items-center px-10 py-6 rounded-lg bg-white border border-gray-300"
        >
            <h2
                class="welcome text-3xl leading-8 font-bold text-secondary-900 sm:leading-9 sm:truncate"
            >
                Data Pegawai
            </h2>
            <div
                v-if="user.role == 'Petugas Administrasi'"
                class="flex flex-col md:flex-row md:justify-end mt-4 md:space-x-2"
            >
                <router-link
                    :to="{ name: 'officers.create' }"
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
                :items="officers"
                :server-items-length="totalItems"
                :loading="isLoading"
                buttons-pagination
                show-index
                show-index-symbol="No"
            >
                <template #item-action="item">
                    <div
                        class="flex justify-end"
                        v-if="
                            user.role == 'Petugas Administrasi' &&
                            item.role != 'Manajer'
                        "
                    >
                        <router-link
                            v-if="item.role == 'Dokter'"
                            :to="{
                                name: 'officers.schedule',
                                params: { id: item.id },
                            }"
                            class="focus:ring-4 focus:outline-none font-medium rounded-lg text-sm p-2.5 text-center inline-flex items-center"
                        >
                            <ScheduleIcon class="w-6 h-6 font-bold" />
                        </router-link>
                        <router-link
                            :to="{
                                name: 'officers.edit',
                                params: { id: item.id },
                            }"
                            class="text-primary-400 hover:text-primary-600 focus:ring-4 focus:outline-none focus:ring-primary-300 font-medium rounded-lg text-sm p-2.5 text-center inline-flex items-center dark:text-primary-600 dark:hover:text-primary-400 dark:focus:ring-primary-600"
                        >
                            <EditIcon class="w-6 h-6 font-bold" />
                        </router-link>
                        <button
                            @click="deleteOfficer(item.id)"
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
import useOfficers from "@/composables/officers";
import ScheduleIcon from "@/assets/svg/ic_schedule.svg?component";
import EditIcon from "@/assets/svg/o-pencil-square.svg?component";
import TrashIcon from "@/assets/svg/o-trash.svg?component";
import useDebounce from "@/composables/useDebounce";

import useAuth from "@/composables/auth";

const { user } = useAuth();

const swal = inject("$swal");
const {
    isLoading,
    officers,
    headers,
    metatable,
    totalItems,
    getOfficers,
    destroyOfficer,
} = useOfficers();
const searchTable = useDebounce("", 1000);

const deleteOfficer = (id) => {
    swal({
        title: "Hapus Data Pegawai?",
        text: "Pegawai yang kamu hapus tidak dapat dikembalikan kembali.",
        showCancelButton: true,
        confirmButtonText: "Ya",
        cancelButtonText: "Tidak",
    }).then((result) => {
        if (result.isConfirmed) {
            destroyOfficer(id).then(() => {
                getOfficers(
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
    getOfficers(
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
        getOfficers(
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
    getOfficers(
        metatable.value.page,
        metatable.value.rowsPerPage,
        metatable.value.sortBy,
        metatable.value.sortType,
        value
    );
});
</script>
