import store from "../store";

const AdminLayout = () => import("../layouts/Admin.vue");
const GuestLayout = () => import("../layouts/Guest.vue");

function requireLogin(to, from, next) {
    let isLogin = false;
    isLogin = !!store.state.auth.authenticated;

    if (isLogin) {
        next();
    } else {
        next("/auth/login");
    }
}

function guest(to, from, next) {
    let isLogin;
    isLogin = !!store.state.auth.authenticated;

    if (isLogin) {
        next("/admin");
    } else {
        next();
    }
}

export default [
    {
        path: "/",
        name: "home",
        component: () => import("../views/home/index.vue"),
        beforeEnter: guest,
    },
    {
        path: "/auth",
        redirect: { name: "auth.login" },
        component: GuestLayout,
        children: [
            {
                path: "login",
                name: "auth.login",
                component: () => import("../views/login/Login.vue"),
                beforeEnter: guest,
            },
            {
                path: "register",
                name: "auth.register",
                component: () => import("../views/register/index.vue"),
                beforeEnter: guest,
            },
            {
                path: "forgot-password",
                name: "auth.forgot-password",
                component: () => import("../views/auth/passwords/Email.vue"),
                beforeEnter: guest,
            },
            {
                path: "reset-password/:token",
                name: "auth.reset-password",
                component: () => import("../views/auth/passwords/Reset.vue"),
                beforeEnter: guest,
            },
        ],
    },
    {
        path: "/admin",
        component: AdminLayout,
        // redirect: {
        //     name: 'admin.index'
        // },
        beforeEnter: requireLogin,
        children: [
            {
                name: "admin.index",
                path: "",
                component: () => import("../views/admin/index.vue"),
                meta: { breadCrumb: "Admin" },
            },
            {
                name: "officers.index",
                path: "pegawai",
                component: () => import("../views/admin/officers/index.vue"),
                meta: { breadCrumb: "Petugas" },
            },
            {
                name: "officers.create",
                path: "pegawai/create",
                component: () => import("../views/admin/officers/create.vue"),
                meta: { breadCrumb: "Tambah Petugas" },
            },
            {
                name: "officers.edit",
                path: "pegawai/:id/edit",
                component: () => import("../views/admin/officers/edit.vue"),
                meta: { breadCrumb: "Ubah Petugas" },
            },
            {
                name: "officers.schedule",
                path: "pegawai/:id/schedule",
                component: () => import("../views/admin/officers/schedule.vue"),
                meta: { breadCrumb: "Jadwal Dokter" },
            },
            {
                name: "patients.index",
                path: "pasien",
                component: () => import("../views/admin/patients/index.vue"),
                meta: { breadCrumb: "Petugas" },
            },
            {
                name: "patients.create",
                path: "pasien/create",
                component: () => import("../views/admin/patients/create.vue"),
                meta: { breadCrumb: "Tambah Pasien" },
            },
            {
                name: "patients.edit",
                path: "pasien/:id/edit",
                component: () => import("../views/admin/patients/edit.vue"),
                meta: { breadCrumb: "Ubah Pasien" },
            },
            {
                name: "treatments.index",
                path: "tindakan",
                component: () => import("../views/admin/treatments/index.vue"),
                meta: { breadCrumb: "Tindakan" },
            },
            {
                name: "medicines.index",
                path: "obat",
                component: () => import("../views/admin/medicines/index.vue"),
                meta: { breadCrumb: "Obat" },
            },
            {
                name: "medical_checkups.index",
                path: "rekam-medis",
                component: () =>
                    import("../views/admin/medical_checkups/index.vue"),
                meta: { breadCrumb: "Pelayanan Medis" },
            },
            {
                name: "medical_checkups.create",
                path: "rekam-medis/create",
                component: () =>
                    import("../views/admin/medical_checkups/create.vue"),
                meta: { breadCrumb: "Pelayanan Medis" },
            },
            {
                name: "medical_checkups.edit",
                path: "rekam-medis:/:id/edit",
                component: () =>
                    import("../views/admin/medical_checkups/edit.vue"),
                meta: { breadCrumb: "Pelayanan Medis" },
            },
            {
                name: "medical_checkups.show",
                path: "rekam-medis:/:id/show",
                component: () =>
                    import("../views/admin/medical_checkups/show.vue"),
                meta: { breadCrumb: "Pelayanan Medis" },
            },
            {
                name: "payments.index",
                path: "pembayaran",
                component: () => import("../views/admin/payments/index.vue"),
                meta: { breadCrumb: "Pembayaran" },
            },
            {
                name: "payments.create",
                path: "pembayaran/create",
                component: () => import("../views/admin/payments/create.vue"),
                meta: { breadCrumb: "Pembayaran" },
            },
            {
                name: "payments.show",
                path: "pembayaran:/:id/show",
                component: () => import("../views/admin/payments/show.vue"),
                meta: { breadCrumb: "Pembayaran" },
            },
            {
                name: "payments.medical_checkup",
                path: "pembayaran/:id/medical-checkup",
                component: () =>
                    import("../views/admin/payments/medical_checkup_view.vue"),
                meta: { breadCrumb: "Pembayaran" },
            },
            {
                name: "reports.index",
                path: "laporan",
                component: () => import("../views/admin/reports/index.vue"),
                meta: { breadCrumb: "Laporan" },
            },
            {
                name: "profile.index",
                path: "profile",
                component: () => import("../views/admin/profile/index.vue"),
                meta: { breadCrumb: "Profile" },
            },
        ],
    },
    {
        path: "/:pathMatch(.*)*",
        name: "NotFound",
        component: () => import("../views/errors/404.vue"),
    },
];
