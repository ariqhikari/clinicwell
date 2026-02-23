<template>
    <div class="flex flex-col space-y-4">
        <div class="rounded-md bg-white p-6 border border-gray-300">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-y-4 -mx-3">
                <div class="px-3 mb-6 md:mb-0 space-y-5">
                    <div class="mt-1 relative">
                        <h2 class="text-md font-medium">Nama Ibu</h2>
                        <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                            {{ medicalCheckup?.childbirth?.mother_name }}
                        </p>
                    </div>
                </div>

                <div class="px-3 mb-6 md:mb-0 space-y-5">
                    <div class="mt-1 relative">
                        <h2 class="text-md font-medium">NIK</h2>
                        <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                            {{ medicalCheckup?.childbirth?.family_registration_number }}
                        </p>
                    </div>
                </div>

                <div class="px-3 mb-6 md:mb-0 space-y-5">
                    <div class="mt-1 relative">
                        <h2 class="text-md font-medium">Nama Suami</h2>
                        <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                            {{ medicalCheckup?.childbirth?.father_name }}
                        </p>
                    </div>
                </div>

                <div class="px-3 mb-6 md:mb-0 space-y-5">
                    <div class="mt-1 relative">
                        <h2 class="text-md font-medium">Tgl. Lahir</h2>
                        <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                            {{ medicalCheckup?.childbirth?.mother_birth_date }}
                        </p>
                    </div>
                </div>

                <div class="px-3 mb-6 md:mb-0 space-y-5">
                    <div class="mt-1 relative">
                        <h2 class="text-md font-medium">Usia</h2>
                        <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                            {{ medicalCheckup?.childbirth?.mother_age }}
                        </p>
                    </div>
                </div>

                <div class="px-3 mb-6 md:mb-0 space-y-5">
                    <div class="mt-1 relative">
                        <h2 class="text-md font-medium">Golongan Darah</h2>
                        <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                            {{ medicalCheckup?.childbirth?.mother_blood_type }}
                        </p>
                    </div>
                </div>

                <div class="px-3 mb-6 md:mb-0 space-y-5 col-span-2">
                    <div class="mt-1 relative">
                        <h2 class="text-md font-medium">Alamat</h2>
                        <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                            {{ medicalCheckup?.childbirth?.address }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="rounded-md bg-white p-6 border border-gray-300">
            <div class="w-full flex flex-col gap-y-6">
                <fieldset class="border border-solid border-gray-300 p-3">
                    <legend class="text-lg font-bold">Register Kehamilan</legend>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div class="mt-1 relative">
                            <h2 class="text-md font-medium">Hamil Ke (Gravida)</h2>
                            <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                {{ medicalCheckup?.childbirth?.gravida }}
                            </p>
                        </div>
                        <div class="mt-1 relative">
                            <h2 class="text-md font-medium">Jumlah Kelahiran (Paritas)</h2>
                            <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                {{ medicalCheckup?.childbirth?.paritas }}
                            </p>
                        </div>
                        <div class="mt-1 relative">
                            <h2 class="text-md font-medium">Jumlah Keguguran (Abortus)</h2>
                            <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                {{ medicalCheckup?.childbirth?.abortus }}
                            </p>
                        </div>
                        <div class="mt-1 relative">
                            <h2 class="text-md font-medium">Jarak Kehamilan (Tahun)</h2>
                            <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                {{ medicalCheckup?.childbirth?.pregnancy_spacing }}
                            </p>
                        </div>
                        <div class="mt-1 relative">
                            <h2 class="text-md font-medium">HPHT (TGL-BLN-THN)</h2>
                            <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                {{ medicalCheckup?.childbirth?.hpht }}
                            </p>
                        </div>
                        <div class="mt-1 relative">
                            <h2 class="text-md font-medium">HTP (TGL-BLN-THN)</h2>
                            <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                {{ medicalCheckup?.childbirth?.htp }}
                            </p>
                        </div>
                        <div class="mt-1 relative">
                            <h2 class="text-md font-medium">Umur Kehamilan (Minggu)</h2>
                            <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                {{ medicalCheckup?.childbirth?.gestational_age }}
                            </p>
                        </div>
                    </div>
                </fieldset>
                <fieldset class="border border-solid border-gray-300 p-3">
                    <legend class="text-lg font-bold">Pemeriksaan Ibu</legend>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div class="mt-1 relative">
                            <h2 class="text-md font-medium">Berat Badan Sebelum Hamil</h2>
                            <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                {{ medicalCheckup?.childbirth?.weight_before_pregnancy }}
                            </p>
                        </div>
                        <div class="mt-1 relative">
                            <h2 class="text-md font-medium">Berat Badan Saat Ini</h2>
                            <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                {{ medicalCheckup?.childbirth?.weight }}
                            </p>
                        </div>
                        <div class="mt-1 relative">
                            <h2 class="text-md font-medium">Tinggi Badan</h2>
                            <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                {{ medicalCheckup?.childbirth?.height }}
                            </p>
                        </div>
                        <div class="mt-1 relative">
                            <h2 class="text-md font-medium">Tekanan Darah Sistole</h2>
                            <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                {{ medicalCheckup?.childbirth?.systolic }}
                            </p>
                        </div>
                        <div class="mt-1 relative">
                            <h2 class="text-md font-medium">Tekanan Darah Diastole</h2>
                            <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                {{ medicalCheckup?.childbirth?.diastolic }}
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
                                {{ medicalCheckup?.childbirth?.fundal_height }}
                            </p>
                        </div>
                        <div class="mt-1 relative">
                            <h2 class="text-md font-medium">Lingkar Lengan Atas</h2>
                            <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                {{ medicalCheckup?.childbirth?.arm_circumference }}
                            </p>
                        </div>
                        <div class="mt-1 relative">
                            <h2 class="text-md font-medium">Status Gizi</h2>
                            <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                {{ medicalCheckup?.childbirth?.nutritional_status }}
                            </p>
                        </div>
                        <div class="mt-1 relative">
                            <h2 class="text-md font-medium">Refleks Patella (+/-)</h2>
                            <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                {{ medicalCheckup?.childbirth?.patellar_reflex }}
                            </p>
                        </div>
                        <div class="mt-1 relative">
                            <h2 class="text-md font-medium">Kaki Bengkak (+/-)</h2>
                            <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                {{ medicalCheckup?.childbirth?.swollen_foot }}
                            </p>
                        </div>
                    </div>
                </fieldset>
                <fieldset class="border border-solid border-gray-300 p-3">
                    <legend class="text-lg font-bold">Pemeriksaan Janin</legend>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div class="mt-1 relative">
                            <h2 class="text-md font-medium">Taksiran Berat Janin</h2>
                            <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                {{ medicalCheckup?.childbirth?.estimated_fetal_weight }}
                            </p>
                        </div>
                        <div class="mt-1 relative">
                            <h2 class="text-md font-medium">Denyut Jantung Janin/Menit</h2>
                            <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                {{ medicalCheckup?.childbirth?.fetal_heart_rate }}
                            </p>
                        </div>
                        <div class="mt-1 relative">
                            <h2 class="text-md font-medium">Letak Janin</h2>
                            <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                {{ medicalCheckup?.childbirth?.location_of_the_fetus }}
                            </p>
                        </div>
                        <div class="mt-1 relative">
                            <h2 class="text-md font-medium">Presentasi</h2>
                            <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                {{ medicalCheckup?.childbirth?.presentation }}
                            </p>
                        </div>
                        <div class="mt-1 relative">
                            <h2 class="text-md font-medium">Jumlah Janin</h2>
                            <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                {{ medicalCheckup?.childbirth?.number_of_fetuses }}
                            </p>
                        </div>
                    </div>
                </fieldset>
                <fieldset class="border border-solid border-gray-300 p-3">
                    <legend class="text-lg font-bold">Pemeriksaan Penunjang dan Laboratorium</legend>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div class="mt-1 relative">
                            <h2 class="text-md font-medium">Status Imunisasi TD</h2>
                            <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                {{ medicalCheckup?.childbirth?.td_immunization }}
                            </p>
                        </div>
                        <div class="mt-1 relative">
                            <h2 class="text-md font-medium">Lab Hemoglobin</h2>
                            <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                {{ medicalCheckup?.childbirth?.hemoglobin_lab }}
                            </p>
                        </div>
                        <div class="mt-1 relative">
                            <h2 class="text-md font-medium">Lab Urine Reduksi</h2>
                            <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                {{ medicalCheckup?.childbirth?.urine_reduction_lab }}
                            </p>
                        </div>
                        <div class="mt-1 relative">
                            <h2 class="text-md font-medium">Lab Gula Darah Reduksi</h2>
                            <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                {{ medicalCheckup?.childbirth?.blood_sugar_reduction_lab }}
                            </p>
                        </div>
                        <div class="mt-1 relative">
                            <h2 class="text-md font-medium">HIV</h2>
                            <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                {{ medicalCheckup?.childbirth?.hiv }}
                            </p>
                        </div>
                        <div class="mt-1 relative">
                            <h2 class="text-md font-medium">SIPILIS</h2>
                            <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                {{ medicalCheckup?.childbirth?.sipilis }}
                            </p>
                        </div>
                        <div class="mt-1 relative">
                            <h2 class="text-md font-medium">HBsAg</h2>
                            <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                {{ medicalCheckup?.childbirth?.hbsag }}
                            </p>
                        </div>
                    </div>
                </fieldset>
            </div>
        </div>

        <div class="rounded-md bg-white p-6 border border-gray-300">
            <div class="items-center flex justify-between">
                <div class="w-full flex flex-col gap-y-6">
                    <div class="rounded-md bg-white">
                        <div class="block">
                            <fwb-tabs v-model="activeTab" variant="pills" class="py-5">
                                <fwb-tab name="1" title="Kala 1">
                                    <FirstChildbirth :childbirth="medicalCheckup?.childbirth?.first_childbirth" :prescriptions="medicalCheckup.prescriptions" />
                                </fwb-tab>
                                <fwb-tab name="2" title="Kala 2">
                                    <SecondChildbirth :childbirth="medicalCheckup?.childbirth?.second_childbirth" :prescriptions="medicalCheckup.prescriptions" />
                                </fwb-tab>
                                <fwb-tab name="3" title="Kala 3">
                                    <ThirdChildbirth :childbirth="medicalCheckup?.childbirth?.third_childbirth" :prescriptions="medicalCheckup.prescriptions" />
                                </fwb-tab>
                                <fwb-tab name="4" title="Kala 4">
                                    <FourthChildbirth :childbirth="medicalCheckup?.childbirth?.fourth_childbirth" :prescriptions="medicalCheckup.prescriptions" />
                                </fwb-tab>
                            </fwb-tabs>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="rounded-md bg-white p-6 border border-gray-300">
            <div class="items-center flex justify-between">
                <div class="w-full flex flex-col gap-y-6">
                    <div class="rounded-md bg-white">
                        <div class="block">
                            <h1 class="text-lg font-bold mb-4">Pemantauan 2 Jam Nifas</h1>
                            <template v-if="medicalCheckup?.childbirth?.childbeds.length > 0">
                                <fwb-tabs v-model="childbedTab" variant="pills" class="py-5">
                                    <fwb-tab v-for="childbed in medicalCheckup.childbirth.childbeds" :key="childbed.key" :name="childbed.key" :title="childbed.title">
                                        <Childbed :childbed="childbed" />
                                    </fwb-tab>
                                    <!-- <fwb-tab name="2" title="15 Menit Ke-2">
                                        <Childbed />
                                    </fwb-tab>
                                    <fwb-tab name="3" title="15 Menit Ke-3">
                                        <Childbed />
                                    </fwb-tab>
                                    <fwb-tab name="4" title="15 Menit Ke-4">
                                        <Childbed />
                                    </fwb-tab>
                                    <fwb-tab name="5" title="30 Menit Ke-5">
                                        <Childbed />
                                    </fwb-tab>
                                    <fwb-tab name="6" title="30 Menit Ke-6">
                                        <Childbed />
                                    </fwb-tab> -->
                                </fwb-tabs>
                            </template>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="rounded-md bg-white p-6 border border-gray-300">
            <div class="w-full flex flex-col gap-y-6">
                <div class="block">
                    <h1 class="text-lg font-bold mb-4">Perawatan Nifas</h1>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div class="mt-1 relative">
                            <h2 class="text-md font-medium">Pengeluaran Asi</h2>
                            <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                {{ medicalCheckup?.childbirth?.breast_milk_expenditures ? 'YA' : 'TIDAK' }}
                            </p>
                        </div>
                        <div class="mt-1 relative">
                            <h2 class="text-md font-medium">Perawatan Payudara</h2>
                            <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                {{ medicalCheckup?.childbirth?.breast_care ? 'YA' : 'TIDAK' }}
                            </p>
                        </div>
                        <div class="mt-1 relative">
                            <h2 class="text-md font-medium">Konseling Tanda Bahaya nifas</h2>
                            <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                                {{ medicalCheckup?.childbirth?.postpartum_danger_signs_counseling }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, defineProps } from 'vue'
import { FwbTab, FwbTabs } from 'flowbite-vue'
import Childbed from './Childbed.vue';
import FirstChildbirth from './Childbirth/FirstChildbirth.vue';
import SecondChildbirth from './Childbirth/SecondChildbirth.vue';
import ThirdChildbirth from './Childbirth/ThirdChildbirth.vue';
import FourthChildbirth from './Childbirth/FourthChildbirth.vue';

defineProps({
    medicalCheckup: {
        type: Object,
        required: true
    }
})

const activeTab = ref('1')
const childbedTab = ref(0)
</script>
