// import './bootstrap';
import 'bootstrap/dist/css/bootstrap.min.css';
import 'bootstrap/dist/js/bootstrap.bundle.min.js';

import { createApp } from 'vue';
import ExampleComponent from './components/ExampleComponent.vue';
import store from './store';
import router from './router';
import App from './App.vue';

const app = createApp(App);
app.use(router);
app.use(store);
// const app = createApp({});

app.component('example-component', ExampleComponent);
app.mount('#app');
