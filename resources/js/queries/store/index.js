import { createStore } from 'vuex'

// make a default state
const defaultState = () => {
    return {
        loading: false,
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
    },
    actions: {
        resetState({ commit, dispatch }) {
            commit("RESET_STATE");
            dispatch('getOpeningConvocatory');
        },
    },
    modules: {
    }
})
