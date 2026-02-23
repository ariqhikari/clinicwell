<template>
    <div class="block my-10">
        <div class="flex justify-end mb-4">
            <button
                @click="addPrescription"
                type="button"
                class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 me-2 mb-2"
            >
                Tambah Obat
            </button>
        </div>

        <div class="relative overflow-x-auto">
            <table
                class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400"
            >
                <thead
                    class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400"
                >
                    <tr>
                        <th scope="col" class="p-4">No</th>
                        <th scope="col" class="px-6 py-3">Pilih Obat</th>
                        <th scope="col" class="px-6 py-3">Quantity</th>
                        <th scope="col" class="px-6 py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr
                        v-for="(prescription, index) in prescriptions"
                        :key="index"
                        class="odd:bg-white odd:hover:bg-gray-50 odd:dark:bg-gray-900 even:bg-gray-50 even:hover:bg-gray-100 even:dark:bg-gray-800 bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600"
                    >
                        <th
                            scope="row"
                            class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white"
                        >
                            {{ index + 1 }}
                        </th>
                        <td class="px-6 py-4 w-[600px]">
                            <div class="w-full">
                                <multi-select
                                    :id="`treatments-${index}-id_obat`"
                                    v-model="prescription.id_obat"
                                    :options="medicineOptions"
                                    trackBy="id"
                                    label="name"
                                    placeholder="Pilih Obat"
                                ></multi-select>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <fwb-input
                                v-model="prescription.jumlah"
                                :id="`prescriptions-${index}-jumlah`"
                                placeholder="Masukkan Jumlah Obat"
                                class="w-full"
                            ></fwb-input>
                        </td>
                        <td class="flex items-center px-6 py-4">
                            <button
                                @click="removePrescription(index)"
                                type="button"
                                class="text-white bg-red-700 hover:bg-red-800 focus:ring-4 focus:outline-none focus:ring-red-300 font-medium rounded-lg text-sm p-2.5 text-center inline-flex items-center me-2 dark:bg-red-600 dark:hover:bg-red-700 dark:focus:ring-red-800"
                            >
                                <TrashIcon class="w-4 h-4" />
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>

<script setup>
import { defineProps, computed, defineEmits, watch } from "vue";
import { FwbInput, FwbTextarea, FwbSelect } from "flowbite-vue";
import AutoSelect from "@/components/form/AutoSelect.vue";
import TrashIcon from "@/assets/svg/o-trash.svg?component";
import { moneyFormat } from "@/services/helper";

const props = defineProps({
    medicineOptions: {
        type: Array,
        default: () => [],
    },
    modelValue: {
        type: Array,
        default: () => [],
    },
});

const emit = defineEmits(["update: modelValue"]);

// Membuat computed properti writable untuk memungkinkan manipulasi nilai input
const prescriptions = computed({
    get: () => props.modelValue,
    set: (value) => {
        emit("update:modelValue", value);
    },
});

const addPrescription = () => {
    prescriptions.value.push({
        id_obat: null,
        harga: 0,
        jumlah: 1,
    });
};

const removePrescription = (index) => {
    prescriptions.value.splice(index, 1);
};

watch(
    () => prescriptions.value.map((treatment) => treatment.id_obat),
    (newValues, oldValues) => {
        newValues.forEach((id, index) => {
            const selectedOption = props.medicineOptions.find(
                (option) => option.value === id
            );
            if (selectedOption) {
                prescriptions.value[index].harga =
                    selectedOption.harga * prescriptions.value[index].jumlah ||
                    0;
            } else {
                prescriptions.value[index].harga = 0;
            }
        });
    },
    { deep: true }
);
</script>
