<template>
    <div class="rounded-md bg-white p-6 border border-gray-300">
        <div class="items-center flex justify-between">
            <div class="w-full flex flex-col gap-y-6">
                <div class="rounded-md bg-white">
                    <fwb-tabs v-model="activeTab" class="p-5">
                        <fwb-tab name="anamnesa" title="Anamnesa">
                            <div class="flex flex-col gap-y-6">
                                <div class="mt-1 relative">
                                    <h2 class="text-md font-medium">Keluhan</h2>
                                    <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                        {{ medicalCheckup.complaint }}
                                    </p>
                                </div>

                                <div class="mt-1 relative">
                                    <h2 class="text-md font-medium">Riwayat Penyakit Dahulu</h2>
                                    <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                        {{ medicalCheckup.past_medical_history }}
                                    </p>
                                </div>

                                <div class="mt-1 relative">
                                    <h2 class="text-md font-medium">Riwayat Penyakit Keluarga</h2>
                                    <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                        {{ medicalCheckup.current_medical_history }}
                                    </p>
                                </div>

                                <div class="mt-1 relative">
                                    <h2 class="text-md font-medium">Riwayat Alergi</h2>
                                    <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                        {{ medicalCheckup.allergy_history }}
                                    </p>
                                </div>
                            </div>
                        </fwb-tab>
                        <fwb-tab name="fisik" title="Pemeriksaan Fisik">
                            <div class="block">
                                <fieldset class="border border-solid border-gray-300 p-3">
                                    <legend class="text-lg font-bold">Keadaan Umum</legend>

                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                        <div class="mt-1 relative">
                                            <h2 class="text-md font-medium">GCS</h2>
                                            <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                                {{ medicalCheckup.gcs }}
                                            </p>
                                        </div>

                                        <div class="mt-1 relative">
                                            <h2 class="text-md font-medium">Vital Sign</h2>
                                            <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                                {{ medicalCheckup.vital_sign }}
                                            </p>
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mt-5">
                                        <div class="mt-1 relative">
                                            <h2 class="text-md font-medium">TD</h2>
                                            <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                                {{ medicalCheckup.tardive_dyskinesia }}
                                            </p>
                                        </div>

                                        <div class="mt-1 relative">
                                            <h2 class="text-md font-medium">RR</h2>
                                            <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                                {{ medicalCheckup.respiratory_rate }}
                                            </p>
                                        </div>

                                        <div class="mt-1 relative">
                                            <h2 class="text-md font-medium">T</h2>
                                            <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                                {{ medicalCheckup.tension }}
                                            </p>
                                        </div>

                                        <div class="mt-1 relative">
                                            <h2 class="text-md font-medium">N</h2>
                                            <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                                {{ medicalCheckup.nucleus }}
                                            </p>
                                        </div>
                                    </div>
                                </fieldset>
                            </div>

                            <div class="block my-10">
                                <fieldset class="border border-solid border-gray-300 p-3">
                                    <legend class="text-lg font-bold">Kepala Leher</legend>

                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                        <div class="mt-1 relative">
                                            <h2 class="text-md font-medium">Simetris / asimetris</h2>
                                            <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                                {{ medicalCheckup.header_symmetry }}
                                            </p>
                                        </div>

                                        <div class="mt-1 relative">
                                            <h2 class="text-md font-medium">Anemia / Icterus / Cyanotic / dispneau</h2>
                                            <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                                {{ medicalCheckup.header_anemia }}
                                            </p>
                                        </div>

                                        <div class="mt-1 relative">
                                            <h2 class="text-md font-medium">Reflek Cahaya</h2>
                                            <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                                {{ medicalCheckup.header_light_reflex }}
                                            </p>
                                        </div>

                                        <div class="mt-1 relative">
                                            <h2 class="text-md font-medium">Diameter Pupil</h2>
                                            <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                                {{ medicalCheckup.header_pupil_diameter }}
                                            </p>
                                        </div>

                                        <div class="mt-1 relative">
                                            <h2 class="text-md font-medium">Kelenjar getah bening</h2>
                                            <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                                {{ medicalCheckup.header_lymph_gland }}
                                            </p>
                                        </div>
                                    </div>
                                </fieldset>
                            </div>

                            <div class="block my-10">
                                <fieldset class="border border-solid border-gray-300 p-3">
                                    <legend class="text-lg font-bold">Thorax</legend>

                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                        <div class="mt-1 relative">
                                            <h2 class="text-md font-medium">Inspeksi</h2>
                                            <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                                {{ medicalCheckup.thorax_inspection }}
                                            </p>
                                        </div>

                                        <div class="mt-1 relative">
                                            <h2 class="text-md font-medium">Bentuk</h2>
                                            <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                                {{ medicalCheckup.thorax_form }}
                                            </p>
                                        </div>

                                        <div class="mt-1 relative">
                                            <h2 class="text-md font-medium">Deviasi</h2>
                                            <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                                {{ medicalCheckup.thorax_deviation }}
                                            </p>
                                        </div>
                                        <div class="mt-1 relative">
                                            <h2 class="text-md font-medium">Retraksi</h2>
                                            <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                                {{ medicalCheckup.thorax_retraction }}
                                            </p>
                                        </div>

                                        <div class="mt-1 relative">
                                            <h2 class="text-md font-medium">Massa</h2>
                                            <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                                {{ medicalCheckup.thorax_mass }}
                                            </p>
                                        </div>
                                    </div>
                                </fieldset>
                            </div>

                            <div class="block my-10">
                                <fieldset class="border border-solid border-gray-300 p-3">
                                    <legend class="text-lg font-bold">Palpasi</legend>

                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                        <div class="mt-1 relative">
                                            <h2 class="text-md font-medium">Fremitus</h2>
                                            <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                                {{ medicalCheckup.palpasi_fremitus }}
                                            </p>
                                        </div>

                                        <div class="mt-1 relative">
                                            <h2 class="text-md font-medium">Ictus Cordis</h2>
                                            <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                                {{ medicalCheckup.palpasi_ictus_cordis }}
                                            </p>
                                        </div>

                                        <div class="mt-1 relative">
                                            <h2 class="text-md font-medium">Thrills</h2>
                                            <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                                {{ medicalCheckup.palpasi_thrills }}
                                            </p>
                                        </div>
                                    </div>
                                </fieldset>
                            </div>

                            <div class="block my-10">
                                <fieldset class="border border-solid border-gray-300 p-3">
                                    <legend class="text-lg font-bold">Perkusi</legend>

                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                        <div class="mt-1 relative">
                                            <h2 class="text-md font-medium">Sonor/hipersonor/redup</h2>
                                            <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                                {{ medicalCheckup.perkusi_sonor }}
                                            </p>
                                        </div>
                                    </div>
                                </fieldset>
                            </div>

                            <div class="block my-10">
                                <fieldset class="border border-solid border-gray-300 p-3">
                                    <legend class="text-lg font-bold">Auskultasi</legend>

                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                        <div class="mt-1 relative">
                                            <h2 class="text-md font-medium">Suara paru</h2>
                                            <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                                {{ medicalCheckup.auskultasi_lung }}
                                            </p>
                                        </div>

                                        <div class="mt-1 relative">
                                            <h2 class="text-md font-medium">Suara jantung</h2>
                                            <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                                {{ medicalCheckup.auskultasi_heart }}
                                            </p>
                                        </div>
                                    </div>
                                </fieldset>
                            </div>

                            <div class="block my-10">
                                <fieldset class="border border-solid border-gray-300 p-3">
                                    <legend class="text-lg font-bold">Abdomen</legend>

                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                        <div class="mt-1 relative">
                                            <h2 class="text-md font-medium">Inspeksi</h2>
                                            <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                                {{ medicalCheckup.abdomen_inspection }}
                                            </p>
                                        </div>

                                        <div class="mt-1 relative">
                                            <h2 class="text-md font-medium">Simetris</h2>
                                            <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                                {{ medicalCheckup.abdomen_symmetry }}
                                            </p>
                                        </div>

                                        <div class="mt-1 relative">
                                            <h2 class="text-md font-medium">Tanda radang</h2>
                                            <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                                {{ medicalCheckup.abdomen_inflammation }}
                                            </p>
                                        </div>

                                        <div class="mt-1 relative">
                                            <h2 class="text-md font-medium">Massa</h2>
                                            <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                                {{ medicalCheckup.abdomen_mass }}
                                            </p>
                                        </div>

                                        <div class="mt-1 relative">
                                            <h2 class="text-md font-medium">Striae</h2>
                                            <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                                {{ medicalCheckup.abdomen_striae }}
                                            </p>
                                        </div>

                                        <div class="mt-1 relative">
                                            <h2 class="text-md font-medium">Sikatrik</h2>
                                            <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                                {{ medicalCheckup.abdomen_sicatrices }}
                                            </p>
                                        </div>
                                    </div>
                                </fieldset>
                            </div>

                            <div class="block my-10">
                                <fieldset class="border border-solid border-gray-300 p-3">
                                    <legend class="text-lg font-bold">Auskultasi</legend>

                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                        <div class="mt-1 relative">
                                            <h2 class="text-md font-medium">Bising usus</h2>
                                            <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                                {{ medicalCheckup.auskultasi_bowel }}
                                            </p>
                                        </div>
                                    </div>
                                </fieldset>
                            </div>

                            <div class="block my-10">
                                <fieldset class="border border-solid border-gray-300 p-3">
                                    <legend class="text-lg font-bold">Perkusi</legend>

                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                        <div class="mt-1 relative">
                                            <h2 class="text-md font-medium">Ascites</h2>
                                            <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                                {{ medicalCheckup.perkusi_ascites }}
                                            </p>
                                        </div>
                                    </div>
                                </fieldset>
                            </div>

                            <div class="block my-10">
                                <fieldset class="border border-solid border-gray-300 p-3">
                                    <legend class="text-lg font-bold">Palpasi</legend>

                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                        <div class="mt-1 relative">
                                            <h2 class="text-md font-medium">Hepatomegali</h2>
                                            <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                                {{ medicalCheckup.palpasi_hepatomegali }}
                                            </p>
                                        </div>

                                        <div class="mt-1 relative">
                                            <h2 class="text-md font-medium">Splenomegali</h2>
                                            <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                                {{ medicalCheckup.palpasi_splenomegali }}
                                            </p>
                                        </div>

                                        <div class="mt-1 relative">
                                            <h2 class="text-md font-medium">Massa</h2>
                                            <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                                {{ medicalCheckup.palpasi_mass }}
                                            </p>
                                        </div>

                                        <div class="mt-1 relative">
                                            <h2 class="text-md font-medium">Nyeri</h2>
                                            <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                                {{ medicalCheckup.palpasi_painful }}
                                            </p>
                                        </div>
                                    </div>
                                </fieldset>
                            </div>

                            <div class="block my-10">
                                <fieldset class="border border-solid border-gray-300 p-3">
                                    <legend class="text-lg font-bold">Ekstremitas</legend>

                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                        <div class="mt-1 relative">
                                            <h2 class="text-md font-medium">Simetris</h2>
                                            <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                                {{ medicalCheckup.ekstremitas_symmetry }}
                                            </p>
                                        </div>

                                        <div class="mt-1 relative">
                                            <h2 class="text-md font-medium">Kelainan kongenital/herediter</h2>
                                            <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                                {{ medicalCheckup.ekstremitas_disorders }}
                                            </p>
                                        </div>

                                        <div class="mt-1 relative">
                                            <h2 class="text-md font-medium">Clubbing finger</h2>
                                            <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                                {{ medicalCheckup.ekstremitas_clubbing_fingers }}
                                            </p>
                                        </div>

                                        <div class="mt-1 relative">
                                            <h2 class="text-md font-medium">Tanda radang</h2>
                                            <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                                {{ medicalCheckup.ekstremitas_inflammation }}
                                            </p>
                                        </div>

                                        <div class="mt-1 relative">
                                            <h2 class="text-md font-medium">Motorik</h2>
                                            <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                                {{ medicalCheckup.ekstremitas_motor }}
                                            </p>
                                        </div>

                                        <div class="mt-1 relative">
                                            <h2 class="text-md font-medium">Sensorik</h2>
                                            <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                                {{ medicalCheckup.ekstremitas_sensory }}
                                            </p>
                                        </div>

                                        <div class="mt-1 relative">
                                            <h2 class="text-md font-medium">Reflek fisiologis</h2>
                                            <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                                {{ medicalCheckup.ekstremitas_physiological_reflex }}
                                            </p>
                                        </div>

                                        <div class="mt-1 relative">
                                            <h2 class="text-md font-medium">Reflek patologis</h2>
                                            <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                                {{ medicalCheckup.ekstremitas_pathological_reflex }}
                                            </p>
                                        </div>
                                    </div>
                                </fieldset>
                            </div>
                        </fwb-tab>
                        <fwb-tab name="tindakan" title="Tindakan">
                            <MedicalTreatmentsView :treatments="medicalCheckup.treatments" />
                        </fwb-tab>
                        <fwb-tab name="resep" title="Resep Obat">
                            <PrescriptionsView :prescriptions="medicalCheckup.prescriptions" />
                        </fwb-tab>
                        <fwb-tab name="lab_result" title="Hasil Lab">
                            <LabResultsView :files="medicalCheckup.lab_results" />
                        </fwb-tab>
                    </fwb-tabs>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, defineProps } from 'vue'
import { FwbTab, FwbTabs } from 'flowbite-vue'
import MedicalTreatmentsView from '@/components/additional/MedicalTreatmentsView.vue'
import PrescriptionsView from '@/components/additional/PrescriptionsView.vue'
import LabResultsView from '@/components/additional/LabResultsView.vue'

const activeTab = ref('anamnesa')

defineProps({
    medicalCheckup: {
        type: Object,
        required: true
    }
})
</script>
