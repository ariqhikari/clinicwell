import { ref, inject } from "vue";
import { useRouter } from "vue-router";
import { useVuelidate } from "@vuelidate/core";
import { required, minValue } from "@vuelidate/validators";

export default function useTreatments() {
    const treatments = ref([]);
    const treatment = ref({
        id: null,
        nama: "",
        biaya: "",
    });
    const metatable = ref({
        page: 1,
        rowsPerPage: 25,
        sortBy: "id",
        sortType: "desc",
    });
    const totalItems = ref(0);
    const headers = [
        { text: "Kode Tindakan", value: "id" },
        { text: "Nama Tindakan", value: "nama" },
        { text: "Biaya Tindakan", value: "biaya" },
        { text: "Aksi", value: "action", width: 50 },
    ];

    const router = useRouter();
    const isLoading = ref(false);
    const swal = inject("$swal");

    const $v = useVuelidate(
        {
            nama: { required },
            biaya: { required, minValue: minValue(0) },
        },
        treatment
    );

    const getTreatments = async (
        page = 1,
        rowsPerPage = 25,
        sortBy = "created_at",
        sortType = "desc",
        search = ""
    ) => {
        isLoading.value = true;
        window.axios
            .get("/api/master/treatments", {
                params: {
                    page,
                    rowsPerPage,
                    search,
                    sortBy,
                    sortType,
                },
            })
            .then((response) => {
                isLoading.value = false;
                treatments.value = response.data.data;
                totalItems.value = response.data.meta.total;
            });
    };

    const storeTreatment = async () => {
        const isValid = await $v.value.$validate();

        if (!isValid) {
            throw new Error("Validation Error");
        }

        isLoading.value = true;
        axios
            .post("/api/master/treatments", {
                nama: treatment.value.nama,
                biaya: treatment.value.biaya,
            })
            .then((response) => {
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

    const viewTreatment = async (id) => {
        isLoading.value = true;
        axios.get(`/api/master/treatments/${id}`).then((response) => {
            isLoading.value = false;
            treatment.value = response.data.data;
        });
    };

    const updateTreatment = async () => {
        const isValid = await $v.value.$validate();

        if (!isValid) {
            throw new Error("Validation Error");
        }

        isLoading.value = true;
        axios
            .put(`/api/master/treatments/${treatment.value.id}`, {
                nama: treatment.value.nama,
                biaya: treatment.value.biaya,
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

    const destroyTreatment = async (id) => {
        isLoading.value = true;
        axios
            .delete(`/api/master/treatments/${id}`)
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

    const resetForm = () => {
        treatment.value = {
            id: null,
            nama: "",
            biaya: "",
        };
        $v.value.$reset();
    };

    return {
        treatment,
        treatments,
        headers,
        metatable,
        totalItems,
        isLoading,
        getTreatments,
        storeTreatment,
        viewTreatment,
        updateTreatment,
        destroyTreatment,
        resetForm,
        $v,
    };
}
