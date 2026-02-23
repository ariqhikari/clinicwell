<template>
    <div class="min-h-screen">
        <div class="flex justify-start pt-24 px-28 mb-12">
            <img :src="LogoUrl" class="h-24" alt="Clinic Well" />
        </div>
        <section class="flex items-stretch text-black">
            <div
                class="lg:flex w-1/2 hidden bg-no-repeat bg-cover relative items-center"
            >
                <div class="absolute opacity-60 inset-0 z-0"></div>
                <div class="w-full px-28 z-10">
                    <h1 class="text-5xl font-bold text-left tracking-wide">
                        Welcome
                    </h1>
                    <p class="text-2xl my-4 te">
                        Empowering Health, Empowering Lives. Welcome to this
                        system where every login is a step towards a healthier
                        you
                    </p>
                </div>
            </div>
            <div
                class="lg:w-1/2 w-full flex items-center justify-center text-center md:px-36 px-0 z-0"
            >
                <img
                    class="absolute top-0 right-0 hidden md:block h-full"
                    :src="bgAuth"
                    alt=""
                />
                <div
                    class="w-full py-6 z-20 border bg-white border-gray-300 shadow-md rounded-lg"
                >
                    <h1 class="text-4xl font-bold text-center my-6">Login</h1>
                    <p class="text-gray-700">Masukan Email dan Password Anda</p>
                    <form
                        @submit.prevent="submitLogin"
                        class="w-full px-10 mx-auto space-y-4 mt-4"
                    >
                        <FormGroup
                            forLabel="email"
                            label="Email"
                            :error="
                                validationErrors?.email &&
                                validationErrors?.email[0]
                            "
                        >
                            <FormInput
                                v-model="loginForm.email"
                                id="email"
                                name="email"
                                type="email"
                                autofocus
                                autocomplete="username"
                                class="h-12"
                            />
                        </FormGroup>

                        <FormGroup
                            forLabel="password"
                            label="Password"
                            :error="
                                validationErrors?.password &&
                                validationErrors?.password[0]
                            "
                        >
                            <FormInput
                                v-model="loginForm.password"
                                id="password"
                                name="password"
                                type="password"
                                autocomplete="current-password"
                                class="h-12"
                            />
                        </FormGroup>

                        <!-- <div class="text-right text-gray-600 hover:underline hover:text-primary-500">
                            <router-link :to="{name: 'auth.forgot-password'}">Forgot your password?</router-link>
                        </div> -->

                        <button
                            type="submit"
                            class="block w-full h-12 text-white bg-info-700 hover:bg-info-800 focus:ring-4 focus:outline-none focus:ring-info-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-info-600 dark:hover:bg-info-700 dark:focus:ring-info-800"
                            :class="{ 'opacity-25': processing }"
                            :disabled="processing"
                        >
                            Login
                        </button>
                    </form>
                </div>
            </div>
        </section>
        <div
            class="bottom-5 absolute px-28 md:text-right text-center flex justify-start"
        >
            <p>All rights reserved 2024</p>
        </div>
    </div>
</template>

<script setup>
import FormGroup from "@/components/form/FormGroup.vue";
import FormInput from "@/components/form/Input.vue";
import useAuth from "@/composables/auth";

const { loginForm, validationErrors, processing, submitLogin } = useAuth();
const LogoUrl = new URL("@/assets/images/logo.png", import.meta.url).href;

const bgAuth = new URL("@/assets/images/bg-auth.png", import.meta.url).href;
</script>
