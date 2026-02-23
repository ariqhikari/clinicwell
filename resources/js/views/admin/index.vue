<template>
    <div class="px-4 pt-6">
        <div
            class="block items-center py-10 px-20 rounded-md bg-white border border-gray-300"
        >
            <div class="flex justify-between items-center w-full text-black">
                <div>
                    <h2
                        class="welcome text-3xl leading-8 font-bold sm:leading-9 sm:truncate"
                    >
                        Selamat Datang, {{ user.nama }}
                    </h2>
                </div>
                <div>
                    <h4
                        class="welcome text-xl leading-8 font-bold sm:leading-9 sm:truncate"
                    >
                        {{ moment().format("D MMM YYYY") }}
                    </h4>
                </div>
            </div>
            <p class="mt-6 text-black font-medium">ClinicWell</p>
        </div>

        <!-- <div
            v-if="user.role == 'Petugas Administrasi' || user.role == 'Manajer'"
            class="grid w-full grid-cols-1 gap-4 my-6 md:grid-cols-4"
        >
            <div
                class="items-center justify-between p-4 bg-white border border-gray-300 rounded-lg sm:flex dark:border-gray-700 sm:p-6 dark:bg-gray-800"
            >
                <div class="w-full px-4">
                    <h3
                        class="text-base font-normal text-gray-500 dark:text-gray-400"
                    >
                        Total Pasien
                    </h3>
                    <span
                        class="text-lg font-bold leading-none text-gray-900 sm:text-2xl dark:text-black"
                    >
                        {{ counter.patients }} Orang
                    </span>
                </div>
            </div>
            <div
                class="items-center justify-between p-4 bg-white border border-gray-300 rounded-lg sm:flex dark:border-gray-700 sm:p-6 dark:bg-gray-800"
            >
                <div class="w-full px-4">
                    <h3
                        class="text-base font-normal text-gray-500 dark:text-gray-400"
                    >
                        Total Pegawai
                    </h3>
                    <span
                        class="text-lg font-bold leading-none text-gray-900 sm:text-2xl dark:text-black"
                    >
                        {{ counter.officers }} Orang
                    </span>
                </div>
            </div>
            <div
                class="items-center justify-between p-4 bg-white border border-gray-300 rounded-lg sm:flex dark:border-gray-700 sm:p-6 dark:bg-gray-800"
            >
                <div class="w-full px-4">
                    <h3
                        class="text-base font-normal text-gray-500 dark:text-gray-400"
                    >
                        Total Pelayanan Medis
                    </h3>
                    <span
                        class="text-lg font-bold leading-none text-gray-900 sm:text-2xl dark:text-black"
                    >
                        {{ counter.medical_checkups }} Pelayanan
                    </span>
                </div>
            </div>
            <div
                class="items-center justify-between p-3 bg-white border border-gray-300 rounded-lg sm:flex dark:border-gray-700 sm:p-6 dark:bg-gray-800"
            >
                <div class="w-full px-4">
                    <h3
                        class="text-base font-normal text-gray-500 dark:text-gray-400"
                    >
                        Total Pembayaran
                    </h3>
                    <span
                        class="text-lg font-bold leading-none text-gray-900 sm:text-2xl dark:text-black"
                    >
                        {{ moneyFormat(parseInt(counter.payments)) }}
                    </span>
                </div>
            </div>
        </div> -->
        <!-- <div v-else class="grid w-full grid-cols-1 gap-4 my-6 md:grid-cols-2">
            <div
                class="items-center justify-between p-4 bg-white border border-gray-300 rounded-lg sm:flex dark:border-gray-700 sm:p-6 dark:bg-gray-800"
            >
                <div class="w-full px-4">
                    <h3
                        class="text-base font-normal text-gray-500 dark:text-gray-400"
                    >
                        Total Pegawai
                    </h3>
                    <span
                        class="text-lg font-bold leading-none text-gray-900 sm:text-2xl dark:text-black"
                    >
                        {{ counter.officers }} Orang
                    </span>
                </div>
            </div>
            <div
                class="items-center justify-between p-4 bg-white border border-gray-300 rounded-lg sm:flex dark:border-gray-700 sm:p-6 dark:bg-gray-800"
            >
                <div class="w-full px-4">
                    <h3
                        class="text-base font-normal text-gray-500 dark:text-gray-400"
                    >
                        Total Pelayanan Medis
                    </h3>
                    <span
                        class="text-lg font-bold leading-none text-gray-900 sm:text-2xl dark:text-black"
                    >
                        {{ counter.medical_checkups }} Pelayanan
                    </span>
                </div>
            </div>
        </div> -->

        <!-- <div
            class="p-4 bg-white border border-gray-300 rounded-lg dark:border-gray-700 sm:p-6 dark:bg-gray-800 my-5"
        >
            <div class="items-center justify-between lg:flex">
                <div class="mb-4 lg:mb-0">
                    <h3
                        class="mb-2 text-xl font-bold text-gray-900 dark:text-black"
                    >
                        Data Pelayanan Medis
                    </h3>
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
                    :headers="headersMedicalCheckups"
                    :items="medical_checkups"
                    :server-items-length="totalItems"
                    :loading="isLoading"
                    buttons-pagination
                    show-index
                    show-index-symbol="No"
                >
                    <template #item-keluhan="item">
                        {{
                            item.keluhan
                                ? item.keluhan.substring(0, 50) + "..."
                                : "-"
                        }}
                    </template>
                </v-datatable>
            </div>
        </div> -->
    </div>
</template>

<script setup>
import { onMounted, ref, watch } from "vue";
import moment from "moment";
import useAuth from "@/composables/auth";
import useMedicalCheckups from "@/composables/medical_checkups";
import useDebounce from "@/composables/useDebounce";
import { moneyFormat } from "@/services/helper";

const {
    isLoading,
    medical_checkups,
    metatable,
    totalItems,
    getMedicalCheckups,
    destroyMedicalCheckup,
} = useMedicalCheckups();
const searchTable = useDebounce("", 1000);
const { user } = useAuth();
const counter = ref({});

const headersMedicalCheckups = [
    { text: "Kode Rekam Medis", value: "id" },
    { text: "Nama Pasien", value: "pasien.nama" },
    { text: "Nama Dokter", value: "pegawai.nama" },
    { text: "Keluhan", value: "keluhan" },
];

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

const getDashboard = async () => {
    await window.axios
        .get("/api/dashboard")
        .then((response) => (counter.value = response.data.data));
};

onMounted(() => {
    getDashboard();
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
        getAppointments({
            page: value.page,
            rowsPerPage: value.rowsPerPage,
            sortBy: value.sortBy,
            sortType: value.sortType,
            search: "",
            today: true,
        });
    },
    { deep: true }
);
</script>

<style scoped></style>
