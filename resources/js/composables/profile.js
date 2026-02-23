import { ref, inject } from "vue";
import { useRouter } from "vue-router";
import { useVuelidate } from "@vuelidate/core";
import { required, email, sameAs } from "@vuelidate/validators";
import store from "../store";

export default function useProfile() {
    const profile = ref({
        nama: null,
        email: "",
        sip: "",
        str: "",
        no_telepon: "",
        password: "",
        password_konfirmasi: "",
        alamat: "",
    });

    const router = useRouter();
    const validationErrors = ref({});
    const isLoading = ref(false);
    const swal = inject("$swal");

    const $v = useVuelidate(
        {
            nama: { required },
            no_telepon: { required },
            alamat: { required },
        },
        profile
    );

    const getProfile = async () => {
        // profile.value = store.getters["auth/user"];
        axios.get("/api/user").then(({ data }) => {
            profile.value = data.data;
        });
    };

    const updateProfile = async () => {
        const isValid = await $v.value.$validate();

        if (!isValid) {
            throw new Error("Validation Error");
        }

        isLoading.value = true;

        const formData = new FormData();
        formData.append("nama", profile.value.nama);
        formData.append("no_telepon", profile.value.no_telepon);
        formData.append("alamat", profile.value.alamat);

        if (profile.value.password) {
            formData.append("password", profile.value.password);
            formData.append(
                "password_konfirmasi",
                profile.value.password_konfirmasi
            );
        }

        formData.append("_method", "PUT");

        await axios
            .post(`/api/user`, formData, {
                headers: {
                    "Content-Type": "multipart/form-data",
                },
            })
            .then((response) => {
                isLoading.value = false;
                swal({
                    icon: "success",
                    title: response.data.message,
                    showConfirmButton: false,
                    timer: 1500,
                });
            })
            .catch((e) => {
                isLoading.value = false;
                swal({
                    icon: e.response.status == 400 ? "warning" : "error",
                    title: e.response.status == 400 ? "Warning" : "Error",
                    text: e.response.data.message,
                });
            });
    };

    return {
        profile,
        getProfile,
        updateProfile,
        validationErrors,
        isLoading,
        $v,
    };
}
