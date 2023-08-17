import { createRouter, createWebHistory } from 'vue-router';
import HomeView from '../views/HomeView.vue';
import PostulanteView from '../views/HomeView.vue';

import NotFoundView from '../views/NotFoundView.vue';

const routes = [
    {
        path: '/consulta',
        name: 'home',
        component: HomeView
    },
    {
        path: '/consulta/postulante',
        name: 'postulante',
        component: PostulanteView
    },
    {
        path: '/consulta/:NotFound(.*)*',
        name: 'NotFound',
        component: NotFoundView
    }
]

const router = createRouter({
  history: createWebHistory(),
  routes
})

export default router
