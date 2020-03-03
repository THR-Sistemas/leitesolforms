import Vue from 'vue';
import VueRouter from 'vue-router';

Vue.use(VueRouter);

export default new VueRouter({
	mode: 'history',
	routes: [
		{ path: '/', component: () => import('./pages/Painel') },
		{ path: '/solprorrogacao', component: () => import('./pages/SolProrrogacao.vue') },
		{ path: '/solpagamento', component: () => import('./pages/SolPagamento.vue') },
		{ path: '/solprotesto', component: () => import('./pages/SolProtestoRecebido.vue') },
		{ path: '/cadastrorca', component: () => import('./pages/CadastroRCA.vue') }
	]
});