<template>
    <div class="block my-10">
        <div class="flex justify-end mb-4">
            <button
                @click="addTreatment"
                type="button"
                class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 me-2 mb-2 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800"
            >
                Tambah Tindakan
            </button>
        </div>

        <table class="table-auto w-full text-sm text-left text-gray-500">
            <thead
                class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400"
            >
                <tr>
                    <th scope="col" class="px-6 py-3">No</th>
                    <th scope="col" class="px-6 py-3">Pilih Tindakan</th>
                    <th scope="col" class="px-6 py-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <tr
                    v-for="(treatment, index) in treatments"
                    :key="index"
                    class="odd:bg-white odd:hover:bg-gray-50 odd:dark:bg-gray-900 even:bg-gray-50 even:hover:bg-gray-100 even:dark:bg-gray-800 border-b dark:border-gray-700"
                >
                    <th
                        scope="row"
                        class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white"
                    >
                        {{ index + 1 }}
                    </th>
                    <td class="px-6 py-4 w-[800px]">
                        <multi-select
                            :id="`treatments-${index}-id_tindakan`"
                            v-model="treatment.id_tindakan"
                            :options="treatmentOptions"
                            trackBy="id"
                            label="name"
                            placeholder="Pilih Tindakan"
                            @change="onTreatmentChange"
                        ></multi-select>
                    </td>
                    <td class="px-6 py-4">
                        <button
                            type="button"
                            @click="removeTreatment(index)"
                            class="text-white bg-red-700 hover:bg-red-800 focus:ring-4 focus:outline-none focus:ring-red-300 font-medium rounded-lg text-sm p-2.5 text-center inline-flex items-center me-2 dark:bg-red-600 dark:hover:bg-red-700 dark:focus:ring-red-800"
                        >
                            <TrashIcon class="w-4 h-4" />
                        </button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</template>

<script setup>
import { defineProps, computed, defineEmits, watch } from "vue";
import TrashIcon from "@/assets/svg/o-trash.svg?component";

const props = defineProps({
    treatmentOptions: {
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
const treatments = computed({
    get: () => props.modelValue,
    set: (value) => {
        emit("update:modelValue", value);
    },
});

const addTreatment = () => {
    treatments.value.push({
        id_tindakan: null,
        biaya: 0,
    });
};

const removeTreatment = (index) => {
    treatments.value.splice(index, 1);
};

watch(
    () => treatments.value.map((treatment) => treatment.id_tindakan),
    (newValues, oldValues) => {
        newValues.forEach((id, index) => {
            const selectedOption = props.treatmentOptions.find(
                (option) => option.value === id
            );
            if (selectedOption) {
                treatments.value[index].biaya = selectedOption.biaya || 0;
            } else {
                treatments.value[index].biaya = 0;
            }
        });
    },
    { deep: true }
);
</script>
