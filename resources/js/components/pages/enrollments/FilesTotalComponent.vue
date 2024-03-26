<template>
    <span class="sidebar-badge badge bg-danger" v-if="total_enrollments">
        {{ total_enrollments }}
    </span>
</template>

<script>
import { ref, onMounted } from "vue";

export default {
    name: "EnrollmentFilesTotalComponent",
    setup() {
        const total_enrollments = ref(0);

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
            axios.get('/enrollments/forms/total-missing-file')
                .then((response) => {
                    total_enrollments.value = response.data.total;
                }).catch((error) => {
                    notyfError();
                });
        };

        return {
            total_enrollments,
        };
    },
};
</script>