<script setup>
const model = defineModel({
    type:null,
    required:true
})
defineProps({
    name:{
        type:String,
        required:true
    },
    type:{
        type:String,
        default:'text'
    },
    message:String,

})

</script>
<template>

<div>
    <label for="">{{ name }}</label>
    <input :type="type" v-model="model">
    <small style="color: red;" v-if="message">{{ message }}</small>
</div>
</template>