<template>
    <aside
        v-if="!processing"
        id="sidebar"
        aria-label="Sidebar"
        class="fixed h-full md:relative flex z-20 flex-col flex-shrink-0 w-64 font-normal duration-75 transition-width"
        :class="`${isOpen ? 'ml-0' : '-ml-64'}`"
    >
        <div
            class="relative flex flex-col flex-1 min-h-0 pt-0 bg-white border-r border-gray-200 dark:bg-gray-800 dark:border-gray-700"
        >
            <div class="flex flex-col flex-1 pt-5 pb-4 overflow-y-auto">
                <div
                    class="flex-1 px-3 space-y-1 bg-white divide-y divide-gray-200 dark:bg-gray-800 dark:divide-gray-700"
                >
                    <ul class="flex flex-col w-72">
                        <li class="my-px">
                            <span
                                class="flex font-medium text-sm text-black px-4 my-4 uppercase"
                                >Clinic System</span
                            >
                        </li>
                        <li class="my-px">
                            <router-link
                                :to="{ name: 'admin.index' }"
                                class="flex flex-row items-center h-10 px-3 rounded-lg text-black hover:bg-primary-100 hover:text-gray-700 {{ (request()->is('admin/dashboard*')) ? 'bg-primary-100' : '' }}"
                            >
                                <span
                                    class="flex items-center justify-center text-lg text-gray-400"
                                >
                                    <DashboardIcon
                                        class="h-6 w-6 text-gray-500 transform -rotate-45"
                                    />
                                </span>
                                <span class="ml-3">Dashboard</span>
                            </router-link>
                        </li>

                        <template
                            v-if="
                                user.role == 'Petugas Administrasi' ||
                                user.role == 'Dokter'
                            "
                        >
                            <li class="my-px">
                                <span
                                    class="flex font-medium text-sm text-black px-4 my-4 uppercase"
                                    >Data Master</span
                                >
                            </li>
                            <li
                                v-if="user.role == 'Petugas Administrasi'"
                                class="my-px"
                            >
                                <router-link
                                    :to="{ name: 'officers.index' }"
                                    class="flex flex-row items-center h-10 px-3 rounded-lg text-black hover:bg-primary-100 hover:text-gray-700 {{ (request()->is('admin/master/doctors*')) ? 'bg-primary-100' : '' }}"
                                >
                                    <span
                                        class="flex items-center justify-center text-lg text-gray-400"
                                    >
                                        <DoctorIcon
                                            class="h-6 w-6 text-gray-500"
                                        />
                                    </span>
                                    <span class="ml-3">Pegawai</span>
                                </router-link>
                            </li>
                            <li
                                class="my-px"
                                v-if="user.role == 'Petugas Administrasi'"
                            >
                                <router-link
                                    :to="{ name: 'patients.index' }"
                                    class="flex flex-row items-center h-10 px-3 rounded-lg text-black hover:bg-primary-100 hover:text-gray-700 {{ (request()->is('admin/master/patients*')) ? 'bg-primary-100' : '' }}"
                                >
                                    <span
                                        class="flex items-center justify-center text-lg text-gray-400"
                                    >
                                        <PatientIcon
                                            class="h-6 w-6 text-gray-500"
                                        />
                                    </span>
                                    <span class="ml-3">Pasien</span>
                                </router-link>
                            </li>
                            <li class="my-px">
                                <router-link
                                    :to="{ name: 'treatments.index' }"
                                    class="flex flex-row items-center h-10 px-3 rounded-lg text-black hover:bg-primary-100 hover:text-gray-700 {{ (request()->is('admin/master/treatments*')) ? 'bg-primary-100' : '' }}"
                                >
                                    <TreatmentIcon
                                        class="h-6 w-6 text-gray-500"
                                    />
                                    <span class="ml-3">Tindakan</span>
                                </router-link>
                            </li>
                            <li class="my-px">
                                <router-link
                                    :to="{ name: 'medicines.index' }"
                                    class="flex flex-row items-center h-10 px-3 rounded-lg text-black hover:bg-primary-100 hover:text-gray-700 {{ (request()->is('admin/master/medicines*')) ? 'bg-primary-100' : '' }}"
                                >
                                    <MedicineIcon
                                        class="h-6 w-6 text-gray-500"
                                    />
                                    <span class="ml-3">Obat</span>
                                </router-link>
                            </li>
                            <li class="my-px">
                                <span
                                    class="flex font-medium text-sm text-black px-4 my-4 uppercase"
                                    >Data Transaksional</span
                                >
                            </li>
                            <li class="my-px">
                                <router-link
                                    :to="{ name: 'medical_checkups.index' }"
                                    class="flex flex-row items-center h-10 px-3 rounded-lg text-black hover:bg-primary-100 hover:text-gray-700 {{ (request()->is('admin/transaction/medical-checkups*')) ? 'bg-primary-100' : '' }}"
                                >
                                    <CheckupIcon
                                        class="h-6 w-6 text-gray-500"
                                    />
                                    <span class="ml-3">Pelayanan Medis</span>
                                </router-link>
                            </li>
                            <li
                                v-if="user.role == 'Petugas Administrasi'"
                                class="my-px"
                            >
                                <router-link
                                    :to="{ name: 'payments.index' }"
                                    class="flex flex-row items-center h-10 px-3 rounded-lg text-black hover:bg-primary-100 hover:text-gray-700 {{ (request()->is('admin/transaction/appointments*')) ? 'bg-primary-100' : '' }}"
                                >
                                    <PaymentIcon
                                        class="h-6 w-6 text-gray-500"
                                    />
                                    <span class="ml-3">Pembayaran</span>
                                </router-link>
                            </li>
                        </template>

                        <template v-if="user.role == 'Manajer'">
                            <li class="my-px">
                                <span
                                    class="flex font-medium text-sm text-black px-4 my-4 uppercase"
                                    >Laporan</span
                                >
                            </li>
                            <li class="my-px">
                                <router-link
                                    :to="{ name: 'reports.index' }"
                                    class="flex flex-row items-center h-10 px-3 rounded-lg text-black hover:bg-primary-100 hover:text-gray-700 {{ (request()->is('admin/reports*')) ? 'bg-primary-100' : '' }}"
                                >
                                    <span
                                        class="flex items-center justify-center text-lg text-gray-400"
                                    >
                                        <ReportIcon
                                            class="h-6 w-6 text-gray-500"
                                        />
                                    </span>
                                    <span class="ml-3">Laporan</span>
                                </router-link>
                            </li>
                        </template>
                    </ul>
                </div>
            </div>
        </div>
    </aside>
</template>

<script setup>
import DashboardIcon from "@/assets/svg/o-paper-airplane.svg?component";
import DoctorIcon from "@/assets/svg/o-user-plus.svg?component";
import PatientIcon from "@/assets/svg/o-user-circle.svg?component";
import TreatmentIcon from "@/assets/svg/o-shield-exclamation.svg?component";
import MedicineIcon from "@/assets/svg/ic_medicine.svg?component";
import CheckupIcon from "@/assets/svg/o-hospital.svg?component";
import PaymentIcon from "@/assets/svg/ic_payment.svg?component";
import ReportIcon from "@/assets/svg/o-clipboard-document-check.svg?component";
import useAuth from "@/composables/auth";

const { isOpen } = defineProps(["isOpen"]);

const { user, processing } = useAuth();
</script>
