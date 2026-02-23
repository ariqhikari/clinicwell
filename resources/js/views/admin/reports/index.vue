<template>
    <div class="md:px-4 pt-6">
        <div
            class="block items-center px-10 py-6 rounded-lg bg-white border border-gray-300"
        >
            <h2
                class="welcome text-3xl leading-8 font-bold text-secondary-900 sm:leading-9 sm:truncate"
            >
                Laporan Medis
            </h2>
            <div
                class="flex flex-col md:flex-row md:justify-between mt-4 md:space-x-12"
            >
                <FormGroup
                    for="start_date"
                    isRequired
                    label="Tanggal Mulai"
                    noShadow
                    :error="$v.start_date.$errors[0]?.$message"
                    class="w-full"
                >
                    <fwb-input
                        v-model="report.start_date"
                        type="date"
                        name="start_date"
                        id="start_date"
                        placeholder="11-23-2024"
                        class="w-full"
                        :validation-status="`${
                            $v.start_date.$error ? 'error' : ''
                        }`"
                    />
                </FormGroup>

                <FormGroup
                    for="end_date"
                    isRequired
                    label="Tanggal Akhir"
                    noShadow
                    :error="$v.end_date.$errors[0]?.$message"
                    class="w-full"
                >
                    <fwb-input
                        v-model="report.end_date"
                        type="date"
                        name="end_date"
                        id="end_date"
                        placeholder="11-23-2024"
                        class="w-full"
                        :validation-status="`${
                            $v.end_date.$error ? 'error' : ''
                        }`"
                    />
                </FormGroup>
            </div>
            <div
                class="flex flex-col md:flex-row md:justify-between mt-4 md:space-x-2"
            >
                <button
                    type="submit"
                    @click="submitData"
                    class="text-white bg-gray-500 hover:bg-gray-800 focus:ring-4 focus:ring-gray-300 font-medium rounded-lg text-sm px-5 py-2.5 me-2 mb-2 dark:bg-gray-600 dark:hover:bg-gray-500 focus:outline-none dark:focus:ring-gray-800 text-left"
                >
                    Terapkan Filter
                </button>
            </div>
        </div>

        <div
            class="block items-center px-10 py-6 mt-6 rounded-lg bg-white border border-gray-300"
        >
            <v-datatable
                :headers="headers"
                :items="reports"
                :loading="isLoading"
                show-index
                show-index-symbol="No"
            >
                <template #item-total_tindakan="item">
                    {{ moneyFormat(parseInt(item.total_tindakan) ?? 0) }}
                </template>
                <template #item-total_obat="item">
                    {{ moneyFormat(parseInt(item.total_obat) ?? 0) }}
                </template>
                <template #item-total_biaya="item">
                    {{ moneyFormat(parseInt(item.total_biaya) ?? 0) }}
                </template>
            </v-datatable>
        </div>
    </div>
</template>

<script setup>
import FormGroup from "@/components/form/FormGroup.vue";
import { FwbInput } from "flowbite-vue";
import useReports from "@/composables/reports";
import { inject, watch } from "vue";
import { moneyFormat } from "@/services/helper";

const swal = inject("$swal");
const { isLoading, reports, report, headers, metatable, getReports, $v } =
    useReports();

const submitData = () => {
    swal({
        title: "Apakah anda yakin?",
        showCancelButton: true,
        confirmButtonText: "Ya",
        cancelButtonText: "Tidak",
    }).then((result) => {
        if (result.isConfirmed) {
            getReports();
        }
    });
};

watch(
    metatable,
    (value) => {
        getReports(
            metatable.value.page,
            metatable.value.rowsPerPage,
            metatable.value.sortBy,
            metatable.value.sortType
        );
    },
    { deep: true }
);
</script>
