<template>
    <input
        v-bind="attrs"
        v-model="model"
        class="block w-full py-2.5 dark:bg-gray-700 dark:text-white placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border-gray-300 dark:border-gray-700 focus:ring-gray-700 focus:border-gray-700 sm:text-sm disabled:bg-slate-50 disabled:text-slate-500 disabled:border-slate-200 disabled:shadow-none"
    />
</template>

<script setup>
import { useAttrs } from 'vue'

const model = defineModel()
const attrs = useAttrs()
</script>
