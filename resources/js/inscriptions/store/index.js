import { createStore } from 'vuex'

export default createStore({
    state: {
        step: 1,
        step_name: '',
        auth: null,
        percentage: '0%',
        modalities: [],
        payment_types: [],
        places: [],
        deposits: [],
        countries: [],
        nationalities: [],
        ubigeos: [], //RENIEC para dirección
        data_stepone: {
            document_type_id: '',
            document_type_abbreviation: '',
            document_number: '',
            modality_id: '',
            payment_type_id: '',
            cmp_id: ''
        },
        data_steptwo: {
            only_one_lastname: '',
            first_surname: '',
            second_surname: '',
            name: '',
            civil_status: '',
            married_name: '',
            gender: '',
            country_birth_id: '',
            nationality_id: '',
            ubigeo_birth_id: '',
            birthdate: '',
            birthplace: '',
            disabled: '',
            cellphone: '',
            phone: '',
            email: '',
            ubigeo_address_id: '',
            address: '',
            mother_tongue: '',
            native_language_id: '',
            foreign_language_id: '',
            photo: '',
        },
        data_stepthree: {
            country_school_id: '',
            school_id: '',
            school_name: '',
            graduation_year: '',
        },
        data_stepfour: {
            post_unu: '',
            post_others: '',
            headquarter_id: '',
            career_id: '',
            payment_type_id: '',
            convocatory_modality_place_id: '',
            other_modality_id: '',
            work: '',
            preparation: '',
            university: '',
            university_type: '',
            cycle: '',
            age: '',
            state: '',
            description: '',
        },
        deposits: [],
        alternatives: []
    },
    getters: {
    },
    mutations: {
        setDocumentTypes(state, payload){
            state.document_types = payload;
        },
        setModalities(state, payload){
            state.modalities = payload;
        },
        setPaymentTypesPlaces(state, payload){
            state.payment_types = state.modalities[payload].payment_types;
            state.places = state.modalities[payload].places;
        },
        setNextStepTwo(state, payload){
            state.auth = true;
            state.step = 2;
            state.percentage = '15%';
            state.deposits = payload.deposits;

            state.data_stepone = payload.data;

            state.data_stepfour.payment_type_id = payload.payment_type_id;
            state.data_stepfour.convocatory_modality_place_id = payload.cmp_id;

            if(payload.person.length){
                state.data_steptwo.only_one_lastname = payload.person.only_one_lastname;
                state.data_steptwo.first_surname = payload.person.first_surname;
                state.data_steptwo.second_surname = payload.person.second_surname;
                state.data_steptwo.name = payload.person.name;
                state.data_steptwo.gender = payload.person.gender;
                state.data_steptwo.country_birth_id = payload.person.country_birth_id;
                state.data_steptwo.ubigeo_birth_id = payload.person.ubigeo_birth_id;
                state.data_steptwo.disabled = payload.person.disabled;
                state.data_steptwo.graduation_year = payload.person.graduation_year;
                state.data_steptwo.country_school_id = payload.person.country_school_id;
                state.data_steptwo.post_unu = payload.person.post_unu + 1;
                state.data_steptwo.mother_tongue = payload.person.mother_tongue;
                state.data_steptwo.native_language_id = payload.person.native_language_id;
            }
        },
        setCountries(state, payload){
            state.countries = payload;
        },
        setNationalities(state, payload){
            state.nationalities = payload;
        },
        setUbigeos(state, payload){
            state.ubigeos = payload;
        }
    },
    actions: {
        async getDocumentTypes({commit}) {
            await axios.get("/api/document-types/getDataEnable")
                .then((response) => {
                    commit('setDocumentTypes', response.data)
                }).catch((error) => {
                    console.log(error);
                });
        },
        async getModalities({commit}, params) {
            await axios.get("/api/inscriptions/" + params.mode + "/modalities/" + params.type)
                .then((response) => {
                    commit('setModalities', response.data)
                }).catch((error) => {
                    console.log(error);
                });
        },
        async getPaymentTypesPlaces({commit}, params) {
            commit('setPaymentTypesPlaces', params)
        },
        async getNextStepTwo({commit}, params){
            try {
                commit('setNextStepTwo', params);
            } catch (error) {
                console.log(error);
            }
        },
        async getCountries({commit}){
            try {
                await axios.get("/api/countries/getDataEnable")
                    .then((response) => {
                        commit('setCountries', response.data);
                    }).catch((error) => {
                        console.log(error);
                    });
            } catch (error) {
                console.log(error);
            }
        },
        async getNationalities({commit}){
            try {
                await axios.get("/api/nationalities/getDataEnable")
                    .then((response) => {
                        commit('setNationalities', response.data);
                    }).catch((error) => {
                        console.log(error);
                    });
            } catch (error) {
                console.log(error);
            }
        },
        async getUbigeos({commit}){
            try {
                await axios.get("/api/ubigeos/reniec/relations")
                    .then((response) => {
                        commit('setUbigeos', response.data);
                    }).catch((error) => {
                        console.log(error);
                    });
            } catch (error) {
                console.log(error);
            }
        },
    },
    modules: {
    }
})
