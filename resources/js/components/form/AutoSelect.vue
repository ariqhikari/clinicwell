<template>
    <div class="relative">
        <div class="relative flex h-10 w-full min-w-48 max-w-96">
            <button
                class="!absolute right-1 top-1 z-10 select-none rounded py-2 px-4 text-center align-middle text-xs font-bold uppercase text-black"
                type="button"
                @click="reset"
            >
                X
            </button>
            <input
                type="text"
                :value="displayValue"
                @input="handleInput"
                @click="handleFocus"
                @keyup.enter="onEnter"
                :placeholder="placeholder"
                ref="inputRef"
                tabindex="0"
                :class="inputClass"
            />
        </div>
        <div
            v-show="showOptions && searchResults"
            @focusout="showOptions = false"
            tabindex="0"
            :class="dropdownClass"
        >
            <ul class="py-1">
                <li
                    v-for="(item, index) in searchResults"
                    :key="index.id"
                    @click="handleClick(item)"
                    class="px-3 py-2 cursor-pointer hover:bg-gray-200"
                >
                    {{ item.name }}
                </li>
                <li v-if="!searchResults.length" class="px-3 py-2 text-center">
                    No Matching Results
                </li>
            </ul>
        </div>
    </div>
</template>

<script setup>
import { computed, ref, defineProps } from 'vue'
import { findNearestStringObject } from '@/helpers/string';

const props = defineProps({
    modelValue: {
        type: [String, Number],
        required: false,
    },
    placeholder: {
        type: String,
        required: false,
        default: "Enter text here.",
    },
    options: {
        type: Array,
        required: true,
    },
    inputClass: {
        type: String,
        required: false,
        default:
        "block w-full border border-gray-300 py-2 px-3 rounded-md focus:outline-none focus:shadow-outline",
    },
    dropdownClass: {
        type: String,
        required: false,
        default:
        "w-full z-50 bg-white border border-gray-300 mt-1 mh-48 overflow-hidden overflow-y-scroll rounded-md shadow-md",
    }
})

const emits = defineEmits(['input', 'chosen', 'update:modelValue'])

const inputRef = ref(null)

const showOptions = ref(false)
const chosenOption = ref('')
const searchTerm = ref('')

const searchResults = computed(
    () => props.options.filter(
        (item) => item.name.toLowerCase().includes(searchTerm.value.toLowerCase())
    )
)

const displayValue = computed(() => {
    const selectedOption = props.options.find(option => option.id === props.modelValue)
    return selectedOption ? selectedOption.name : props.modelValue
})

const reset = () => {
    emits('input', '')
    emits('update:modelValue', '')
    chosenOption.value = ''
    searchTerm.value = ''
    showOptions.value = true
}

const handleInput = (evt) => {
    emits('input', evt.target.value)
    emits('update:modelValue', evt.target.value)
    searchTerm.value = evt.target.value
    showOptions.value = true
}

const handleClick = (item) => {
    emits('input', item.name)
    emits('update:modelValue', item.name)
    emits('chosen', item)
    chosenOption.value = item.name
    searchTerm.value = item.name
    showOptions.value = false
    inputRef.value.focus()
}

const onEnter = () => {
    const nearestObject = findNearestStringObject(searchResults.value, 'name', searchTerm.value)
    if (nearestObject) handleClick(nearestObject)
}

const handleFocus = () => {
    showOptions.value = true
}
</script>

<style scoped>
.mh-48 {
max-height: 10rem;
}
</style>
