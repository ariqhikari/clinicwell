import { ref, inject } from "vue";
import { useRouter } from "vue-router";
import { useVuelidate } from "@vuelidate/core";
import { required, email, sameAs } from "@vuelidate/validators";
import { downloadFile } from "../helpers/export";
import moment from "moment";

export default function useOfficers() {
    const officers = ref([]);
    const officer = ref({
        id: null,
        nama: null,
        email: "",
        sip: "",
        str: "",
        no_telepon: "",
        password: "",
        password_konfirmasi: "",
        alamat: "",
        role: "",
    });
    const metatable = ref({
        page: 1,
        rowsPerPage: 25,
        sortBy: "id",
        sortType: "desc",
    });
    const totalItems = ref(0);
    const headers = [
        { text: "Kode Petugas", value: "id" },
        { text: "Nama Petugas", value: "nama" },
        { text: "Email", value: "email" },
        { text: "Nomor Telepon", value: "no_telepon" },
        { text: "SIP", value: "SIP" },
        { text: "STR", value: "STR" },
        { text: "Role", value: "role" },
        { text: "Aksi", value: "action", width: 50 },
    ];

    const router = useRouter();
    const isLoading = ref(false);
    const swal = inject("$swal");

    const $vCreate = useVuelidate(
        {
            nama: { required },
            email: { required, email },
            sip: { required },
            str: { required },
            no_telepon: { required },
            alamat: { required },
            role: { required },
            password: { required },
            password_konfirmasi: { required, sameAs: sameAs("password") },
        },
        officer
    );

    const $vUpdate = useVuelidate(
        {
            nama: { required },
            email: { required, email },
            sip: { required },
            str: { required },
            no_telepon: { required },
            alamat: { required },
            role: { required },
            // password: { required },
            // password_konfirmasi: { required, sameAs: sameAs("password") },
        },
        officer
    );

    const getOfficers = async (
        page = 1,
        rowsPerPage = 25,
        sortBy = "created_at",
        sortType = "desc",
        search = "",
        type = ""
    ) => {
        isLoading.value = true;
        await axios
            .get("/api/master/officers", {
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
                officers.value = response.data.data;
                totalItems.value = response.data.meta.total;
            });
    };

    const storeOfficer = async () => {
        const isValid = await $vCreate.value.$validate();

        if (!isValid) {
            throw new Error("Validation Error");
        }

        isLoading.value = true;

        const formData = new FormData();
        formData.append("nama", officer.value.nama);
        formData.append("sip", officer.value.sip);
        formData.append("str", officer.value.str);
        formData.append("email", officer.value.email);
        formData.append("no_telepon", officer.value.no_telepon);
        formData.append("alamat", officer.value.alamat);
        formData.append("role", officer.value.role);
        formData.append("password", officer.value.password);
        formData.append(
            "password_konfirmasi",
            officer.value.password_konfirmasi
        );

        await axios
            .post("/api/master/officers", formData, {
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
                    name: "officers.index",
                    params: { type: officer.value.type },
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

    const viewOfficer = async (id) => {
        isLoading.value = true;
        const hariUrutan = [
            "Senin",
            "Selasa",
            "Rabu",
            "Kamis",
            "Jumat",
            "Sabtu",
            "Minggu",
        ];

        await axios.get(`/api/master/officers/${id}`).then((response) => {
            isLoading.value = false;
            officer.value = {
                id: response.data.data.id,
                nama: response.data.data.nama,
                email: response.data.data.email,
                sip: response.data.data.SIP,
                str: response.data.data.STR,
                no_telepon: response.data.data.no_telepon,
                alamat: response.data.data.alamat,
                role: response.data.data.role,
                jadwal: response.data.data.jadwal.sort((a, b) => {
                    return (
                        hariUrutan.indexOf(a.hari) - hariUrutan.indexOf(b.hari)
                    );
                }),
            };
        });
    };

    const updateOfficer = async () => {
        const isValid = await $vUpdate.value.$validate();

        if (!isValid) {
            throw new Error("Validation Error");
        }

        isLoading.value = true;

        const formData = new FormData();
        formData.append("id", officer.value.id);
        formData.append("nama", officer.value.nama);
        formData.append("sip", officer.value.sip);
        formData.append("str", officer.value.str);
        formData.append("email", officer.value.email);
        formData.append("no_telepon", officer.value.no_telepon);
        formData.append("alamat", officer.value.alamat);
        formData.append("role", officer.value.role);

        if (officer.value.password) {
            formData.append("password", officer.value.password);
            formData.append(
                "password_konfirmasi",
                officer.value.password_konfirmasi
            );
        }

        formData.append("_method", "PUT");

        await axios
            .post(`/api/master/officers/${officer.value.id}`, formData, {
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
                    name: "officers.index",
                    query: { type: officer.value.type },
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

    const destroyOfficer = async (id) => {
        isLoading.value = true;
        await axios
            .delete(`/api/master/officers/${id}`)
            .then((response) => {
                isLoading.value = false;
                swal({
                    icon: "success",
                    title: response.data.message,
                    showConfirmButton: false,
                    timer: 1500,
                });
                router.push({ name: "officers.index" });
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

    const updateSchedule = async () => {
        const isValid = await $vUpdate.value.$validate();

        if (!isValid) {
            throw new Error("Validation Error");
        }

        // cek tiap jadwal, apakah hari, ruangan,waktumulai dan waktu selesai sudah diisi
        for (let i = 0; i < officer.value.jadwal.length; i++) {
            if (!officer.value.jadwal[i].hari) {
                swal({
                    icon: "warning",
                    title: "Warning",
                    text: "Hari harus diisi",
                });
                return;
            }
            if (!officer.value.jadwal[i].ruangan) {
                swal({
                    icon: "warning",
                    title: "Warning",
                    text: "Ruangan harus diisi",
                });
                return;
            }
            if (!officer.value.jadwal[i].waktu_mulai) {
                swal({
                    icon: "warning",
                    title: "Warning",
                    text: "Waktu Mulai harus diisi",
                });
                return;
            }
            if (!officer.value.jadwal[i].waktu_selesai) {
                swal({
                    icon: "warning",
                    title: "Warning",
                    text: "Waktu Selesai harus diisi",
                });
                return;
            }
        }

        isLoading.value = true;

        const formData = new FormData();
        formData.append("jadwal", JSON.stringify(officer.value.jadwal));

        formData.append("_method", "PUT");

        await axios
            .post(
                `/api/master/officers/schedule/${officer.value.id}`,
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
                    name: "officers.index",
                    query: { type: officer.value.type },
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
        officer,
        officers,
        headers,
        metatable,
        totalItems,
        isLoading,
        getOfficers,
        storeOfficer,
        viewOfficer,
        updateOfficer,
        destroyOfficer,
        updateSchedule,
        $vCreate,
        $vUpdate,
    };
}
