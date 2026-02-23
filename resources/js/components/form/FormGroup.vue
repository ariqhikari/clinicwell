<template>
    <div v-bind="attrs">
        <div v-if="label" class="flex items-center justify-between">
            <label :for="forLabel" class="block text-sm font-medium leading-5 text-black dark:text-white">
                {{ label }} <span v-if="isRequired" class="text-negative-500">*</span>
            </label>
            <span v-if="optional" class="text-info-500 text-sm leading-5 dark:text-info-400">
                Optional
            </span>
        </div>

        <div
            class="relative"
            :class="{
                'mt-1': label,
                'rounded-md shadow-sm': !noShadow,
            }"
        >
            <slot></slot>
        </div>

        <p v-if="error" class="capitalize mt-1 text-sm text-danger-500 dark:text-danger-400">{{ error }}</p>

        <p v-if="helpText" class="mt-2 text-sm text-primary-500 dark:text-primary-400">{{ helpText }}</p>
    </div>
</template>

<script setup>
import { useAttrs } from 'vue'

const attrs = useAttrs()

defineProps({
    label: {
        type: String,
        required: false
    },
    forLabel: {
        type: String,
        required: false,
    },
    noShadow: {
        type: Boolean,
        default: false
    },
    isRequired: {
        type: Boolean,
        default: false
    },
    error: {
        type: String,
        default: ''
    },
    helpText: {
        type: String,
        required: false
    },
    optional: {
        type: Boolean,
        default: false
    }
})
</script>
