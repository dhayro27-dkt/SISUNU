import { createRouter, createWebHistory } from 'vue-router';

import HomeView from '../views/HomeView.vue';
import NotFoundView from '../views/NotFoundView.vue';

const routes = [
    {
        path: '/asistencia',
        name: 'NotFoundIndex',
        component: NotFoundView,
    },
    {
        path: '/asistencia/examen/:code',
        name: 'home',
        component: HomeView,
    },
    {
        path: '/asistencia/:catchAll(.*)',
        name: 'NotFound',
        component: NotFoundView,
    }
]

const router = createRouter({
  history: createWebHistory(),
  routes
});

export default router
