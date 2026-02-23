<template>
    <div class="md:px-4 pt-6">
        <div
            class="block items-center px-10 py-6 rounded-lg bg-white border border-gray-300"
        >
            <h2
                class="welcome text-3xl leading-8 font-bold text-secondary-900 sm:leading-9 sm:truncate"
            >
                Data Tindakan
            </h2>
            <div
                class="flex flex-col md:flex-row md:justify-end mt-4 md:space-x-2"
            >
                <button
                    type="button"
                    @click="showFormModal"
                    class="text-white bg-primary-500 hover:bg-primary-800 focus:ring-4 focus:ring-primary-300 font-medium rounded-lg text-sm px-5 py-2.5 me-2 mb-2 dark:bg-primary-600 dark:hover:bg-primary-500 focus:outline-none dark:focus:ring-primary-800 text-left"
                >
                    Tambah Data
                </button>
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
                :items="treatments"
                :server-items-length="totalItems"
                :loading="isLoading"
                buttons-pagination
                show-index
                show-index-symbol="No"
            >
                <template #item-biaya="item">
                    {{ moneyFormat(item.biaya) }}
                </template>
                <template #item-action="item">
                    <div class="flex justify-between">
                        <button
                            @click="editTreatment(item.id)"
                            class="text-primary-400 hover:text-primary-600 focus:ring-4 focus:outline-none focus:ring-primary-300 font-medium rounded-lg text-sm p-2.5 text-center inline-flex items-center dark:text-primary-600 dark:hover:text-primary-400 dark:focus:ring-primary-600"
                        >
                            <EditIcon class="w-6 h-6 font-bold" />
                        </button>
                        <button
                            @click="deleteTreatment(item.id)"
                            class="text-danger-400 hover:text-danger-600 focus:ring-4 focus:outline-none focus:ring-danger-300 font-medium rounded-lg text-sm p-2.5 text-center inline-flex items-center dark:text-danger-600 dark:hover:text-danger-400 dark:focus:ring-danger-600"
                        >
                            <TrashIcon class="w-6 h-6 font-bold" />
                        </button>
                    </div>
                </template>
            </v-datatable>
        </div>

        <fwb-modal v-if="isShowFormModal" @close="closeFormModal">
            <template #header>
                <div class="flex items-center text-lg">
                    Tambah Data Tindakan
                </div>
            </template>
            <template #body>
                <div class="space-y-4">
                    <FormGroup forLabel="nama" isRequired label="Nama" noShadow>
                        <fwb-input
                            v-model="treatment.nama"
                            placeholder="Nama Tindakan"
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
                        forLabel="Biaya"
                        isRequired
                        label="Biaya"
                        noShadow
                    >
                        <fwb-input
                            v-model="treatment.biaya"
                            placeholder="Biaya"
                            type="number"
                            :validation-status="`${
                                $v.biaya.$error ? 'error' : ''
                            }`"
                        >
                            <template #validationMessage>
                                {{ $v.biaya.$errors[0]?.$message }}
                            </template>
                        </fwb-input>
                    </FormGroup>
                </div>
            </template>
            <template #footer>
                <div class="flex items-center justify-between">
                    <button
                        type="button"
                        @click="closeFormModal"
                        class="ms-3 text-gray-500 bg-white hover:bg-gray-100 focus:ring-4 focus:outline-none focus:ring-blue-300 rounded-lg border border-gray-200 text-sm font-medium px-5 py-2.5 hover:text-gray-900 focus:z-10 dark:bg-gray-700 dark:text-gray-300 dark:border-gray-500 dark:hover:text-white dark:hover:bg-gray-600 dark:focus:ring-gray-600"
                    >
                        Kembali
                    </button>
                    <button
                        type="button"
                        @click="submitForm"
                        class="text-white bg-primary-500 hover:bg-primary-800 focus:ring-4 focus:outline-none focus:ring-primary-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-primary-600 dark:hover:bg-primary-500 dark:focus:ring-primary-800"
                    >
                        Simpan
                    </button>
                </div>
            </template>
        </fwb-modal>
    </div>
</template>

<script setup>
import { onMounted, ref, watch, inject } from "vue";
import { FwbModal, FwbInput } from "flowbite-vue";
import FormGroup from "@/components/form/FormGroup.vue";
import EditIcon from "@/assets/svg/o-pencil-square.svg?component";
import TrashIcon from "@/assets/svg/o-trash.svg?component";
import useTreatments from "@/composables/treatments";
import useDebounce from "@/composables/useDebounce";
import { moneyFormat } from "@/services/helper";

const swal = inject("$swal");
const {
    isLoading,
    treatment,
    treatments,
    headers,
    metatable,
    totalItems,
    getTreatments,
    storeTreatment,
    viewTreatment,
    updateTreatment,
    destroyTreatment,
    resetForm,
    $v,
} = useTreatments();
const searchTable = useDebounce("", 1000);

const editTreatment = (id) => {
    viewTreatment(id).then(() => showFormModal());
};

const submitForm = async () => {
    try {
        if (treatment.value.id) {
            await updateTreatment();
        } else {
            await storeTreatment();
        }
        closeFormModal();
        resetForm();
        getTreatments(
            metatable.value.page,
            metatable.value.rowsPerPage,
            metatable.value.sortBy,
            metatable.value.sortType,
            searchTable.value
        );
    } catch (_) {}
};

const deleteTreatment = (id) => {
    swal({
        title: "Hapus Data Tindakan?",
        text: "Tindakan yang kamu hapus tidak dapat dikembalikan kembali.",
        showCancelButton: true,
        confirmButtonText: "Ya",
        cancelButtonText: "Tidak",
    }).then((result) => {
        if (result.isConfirmed) {
            destroyTreatment(id).then(() => {
                getTreatments(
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

const isShowFormModal = ref(false);

const closeFormModal = () => {
    isShowFormModal.value = false;
    resetForm();
};

const showFormModal = () => {
    isShowFormModal.value = true;
    resetForm();
};

onMounted(() => {
    getTreatments();
});

watch(
    metatable,
    (value) => {
        getTreatments(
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
    getTreatments(
        metatable.value.page,
        metatable.value.rowsPerPage,
        metatable.value.sortBy,
        metatable.value.sortType,
        searchTable.value
    );
});
</script>
