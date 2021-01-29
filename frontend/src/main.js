import Vue from 'vue';
import App from './App.vue';
import VueTheMask from 'vue-the-mask';

import vuetify from './plugins/vuetify';
import router from './router';
import validation from './helpers/validation';
import './assets/css/print.css';

Vue.use(VueTheMask);

Vue.config.productionTip = false;

Vue.prototype.$rules = validation;

new Vue({
    data() {
        return {
            config: window.Config,
            user: localStorage.getItem('USER') ? JSON.parse(localStorage.getItem('USER')) : null
        };
    },
    vuetify,
    router,
    render: h => h(App)
}).$mount('#app');