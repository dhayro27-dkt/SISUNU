import { createRouter, createWebHistory } from 'vue-router';
import store from '../store';

import HomeView from '../views/HomeView.vue';
import EnrollmentView from '../views/EnrollmentView.vue';
import AdmissionView from '../views/AdmissionView.vue';

import NotFoundView from '../views/NotFoundView.vue';

const routes = [
    {
        path: '/consulta',
        name: 'home',
        component: HomeView,
    },
    {
        path: '/consulta/inscripcion',
        name: 'inscription',
        component: EnrollmentView,
        meta: {
            requiresAuth: false,
        },
        children: [
            {
                path: 'admision',
                name: 'admission',
                component: AdmissionView
            },
        ]
    },
    {
        path: '/consulta/:catchAll(.*)',
        name: 'NotFound',
        component: NotFoundView,
    }
]

const router = createRouter({
  history: createWebHistory(),
  routes
});

router.beforeEach((to, from, next) => {
    if (to.matched.some((record) => record.meta.requiresAuth)) {
        if (store.state.auth) {
            next();
        } else {
            next({ name: 'home' });
        }
    } else {
        next();
    }
});

export default router
