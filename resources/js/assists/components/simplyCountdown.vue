<template>
    <div class="simply-countdown"></div>
</template>

<script>
    import { onMounted } from "vue";
    import 'simplycountdown.js/dev/simplyCountdown.js';

    export default {
        name: 'HomeView',
        props: {
            data: Object,
        },
        emits: ["changeStateInit"],
        setup(props, context){

            onMounted (() => {
                getCountDown(props.data);
            });

            const getCountDown = (date) => {
                simplyCountdown('.simply-countdown', {
                    year: date.year, // required
                    month: date.month, // required
                    day: date.day, // required
                    hours: date.hour - 5, // Default is 0 [0-23] integer
                    minutes: date.minute, // Default is 0 [0-59] integer
                    seconds: date.second, // Default is 0 [0-59] integer
                    words: { //words displayed into the countdown
                        days: {singular: 'Día', plural: 'Días'},
                        hours: {singular: 'Hora', plural: 'Horas'},
                        minutes: {singular: 'Minuto', plural: 'Minutos'},
                        seconds: {singular: 'Segundo', plural: 'Segundos'},
                    },
                    plural: true, //use plurals
                    inline: false, //set to true to get an inline basic countdown like : 24 days, 4 hours, 2 minutes, 5 seconds
                    inlineClass: 'simply-countdown-inline', //inline css span class in case of inline = true
                    // in case of inline set to false
                    enableUtc: true, //Use UTC as default
                    onEnd: function() {
                        context.emit("changeStateInit");
                        return;
                    }, //Callback on countdown end, put your own function here
                    refresh: 1000, // default refresh every 1s
                    sectionClass: 'simply-section', //section css class
                    amountClass: 'simply-amount', // amount css class
                    wordClass: 'simply-word', // word css class
                    zeroPad: false,
                    countUp: false
                });
            }
        }
    }
</script>

<style>
    /* ? ----- Cuenta Regresiva ----- */
    .simply-countdown {
        display: flex;
        justify-content: center;
        margin: 50px 0 60px;
    }

    .simply-section {
        background: #fff;
        width: 180px;
        height: 180px;
        margin: 0 20px;
        border-radius: 5px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .simply-amount {
        display: block;
        font-size: 50px;
        font-weight: 700;
    }

    .simply-word {
        font-weight: 300;
        font-size: 30px;
    }

</style>
