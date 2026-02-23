<template>
    <nav
        class="fixed z-30 w-full bg-white border-b border-gray-200 dark:bg-gray-800 dark:border-gray-700"
    >
        <div class="px-3 py-3 lg:px-5 lg:pl-3">
            <div class="flex items-center justify-between">
                <div class="flex items-center justify-start">
                    <button
                        id="toggleSidebarMobile"
                        aria-expanded="true"
                        aria-controls="sidebar"
                        @click.prevent="$emit('handle-sidebar')"
                        class="p-2 text-gray-600 rounded cursor-pointer lg:hidden hover:text-gray-900 hover:bg-gray-100 focus:bg-gray-100 dark:focus:bg-gray-700 focus:ring-2 focus:ring-gray-100 dark:focus:ring-gray-700 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-white"
                    >
                        <svg
                            id="toggleSidebarMobileHamburger"
                            class="w-6 h-6"
                            fill="currentColor"
                            viewBox="0 0 20 20"
                            xmlns="http://www.w3.org/2000/svg"
                        >
                            <path
                                fill-rule="evenodd"
                                d="M3 5a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM3 10a1 1 0 011-1h6a1 1 0 110 2H4a1 1 0 01-1-1zM3 15a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z"
                                clip-rule="evenodd"
                            ></path>
                        </svg>
                        <svg
                            id="toggleSidebarMobileClose"
                            class="hidden w-6 h-6"
                            fill="currentColor"
                            viewBox="0 0 20 20"
                            xmlns="http://www.w3.org/2000/svg"
                        >
                            <path
                                fill-rule="evenodd"
                                d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                clip-rule="evenodd"
                            ></path>
                        </svg>
                    </button>
                    <div
                        class="flex items-center justify-start flex-row-reverse md:flex-row"
                    >
                        <a href="/" class="flex ml-2 md:mr-8">
                            <img
                                :src="LogoUrl"
                                class="h-14"
                                alt="Clinic Well"
                            />
                        </a>
                        <button
                            @click.prevent="$emit('handle-sidebar')"
                            aria-expanded="true"
                            aria-controls="sidebar"
                            class="p-2 text-gray-600 rounded cursor-pointer hover:text-gray-900 hover:bg-gray-100 focus:bg-gray-100 dark:focus:bg-gray-700 focus:ring-2 focus:ring-gray-100 dark:focus:ring-gray-700 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-white hidden lg:flex"
                        >
                            <svg
                                class="w-6 h-6"
                                fill="currentColor"
                                viewBox="0 0 20 20"
                                xmlns="http://www.w3.org/2000/svg"
                            >
                                <path
                                    fill-rule="evenodd"
                                    d="M3 5a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM3 10a1 1 0 011-1h6a1 1 0 110 2H4a1 1 0 01-1-1zM3 15a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z"
                                    clip-rule="evenodd"
                                ></path>
                            </svg>
                        </button>
                    </div>
                </div>
                <div class="flex justify-end items-center mr-6 pr-10">
                    <fwb-dropdown>
                        <template #trigger>
                            <button type="button" class="flex text-sm">
                                <div
                                    class="flex justify-end items-center gap-x-2"
                                >
                                    <span class="sr-only">Open user menu</span>
                                    <img
                                        class="w-8 h-8 rounded-full"
                                        :src="user.picture_url"
                                        alt="user photo"
                                    />
                                    <span
                                        class="text-md font-normal text-black"
                                        >{{ user.nama }}</span
                                    >
                                </div>
                            </button>
                        </template>
                        <fwb-list-group>
                            <fwb-list-group-item>
                                <div class="flex flex-col">
                                    <p
                                        class="text-sm text-gray-900 dark:text-white"
                                        role="none"
                                    >
                                        {{ user.nama }}
                                    </p>
                                    <p
                                        class="text-sm font-medium text-gray-900 truncate dark:text-gray-300"
                                        role="none"
                                    >
                                        {{ user.email }}
                                    </p>
                                </div>
                            </fwb-list-group-item>
                            <fwb-list-group-item>
                                <router-link
                                    :to="{ name: 'profile.index' }"
                                    class="block w-full text-left py-2 text-sm text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-600 dark:hover:text-white"
                                >
                                    Profil
                                </router-link>
                            </fwb-list-group-item>
                            <fwb-list-group-item>
                                <button
                                    @click="processLogout"
                                    class="block w-full text-left py-2 text-sm text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-600 dark:hover:text-white"
                                >
                                    Logout
                                </button>
                            </fwb-list-group-item>
                        </fwb-list-group>
                        <!-- <fwb-list-group>
                    </fwb-list-group> -->
                    </fwb-dropdown>
                </div>
            </div>
        </div>
    </nav>
</template>

<script setup>
import useAuth from "@/composables/auth";
import { FwbDropdown, FwbListGroup, FwbListGroupItem } from "flowbite-vue";
import { inject } from "vue";

const LogoUrl = new URL("@/assets/images/logo.png", import.meta.url).href;

const { user, logout } = useAuth();
const swal = inject("$swal");

const processLogout = () => {
    swal({
        title: "Apakah anda yakin untuk keluar?",
        showCancelButton: true,
        confirmButtonText: "Ya",
        cancelButtonText: "Tidak",
    }).then(async (result) => {
        if (result.isConfirmed) {
            logout();
        }
    });
};
</script>
