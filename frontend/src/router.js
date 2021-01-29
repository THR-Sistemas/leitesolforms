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
    mode: window.Config.ROUTER_MODE,
    base: window.Config.ROUTER_BASE,
    routes: [
        // admin routes
        {
            path: '/login',
            component: () => import('./pages/admin/Login'),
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
            component: () => import('./pages/admin/SolProrrogacao/List'),
            beforeEnter: pageGuard
        },
        {
            path: '/painel-solprorrogacao/:id',
            component: () => import('./pages/admin/SolProrrogacao/Detail'),
            beforeEnter: pageGuard
        },
        {
            path: '/painel-solpagamento',
            component: () => import('./pages/admin/SolPagamento/List'),
            beforeEnter: pageGuard
        },
        {
            path: '/painel-solpagamento/:id',
            component: () => import('./pages/admin/SolPagamento/Detail'),
            beforeEnter: pageGuard
        },
        {
            path: '/painel-solprotesto',
            component: () => import('./pages/admin/SolProtesto/List'),
            beforeEnter: pageGuard
        },
        {
            path: '/painel-solprotesto/:id',
            component: () => import('./pages/admin/SolProtesto/Detail'),
            beforeEnter: pageGuard
        },
        {
            path: '/painel-rca',
            component: () => import('./pages/admin/RCA/List'),
            beforeEnter: pageGuard
        },
        {
            path: '/painel-rca/:id',
            component: () => import('./pages/admin/RCA/Detail'),
            beforeEnter: pageGuard
        },

        // public routes
        {
            path: '/solprorrogacao',
            component: () => import('./pages/public/FormSolProrrogacao.vue')
        },
        {
            path: '/solpagamento',
            component: () => import('./pages/public/FormSolPagamento.vue')
        },
        {
            path: '/solprotesto',
            component: () => import('./pages/public/FormSolProtestoRecebido.vue')
        },
        {
            path: '/cadastrorca',
            component: () => import('./pages/public/FormCadastroRCA.vue')
        }
    ]
});