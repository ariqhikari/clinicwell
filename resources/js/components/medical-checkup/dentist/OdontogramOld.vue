<template>
    <div class="grid grid-cols-1 lg:grid-cols-12 border rounded">
        <div class="lg:col-span-7 overflow-x-auto">
            <canvas
                class="relative"
                id="canvas"
                width="900"
                height="700"
            ></canvas>
        </div>
        <div class="lg:col-span-5 p-5 border-l">
            <div class="flex flex-col justify-end mb-2">
                <span class="text-xl block">Posisi Gigi :</span>
                <span id="position" class="text-2xl text-blue-700 font-bold"
                    >{{ data.position }}-{{ data.face }}</span
                >
                <span id="condition" class="text-xl text-red-500 font-medium"
                    >--</span
                >
            </div>
            <div class="flex flex-col gap-y-4">
                <input
                    type="hidden"
                    id="position-input"
                    wire:model.lazy="position"
                    value=""
                />
                <FormGroup
                    for="dental_condition_id"
                    label="Kondisi Pemeriksaan"
                >
                    <!-- v-model="form.specialization_id" -->
                    <fwb-select
                        :options="dentalConditions"
                        placeholder="Pilih Kondisi"
                    />
                </FormGroup>

                <FormGroup for="dental_icd_id" label="ICD">
                    <!-- <fwb-select wire:model="dental_icd_id" id="dental_icd_id" placeholder="Pilih ICD">
                        <option value="" selected>Pilih ICD</option>
                        @foreach($dentalIcd as $index => $data)
                        <option value="{{ $data->id }}">{{ $data->name }}</option>
                        @endforeach
                    </fwb-select> -->
                    <fwb-select
                        :options="dentalConditions"
                        placeholder="Pilih ICD"
                    />
                </FormGroup>

                <FormGroup for="diagnosa">
                    <fwb-textarea
                        wire:model.defer="diagnosa"
                        id="diagnosa"
                        label="Diagnosa"
                        placeholder="Diagnosa"
                    />
                </FormGroup>

                <FormGroup for="anamnesa">
                    <fwb-textarea
                        wire:model.defer="anamnesa"
                        id="anamnesa"
                        label="Anamnesa"
                        placeholder="Anamnesa"
                    />
                </FormGroup>

                <FormGroup for="action">
                    <fwb-textarea
                        wire:model.defer="action"
                        id="action"
                        label="Tindakan"
                        placeholder="Tindakan"
                    />
                </FormGroup>
            </div>

            <div
                class="flex items-center justify-end p-4 md:p-5 border-t border-gray-200 rounded-b dark:border-gray-600"
            >
                <button
                    type="button"
                    @click="modelOpen = !modelOpen"
                    data-modal-target="confirm-modal"
                    data-modal-toggle="confirm-modal"
                    class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800"
                >
                    Simpan
                </button>
            </div>
            <!-- <div class="px-4 pt-6">
                <div class="items-center flex justify-between my-10">
                    <div class="w-full flex flex-col gap-y-6">
                        <div class="rounded-md bg-white p-6 border border-gray-300">

                        </div>

                        <div class="rounded-md bg-white p-6 border border-gray-300">
                            <h2 class="text-lg font-bold mb-5">Riwayat Pemeriksaan Gigi {{$position}} Sebelumnya :</h2>

                            <div class="relative overflow-x-auto sm:rounded-lg">
                                <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
                                    <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                                        <tr>
                                            <th scope="col" class="px-6 py-3">
                                                Tanggal
                                            </th>
                                            <th scope="col" class="px-6 py-3">
                                                Posisi Gigi
                                            </th>
                                            <th scope="col" class="px-6 py-3">
                                                Kondisi
                                            </th>
                                            <th scope="col" class="px-6 py-3">
                                                ICD
                                            </th>
                                            <th scope="col" class="px-6 py-3">
                                                Diagnosa
                                            </th>
                                            <th scope="col" class="px-6 py-3">
                                                Anamnesa
                                            </th>
                                            <th scope="col" class="px-6 py-3">
                                                Tindakan
                                            </th>
                                            <th scope="col" class="px-6 py-3">
                                                Pemeriksa
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if($appointment->medicalCheckup?->intraOrally)
                                        @php
                                        $array = collect($appointment->medicalCheckup?->intraOrally)->sortBy('created_at')->reverse();
                                        $filtered_collection = $array->filter(function ($item) use ($position) {
                                        return $item->position == $position;
                                        })->values();
                                        @endphp
                                        @foreach($filtered_collection as $intraOral)
                                        <tr class="odd:bg-white odd:hover:bg-gray-50 odd:dark:bg-gray-900 even:bg-gray-50 even:hover:bg-gray-100 even:dark:bg-gray-800 border-b dark:border-gray-700">
                                            <td class="px-6 py-4">
                                                {{$intraOral->created_at}}
                                            </td>
                                            <td class="px-6 py-4">
                                                {{$intraOral->position}}
                                            </td>
                                            <td class="px-6 py-4">
                                                <div class="flex items-center gap-2">
                                                    <div>
                                                        <div class="border border-black" style="width: 16px; height: 16px; background-color: {{ $intraOral->dentalConditions->color }}"></div>
                                                    </div>
                                                    {{$intraOral->dentalConditions->name}}
                                                </div>
                                            </td>
                                            <td class="px-6 py-4">
                                                {{$intraOral->dentalIcd->name}}
                                            </td>
                                            <td class="px-6 py-4">
                                                {{$intraOral->diagnosa}}
                                            </td>
                                            <td class="px-6 py-4">
                                                {{$intraOral->anamnesa}}
                                            </td>
                                            <td class="px-6 py-4">
                                                {{$intraOral->action}}
                                            </td>
                                            <td class="px-6 py-4">
                                                {{$intraOral->user->name}}
                                            </td>
                                        </tr>
                                        @endforeach
                                        @else
                                        <tr class="odd:bg-white odd:hover:bg-gray-50 odd:dark:bg-gray-900 even:bg-gray-50 even:hover:bg-gray-100 even:dark:bg-gray-800 border-b dark:border-gray-700">
                                            <td colspan="8" class="px-6 py-4 text-center">
                                                Data tidak ada.
                                            </td>
                                        </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div> -->
        </div>
    </div>
