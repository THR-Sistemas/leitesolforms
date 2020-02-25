import Vue from 'vue';
import App from './App.vue';
import VueRouter from 'vue-router';
import VueTheMask from 'vue-the-mask';
// import VMoney from 'v-money';

import vuetify from './plugins/vuetify';
import routes from './routes';
import validation from './helpers/validation';

Vue.use(VueRouter);
Vue.use(VueTheMask);
// Vue.use(VMoney, {
// 	precision: 2,
// 	decimal: ',',
// 	thousands: '.',
// 	prefix: 'R$ '
// });

Vue.config.productionTip = false;

Vue.prototype.$rules = validation;

new Vue({
	vuetify,
	router: new VueRouter({ routes }),
	render: h => h(App)
}).$mount('#app');