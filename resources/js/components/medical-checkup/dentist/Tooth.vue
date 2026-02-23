<template>
    <svg class="tooth">
        <g :transform="translate">
            <polygon points="0,0 20,0 15,5 5,5" :style="getColorZone('top')"
                @click="props.onClick(props.number, 'top', toothState)" />
            <polygon points="5,15 15,15 20,20 0,20" :style="getColorZone('bottom')"
                @click="props.onClick(props.number, 'bottom', toothState)" />
            <polygon points="15,5 20,0 20,20 15,15" :style="getColorZone('left')"
                @click="props.onClick(props.number, 'left', toothState)" />
            <polygon points="0,0 5,5 5,15 0,20" :style="getColorZone('right')"
                @click="props.onClick(props.number, 'right', toothState)" />
            <polygon points="5,5 15,5 15,15 5,15" :style="getColorZone('center')"
                @click="props.onClick(props.number, 'center', toothState)" />
            <g v-if="toothState.Extract > 0" :stroke="toothState.Extract === 1 ? 'red' : 'blue'">
                <line x1="0" y1="0" x2="20" y2="20" strokeWidth="2" />
                <line x1="0" y1="20" x2="20" y2="0" strokeWidth="2" />
            </g>
            <g v-else-if="toothState.Fracture > 0" :stroke="toothState.Fracture === 1 ? 'red' : 'blue'">
                <line x1="0" y1="10" x2="20" y2="10" strokeWidth="2"></line>
            </g>
            <g v-else-if="toothState.Filter > 0" :stroke="toothState.Filter === 1 ? 'red' : 'blue'">
                <line x1="0" y1="20" x2="20" y2="0" strokeWidth="2" />
            </g>
            <circle v-else-if="toothState.Crown > 0" cx="10" cy="10" r="10"
                :stroke="toothState.Crown === 1 ? 'red' : 'blue'" fill="none" strokeWidth="2"></circle>
            <text x="6" y="30" stroke="navy" fill="navy" stroke-width="0.1" class="tooth">{{ number }}</text>
        </g>
    </svg>
</template>

<script setup>
import {
    ref,
    defineProps,
    onMounted,
    watch
} from 'vue'
import {
    useReducer
} from '@/composables/reducer'

const props = defineProps(['number', 'positionX', 'positionY', 'onClick'])
const initialState = ref({
    Cavities: {
        center: 0,
        top: 0,
        bottom: 0,
        left: 0,
        right: 0
    },
    Extract: 0,
    Crown: 0,
    Filter: 0,
    Fracture: 0
});

function reducer(toothState, action) {
    switch (action.type) {
        case 'crown':
            return {
                ...toothState, Crown: action.value
            };
        case 'extract':
            return {
                ...toothState, Extract: action.value
            };
        case 'filter':
            return {
                ...toothState, Filter: action.value
            };
        case 'fracture':
            return {
                ...toothState, Fracture: action.value
            };
        case 'carie':
            return {
                ...toothState, Cavities: setCavities(toothState, action.zone, action.value)
            };
        case 'clear':
            return initialState.value;
        default:
            throw new Error();
    }
}

function setCavities(prevState, zone, value) {
    if (prevState && prevState.Cavities) {
        if (zone === "all") {
            prevState.Cavities = {
                center: value,
                top: value,
                bottom: value,
                left: value,
                right: value
            }
        } else {
            prevState.Cavities[zone] = value;
        }
        return prevState.Cavities;
    }
}

const [toothState, dispatch] = useReducer(reducer, initialState);

let getColorZone = (zone) => {
    if (toothState.value.Cavities) {
        if (toothState.value.Cavities[zone] === 1) {
            return 'to-do';
        } else if (toothState.value.Cavities[zone] === 2) {
            return 'done';
        }
    }

    const hasColor = document.getElementById(`${props.number}-${zone}-color`);

    return hasColor ? `fill: ${hasColor.value}` : '';
}

// Tooth position
const translate = `translate(${parseInt(props.positionX)}, ${parseInt(props.positionY)})`;
</script>

<style scoped>
svg.tooth {
    cursor: pointer;
    fill: white;
}

svg.tooth .to-do {
    fill: red;
}

svg.tooth .done {
    fill: blue;
}

svg.tooth .active {
    fill: gray;
}

svg.tooth polygon {
    stroke: black;
    stroke-width: 0.5;
}

polygon:hover {
    fill: lightgray;
}

rect:hover {
    fill: lightgray;
}

.tooth-wrapper {
    margin: 0 2px;
    position: relative;
}

.flex-container-justify {
    display: flex;
    justify-content: space-around;
}

.flex-container-right {
    display: flex;
    justify-content: flex-end;
}

.flex-container-left {
    display: flex;
    justify-content: flex-start;
}

.tooth {
    font-size: 6pt;
    font-weight: normal;
}
</style>
