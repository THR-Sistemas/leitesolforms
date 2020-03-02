import Vue from 'vue';
import App from './App.vue';
import VueTheMask from 'vue-the-mask';

import vuetify from './plugins/vuetify';
import router from './router';
import validation from './helpers/validation';

Vue.use(VueTheMask);

Vue.config.productionTip = false;

Vue.prototype.$rules = validation;

new Vue({
	vuetify,
	router,
	render: h => h(App)
}).$mount('#app');