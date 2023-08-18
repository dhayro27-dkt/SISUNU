import { createStore } from 'vuex'

// make a default state
const defaultState = () => {
    return {
        loading: false,
        auth: null,
        enrollments: {},
        document_type_id: null,
        document_number: null,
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
            state.enrollments = payload.enrollments;
            state.document_type_id = payload.document_type_id;
            state.document_number = payload.document_number;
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
