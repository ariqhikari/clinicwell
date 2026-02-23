import "./bootstrap";
import "../css/app.css";

import { createApp } from "vue";
import store from "./store";
import router from "./routes/index";
import VueSweetalert2 from "vue-sweetalert2";
import { abilitiesPlugin } from "@casl/vue";
import ability from "./services/ability";
import Multiselect from '@vueform/multiselect'
import i18n from "./plugins/i18n";

import Vue3EasyDataTable from "vue3-easy-data-table";
import "vue3-easy-data-table/dist/style.css";
import "sweetalert2/dist/sweetalert2.min.css";
import '@vueform/multiselect/themes/default.css';

const app = createApp();

import Loading from "./components/Loading.vue";

app.component("v-datatable", Vue3EasyDataTable);
app.component("v-loading", Loading);
app.component("multi-select", Multiselect);

app.use(router);
app.use(store);
app.use(VueSweetalert2);
app.use(i18n);
app.use(abilitiesPlugin, ability);
app.mount("#app");
