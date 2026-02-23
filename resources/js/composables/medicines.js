import { ref, inject } from "vue";
import { useRouter } from "vue-router";
import { useVuelidate } from "@vuelidate/core";
import { required, minValue } from "@vuelidate/validators";

export default function useMedicines() {
    const medicines = ref([]);
    const medicine = ref({
        id: null,
        nama: "",
        harga: "",
    });
    const metatable = ref({
        page: 1,
        rowsPerPage: 25,
        sortBy: "id",
        sortType: "desc",
    });
    const totalItems = ref(0);
    const headers = [
        { text: "Kode Obat", value: "id" },
        { text: "Nama Obat", value: "nama" },
        { text: "Harga Obat", value: "harga" },
        { text: "Aksi", value: "action", width: 50 },
    ];

    const router = useRouter();
    const isLoading = ref(false);
    const swal = inject("$swal");

    const $v = useVuelidate(
        {
            nama: { required },
            harga: { required, minValue: minValue(0) },
        },
        medicine
    );

    const getMedicines = async (
        page = 1,
        rowsPerPage = 25,
        sortBy = "created_at",
        sortType = "desc",
        search = ""
    ) => {
        isLoading.value = true;
        window.axios
            .get("/api/master/medicines", {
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
                medicines.value = response.data.data;
                totalItems.value = response.data.meta.total;
            });
    };

    const storeMedicine = async () => {
        const isValid = await $v.value.$validate();

        if (!isValid) {
            throw new Error("Validation Error");
        }

        isLoading.value = true;
        axios
            .post("/api/master/medicines", {
                nama: medicine.value.nama,
                harga: medicine.value.harga,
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

    const viewMedicine = async (id) => {
        isLoading.value = true;
        axios.get(`/api/master/medicines/${id}`).then((response) => {
            isLoading.value = false;
            medicine.value = response.data.data;
        });
    };

    const updateMedicine = async () => {
        const isValid = await $v.value.$validate();

        if (!isValid) {
            throw new Error("Validation Error");
        }

        isLoading.value = true;
        axios
            .put(`/api/master/medicines/${medicine.value.id}`, {
                nama: medicine.value.nama,
                harga: medicine.value.harga,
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

    const destroyMedicine = async (id) => {
        isLoading.value = true;
        axios
            .delete(`/api/master/medicines/${id}`)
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
        medicine.value = {
            id: null,
            nama: "",
            harga: "",
        };
        $v.value.$reset();
    };

    return {
        medicine,
        medicines,
        headers,
        metatable,
        totalItems,
        isLoading,
        getMedicines,
        storeMedicine,
        viewMedicine,
        updateMedicine,
        destroyMedicine,
        resetForm,
        $v,
    };
}
