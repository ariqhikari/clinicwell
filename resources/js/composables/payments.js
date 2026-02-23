import { ref, inject } from "vue";
import { useRouter } from "vue-router";
import { useVuelidate } from "@vuelidate/core";
import { required, email, sameAs } from "@vuelidate/validators";

export default function usePayments() {
    const payments = ref([]);
    const payment = ref({
        id: null,
        id_rekam_medis: null,
        bpjs: false,
        teraphy: "",
        total_tindakan: 0,
        total_obat: 0,
        total_biaya: 0,
        uang_dibayar: 0,
        uang_kembali: 0,
    });
    const metatable = ref({
        page: 1,
        rowsPerPage: 25,
        sortBy: "id",
        sortType: "desc",
    });
    const totalItems = ref(0);
    const headers = [
        { text: "Kode Pembayaran", value: "id" },
        { text: "Nama Pasien", value: "rekam_medis.pasien.nama" },
        { text: "Nama Pegawai", value: "pegawai.nama" },
        { text: "BPJS", value: "is_bpjs" },
        { text: "Biaya Tindakan", value: "total_tindakan" },
        { text: "Harga Obat", value: "total_obat" },
        { text: "Total", value: "total_biaya" },
        { text: "Aksi", value: "action", width: 50 },
    ];

    const medicalCheckupOptions = ref([]);
    const officerOptions = ref([]);

    const router = useRouter();
    const isLoading = ref(false);
    const swal = inject("$swal");

    const $vCreate = useVuelidate(
        {
            id_rekam_medis: { required },
            teraphy: { required },
            uang_dibayar: { required },
        },
        payment
    );

    const $vUpdate = useVuelidate(
        {
            id_rekam_medis: { required },
            teraphy: { required },
        },
        payment
    );

    const getPayments = async (
        page = 1,
        rowsPerPage = 25,
        sortBy = "created_at",
        sortType = "desc",
        search = "",
        type = ""
    ) => {
        isLoading.value = true;
        await axios
            .get("/api/transaction/payments", {
                params: {
                    page,
                    rowsPerPage,
                    search,
                    sortBy,
                    sortType,
                    type,
                },
            })
            .then((response) => {
                isLoading.value = false;
                payments.value = response.data.data;
                totalItems.value = response.data.meta.total;
            });
    };

    const storePayment = async () => {
        const isValid = await $vCreate.value.$validate();

        if (!isValid) {
            throw new Error("Validation Error");
        }

        if (payment.value.uang_dibayar < payment.value.total_biaya) {
            swal({
                icon: "warning",
                title: "Warning",
                text: "Uang bayar tidak mencukupi",
            });
            return;
        }

        isLoading.value = true;

        const formData = new FormData();
        formData.append("id_rekam_medis", payment.value.id_rekam_medis);
        formData.append("bpjs", payment.value.bpjs);
        formData.append("teraphy", payment.value.teraphy);
        formData.append("total_tindakan", payment.value.total_tindakan);
        formData.append("total_obat", payment.value.total_obat);
        formData.append("total_biaya", payment.value.total_biaya);
        formData.append("uang_dibayar", payment.value.uang_dibayar);
        formData.append("uang_kembali", payment.value.uang_kembali);

        await axios
            .post("/api/transaction/payments", formData, {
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
                router.push({
                    name: "payments.index",
                    params: { type: payment.value.type },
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

    const viewPayment = async (id) => {
        isLoading.value = true;

        await axios.get(`/api/transaction/payments/${id}`).then((response) => {
            isLoading.value = false;
            payment.value = {
                id: response.data.data.id,
                id_rekam_medis: response.data.data.id_rekam_medis,
                bpjs: response.data.data.bpjs,
                teraphy: response.data.data.teraphy,
                total_tindakan: response.data.data.total_tindakan,
                total_obat: response.data.data.total_obat,
                total_biaya: response.data.data.total_biaya,
                uang_dibayar: response.data.data.uang_dibayar,
                uang_kembali: response.data.data.uang_kembali,
                rekam_medis: response.data.data.rekam_medis,
            };
        });
    };

    const updatePayment = async () => {
        const isValid = await $vUpdate.value.$validate();

        if (!isValid) {
            throw new Error("Validation Error");
        }

        isLoading.value = true;

        const formData = new FormData();
        formData.append("id", payment.value.id);
        formData.append("id_rekam_medis", payment.value.id_rekam_medis);
        formData.append("bpjs", payment.value.bpjs);
        formData.append("teraphy", payment.value.teraphy);
        formData.append("total_tindakan", payment.value.total_tindakan);
        formData.append("total_obat", payment.value.total_obat);
        formData.append("total_biaya", payment.value.total_biaya);
        formData.append("uang_dibayar", payment.value.uang_dibayar);
        formData.append("uang_kembali", payment.value.uang_kembali);

        formData.append("_method", "PUT");

        await axios
            .post(`/api/transaction/payments/${payment.value.id}`, formData, {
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
                router.push({
                    name: "payments.index",
                    query: { type: payment.value.type },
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

    const destroyPayment = async (id) => {
        isLoading.value = true;
        await axios
            .delete(`/api/transaction/payments/${id}`)
            .then((response) => {
                isLoading.value = false;
                swal({
                    icon: "success",
                    title: response.data.message,
                    showConfirmButton: false,
                    timer: 1500,
                });
                router.push({ name: "payments.index" });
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

    const getOfficerOptions = async () => {
        isLoading.value = true;
        await axios
            .get("/api/master/officers", {
                params: {
                    all: true,
                },
            })
            .then((response) => {
                if (response.data.data.length > 0) {
                    officerOptions.value = response.data.data.map((val) => ({
                        value: val.id,
                        name: val.nama,
                        officer: val,
                    }));
                }
            })
            .finally(() => (isLoading.value = false));
    };

    const getMedicalCheckupOptions = async () => {
        isLoading.value = true;
        await axios
            .get("/api/transaction/medical-checkups", {
                params: {
                    all: true,
                },
            })
            .then((response) => {
                if (response.data.data.length > 0) {
                    medicalCheckupOptions.value = response.data.data.map(
                        (val) => ({
                            value: val.id,
                            name: val.id,
                            medicalCheckup: val,
                        })
                    );
                }
            })
            .finally(() => (isLoading.value = false));
    };

    return {
        payment,
        payments,
        headers,
        metatable,
        totalItems,
        isLoading,
        getPayments,
        storePayment,
        viewPayment,
        updatePayment,
        destroyPayment,
        getOfficerOptions,
        getMedicalCheckupOptions,
        officerOptions,
        medicalCheckupOptions,
        $vCreate,
        $vUpdate,
    };
}
