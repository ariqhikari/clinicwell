import { ref, inject } from "vue";
import { useRouter } from "vue-router";
import { useVuelidate } from "@vuelidate/core";
import { required, email, sameAs } from "@vuelidate/validators";
import { moneyFormat } from "../services/helper";
import moment from "moment";

export default function useMedicalCheckups() {
    const medical_checkups = ref([]);
    const medical_checkup = ref({
        id: null,
        id_pegawai: null,
        id_pasien: null,
        keluhan: "",
        konsumsi_obat_saat_ini: "",
        alergi_obat: "",
        riwayat_penyakit_dahulu: "",
        kesadaran: "",
        tekanan_darah: "",
        nadi: "",
        pernafasan: "",
        suhu: "",
        saturasi: "",
        fisik: "",
        assesment: "",
        plan: "",
        tanggal_pemeriksaan: moment().format("YYYY-MM-DD"),
        tindakan: [],
        obat: [],
    });
    const metatable = ref({
        page: 1,
        rowsPerPage: 25,
        sortBy: "id",
        sortType: "desc",
    });
    const totalItems = ref(0);
    const headers = [
        { text: "Kode Rekam Medis", value: "id" },
        { text: "Nama Pasien", value: "pasien.nama" },
        { text: "Nama Dokter", value: "pegawai.nama" },
        { text: "Tanggal", value: "created_at" },
        { text: "Keluhan", value: "keluhan" },
        { text: "Aksi", value: "action", width: 50 },
    ];

    const patientOptions = ref([]);
    const doctorOptions = ref([]);
    const treatmentOptions = ref([]);
    const medicineOptions = ref([]);

    const router = useRouter();
    const isLoading = ref(false);
    const swal = inject("$swal");

    const $vCreate = useVuelidate(
        {
            id_pegawai: { required },
            id_pasien: { required },
            keluhan: { required },
            konsumsi_obat_saat_ini: { required },
            alergi_obat: { required },
            riwayat_penyakit_dahulu: { required },
            kesadaran: { required },
            tekanan_darah: { required },
            nadi: { required },
            pernafasan: { required },
            suhu: { required },
            saturasi: { required },
            fisik: { required },
            assesment: { required },
            plan: { required },
        },
        medical_checkup
    );

    const $vUpdate = useVuelidate(
        {
            id_pegawai: { required },
            id_pasien: { required },
            keluhan: { required },
            konsumsi_obat_saat_ini: { required },
            alergi_obat: { required },
            riwayat_penyakit_dahulu: { required },
            kesadaran: { required },
            tekanan_darah: { required },
            nadi: { required },
            pernafasan: { required },
            suhu: { required },
            saturasi: { required },
            fisik: { required },
            assesment: { required },
            plan: { required },
        },
        medical_checkup
    );

    const getMedicalCheckups = async (
        page = 1,
        rowsPerPage = 25,
        sortBy = "created_at",
        sortType = "desc",
        search = "",
        type = ""
    ) => {
        isLoading.value = true;
        await axios
            .get("/api/transaction/medical-checkups", {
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
                medical_checkups.value = response.data.data;
                totalItems.value = response.data.meta.total;
            });
    };

    const storeMedicalCheckup = async () => {
        const isValid = await $vCreate.value.$validate();

        if (!isValid) {
            throw new Error("Validation Error");
        }

        // cek apakah tindakan dan obat sudah diisi
        if (medical_checkup.value.tindakan.length == 0) {
            swal({
                icon: "warning",
                title: "Warning",
                text: "Tindakan harus diisi",
            });
            return;
        }
        if (medical_checkup.value.tindakan[0].id_tindakan == null) {
            swal({
                icon: "warning",
                title: "Warning",
                text: "Tindakan harus diisi",
            });
            return;
        }

        if (medical_checkup.value.obat.length == 0) {
            swal({
                icon: "warning",
                title: "Warning",
                text: "Obat harus diisi",
            });
            return;
        }
        if (medical_checkup.value.obat[0].id_obat == null) {
            swal({
                icon: "warning",
                title: "Warning",
                text: "Obat harus diisi",
            });
            return;
        }
        if (medical_checkup.value.obat[0].jumlah == null) {
            swal({
                icon: "warning",
                title: "Warning",
                text: "Jumlah obat harus diisi",
            });
            return;
        }
        if (medical_checkup.value.obat[0].jumlah <= 0) {
            swal({
                icon: "warning",
                title: "Warning",
                text: "Jumlah obat harus diisi",
            });
            return;
        }

        isLoading.value = true;

        const formData = new FormData();
        formData.append("id_pegawai", medical_checkup.value.id_pegawai);
        formData.append("id_pasien", medical_checkup.value.id_pasien);
        formData.append("keluhan", medical_checkup.value.keluhan);
        formData.append(
            "konsumsi_obat_saat_ini",
            medical_checkup.value.konsumsi_obat_saat_ini
        );
        formData.append("alergi_obat", medical_checkup.value.alergi_obat);
        formData.append(
            "riwayat_penyakit_dahulu",
            medical_checkup.value.riwayat_penyakit_dahulu
        );
        formData.append("kesadaran", medical_checkup.value.kesadaran);
        formData.append("tekanan_darah", medical_checkup.value.tekanan_darah);
        formData.append("nadi", medical_checkup.value.nadi);
        formData.append("pernafasan", medical_checkup.value.pernafasan);
        formData.append("suhu", medical_checkup.value.suhu);
        formData.append("saturasi", medical_checkup.value.saturasi);
        formData.append("fisik", medical_checkup.value.fisik);
        formData.append("assesment", medical_checkup.value.assesment);
        formData.append("plan", medical_checkup.value.plan);
        formData.append(
            "tindakan",
            JSON.stringify(medical_checkup.value.tindakan)
        );
        formData.append("obat", JSON.stringify(medical_checkup.value.obat));

        await axios
            .post("/api/transaction/medical-checkups", formData, {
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
                    name: "medical_checkups.index",
                    params: { type: medical_checkup.value.type },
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

    const viewMedicalCheckup = async (id) => {
        isLoading.value = true;

        await axios
            .get(`/api/transaction/medical-checkups/${id}`)
            .then((response) => {
                isLoading.value = false;
                medical_checkup.value = {
                    id: response.data.data.id,
                    id_pasien: response.data.data.id_pasien,
                    id_pegawai: response.data.data.id_pegawai,
                    keluhan: response.data.data.keluhan,
                    konsumsi_obat_saat_ini:
                        response.data.data.konsumsi_obat_saat_ini,
                    alergi_obat: response.data.data.alergi_obat,
                    riwayat_penyakit_dahulu:
                        response.data.data.riwayat_penyakit_dahulu,
                    kesadaran: response.data.data.kesadaran,
                    tekanan_darah: response.data.data.tekanan_darah,
                    nadi: response.data.data.nadi,
                    pernafasan: response.data.data.pernafasan,
                    suhu: response.data.data.suhu,
                    saturasi: response.data.data.saturasi,
                    fisik: response.data.data.fisik,
                    assesment: response.data.data.assesment,
                    plan: response.data.data.plan,
                    tanggal_pemeriksaan: moment(
                        response.data.data.created_at
                    ).format("YYYY-MM-DD"),
                    tindakan: response.data.data.tindakan.length
                        ? response.data.data.tindakan
                        : [],
                    obat: response.data.data.obat.length
                        ? response.data.data.obat
                        : [],
                };
            });
    };

    const updateMedicalCheckup = async () => {
        const isValid = await $vUpdate.value.$validate();

        if (!isValid) {
            throw new Error("Validation Error");
        }

        // cek apakah tindakan dan obat sudah diisi
        if (medical_checkup.value.tindakan.length == 0) {
            swal({
                icon: "warning",
                title: "Warning",
                text: "Tindakan harus diisi",
            });
            return;
        }
        if (medical_checkup.value.tindakan[0].id_tindakan == null) {
            swal({
                icon: "warning",
                title: "Warning",
                text: "Tindakan harus diisi",
            });
            return;
        }

        if (medical_checkup.value.obat.length == 0) {
            swal({
                icon: "warning",
                title: "Warning",
                text: "Obat harus diisi",
            });
            return;
        }
        if (medical_checkup.value.obat[0].id_obat == null) {
            swal({
                icon: "warning",
                title: "Warning",
                text: "Obat harus diisi",
            });
            return;
        }
        if (medical_checkup.value.obat[0].jumlah == null) {
            swal({
                icon: "warning",
                title: "Warning",
                text: "Jumlah obat harus diisi",
            });
            return;
        }
        if (medical_checkup.value.obat[0].jumlah <= 0) {
            swal({
                icon: "warning",
                title: "Warning",
                text: "Jumlah obat harus diisi",
            });
            return;
        }

        isLoading.value = true;

        const formData = new FormData();
        formData.append("id", medical_checkup.value.id);
        formData.append("id_pegawai", medical_checkup.value.id_pegawai);
        formData.append("id_pasien", medical_checkup.value.id_pasien);
        formData.append("keluhan", medical_checkup.value.keluhan);
        formData.append(
            "konsumsi_obat_saat_ini",
            medical_checkup.value.konsumsi_obat_saat_ini
        );
        formData.append("alergi_obat", medical_checkup.value.alergi_obat);
        formData.append(
            "riwayat_penyakit_dahulu",
            medical_checkup.value.riwayat_penyakit_dahulu
        );
        formData.append("kesadaran", medical_checkup.value.kesadaran);
        formData.append("tekanan_darah", medical_checkup.value.tekanan_darah);
        formData.append("nadi", medical_checkup.value.nadi);
        formData.append("pernafasan", medical_checkup.value.pernafasan);
        formData.append("suhu", medical_checkup.value.suhu);
        formData.append("saturasi", medical_checkup.value.saturasi);
        formData.append("fisik", medical_checkup.value.fisik);
        formData.append("assesment", medical_checkup.value.assesment);
        formData.append("plan", medical_checkup.value.plan);
        formData.append(
            "tindakan",
            JSON.stringify(medical_checkup.value.tindakan)
        );
        formData.append("obat", JSON.stringify(medical_checkup.value.obat));

        formData.append("_method", "PUT");

        await axios
            .post(
                `/api/transaction/medical-checkups/${medical_checkup.value.id}`,
                formData,
                {
                    headers: {
                        "Content-Type": "multipart/form-data",
                    },
                }
            )
            .then((response) => {
                isLoading.value = false;
                swal({
                    icon: "success",
                    title: response.data.message,
                    showConfirmButton: false,
                    timer: 1500,
                });
                router.push({
                    name: "medical_checkups.index",
                    query: { type: medical_checkup.value.type },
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

    const destroyMedicalCheckup = async (id) => {
        isLoading.value = true;
        await axios
            .delete(`/api/transaction/medical-checkups/${id}`)
            .then((response) => {
                isLoading.value = false;
                swal({
                    icon: "success",
                    title: response.data.message,
                    showConfirmButton: false,
                    timer: 1500,
                });
                router.push({ name: "medical_checkups.index" });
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

    const getPatientOptions = async () => {
        isLoading.value = true;
        await axios
            .get("/api/master/patients", {
                params: {
                    all: true,
                },
            })
            .then((response) => {
                if (response.data.data.length > 0) {
                    patientOptions.value = response.data.data.map((val) => ({
                        value: val.id,
                        name: val.nama,
                        patient: val,
                    }));
                }
            })
            .finally(() => (isLoading.value = false));
    };

    const getDoctorOptions = async () => {
        isLoading.value = true;
        await axios
            .get("/api/master/officers", {
                params: {
                    all: true,
                },
            })
            .then((response) => {
                if (response.data.data.length > 0) {
                    const doctors = response.data.data.filter(
                        (val) => val.role == "Dokter"
                    );
                    doctorOptions.value = doctors.map((val) => ({
                        value: val.id,
                        name: val.nama,
                        doctor: val,
                    }));
                }
            })
            .finally(() => (isLoading.value = false));
    };

    const getTreatmentOptions = async () => {
        isLoading.value = true;
        await axios
            .get("/api/master/treatments", {
                params: {
                    all: true,
                },
            })
            .then((response) => {
                if (response.data.data.length > 0) {
                    treatmentOptions.value = response.data.data.map((val) => ({
                        value: val.id,
                        name: val.nama + " - " + moneyFormat(val.biaya),
                        biaya: val.biaya,
                        treatment: val,
                    }));
                }
            })
            .finally(() => (isLoading.value = false));
    };

    const getMedicineOptions = async () => {
        isLoading.value = true;
        await axios
            .get("/api/master/medicines", {
                params: {
                    all: true,
                },
            })
            .then((response) => {
                if (response.data.data.length > 0) {
                    medicineOptions.value = response.data.data.map((val) => ({
                        value: val.id,
                        name: val.nama + " - " + moneyFormat(val.harga),
                        harga: val.harga,
                        medicine: val,
                    }));
                }
            })
            .finally(() => (isLoading.value = false));
    };

    return {
        medical_checkup,
        medical_checkups,
        headers,
        metatable,
        totalItems,
        isLoading,
        getMedicalCheckups,
        storeMedicalCheckup,
        viewMedicalCheckup,
        updateMedicalCheckup,
        destroyMedicalCheckup,
        getPatientOptions,
        getDoctorOptions,
        patientOptions,
        doctorOptions,
        $vCreate,
        $vUpdate,
        getTreatmentOptions,
        treatmentOptions,
        getMedicineOptions,
        medicineOptions,
    };
}
