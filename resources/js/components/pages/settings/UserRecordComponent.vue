<template>
    <div>
        <div class="row mb-2 mb-xl-3">
            <div class="col-md-auto">
                <h4><strong>Records de usuarios</strong></h4>
            </div>
            <div class="col-auto ms-auto text-end mt-n1">
                <select name="" id="" class="form-select d-inline-block" v-model="yearSelect" @change="getStatisticForUser()">
                    <option v-for="y in years" :value="y.year" :key="y">{{ y.year }}</option>
                </select>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header pb-0">
                        <h5 class="card-title mb-0">Inscripciones de postulantes de admisión por meses</h5>
                    </div>
                    <div class="card-body" ref="tableContainer">
                        <div class="d-flex justify-content-center align-items-center" v-if="loadingMonth">
                            <div class="spinner-border text-primary me-2" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                        </div>
                        <div class="chart chart-lg" v-else>
                            <LineApexChartMoreComponent
                                :dataCategories="categories"
                                :lineName="'Postulantes'"
                                :color="color"
                                :dataSeries="series"
                            />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import { ref, onMounted, computed } from "vue";
import { useLoading } from "vue-loading-overlay";
import { Modal } from "bootstrap";

import LineApexChartMoreComponent from '../../reports/statistics/LineApexChartMoreComponent.vue';

export default {
    name: "UserRecordComponent",
    components: {
        LineApexChartMoreComponent,
    },
    props: {
        user_id: Number,
        year: Number
    },
    setup(props) {

        const user = ref({
            id: null,
            dni: null,
            fullname: null,
            cellphone: null,
            email: null,
        });

        const years = ref([]);
        const yearSelect = ref(props.year);

        const password = ref({
            old_password: null,
            new_password: null,
            repeat_new_password: null
        })

        const categories = ref([]);
        const series = ref([]);
        const loadingMonth = ref(true);

        const $loading = useLoading();
        const tableContainer = ref(null);

        const errors = ref([]);

        onMounted(() => {
            getYearsEnrollments();
            getStatisticForUser();
        });

        const loading = (fullpage, container = null) => {
            return $loading.show({
                loader: "dots",
                color: "#4965F1",
                container: fullpage ? null : container,
                height: 50,
                width: 50,
                canCancel: false,
            });
        };

        const notyfSuccess = (text) => {
            notyf.success({
                message: text,
                position: {
                    x: "right",
                    y: "top",
                },
                type: "success",
            });
        }

        const notyfError = (message = "Sucedió un error...") => {
            notyf.error({
                message: message,
                position: {
                    x: "right",
                    y: "top",
                },
            });
        };

        const getYearsEnrollments = () => {
            loadingMonth.value = true;
            axios.get("/settings/statistics/users/get-years")
                .then((response) => {
                    if(response.data.length) years.value = response.data;
                }).catch((error) => {
                    console.log(error);
                    notyfError();
                    loadingMonth.value = false;
                });
        }

        const getStatisticForUser = () => {
            loadingMonth.value = true;
            axios.get("/settings/statistics/users/records/" + yearSelect.value)
                .then((response) => {
                    let data = response.data;
                    categories.value = data.categories;
                    series.value = data.series;
                    loadingMonth.value = false;
                }).catch((error) => {
                    console.log(error);
                    notyfError();
                    loadingMonth.value = false;
                });
        }

        const updateUser = () => {
            errors.value = [];
            const loader = loading(false, tableContainer.value);
            axios.put("/settings/users/profile/" + props.user_id + "/update", user.value)
                .then((response) => {
                    getStatisticForUser();
                    notyfSuccess(response.data.message);
                    loader.hide();
                }).catch((error) => {
                    if(error.response.status == 400) errors.value = error.response.data.errors;
                    console.log(error);
                    loader.hide();
                    notyfError();
                });
        }

        const updatePassword = () => {
            const loader = loading(false, tableContainer.value);
            axios.put("/settings/users/profile/" + props.user_id + "/update-password", password.value)
                .then((response) => {
                    notyfSuccess(response.data.message);
                    loader.hide();
                }).catch((error) => {
                    console.log(error);
                    if(error.response.status == 500) notyfError(error.response.data.message);
                    else notyfError();
                    loader.hide();
                });
        }
        
        return {
            years,
            yearSelect,
            categories,
            series,
            loadingMonth,
            user,
            password,
            tableContainer,
            errors,
            updateUser,
            updatePassword,
            getStatisticForUser
        };
    },
};
</script>

<style scoped>
    .btn-outline-primary:hover{
        background-color: #F5F6FA;
        color: #3B7DDD;
    }

    .btn-outline-primary:hover:not(:disabled):not(.disabled), .btn-outline-primary.hover:not(:disabled):not(.disabled){
        color: #3B7DDD;
        opacity: .6;
    }
</style>