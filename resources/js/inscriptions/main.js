import './bootstrap';

import { createApp } from "vue";
import { Notyf } from 'notyf';
import 'notyf/notyf.min.css';

import App from "./App.vue";
import router from './router';
import store from './store';

import swal from 'sweetalert2';

window.notyf = new Notyf();
window.Swal = swal;

const app = createApp(App);

router.beforeEach((to, from, next) => {
    if (to.matched.some((record) => record.meta.requiresAuth)) {
        if (store.state.auth) {
            next();
        }else if(sessionStorage.getItem("mode") && sessionStorage.getItem("type")){
            if(sessionStorage.getItem("mode") === 'private'){
                next({name: "step-one-private", "params": {
                                                                "mode": sessionStorage.getItem("mode"),
                                                                "type": sessionStorage.getItem("type"),
                                                                "cmp": sessionStorage.getItem("cmp"),
                                                                "modality": sessionStorage.getItem("modality")},
                                                            });
            }else{
                next({name: "admission-step-one", "params": {
                                                            "mode": sessionStorage.getItem("mode"),
                                                            "type": sessionStorage.getItem("type")}
                                                        });
            }
        }else if(sessionStorage.getItem("mode")){
            next({name: "home", "params": {
                                            "mode": sessionStorage.getItem("mode")}
                                        });
        }else{
            next({name: "NotFound"});
        }
    } else if (to.matched.some((record) => record.meta.requiresSimulacrumAuth)) {
        if (store.state.auth) {
            next();
        }else if(sessionStorage.getItem("mode") && sessionStorage.getItem("type")){
            next({name: "simulacrum-step-one", "params": {
                                                        "mode": sessionStorage.getItem("mode"),
                                                        "type": sessionStorage.getItem("type")}
                                                    });
        }else if(sessionStorage.getItem("mode")){
            next({name: "home", "params": {
                                            "mode": sessionStorage.getItem("mode")}
                                        });
        }else{
            next({name: "NotFound"});
        }
    } else {
        next();
    }
});

app.use(store).use(router).mount("#app");
