<template>
    <a class="nav-icon" href="/preenrollments/postulants" id="alertsDropdown" v-if="total_preenrollments">
        <div class="position-relative">
            <i class="align-middle" data-feather="bell"></i>
            <span class="indicator" v-if="total_preenrollments">{{ total_preenrollments }}</span>
        </div>
    </a>
</template>

<script>
import { ref, onMounted } from "vue";

export default {
    name: "EnrollmentTotalComponent",
    setup() {
        const total_preenrollments = ref(0);

        onMounted(() => {
            getData();
        });

        const notyfError = () => {
            notyf.error({
                message: "Sucedió un error...",
                position: {
                    x: "right",
                    y: "top",
                },
            });
        };

        const getData = () => {
            total_preenrollments.value = 0;
            axios.get('/preenrollments/postulants/total-pre-enrollments')
                .then((response) => {
                    total_preenrollments.value = response.data.total;
                }).catch((error) => {
                    notyfError();
                });
        };

        return {
            total_preenrollments,
        };
    },
};
</script>