<template>
    <div class="block my-10">
        <div class="flex justify-end mb-4">
            <button @click="addFile" type="button"
                class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 me-2 mb-2 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800">
                Tambah Item
            </button>
        </div>

        <div class="relative overflow-x-auto shadow-md sm:rounded-lg">
            <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                    <tr>
                        <th scope="col" class="px-6 py-3">
                            No
                        </th>
                        <th scope="col" class="px-6 py-3">
                            Pilih File
                        </th>
                        <th scope="col" class="px-6 py-3">
                            Keterangan
                        </th>
                        <th scope="col" class="px-6 py-3">
                            Aksi
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <tr
                        v-for="(file, index) in files"
                        :key="index"
                        class="odd:bg-white odd:hover:bg-gray-50 odd:dark:bg-gray-900 even:bg-gray-50 even:hover:bg-gray-100 even:dark:bg-gray-800 border-b dark:border-gray-700"
                    >
                        <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                            {{ index + 1 }}
                        </th>
                        <td class="px-6 py-4">
                            <a v-if="file.file_url" :href="file.file_url" target="_blank">
                                Show File
                            </a>
                            <fwb-file-input
                                v-else
                                :id="`files-${index}-file`"
                                v-model="file.file"
                                label=""
                            />
                        </td>
                        <td class="px-6 py-4">
                            <fwb-textarea :id="`files-${index}-description`" v-model="file.description" label="" />
                        </td>
                        <td class="px-6 py-4">
                            <a
                                v-if="file.file_url"
                                :href="file.file_url"
                                target="_blank"
                                class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm p-2.5 text-center inline-flex items-center me-2 dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800"
                            >
                                <EyeIcon class="w-4 h-4" />
                            </a>
                            <button type="button" @click="removeFile(index)"
                                class="text-white bg-red-700 hover:bg-red-800 focus:ring-4 focus:outline-none focus:ring-red-300 font-medium rounded-lg text-sm p-2.5 text-center inline-flex items-center me-2 dark:bg-red-600 dark:hover:bg-red-700 dark:focus:ring-red-800">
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
import { defineProps, computed, defineEmits } from 'vue'
import { FwbFileInput, FwbTextarea } from 'flowbite-vue'
import TrashIcon from '@/assets/svg/o-trash.svg?component'
import EyeIcon from '@/assets/svg/o-eye.svg?component'

const props = defineProps({
    modelValue: {
        type: Array,
        default: () => []
    }
})

const emit = defineEmits(['update:modelValue'])

// Membuat computed properti writable untuk memungkinkan manipulasi nilai input
const files = computed({
    get: () => props.modelValue,
    set: (value) => {
        emit('update:modelValue', value);
    }
})

const addFile = () => {
    files.value.push({
        file: null,
        description: null
    })
}

const removeFile = (index) => {
    files.value.splice(index, 1)
}
</script>
