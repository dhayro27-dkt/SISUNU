import './bootstrap';

import { createApp } from "vue";
import { Notyf } from 'notyf';
import 'notyf/notyf.min.css';

import App from "./App.vue";
import router from './router';
import store from './store';

window.notyf = new Notyf();

const app = createApp(App);

router.beforeEach((to, from, next) => {
    if (to.matched.some((record) => record.meta.requiresAuth)) {
        if (store.state.auth) {
            next();
        }else if(sessionStorage.getItem("mode") && sessionStorage.getItem("type")){
            next({name: "admission-step-one", "params": {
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
