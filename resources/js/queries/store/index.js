import { createStore } from 'vuex'

// make a default state
const defaultState = () => {
    return {
        loading: false,
        auth: null,
        admission: {},
        cepreunu: {},
        simulacrum: {},
        person: {},
    };
};

export default createStore({
    state: defaultState(),
    getters: {
    },
    mutations: {
        RESET_STATE(state) {
            Object.assign(state, defaultState());
        },
        setLoading(state, payload){
            state.loading = payload;
        },
        setEnrollments(state, payload){
            state.admission = payload.admission;
            state.cepreunu = payload.cepreunu;
            state.simulacrum = payload.simulacrum;
            state.person = payload.person;
            state.auth = true;
        },
    },
    actions: {
        resetState({ commit, dispatch }) {
            commit("RESET_STATE");
        },
        getEnrollments({commit}, params){
            try { commit('setEnrollments', params); } catch (error) { console.log(error); }
        },
    },
    modules: {
    }
})
