<template>
    <div class="flex flex-col space-y-4">
        <div class="rounded-md bg-white p-6 border border-gray-300">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-y-4 -mx-3">
                <div class="px-3 mb-6 md:mb-0 space-y-5">
                    <div class="mt-1 relative">
                        <h2 class="text-md font-medium">Nama Ibu</h2>
                        <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                            {{ medicalCheckup?.pregnancy?.mother_name }}

                        </p>
                    </div>
                </div>

                <div class="px-3 mb-6 md:mb-0 space-y-5">
                    <div class="mt-1 relative">
                        <h2 class="text-md font-medium">NIK</h2>
                        <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                            {{ medicalCheckup?.pregnancy?.family_registration_number }}

                        </p>
                    </div>
                </div>

                <div class="px-3 mb-6 md:mb-0 space-y-5">
                    <div class="mt-1 relative">
                        <h2 class="text-md font-medium">Nama Suami</h2>
                        <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                            {{ medicalCheckup?.pregnancy?.father_name }}

                        </p>
                    </div>
                </div>

                <div class="px-3 mb-6 md:mb-0 space-y-5">
                    <div class="mt-1 relative">
                        <h2 class="text-md font-medium">Tgl. Lahir</h2>
                        <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                            {{ medicalCheckup?.pregnancy?.mother_birth_date }}

                        </p>
                    </div>
                </div>

                <div class="px-3 mb-6 md:mb-0 space-y-5">
                    <div class="mt-1 relative">
                        <h2 class="text-md font-medium">Usia</h2>
                        <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                            {{ medicalCheckup?.pregnancy?.mother_age }}

                        </p>
                    </div>
                </div>

                <div class="px-3 mb-6 md:mb-0 space-y-5">
                    <div class="mt-1 relative">
                        <h2 class="text-md font-medium">Golongan Darah</h2>
                        <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                            {{ medicalCheckup?.pregnancy?.mother_blood_type }}

                        </p>
                    </div>
                </div>

                <div class="px-3 mb-6 md:mb-0 space-y-5 col-span-2">
                    <div class="mt-1 relative">
                        <h2 class="text-md font-medium">Alamat</h2>
                        <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                            {{ medicalCheckup?.pregnancy?.address }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="rounded-md bg-white p-6 border border-gray-300">
            <div class="items-center flex justify-between">
                <div class="w-full flex flex-col gap-y-6">
                    <div class="rounded-md bg-white">
                        <fwb-tabs v-model="activeTab" variant="pills" class="p-5">
                            <fwb-tab name="anamnesa" title="anamnesa" >
                                <div class="flex flex-col gap-y-6">
                                    <fieldset class="border border-solid border-gray-300 p-3">
                                        <legend class="text-lg font-bold">Register Kehamilan</legend>

                                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                            <div class="mt-1 relative">
                                                <h2 class="text-md font-medium">Hamil Ke (Gravida)</h2>
                                                <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                                   {{ medicalCheckup?.pregnancy?.gravida }}
                                                </p>
                                            </div>

                                            <div class="mt-1 relative">
                                                <h2 class="text-md font-medium">Jumlah Kelahiran (Paritas)</h2>
                                                <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                                   {{ medicalCheckup?.pregnancy?.paritas }}
                                                </p>
                                            </div>

                                            <div class="mt-1 relative">
                                                <h2 class="text-md font-medium">Jumlah Keguguran (Abortus)</h2>
                                                <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                                   {{ medicalCheckup?.pregnancy?.abortus }}
                                                </p>
                                            </div>

                                            <div class="mt-1 relative">
                                                <h2 class="text-md font-medium">Jarak Kehamilan (Tahun)</h2>
                                                <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                                   {{ medicalCheckup?.pregnancy?.pregnancy_spacing }}
                                                </p>
                                            </div>

                                            <div class="mt-1 relative">
                                                <h2 class="text-md font-medium">Kunjungan Ke-</h2>
                                                <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                                   {{ medicalCheckup?.pregnancy?.number_of_visits }}
                                                </p>
                                            </div>

                                            <div class="mt-1 relative">
                                                <h2 class="text-md font-medium">HPHT (TGL-BLN-THN)</h2>
                                                <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                                   {{ medicalCheckup?.pregnancy?.hpht }}
                                                </p>
                                            </div>

                                            <div class="mt-1 relative">
                                                <h2 class="text-md font-medium">HTP (TGL-BLN-THN)</h2>
                                                <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                                   {{ medicalCheckup?.pregnancy?.htp }}
                                                </p>
                                            </div>

                                            <div class="mt-1 relative">
                                                <h2 class="text-md font-medium">Umur Kehamilan (Minggu)</h2>
                                                <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                                   {{ medicalCheckup?.pregnancy?.gestational_age }}
                                                </p>
                                            </div>

                                            <div class="mt-1 relative">
                                                <h2 class="text-md font-medium">Trimester Ke-</h2>
                                                <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                                   {{ medicalCheckup?.pregnancy?.number_of_trimester }}
                                                </p>
                                            </div>
                                        </div>
                                    </fieldset>

                                    <fieldset class="border border-solid border-gray-300 p-3">
                                        <legend class="text-lg font-bold">Subjektif</legend>

                                        <div class="mt-1 relative">
                                            <h2 class="text-md font-medium">Rincian</h2>
                                            <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                               {{ medicalCheckup?.pregnancy?.subjective }}
                                            </p>
                                        </div>
                                    </fieldset>


                                    <fieldset class="border border-solid border-gray-300 p-3">
                                        <legend class="text-lg font-bold">Objektif</legend>

                                        <fieldset class="border border-solid border-gray-300 p-3">
                                            <legend class="text-base font-bold">Pemeriksaan Ibu</legend>

                                            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                                <div class="mt-1 relative">
                                                    <h2 class="text-md font-medium">Berat Badan Sebelum Hamil</h2>
                                                    <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                                       {{ medicalCheckup?.pregnancy?.weight_before_pregnancy }}
                                                    </p>
                                                </div>

                                                <div class="mt-1 relative">
                                                    <h2 class="text-md font-medium">Berat Badan Saat Ini</h2>
                                                    <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                                       {{ medicalCheckup?.pregnancy?.weight }}
                                                    </p>
                                                </div>

                                                <div class="mt-1 relative">
                                                    <h2 class="text-md font-medium">Tinggi Badan</h2>
                                                    <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                                       {{ medicalCheckup?.pregnancy?.height }}
                                                    </p>
                                                </div>

                                                <div class="mt-1 relative">
                                                    <h2 class="text-md font-medium">Tekanan Darah Sistole</h2>
                                                    <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                                       {{ medicalCheckup?.pregnancy?.systolic }}
                                                    </p>
                                                </div>

                                                <div class="mt-1 relative">
                                                    <h2 class="text-md font-medium">Tekanan Darah Diastole</h2>
                                                    <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                                       {{ medicalCheckup?.pregnancy?.diastolic }}
                                                    </p>
                                                </div>

                                                <div class="mt-1 relative">
                                                    <h2 class="text-md font-medium">Nadi</h2>
                                                    <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                                       {{ medicalCheckup?.pulse }}
                                                    </p>
                                                </div>

                                                <div class="mt-1 relative">
                                                    <h2 class="text-md font-medium">Respirasi</h2>
                                                    <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                                       {{ medicalCheckup?.respiratory_rate }}
                                                    </p>
                                                </div>

                                                <div class="mt-1 relative">
                                                    <h2 class="text-md font-medium">Suhu Tubuh (Celcius)</h2>
                                                    <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                                       {{ medicalCheckup?.temperature }}
                                                    </p>
                                                </div>

                                                <div class="mt-1 relative">
                                                    <h2 class="text-md font-medium">Kesadaran</h2>
                                                    <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                                       {{ medicalCheckup?.consciousness }}
                                                    </p>
                                                </div>

                                                <div class="mt-1 relative">
                                                    <h2 class="text-md font-medium">Tinggi Fundus</h2>
                                                    <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                                       {{ medicalCheckup?.pregnancy?.fundal_height }}
                                                    </p>
                                                </div>

                                                <div class="mt-1 relative">
                                                    <h2 class="text-md font-medium">Lingkar Lengan Atas</h2>
                                                    <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                                       {{ medicalCheckup?.pregnancy?.arm_circumference }}
                                                    </p>
                                                </div>

                                                <div class="mt-1 relative">
                                                    <h2 class="text-md font-medium">Status Gizi</h2>
                                                    <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                                       {{ medicalCheckup?.pregnancy?.nutritional_status }}
                                                    </p>
                                                </div>

                                                <div class="mt-1 relative">
                                                    <h2 class="text-md font-medium">Refleks Patella (+/-)</h2>
                                                    <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                                       {{ medicalCheckup?.pregnancy?.patellar_reflex }}
                                                    </p>
                                                </div>

                                                <div class="mt-1 relative">
                                                    <h2 class="text-md font-medium">Kaki Bengkak (+/-)</h2>
                                                    <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                                       {{ medicalCheckup?.pregnancy?.swollen_foot }}
                                                    </p>
                                                </div>
                                            </div>
                                        </fieldset>

                                        <fieldset class="border border-solid border-gray-300 p-3 mt-5">
                                            <legend class="text-base font-bold">Pemeriksaan Janin</legend>

                                            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                                <div class="mt-1 relative">
                                                    <h2 class="text-md font-medium">Taksiran Berat Janin</h2>
                                                    <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                                       {{ medicalCheckup?.pregnancy?.estimated_fetal_weight }}
                                                    </p>
                                                </div>

                                                <div class="mt-1 relative">
                                                    <h2 class="text-md font-medium">Denyut Jantung Janin/Menit</h2>
                                                    <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                                       {{ medicalCheckup?.pregnancy?.fetal_heart_rate }}
                                                    </p>
                                                </div>

                                                <div class="mt-1 relative">
                                                    <h2 class="text-md font-medium">Letak Janin</h2>
                                                    <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                                       {{ medicalCheckup?.pregnancy?.location_of_the_fetus }}
                                                    </p>
                                                </div>

                                                <div class="mt-1 relative">
                                                    <h2 class="text-md font-medium">Presentasi</h2>
                                                    <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                                       {{ medicalCheckup?.pregnancy?.presentation }}
                                                    </p>
                                                </div>

                                                <div class="mt-1 relative">
                                                    <h2 class="text-md font-medium">Jumlah Janin</h2>
                                                    <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                                       {{ medicalCheckup?.pregnancy?.number_of_fetuses }}
                                                    </p>
                                                </div>
                                            </div>
                                        </fieldset>
                                    </fieldset>

                                    <fieldset class="border border-solid border-gray-300 p-3">
                                        <legend class="text-lg font-bold">Pemeriksaan Penunjang dan Laboratorium</legend>

                                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                            <div class="mt-1 relative">
                                                <h2 class="text-md font-medium">Status Imunisasi TD</h2>
                                                <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                                   {{ medicalCheckup?.pregnancy?.td_immunization }}
                                                </p>
                                            </div>

                                            <div class="mt-1 relative">
                                                <h2 class="text-md font-medium">Imunisasi TD</h2>
                                                <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                                   {{ medicalCheckup?.pregnancy?.td_immunization_status ? 'Ya' : 'Tidak' }}
                                                </p>
                                            </div>

                                            <div class="mt-1 relative">
                                                    <h2 class="text-md font-medium">Lab Hemoglobin</h2>
                                                    <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                                       {{ medicalCheckup?.pregnancy?.hemoglobin_lab }}
                                                    </p>
                                                </div>

                                            <div class="mt-1 relative">
                                                <h2 class="text-md font-medium">Lab Urine Reduksi</h2>
                                                <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                                   {{ medicalCheckup?.pregnancy?.urine_reduction_lab }}
                                                </p>
                                            </div>

                                            <div class="mt-1 relative">
                                                <h2 class="text-md font-medium">Lab Gula Darah Reduksi</h2>
                                                <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                                   {{ medicalCheckup?.pregnancy?.blood_sugar_reduction_lab }}
                                                </p>
                                            </div>

                                            <div class="mt-1 relative">
                                                <h2 class="text-md font-medium">HIV</h2>
                                                <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                                   {{ medicalCheckup?.pregnancy?.hiv }}
                                                </p>
                                            </div>

                                            <div class="mt-1 relative">
                                                <h2 class="text-md font-medium">SIPILIS</h2>
                                                <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                                   {{ medicalCheckup?.pregnancy?.sipilis }}
                                                </p>
                                            </div>

                                            <div class="mt-1 relative">
                                                <h2 class="text-md font-medium">HBsAg</h2>
                                                <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                                   {{ medicalCheckup?.pregnancy?.hbsag }}
                                                </p>
                                            </div>
                                        </div>
                                    </fieldset>

                                    <fieldset class="border border-solid border-gray-300 p-3">
                                        <legend class="text-lg font-bold">Assesment</legend>

                                        <div class="mt-1 relative">
                                            <h2 class="text-md font-medium">Rincian</h2>
                                            <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                               {{ medicalCheckup?.pregnancy?.assesment }}
                                            </p>
                                        </div>
                                    </fieldset>

                                    <fieldset class="border border-solid border-gray-300 p-3">
                                        <legend class="text-lg font-bold">Perencanaan Pelayanan</legend>

                                        <div class="mt-1 relative">
                                            <h2 class="text-md font-medium">Rincian</h2>
                                            <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                               {{ medicalCheckup?.pregnancy?.service_planning }}
                                            </p>
                                        </div>
                                    </fieldset>

                                    <fieldset class="border border-solid border-gray-300 p-3">
                                        <legend class="text-lg font-bold">Penyulit</legend>

                                        <div class="mt-1 relative">
                                            <h2 class="text-md font-medium">Rincian</h2>
                                            <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                               {{ medicalCheckup?.pregnancy?.complication }}
                                            </p>
                                        </div>
                                    </fieldset>

                                    <fieldset class="border border-solid border-gray-300 p-3">
                                        <legend class="text-lg font-bold">Konseling</legend>

                                        <div class="mt-1 relative">
                                            <h2 class="text-md font-medium">Rincian</h2>
                                            <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                               {{ medicalCheckup?.pregnancy?.counseling }}
                                            </p>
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
                        </fwb-tabs>
                    </div>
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

const activeTab = ref('anamnesa')

defineProps({
    medicalCheckup: {
        type: Object,
        required: true
    }
})
</script>
