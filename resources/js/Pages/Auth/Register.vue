<script setup>
import { useForm } from "@inertiajs/vue3";
import TextInput from "../Components/TextInput.vue";

const form = useForm({
    name: null,
    email: null,
    password: null,
    password_confirmation: null,
    avatar:null,
    preview:null
});

const submit = () => {
    console.log(form);
    form.post("/register");
};

const change = (e)=>{
    form.avatar=e.target.files[0];
    form.preview =URL.createObjectURL(e.target.files[0]);
}
</script>
<template>
    <div>
        <h1>Register new user</h1>
    </div>

    <form @submit.prevent="submit">
        <div>
            <label for="avatar">Avatar</label>
            <input type="file" id="avatar" @input="change"  hidden>
            <img :src="form.preview" alt="" width="30" height="30">
            <small>{{ form.errors.avatar }}</small>
        </div>

        <TextInput name="Name"  v-model="form.name" :message="form.errors.name "/> 
        <TextInput name="Email"  type="email" v-model="form.email" :message="form.errors.email "/> 
        <TextInput name="Password"  type="password" v-model="form.password" :message="form.errors.password "/> 
        <TextInput name="Confirm Password"  type="password" v-model="form.password_confirmation" /> 

        
        <!-- <label for="name">Name</label>
        <input type="text" v-model="form.name" name="name" />
        <small>{{ form.errors.name }}</small> -->
        <!-- <label for="name">Email</label>
        <input type="text" v-model="form.email" name="email" />
        <label for="name">Password</label>
        <input type="password" v-model="form.password" name="password" />
        <label for="name">Confirm Password</label>
        <input
            type="password"
            v-model="form.password_confirmation"
            name="password_confirmation"
        /> -->

        <div>
            <button type="submit" :disabled="form.processing">Register</button>
        </div>
    </form>
</template>
