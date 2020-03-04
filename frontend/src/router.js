import Vue from 'vue';
import VueRouter from 'vue-router';

Vue.use(VueRouter);

function pageGuard(to, from, next) {
	const user = localStorage.getItem('USER');

	if (!user) {
		next('/login');
	} else {
		next();
	}
}

export default new VueRouter({
	mode: 'history',
	routes: [
		{
			path: '/login',
			component: () => import('./pages/Login'),
			beforeEnter: (to, from, next) => {
				const user = localStorage.getItem('USER');

				if (user) {
					next('/');
				} else {
					next();
				}
			}
		},
		{
			path: '/',
			redirect: '/painel-solprorrogacao'
		},
		{
			path: '/painel-solprorrogacao',
			component: () => import('./pages/Painel/TableSolProrrogacao'),
			beforeEnter: pageGuard
		},
		{
			path: '/painel-solpagamento',
			component: () => import('./pages/Painel/TableSolPagamento'),
			beforeEnter: pageGuard
		},
		{
			path: '/painel-solprotesto',
			component: () => import('./pages/Painel/TableSolProtesto'),
			beforeEnter: pageGuard
		},
		{
			path: '/painel-rca',
			component: () => import('./pages/Painel/TableRCA'),
			beforeEnter: pageGuard
		},

		{
			path: '/solprorrogacao',
			component: () => import('./pages/FormSolProrrogacao.vue')
		},
		{
			path: '/solpagamento',
			component: () => import('./pages/FormSolPagamento.vue')
		},
		{
			path: '/solprotesto',
			component: () => import('./pages/FormSolProtestoRecebido.vue')
		},
		{
			path: '/cadastrorca',
			component: () => import('./pages/FormCadastroRCA.vue')
		}
	]
});