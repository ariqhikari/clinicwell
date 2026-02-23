<template>
    <Loading v-if="processing" />
    <template v-else>
        <AdminNavbar @handle-sidebar="handleSidebar" />
        <div class="flex pt-16 overflow-hidden bg-gray-50 dark:bg-gray-900 min-h-screen">
            <div id="main-content" class="flex overflow-hidden w-full">
                <AdminSidebar :isOpen="isOpen()" />

                <div class="w-full">
                    <router-view></router-view>
                </div>
            </div>
        </div>
    </template>
</template>

<script setup>
import { computed, ref, onMounted } from "vue";
import useAuth from "@/composables/auth";
import AdminNavbar from "@/components/layout/admin/AdminNavbar.vue";
import AdminSidebar from '@/components/layout/admin/AdminSidebar.vue';
import Loading from "@/components/Loading.vue";

const { getUser, processing } = useAuth();
const breakpoint = 1280

const openAbove = ref(true)
const openBelow = ref(false)

const isAboveBreakpoint = computed(() => {
    return window.innerWidth > breakpoint;
});

const handleResize = () => {
    openAbove.value = window.innerWidth > breakpoint;
};

const isOpen = () => {
    if (isAboveBreakpoint.value) {
        return openAbove.value;
    }
    return openBelow.value;
};

const handleSidebar = () => {
    openAbove.value = !openAbove.value;
    openBelow.value = !openBelow.value;
};

const handleAway = () => {
    if (!isAboveBreakpoint.value) {
        openBelow.value = false;
    }
};

onMounted(() => {
    getUser()
})
</script>
