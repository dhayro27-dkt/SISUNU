<template>
    <div class="formula elementId"> 
        <math-jax :latex="formula" :block="true"></math-jax>
    </div>
</template>

<script>
    export default {
        name: 'Formula',
        props: {
            formula: String,
        }
    }
</script>
