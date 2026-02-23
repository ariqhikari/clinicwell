<template>
    <div class="rounded-md bg-white p-6 border border-gray-300">
        <fwb-accordion :open-first-item="false">
            <fwb-accordion-panel>
                <fwb-accordion-header class="border-b border-gray-200">Indikator Warna</fwb-accordion-header>
                <fwb-accordion-content>
                    <div class="grid grid-cols-2 gap-5">
                        <div class="flex items-center text-black" value="DarkGrey">
                            <div class="border border-dark" style="width: 16px; height: 16px; background-color: darkgrey;"></div> &nbsp; Amalgam (amf)
                        </div>
                        <div class="flex items-center text-black" value="LimeGreen">
                            <div class="border border-dark" style="width: 16px; height: 16px; background-color: limegreen;"></div> &nbsp; Anomali (A)
                        </div>
                        <div class="flex items-center text-black" value="OliveDrab">
                            <div class="border border-dark" style="width: 16px; height: 16px; background-color: olivedrab;"></div> &nbsp; Bridge (Brg)
                        </div>
                        <div class="flex items-center text-black" value="ForestGreen">
                            <div class="border border-dark" style="width: 16px; height: 16px; background-color: forestgreen;"></div> &nbsp; Crown Non Metal (cnm)
                        </div>
                        <div class="flex items-center text-black" value="Teal">
                            <div class="border border-dark" style="width: 16px; height: 16px; background-color: teal;"></div> &nbsp; Fractur (cfr)
                        </div>
                        <div class="flex items-center text-black" value="Indigo">
                            <div class="border border-dark" style="width: 16px; height: 16px; background-color: indigo;"></div> &nbsp; gigi tidak ada, tidak diketahui ada atau tidak ada. (non)
                        </div>
                        <div class="flex items-center text-black" value="HotPink">
                            <div class="border border-dark" style="width: 16px; height: 16px; background-color: hotpink;"></div> &nbsp; GTL (GTL)
                        </div>
                        <div class="flex items-center text-black" value="Fuchsia">
                            <div class="border border-dark" style="width: 16px; height: 16px; background-color: fuchsia;"></div> &nbsp; GTSL (gtsl)
                        </div>
                        <div class="flex items-center text-black" value="LightGreen">
                            <div class="border border-dark" style="width: 16px; height: 16px; background-color: lightgreen;"></div> &nbsp; Implant + Porcelain crown (ipx-poc)
                        </div>
                        <div class="flex items-center text-black" value="Brown">
                            <div class="border border-dark" style="width: 16px; height: 16px; background-color: brown;"></div> &nbsp; Karies Media (KM)
                        </div>
                        <div class="flex items-center text-black" value="Chocolate">
                            <div class="border border-dark" style="width: 16px; height: 16px; background-color: chocolate;"></div> &nbsp; Karies Profunda (KP)
                        </div>
                        <div class="flex items-center text-black" value="BurlyWood">
                            <div class="border border-dark" style="width: 16px; height: 16px; background-color: burlywood;"></div> &nbsp; Karies Superfisial (KS)
                        </div>
                        <div class="flex items-center text-black" value="MediumBlue">
                            <div class="border border-dark" style="width: 16px; height: 16px; background-color: mediumblue;"></div> &nbsp; Komposite (cof)
                        </div>
                        <div class="flex items-center text-black" value="Green">
                            <div class="border border-dark" style="width: 16px; height: 16px; background-color: green;"></div> &nbsp; Metal Crown (fmc)
                        </div>
                        <div class="flex items-center text-black" value="GoldenRod">
                            <div class="border border-dark" style="width: 16px; height: 16px; background-color: goldenrod;"></div> &nbsp; Migrasi/ Version/Rotasi dibuat panahsesuai arah (mv)
                        </div>
                        <div class="flex items-center text-black" value="Coral">
                            <div class="border border-dark" style="width: 16px; height: 16px; background-color: coral;"></div> &nbsp; Missing teeth (mis)
                        </div>
                        <div class="flex items-center text-black" value="Lime">
                            <div class="border border-dark" style="width: 16px; height: 16px; background-color: lime;"></div> &nbsp; Mobility (M)
                        </div>
                        <div class="flex items-center text-black" value="AntiqueWhite">
                            <div class="border border-dark" style="width: 16px; height: 16px; background-color: antiquewhite;"></div> &nbsp; Nekrosis Pulpa (NP)
                        </div>
                        <div class="flex items-center text-black" value="LightCyan">
                            <div class="border border-dark" style="width: 16px; height: 16px; background-color: lightcyan;"></div> &nbsp; Normal (TAK)
                        </div>
                        <div class="flex items-center text-black" value="Ivory">
                            <div class="border border-dark" style="width: 16px; height: 16px; background-color: ivory;"></div> &nbsp; Normal/ baik (sou)
                        </div>
                        <div class="flex items-center text-black" value="Orchid">
                            <div class="border border-dark" style="width: 16px; height: 16px; background-color: orchid;"></div> &nbsp; Partial Eruption (PE)
                        </div>
                        <div class="flex items-center text-black" value="Aquamarine">
                            <div class="border border-dark" style="width: 16px; height: 16px; background-color: aquamarine;"></div> &nbsp; Perawatan Saluran Akar (rct)
                        </div>
                        <div class="flex items-center text-black" value="AntiqueWhite">
                            <div class="border border-dark" style="width: 16px; height: 16px; background-color: antiquewhite;"></div> &nbsp; pit dan fissure sealant (fis)
                        </div>
                        <div class="flex items-center text-black" value="Chartreuse">
                            <div class="border border-dark" style="width: 16px; height: 16px; background-color: chartreuse;"></div> &nbsp; plak dan kalkulus (calculus)
                        </div>
                        <div class="flex items-center text-black" value="Yellow">
                            <div class="border border-dark" style="width: 16px; height: 16px; background-color: yellow;"></div> &nbsp; Radix (rx)
                        </div>
                        <div class="flex items-center text-black" value="AliceBlue">
                            <div class="border border-dark" style="width: 16px; height: 16px; background-color: aliceblue;"></div> &nbsp; Un-Erupted (UE)
                        </div>
                    </div>
                </fwb-accordion-content>
            </fwb-accordion-panel>
        </fwb-accordion>
    </div>
</template>

<script setup>
import { FwbAccordion, FwbAccordionContent, FwbAccordionHeader, FwbAccordionPanel } from 'flowbite-vue'
</script>
