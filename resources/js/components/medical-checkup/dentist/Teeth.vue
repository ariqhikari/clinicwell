<template>
    <g :transform="'scale(1.4)'" id="gmain">
        <Tooth v-for="tooth in tooths" :key="tooth" :number="tooth" :positionY="y"
            :positionX="Math.abs((tooth - start) * 25) + x" :onClick="handleChange" />
    </g>
</template>

<script>
import Tooth from './Tooth.vue';
export default {
    props: {
        start: Number,
        end: Number,
        x: Number,
        y: Number,
        handleChange: Function
    },
    components: {
        Tooth,
    },
    data() {
        return {
            tooths: [],
        };
    },
    mounted() {
        this.tooths = this.getArray(this.start, this.end);
    },
    methods: {
        getArray(start, end) {
            if (start > end) return this.getInverseArray(start, end);
            let list = [];
            for (let i = start; i <= end; i++) {
                list.push(i);
            }
            return list;
        },
        getInverseArray(start, end) {
            let list = [];
            for (let i = start; i >= end; i--) {
                list.push(i);
            }
            return list;
        },
    },
};
</script>
