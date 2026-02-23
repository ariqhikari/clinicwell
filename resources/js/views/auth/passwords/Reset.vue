<template>
    <div class="min-h-screen">
        <div class="flex justify-start pt-24 px-28 md:mb-20 mb-12">
            <h1 class="text-4xl font-bold text-left tracking-wide">ClinicWell</h1>
        </div>
        <section class="flex items-stretch text-black">
            <div class="lg:flex w-1/2 hidden bg-no-repeat bg-cover relative items-center">
                <div class="absolute opacity-60 inset-0 z-0"></div>
                <div class="w-full px-28 z-10">
                    <h1 class="text-5xl font-bold text-left tracking-wide">Welcome</h1>
                    <p class="text-2xl my-4 te">Empowering Health, Empowering Lives. Welcome to this system where every
                        login is a step towards a healthier you</p>
                </div>
            </div>
            <div class="lg:w-1/2 w-full flex items-center justify-center text-center md:px-36 px-0 z-0">
                <img class="absolute top-0 right-0 hidden md:block h-full" src="{{ asset('images/bg-auth.png') }}"
                    alt="">
                <div class="w-full py-6 z-20 border bg-white border-gray-300 shadow-md rounded-lg">
                    <h1 class="text-4xl font-bold text-center my-6">
                        Reset Password
                    </h1>
                    <p class="text-gray-700">Masukan Password Baru Anda</p>
                    <form @submit.prevent="submit" class="w-full px-10 mx-auto space-y-4 mt-4">
                        <FormGroup forLabel="password" isRequired label="Password"
                            :error="validationErrors?.password && validationErrors?.password[0]">
                            <FormInput v-model="resetForm.password" id="password" name="password" type="password"
                                autocomplete="current-password" placeholder="Password" class="h-12" />
                        </FormGroup>

                        <FormGroup forLabel="password_confirmation" isRequired label="Password Confirmation"
                            :error="validationErrors?.password_confirmation && validationErrors?.password_confirmation[0]">
                            <FormInput v-model="resetForm.password_confirmation" id="password_confirmation"
                                name="password_confirmation" type="password" autocomplete="current-password"
                                placeholder="Password Confirmation" class="h-12" />
                        </FormGroup>

                        <div class="text-right text-gray-600 hover:underline hover:text-primary-500">
                            <router-link :to="{ name: 'auth.login' }">Kembali ke halaman Login</router-link>
                        </div>

                        <button type="submit"
                            class="block w-full h-12 text-white bg-info-700 hover:bg-info-800 focus:ring-4 focus:outline-none focus:ring-info-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-info-600 dark:hover:bg-info-700 dark:focus:ring-info-800"
                            :class="{ 'opacity-25': processing }" :disabled="processing">
                            Reset Password
                        </button>
                    </form>
                </div>
            </div>
        </section>
        <div class="bottom-5 absolute px-28 md:text-right text-center flex justify-start">
            <p>All rights reserved 2024</p>
        </div>
    </div>
</template>

<script setup>
import FormGroup from '@/components/form/FormGroup.vue'
import FormInput from '@/components/form/Input.vue'
import useAuth from '@/composables/auth'
import { useRoute } from 'vue-router'

const { resetForm, validationErrors, processing, submitResetPassword } = useAuth();

const route = useRoute()

const submit = () => submitResetPassword(route.params.token)

</script>
