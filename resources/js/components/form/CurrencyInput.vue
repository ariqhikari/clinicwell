<script setup>
import { FwbInput } from 'flowbite-vue'
import { useCurrencyInput } from 'vue-currency-input';
import { watch } from 'vue';

const props = defineProps({
    modelValue: Number,
    placeholder: String,
    validationStatus: Boolean
});

const { inputRef, formattedValue, numberValue, setValue } = useCurrencyInput({
  currency: 'IDR',
  hideCurrencySymbolOnFocus: false,
  hideGroupingSeparatorOnFocus: false,
  precision: 0,
  valueRange: { min: 0 },
});

watch(
  () => props.modelValue,
  (value) => {
    setValue(value);
  }
);
</script>

<template>
    <fwb-input
        v-model="formattedValue"
        :placeholder="placeholder"
        type="text"
        :validation-status="`${validationStatus ? 'error' : ''}`"
        ref="inputRef"
    />
</template>
