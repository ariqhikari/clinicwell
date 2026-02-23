<template>
    <div class="flex overflow-hidden dark:bg-gray-900">
        <div class="relative pt-16 w-full h-screen overflow-y-auto bg-gray-100 dark:bg-gray-900">
            <main class="px-4 md:px-10">
                <!-- start hero section -->
                <section class="px-6 py-12 text-center md:px-12 lg:text-left">
                    <div class="w-100 mx-auto sm:max-w-2xl md:max-w-3xl lg:max-w-5xl xl:max-w-7xl">
                        <div class="grid items-center gap-12 lg:grid-cols-2">
                            <div class="mt-12 lg:mt-0">
                                <p class="text-xl font-bold">Custom Doctor Appointment Booking Software</p>
                                <h1 class="mt-2 mb-16 text-5xl font-bold tracking-tight text-right">
                                    A white label patient appointment bookings system.
                                </h1>
                                <div class="flex justify-end">
                                    <a class="mb-2 inline-block rounded bg-gray-600 px-12 pt-4 pb-3.5 text-sm font-medium uppercase leading-normal text-white transition duration-150 ease-in-out hover:bg-primary-600 focus:bg-primary-600 focus:outline-none focus:ring-0 active:bg-primary-700 md:mr-2 md:mb-0"
                                        href="{{ route('register') }}">
                                        Sign Up
                                    </a>
                                </div>
                            </div>
                            <div class="mb-12 lg:mb-0">
                                <img :src="BgHome" class="w-full rounded-lg" alt="Home Page" />
                            </div>
                        </div>
                    </div>
                </section>
                <!-- end hero section -->
            </main>
        </div>
    </div>
</template>

<script setup>
import BgHome from '@/assets/images/bg-home.png'
import { onMounted } from 'vue';
import { useRouter } from 'vue-router';
const router = useRouter();

onMounted(() => {
    router.replace({ name: "auth.login" });
});
</script>
