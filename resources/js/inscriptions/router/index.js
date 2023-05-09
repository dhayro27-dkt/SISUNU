import { createRouter, createWebHistory } from 'vue-router';
import HomeView from '../views/HomeView.vue';
import AdmissionView from '../views/admission/AdmissionView.vue';
import AdmissionStepOneView from '../views/admission/StepOneView.vue';
import AdmissionStepTwoView from '../views/admission/StepTwoView.vue';
import AdmissionStepThreeView from '../views/admission/StepThreeView.vue';
import AdmissionStepFourView from '../views/admission/StepFourView.vue';
import AdmissionStepFiveView from '../views/admission/StepFiveView.vue';
import AdmissionStepSixView from '../views/admission/StepSixView.vue';
import AdmissionStepSevenView from '../views/admission/StepSevenView.vue';
import NotFoundView from '../views/NotFoundView.vue';

const routes = [
    {
        path: '/inscription/:mode',
        name: 'home',
        component: HomeView
    },
    {
        path: '/inscription/:mode/:type',
        name: 'admission',
        component: AdmissionView,
        children: [
            {
                path: 'step-one',
                name: 'admission-step-one',
                component: AdmissionStepOneView,
                meta: {
                    requiresGuest: true,
                },
                children: [
                    {
                        path: ':cmp/:modality',
                        name: 'step-one-private',
                        component: AdmissionStepOneView,
                        meta: {
                            requiresGuest: true,
                        }
                    },
                ]
            },
            {
                path: 'step-two',
                name: 'admission-step-two',
                component: AdmissionStepTwoView,
                meta: {
                    requiresAuth: true,
                    requiresGuest: false,
                }
            },
            {
                path: 'step-three',
                name: 'admission-step-three',
                component: AdmissionStepThreeView,
                meta: {
                    requiresAuth: true,
                    requiresGuest: false,
                }
            },
            {
                path: 'step-four',
                name: 'admission-step-four',
                component: AdmissionStepFourView,
                meta: {
                    requiresAuth: true,
                    requiresGuest: false,
                }
            },
            {
                path: 'step-five',
                name: 'admission-step-five',
                component: AdmissionStepFiveView,
                meta: {
                    requiresAuth: true,
                    requiresGuest: false,
                }
            },
            {
                path: 'step-six',
                name: 'admission-step-six',
                component: AdmissionStepSixView,
                meta: {
                    requiresAuth: true,
                    requiresGuest: false,
                }
            },
            {
                path: 'step-seven',
                name: 'admission-step-seven',
                component: AdmissionStepSevenView,
                meta: {
                    requiresAuth: true,
                    requiresGuest: false,
                }
            }
        ]
    },
    {
        path: '/inscription/:NotFound(.*)*',
        name: 'NotFound',
        component: NotFoundView
    }
]

const router = createRouter({
  history: createWebHistory(),
  routes
})

export default router
