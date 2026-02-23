import { ref, computed } from "vue";
import { useVuelidate } from "@vuelidate/core";
import { required, requiredIf } from "@vuelidate/validators";
import { downloadFile } from "../helpers/export";

export default function useReports() {
    const reports = ref([]);
    const summaries = ref({
        revenue: 0,
        expense: 0,
        deviation: 0,
    });
    const report = ref({
        start_date: "",
        end_date: "",
    });
    const metatable = ref({
        page: 1,
        rowsPerPage: 25,
        sortBy: "id",
        sortType: "desc",
    });
    const totalItems = ref(0);
    const headers = ref([
        { text: "Nama Dokter", value: "nama_dokter" },
        { text: "Total Pelayanan", value: "total_pelayanan" },
        { text: "Total Tindakan", value: "total_tindakan" },
        { text: "Total Obat", value: "total_obat" },
        { text: "Total Biaya", value: "total_biaya" },
    ]);

    const isLoading = ref(false);

    const $v = useVuelidate(
        {
            start_date: {
                requiredIf: requiredIf(() => report.value.type !== "income"),
            },
            end_date: {
                requiredIf: requiredIf(() => report.value.type !== "income"),
            },
        },
        report
    );

    const getReports = async () => {
        const isValid = await $v.value.$validate();

        if (!isValid) {
            throw new Error("Validation Error");
        }

        isLoading.value = true;
        await axios
            .get("/api/reports", {
                params: {
                    start_date: report.value.start_date,
                    end_date: report.value.end_date,
                },
            })
            .then((response) => {
                isLoading.value = false;
                reports.value = response.data.data;

                // if (report.value.type == "income") {
                //     summaries.value.revenue = reports.value.reduce(
                //         (sum, item) => sum + item.revenue,
                //         0
                //     );
                //     summaries.value.expense = reports.value.reduce(
                //         (sum, item) => sum + item.expense,
                //         0
                //     );
                //     summaries.value.deviation = reports.value.reduce(
                //         (sum, item) => sum + item.deviation,
                //         0
                //     );
                // }
            });
    };

    return {
        report,
        reports,
        summaries,
        headers,
        metatable,
        totalItems,
        isLoading,
        getReports,
        $v,
    };
}
