<template>
    <div
        v-for="(list, index) in data"
        :key="index"
        class="grid grid-cols-1 md:grid-cols-2"
        :style="`margin-left: ${list.depth + 10 }px;`"
    >
        <div class="capitalize">
            <div class="flex justify-start mr-2">
                <span>{{ list.label }}</span>
            </div>
        </div>
        <div v-if="list.value" class="capitalize">
            <span class="absolute">: </span>
            <div class="mx-4">
                <span>{{ list.value }}</span>
            </div>
        </div>
    </div>
</template>

<script setup>
import { computed, defineProps } from 'vue';

const props = defineProps({
    data: {
        type: Object,
        default: () => {}
    },
})
</script>
