import './bootstrap';

import { createApp } from 'vue';
import App from './App.vue';
import '../css/app.css';
import { createPinia } from "pinia";
import router from './Router/index';


const app = createApp(App);
const pinia = createPinia();


app.use(pinia);
app.use(router);
app.mount('#app');

