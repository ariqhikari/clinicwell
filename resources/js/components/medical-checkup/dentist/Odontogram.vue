<template>
    <div class="min-h-80 grid grid-cols-1 lg:grid-cols-12 border rounded">
        <div class="lg:col-span-7 overflow-x-auto">
            <div class="flex justify-center items-center w-full h-full overflow-auto p-10">
                <svg version="1.1" height="100%" width="100%" viewBox="0 0 600 240">
                    <Teeth :start="18" :end="11" :x="0" :y="0" :handleChange="handleToothUpdate" />
                    <Teeth :start="21" :end="28" :x="210" :y="0" :handleChange="handleToothUpdate" />

                    <Teeth :start="55" :end="51" :x="75" :y="40" :handleChange="handleToothUpdate" />
                    <Teeth :start="61" :end="65" :x="210" :y="40" :handleChange="handleToothUpdate" />

                    <Teeth :start="85" :end="81" :x="75" :y="80" :handleChange="handleToothUpdate" />
                    <Teeth :start="71" :end="75" :x="210" :y="80" :handleChange="handleToothUpdate" />

                    <Teeth :start="48" :end="41" :x="0" :y="120" :handleChange="handleToothUpdate" />
                    <Teeth :start="31" :end="38" :x="210" :y="120" :handleChange="handleToothUpdate" />
                </svg>
            </div>
        </div>
        <div class="lg:col-span-5 p-5 border-l">
            <div class="flex flex-col justify-end mb-2">
                <span class="text-xl block">Posisi Gigi :</span>
                <span id="position" class="text-2xl text-blue-700 font-bold">{{ selectedTeeth.number }}-{{selectedTeeth.position }}</span>
                <span id="condition" class="text-lg text-red-500 font-medium">{{ selectedTeeth.condition }}</span>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted, inject } from 'vue'
import Teeth from './Teeth.vue';

const selectedTeeth = ref({
    number: null,
    position: null,
    condition: "--"
})

const form = ref({
    position: "",
    dental_condition_id: "",
    dental_icd_id: "",
    diagnosa: "",
    anamnesa: "",
    action: "",
})


const handleToothUpdate = (number, position, toothState) => {
    const condition = document.getElementById(`${number}-${position}-condition`)
    console.log(toothState)

    selectedTeeth.value = {
        number,
        position,
        condition: condition ? condition.value : "Normal/baik (sou)"
    }
}
</script>
