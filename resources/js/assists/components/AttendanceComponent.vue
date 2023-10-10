<template>
    <div class="mb-3 col-md-12 col-lg-3">
        <div class="row">
            <div class="col-md-6 col-lg-12 mb-3" v-for="(a, i) in atts">
                <div class="card">
                    <div class="card-body">
                        <div class="row text-center">
                            <label for="" class="col-md-12">
                                <strong>{{ dateFormat(a.entry_datetime, 'H:m:ss') }} hrs.</strong>
                            </label>
                        </div>
                        <div class="text-center">
                            <img :src="a.photo_src" class="img-thumbnail" style="width: 202px;"/>
                        </div>
                        <div class="row text-center">
                            <label for="" class="col-md-12" style="font-size: 12px;">
                            <strong>{{ a.fullname }}</strong>
                            </label>
                            <label for="" class="col-md-12" style="font-size: 12px;">
                            <strong>{{ a.exam_code }}</strong>
                            </label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
    import { onMounted, ref } from "vue";
    import moment from 'moment';

    export default {
        name: 'AttendaceComponent',
        props: {
            attendances: Object,
        },
        setup(props){

            const atts = ref({});

            onMounted (() => {
                atts.value = props.attendances;
            });

            const dateFormat = (date, format) => {
                return moment(date).format(format);
            };
            
            return {
                atts,
                dateFormat
            }
        }
    }
</script>

<style>
    
</style>
