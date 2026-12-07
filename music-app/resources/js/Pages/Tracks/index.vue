<template>
    <h1>mes musiques</h1>
    <div>
        {{ tracks }}
    </div>
</template>

<script>
    export default {
        name:'Index',
        props: {
            tracks: Array
        }
    }
</script>