import { ref, inject } from "vue";
import { useRouter } from "vue-router";
import { useVuelidate } from "@vuelidate/core";
import { required } from "@vuelidate/validators";
import moment from "moment";

export default function usePatients() {
    const patients = ref([]);
    const patient = ref({
        id: null,
        nik: "",
        nama: "",
        jenis_kelamin: "",
        tanggal_lahir: null,
        no_telepon: "",
        alamat: "",
    });
    const metatable = ref({
        page: 1,
        rowsPerPage: 25,
        sortBy: "id",
        sortType: "desc",
    });
    const totalItems = ref(0);
    const headers = [
        { text: "Kode Pasien", value: "id" },
        { text: "NIK", value: "NIK" },
        { text: "Nama Pasien", value: "nama" },
        { text: "Nomor Telepon", value: "no_telepon" },
        { text: "Alamat", value: "alamat" },
        { text: "Aksi", value: "action", width: 50 },
    ];

    const router = useRouter();
    const isLoading = ref(false);
    const swal = inject("$swal");

    const $v = useVuelidate(
        {
            nik: { required },
            nama: { required },
            jenis_kelamin: { required },
            tanggal_lahir: { required },
            no_telepon: { required },
            alamat: { required },
        },
        patient
    );

    const getPatients = async (
        page = 1,
        rowsPerPage = 25,
        sortBy = "created_at",
        sortType = "desc",
        search = ""
    ) => {
        isLoading.value = true;
        axios
            .get("/api/master/patients", {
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
                patients.value = response.data.data;
                totalItems.value = response.data.meta.total;
            });
    };

    const storePatient = async () => {
        const isValid = await $v.value.$validate();

        if (!isValid) {
            throw new Error("Validation Error");
        }

        isLoading.value = true;

        const formData = new FormData();
        formData.append("nik", patient.value.nik);
        formData.append("nama", patient.value.nama);
        formData.append("jenis_kelamin", patient.value.jenis_kelamin);
        formData.append("tanggal_lahir", patient.value.tanggal_lahir);
        formData.append("no_telepon", patient.value.no_telepon);
        formData.append("alamat", patient.value.alamat);

        axios
            .post("/api/master/patients", formData, {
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
                router.push({ name: "patients.index" });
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

    const viewPatient = async (id) => {
        isLoading.value = true;

        axios.get(`/api/master/patients/${id}`).then((response) => {
            isLoading.value = false;
            patient.value = {
                id: response.data.data.id,
                nik: response.data.data.NIK,
                nama: response.data.data.nama,
                jenis_kelamin: response.data.data.jenis_kelamin,
                tanggal_lahir: moment(response.data.data.tanggal_lahir).format(
                    "YYYY-MM-DD"
                ),
                no_telepon: response.data.data.no_telepon,
                alamat: response.data.data.alamat,
            };
        });
    };

    const updatePatient = async () => {
        const isValid = await $v.value.$validate();

        if (!isValid) {
            throw new Error("Validation Error");
        }

        isLoading.value = true;

        const formData = new FormData();
        formData.append("nik", patient.value.nik);
        formData.append("nama", patient.value.nama);
        formData.append("jenis_kelamin", patient.value.jenis_kelamin);
        formData.append("tanggal_lahir", patient.value.tanggal_lahir);
        formData.append("no_telepon", patient.value.no_telepon);
        formData.append("alamat", patient.value.alamat);

        formData.append("_method", "PUT");

        axios
            .post(`/api/master/patients/${patient.value.id}`, formData, {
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
                router.push({ name: "patients.index" });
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

    const destroyPatient = async (id) => {
        isLoading.value = true;
        axios
            .delete(`/api/master/patients/${id}`)
            .then((response) => {
                isLoading.value = false;
                swal({
                    icon: "success",
                    title: response.data.message,
                    showConfirmButton: false,
                    timer: 1500,
                });
                router.push({ name: "patients.index" });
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
        patient,
        patients,
        headers,
        metatable,
        totalItems,
        isLoading,
        getPatients,
        storePatient,
        viewPatient,
        updatePatient,
        destroyPatient,
        $v,
    };
}
