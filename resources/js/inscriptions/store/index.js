import { createStore } from 'vuex'

// make a default state
const defaultState = () => {
    return {
        loading: false,
        opening: {
            init: false,
            finally: false,
            date: {}
        },
        convocatory: {},
        step: 1,
        step_now: 1,
        percentage: '0%',
        step_name: '',
        auth: null,
        cepreunu: [],
        simulacrum_places: [],//simulacrum
        modalities: [],
        requirements: [],
        headquarters: [],
        careers: [],
        payment_types: [],
        native_languages: [],
        foreign_languages: [],
        places: [],
        deposits: [],
        countries: [],
        nationalities: [],
        school_types: [],
        departments: [],
        provinces: [],
        districts: [],
        disabilities: [],
        ubigeos_reniec: [], //RENIEC para dirección
        ubigeos_inei: [], //INEI para colegios
        questions: [],
        convocatory_modality_id: '',
        data_stepone: {
            document_type_id: '',
            document_type_abbreviation: '',
            document_number: '',
            modality_id: '',
            payment_type_id: '',
            cmp_id: ''
        },
        data_steptwo: {
            person_id: null,
            postulant_id: null,
            participant_id: null,
            only_one_lastname: undefined,
            first_surname: '',
            second_surname: '',
            name: '',
            civil_status: '',
            married_name: '',
            gender: '',
            birthdate: '',
            country_birth_id: '',
            country_birth_name: '',
            nationality_id: '',
            nationality_name: '',
            ubigeo_birth_id: '',
            ubigeo_birth_code: '',
            birthplace: '',
            ubigeo_address_id: '',
            address: '',
            disabling_condition: '',
            disability_id: '',
            cellphone: '',
            phone: '',
            email: '',
            mother_tongue: '',
            ethnic_identity: '',
            native_language_id: '',
            foreign_language_id: '',
            department_index: '',
            province_index: '',
            // photo: '',
        },
        data_stepthree: {
            country_school_id: '',
            school_id: '',
            school_name: '',
            school_type_id: '',
            graduation_year: '',
        },
        data_stepfour: {
            post_unu: '',
            post_others: '',
            headquarter_id: '',
            cmv_id: '',
            // other_modality_id: '',
            preparation: '',
            university: '',
            university_type: '',
            cycle: '',
            studied_university: '',
            // age: '',
            // state: '',
            // description: '',
        },
        data_stepfive: [],
        data_stepsix: [],
        deposits: [],
        alternatives: [],
        min_graduation: '',
        max_graduation: '',
        university_origin: '',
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
        setOpening(state, payload){
            state.opening = payload;
        },
        setConvocatory(state, payload){
            state.convocatory = payload;
        },
        setStepNow(state, payload){
            state.step_now = payload;
        },
        setOpeningInit(state, payload){
            state.opening.init = payload;
            state.opening.date = {};
        },
        setNextStepTwo(state, payload){
            state.auth = true;
            if(state.step == state.step_now){
                state.step = 2;
                state.percentage = '15%';
            }

            if(sessionStorage.getItem("type") === 'cepreunu'){
                state.data_stepfour.headquarter_id = payload.cepreunu.convocatory_modality_vacancy.headquarter_id;
                state.data_stepfour.cmv_id = payload.cepreunu.convocatory_modality_vacancy_id;
                state.data_stepfour.preparation = 'CEPREUNU';
            }


            state.deposits = payload.deposits;
            state.cepreunu = payload.cepreunu;
            state.data_stepone = payload.data;
            state.convocatory_modality_id = payload.data.cm_id;
            if(payload.simulacrum) state.requirements = payload.data.sp_requirements;
            
            if(payload.person){
                state.data_steptwo.person_id = payload.person.person_id;
                state.data_steptwo.postulant_id = payload.person.postulant_id;
                state.data_steptwo.participant_id = payload.person.participant_id;
                state.data_steptwo.only_one_lastname = payload.person.only_one_lastname;
                state.data_steptwo.first_surname = payload.person.first_surname;
                state.data_steptwo.second_surname = payload.person.second_surname;
                state.data_steptwo.name = payload.person.name;
                state.data_steptwo.gender = payload.person.gender;
                state.data_steptwo.civil_status = payload.person.civil_status;
                state.data_steptwo.married_name = payload.person.married_name;
                state.data_steptwo.country_birth_id = payload.person.country_birth_id;
                state.data_steptwo.country_birth_name = payload.person.country_birth_name;
                state.data_steptwo.nationality_id = payload.person.nationality_id;
                state.data_steptwo.nationality_name = payload.person.nationality_name;
                state.data_steptwo.ubigeo_birth_id = payload.person.ubigeo_birth_id;
                state.data_steptwo.ubigeo_birth_code = payload.person.ubigeo_birth_code;
                state.data_steptwo.birthplace = payload.person.birthplace;
                state.data_steptwo.birthdate = payload.person.birthdate;
                state.data_steptwo.disabled = payload.person.disabled;
                state.data_steptwo.graduation_year = payload.person.graduation_year;
                state.data_steptwo.country_school_id = payload.person.country_school_id;
                state.data_steptwo.post_unu = payload.person.post_unu + 1;
                state.data_steptwo.mother_tongue = payload.person.mother_tongue;
                state.data_steptwo.native_language_id = payload.person.native_language_id;
            }
        },
        setNextStepThree(state, payload){
            if(state.step == state.step_now){
                state.step = 3;
                state.percentage = '30%';
            }
            state.data_steptwo = payload.data;
        },
        setNextStepFour(state, payload){
            if(state.step == state.step_now){
                state.step = 4;
                state.percentage = '50%';
            }
            state.data_stepthree = payload.data;
        },
        setNextStepFive(state, payload){
            if(state.step == state.step_now){
                state.step = 5;
                state.percentage = '65%';
            }
            state.data_stepfour = payload.data;
        },
        setNextStepSix(state, payload){
            if(state.step == state.step_now){
                state.step = 6;
                state.percentage = '85%';
            }
            state.data_stepfive = payload.data;
        },
        setNextStepSeven(state, payload){
            if(state.step == state.step_now){
                state.step = 7;
                state.percentage = '90%';
            }
            state.data_stepsix = payload.data;
        },
        setNextStepEight(state){
            if(state.step == state.step_now){
                state.step = 8;
                state.percentage = '95%';
            }
        },
        setDocumentTypes(state, payload){
            state.document_types = payload;
        },
        setModalities(state, payload){
            state.modalities = payload;
        },
        setExamPlaceSimulacrum(state, payload){
            state.places = payload;
        },
        setPaymentTypes(state, payload){
            state.payment_types = payload;
        },
        setPlaces(state, payload){
            state.places = payload;
        },
        setPaymentTypesPlaces(state, payload){
            state.data_stepsix = state.modalities[payload].requirements;
            state.payment_types = state.modalities[payload].payment_types;
            state.places = state.modalities[payload].places;
            // state.convocatory_modality_id = state.modalities[payload].cm_id;
            state.min_graduation = state.modalities[payload].min_graduation;
            state.max_graduation = state.modalities[payload].max_graduation;
            state.university_origin = state.modalities[payload].university_origin;
        },
        setCountries(state, payload){
            state.countries = payload;
        },
        setNationalities(state, payload){
            state.nationalities = payload;
        },
        setSchoolTypes(state, payload){
            state.school_types = payload;
        },
        setDepartments(state, payload){
            state.departments = payload;
        },
        setProvinces(state, payload){
            state.provinces = payload;
        },
        setDistricts(state, payload){
            state.districts = payload;
        },
        setUbigeosReniec(state, payload){
            state.ubigeos_reniec = payload;
        },
        setUbigeosInei(state, payload){
            state.ubigeos_inei = payload;
        },
        setNativeLanguages(state, payload){
            state.native_languages = payload;
        },
        setForeignLanguages(state, payload){
            state.foreign_languages = payload;
        },
        setDisabilities(state, payload){
            state.disabilities = payload;
        },
        setHeadquarters(state, payload){
            state.headquarters = payload;
        },
        setCareers(state, payload){
            state.careers = payload;
        },
        setQuestions(state, payload){
            state.questions = payload;
        },
    },
    actions: {
        resetState({ commit, dispatch }) {
            commit("RESET_STATE");
            dispatch('getOpeningConvocatory');
        },
        async getNextStepTwo({commit}, params){
            try { commit('setNextStepTwo', params); } catch (error) { console.log(error); }
        },
        async getNextStepThree({commit}, params){
            try { commit('setNextStepThree', params); } catch (error) { console.log(error); }
        },
        async getNextStepFour({commit}, params){
            try { commit('setNextStepFour', params); } catch (error) { console.log(error); }
        },
        async getNextStepFive({commit}, params){
            try { commit('setNextStepFive', params); } catch (error) { console.log(error); }
        },
        async getNextStepSix({commit}, params){
            try { commit('setNextStepSix', params); } catch (error) { console.log(error); }
        },
        async getNextStepSeven({commit}, params){
            try { commit('setNextStepSeven', params); } catch (error) { console.log(error); }
        },
        async getNextStepEight({commit}){
            try { commit('setNextStepEight'); } catch (error) { console.log(error); }
        },
        async getOpeningConvocatory({commit}) {
            let ruta = window.location.pathname;
            ruta = ruta.split('/');

            let rutas = {
                code: ruta[2],
                cmp_id: null,
                m_slug: null
            };
            
            if(ruta[2] == 'private'){
                if(sessionStorage.getItem("cmp") && sessionStorage.getItem("modality")){
                    rutas.cmp_id = sessionStorage.getItem("cmp");
                    rutas.m_slug = sessionStorage.getItem("modality");
                }else{
                    rutas.cmp_id = ruta[5];
                    rutas.m_slug = ruta[6];
                }
            }
            
            try {
                commit('setLoading', true);
                await axios.post("/api/inscriptions/opening", rutas)
                .then((response) => {
                    commit('setOpening', response.data.date);
                    commit('setConvocatory', response.data.convocatory);
                    commit('setLoading', false);
                }).catch((error) => {
                    console.log(error);
                    commit('setLoading', false);
                });
            } catch (error) {
                console.log(error);
            }
        },
        async getOpeningInit({commit}, params){
            try { commit('setOpeningInit', params); } catch (error) { console.log(error); }
        },
        async getDocumentTypes({commit}) {
            await axios.get("/api/document-types/getDataEnable")
                .then((response) => {
                    commit('setDocumentTypes', response.data)
                }).catch((error) => {
                    console.log(error);
                });
        },
        async getExamPlaceSimulacrum({commit}, params){   
            await axios.post("/api/inscriptions/getExamPlaceSimulacrum", params)
            .then((response) => {
                commit('setExamPlaceSimulacrum', response.data)
            }).catch((error) => {
                console.log(error);
            });
        },
        async getModalities({commit}, params) {
            await axios.post("/api/inscriptions/modalities", params)
                .then((response) => {
                    commit('setModalities', response.data)
                }).catch((error) => {
                    console.log(error);
                });
        },
        async getPaymentTypesPlaces({commit}, params) {
            commit('setPaymentTypesPlaces', params)
        },
        async getPaymentTypes({commit}, params) {
            commit('setPaymentTypes', params)
        },
        async getPlaces({commit}, params) {
            commit('setPlaces', params)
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
        async getSchoolTypes({commit}){
            try {
                await axios.get("/api/school-types/getDataEnable")
                .then((response) => {
                    commit('setSchoolTypes', response.data);
                }).catch((error) => {
                    console.log(error);
                });
            } catch (error) {
                console.log(error);
            }
        },
        async getDepartments({commit}){
            try {
                await axios.get("/api/ubigeos/reniec/relations")
                .then((response) => {
                    commit('setDepartments', response.data);
                }).catch((error) => {
                    console.log(error);
                });
            } catch (error) {
                console.log(error);
            }
        },
        async getProvinces({commit}, params){
            try {
                commit('setProvinces', params);
            } catch (error) {
                console.log(error);
            }
        },
        async getDistricts({commit}, params){
            try {
                commit('setDistricts', params);
            } catch (error) {
                console.log(error);
            }
        },
        async getUbigeosReniec({commit}){
            try {
                await axios.get("/api/ubigeos/reniec/alldata")
                    .then((response) => {
                        commit('setUbigeosReniec', response.data);
                    }).catch((error) => {
                        console.log(error);
                    });
            } catch (error) {
                console.log(error);
            }
        },
        async getUbigeosInei({commit}){
            try {
                await axios.get("/api/ubigeos/inei/alldata")
                    .then((response) => {
                        commit('setUbigeosInei', response.data);
                    }).catch((error) => {
                        console.log(error);
                    });
            } catch (error) {
                console.log(error);
            }
        },
        async getNativeLanguages({commit}, params){
            try {
                await axios.get("/api/native-languages/getDataEnable")
                    .then((response) => {
                        commit('setNativeLanguages', response.data);
                    }).catch((error) => {
                        console.log(error);
                    });
            } catch (error) {
                console.log(error);
            }
        },
        async getForeignLanguages({commit}){
            try {
                await axios.get("/api/foreign-languages/getDataEnable")
                    .then((response) => {
                        commit('setForeignLanguages', response.data);
                    }).catch((error) => {
                        console.log(error);
                    });
            } catch (error) {
                console.log(error);
            }
        },
        async getDisabilities({commit}){
            try {
                await axios.get("/api/disabilities/getDataEnable")
                    .then((response) => {
                        commit('setDisabilities', response.data);
                    }).catch((error) => {
                        console.log(error);
                    });
            } catch (error) {
                console.log(error);
            }
        },
        async getHeadquarters({commit}, params){
            try {
                await axios.get("/api/modality/vacancies/" + params + "/getalldata")
                    .then((response) => {
                        commit('setHeadquarters', response.data);
                    }).catch((error) => {
                        console.log(error);
                    });
            } catch (error) {
                console.log(error);
            }
        },
        async getCareersForSimulacrum({commit, state}){
            try {
                await axios.get("/api/careers/" + state.convocatory.process_id + "/get-all-data-enabled")
                    .then((response) => {
                        commit('setCareers', response.data);
                    }).catch((error) => {
                        console.log(error);
                    });
            } catch (error) {
                console.log(error);
            }
        },
        async getCareers({commit}, params){
            try {
                commit("setCareers", params);
            } catch (error) {
                console.log(error);
            }
        },
        async getQuestions({commit}, params){
            try {
                await axios.get("/api/questions/" + params.mode + "/" + params.type + "/all-data-question-with-alternatives")
                    .then((response) => {
                        commit('setQuestions', response.data);
                    }).catch((error) => {
                        console.log(error);
                    });
            } catch (error) {
                console.log(error);
            }
        },
        async getStepNow({commit}, params){
            try {
                commit('setStepNow', params);
            } catch (error) {
                console.log(error);
            }
        },
    },
    modules: {
    }
})