</template>

<script>
import FormGroup from "@/components/form/FormGroup.vue";
import { FwbTextarea, FwbSelect } from "flowbite-vue";
//   import { required } from "vuelidate/lib/validators";
import teethdata from "@/assets/data/teethdata.json";
import diagnostic from "@/assets/data/diagnostic.json";
const defaultColor = "#000000";

export default {
    name: "odontogram",
    components: {
        FormGroup,
        FwbTextarea,
        FwbSelect,
    },
    data: () => ({
        data: {
            position: "",
            face: "",
            patienttype: "",
            tooth: "",
            diagnostic: "",
            detail: "",
            treat: false,
            quadrant: {
                v: false,
                d: false,
                o: false,
                m: false,
                p: false,
            },
        },
        ctx: {},
        diagnostic: diagnostic,
        odon: teethdata,
        odonto: {
            datalist: [],
        },
        dentalConditions: [
            { value: "us", name: "United States" },
            { value: "ca", name: "Canada" },
            { value: "fr", name: "France" },
        ],
    }),
    methods: {
        clean: function () {
            this.data = {
                position: "",
                face: "",
                patienttype: "",
                tooth: "",
                diagnostic: "",
                detail: "",
                treat: false,
                quadrant: {
                    v: false,
                    d: false,
                    o: false,
                    m: false,
                    p: false,
                },
            };
            this.ctx.fillStyle = defaultColor;
        },
        init: function () {
            var self = this;
            var canvas = document.getElementById("canvas");
            self.ctx = canvas.getContext("2d");
            // clean context.
            self.ctx.setTransform(1.31, 0, 0, 1, 0, 0);
            self.ctx.clearRect(0, 0, canvas.width, canvas.height);
            self.ctx.restore();
            self.ctx.textAlign = "center";
            self.ctx.fillStyle = defaultColor;
            self.ctx.font = "13px Arial";
            //Horizontal Line.
            self.drawLine(0, 340, 860, 340, "#C0C0C0");
            //Vertical Line.
            self.drawLine(330, 0, 330, 700, "#C0C0C0");

            for (let l of self.odon.settings.lines) {
                let x = l.initial;
                for (let i = 0; i < l.total; i++) {
                    self.drawLine(x, l.x2, x, l.y2, l.color);
                    x += l.length;
                }
            }

            for (let info of self.odon.values) {
                self.addImage(info);
            }

            canvas.addEventListener(
                "mousedown",
                function (event) {
                    console.log(self.ctx);
                    self.data.position = self.ctx.position;
                    self.data.face = self.ctx.face;
                },
                false
            );
        },
        drawLine: function (x, y, x2, y2, color) {
            this.ctx.beginPath();
            this.ctx.moveTo(x, y);
            this.ctx.strokeStyle = color;
            this.ctx.lineTo(x2, y2);
            this.ctx.stroke();
        },
        addImage: function (info) {
            var self = this;
            let image = new Image();
            const path = new URL(
                `../../../../../assets/teeth/dentadura-${info.prefix}-${info.name}.png`,
                import.meta.url
            ).href;
            image.src = path;
            image.onload = function () {
                self.ctx.fillText(
                    info.value,
                    info.textposition.x,
                    info.textposition.y
                );
                self.ctx.drawImage(
                    this,
                    info.imageposition.x,
                    info.imageposition.y
                );
                for (let c of info.cuadrantes) {
                    self.drawRect(c.x, c.y, 0.4, info.name, c.name);
                }
            };
        },
        drawRect: function (x, y, ga, position, face) {
            let size = this.odon.settings.recSize;
            this.ctx.beginPath();
            this.ctx.position = position;
            this.ctx.face = face;
            // this.ctx.addEventListener('mousedown', function(event) {
            //     console.log('goblok')
            // })
            this.ctx.globalAlpha = ga;
            this.ctx.fillRect(x, y, size, size);
            this.ctx.globalAlpha = 1;
            this.ctx.restore();
        },
        add: function () {
            var self = this;
            const d = self.data;
            if (self.fill(d)) {
                self.odonto.datalist.push(self.data);
                this.clean();
            }
        },
        fill: function (d) {
            var self = this;
            const piece = self.odon.values.filter(
                (item) =>
                    item.name == d.tooth &&
                    item.prefix == d.position &&
                    item.type == d.patienttype
            );
            if (piece.length >= 1) {
                let arr = [];
                if (d.quadrant.o) arr.push("o");
                if (d.quadrant.v) arr.push("v");
                if (d.quadrant.d) arr.push("d");
                if (d.quadrant.m) arr.push("m");
                if (d.quadrant.p) arr.push("p");
                const diag = self.diagnostic.filter(
                    (x) => x.value == d.diagnostic
                );
                self.ctx.fillStyle = defaultColor;
                if (diag.length >= 1) {
                    self.ctx.fillStyle = diag[0].color;
                }
                for (let p of arr) {
                    let q = piece[0].cuadrantes.filter((i) => i.name == p)[0];
                    if (q) {
                        self.drawRect(q.x, q.y, 1);
                    }
                }
                return true;
            }
            return false;
        },
    },
    computed: {
        teeth: function () {
            let result = [];
            if (this.data.position == "" && this.data.patienttype == "") {
                result = this.odon.values.map((item) => {
                    return {
                        name: item.name,
                        label: item.value,
                    };
                });
                return result;
            }
            if (this.data.position != "" && this.data.patienttype != "") {
                result = this.odon.values
                    .filter(
                        (x) =>
                            x.prefix == this.data.position &&
                            x.type == this.data.patienttype
                    )
                    .map((item) => {
                        return {
                            name: item.name,
                            label: item.value,
                        };
                    });
                return result;
            }
            if (this.data.position != "") {
                result = this.odon.values
                    .filter((x) => x.prefix == this.data.position)
                    .map((item) => {
                        return {
                            name: item.name,
                            label: item.value,
                        };
                    });
                return result;
            }
            if (this.data.patienttype != "") {
                result = this.odon.values
                    .filter((x) => x.type == this.data.patienttype)
                    .map((item) => {
                        return {
                            name: item.name,
                            label: item.value,
                        };
                    });
                return result;
            }
            return result;
        },
    },
    mounted() {
        this.init();
    },
};
</script>
