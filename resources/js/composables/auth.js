import { ref, reactive, inject } from "vue";
import { useRouter } from "vue-router";
import store from "../store";

let user = reactive({
    name: "",
    email: "",
});

export default function useAuth() {
    const processing = ref(false);
    const validationErrors = ref({});
    const router = useRouter();
    const swal = inject("$swal");

    const loginForm = reactive({
        email: "",
        password: "",
        remember: false,
    });

    const forgotForm = reactive({
        email: "",
        // doctor_license: ''
    });

    const resetForm = reactive({
        token: "",
        password: "",
        password_confirmation: "",
    });

    const registerForm = reactive({
        name: "",
        email: "",
        password: "",
        password_confirmation: "",
    });

    const submitLogin = async () => {
        if (processing.value) return;

        processing.value = true;
        validationErrors.value = {};

        await axios
            .post("/auth/login", loginForm)
            .then(async (response) => {
                await store.dispatch("auth/saveToken", {
                    token: response.data.token,
                    remember: true,
                });
                await store.dispatch("auth/getUser");
                await loginUser();
                // swal({
                //     icon: 'success',
                //     title: 'Login successfully',
                //     showConfirmButton: false,
                //     timer: 1500
                // })
                await router.push({ name: "admin.index" });
            })
            .catch((error) => {
                if (error.response?.data) {
                    validationErrors.value = error.response.data.errors;
                }
            })
            .finally(() => (processing.value = false));
    };

    const submitRegister = async () => {
        if (processing.value) return;

        processing.value = true;
        validationErrors.value = {};

        await axios
            .post("/register", registerForm)
            .then(async (response) => {
                // await store.dispatch('auth/getUser')
                // await loginUser()
                swal({
                    icon: "success",
                    title: "Registration successfully",
                    showConfirmButton: false,
                    timer: 1500,
                });
                await router.push({ name: "auth.login" });
            })
            .catch((error) => {
                if (error.response?.data) {
                    validationErrors.value = error.response.data.errors;
                }
            })
            .finally(() => (processing.value = false));
    };

    const submitForgotPassword = async () => {
        if (processing.value) return;

        processing.value = true;
        validationErrors.value = {};

        await axios
            .post("/api/forget-password", forgotForm)
            .then(async (response) => {
                swal({
                    icon: "success",
                    title: "Forgot Password Successfully",
                    showConfirmButton: false,
                    timer: 1500,
                });
                if (response.data.data.token) {
                    await router.push({
                        name: "auth.reset-password",
                        params: { token: response.data.data.token },
                    });
                }
            })
            .catch((error) => {
                if (error.response?.data) {
                    validationErrors.value = error.response.data.errors;
                }
            })
            .finally(() => (processing.value = false));
    };

    const submitResetPassword = async (token) => {
        if (processing.value) return;

        processing.value = true;
        validationErrors.value = {};

        await axios
            .post(`/api/reset-password/${token}`, resetForm)
            .then(async (response) => {
                swal({
                    icon: "success",
                    title: "Password successfully changed.",
                    showConfirmButton: false,
                    timer: 1500,
                });
                await router.push({ name: "auth.login" });
            })
            .catch((error) => {
                if (error.response?.data) {
                    validationErrors.value = error.response.data.errors;
                }
            })
            .finally(() => (processing.value = false));
    };

    const loginUser = () => {
        user = store.state.auth.user;
    };

    const getUser = async () => {
        if (store.getters["auth/authenticated"]) {
            processing.value = true;
            await store
                .dispatch("auth/getUser")
                .then(() => loginUser())
                .finally(() => (processing.value = false));
        }
    };

    const logout = async () => {
        if (processing.value) return;

        processing.value = true;

        axios
            .post("/logout")
            .then((response) => {
                user.name = "";
                user.email = "";
                store.dispatch("auth/logout");
                router.push({ name: "auth.login" });
            })
            .catch((error) => {
                swal({
                    icon: "error",
                    title: "Logout failed",
                    text: 402,
                });
            })
            .finally(() => {
                processing.value = false;
            });
    };

    return {
        loginForm,
        registerForm,
        forgotForm,
        resetForm,
        validationErrors,
        processing,
        submitLogin,
        submitRegister,
        submitForgotPassword,
        submitResetPassword,
        user,
        getUser,
        logout,
    };
}
