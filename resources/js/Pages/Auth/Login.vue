<script setup>
import { useForm } from "@inertiajs/vue3";
import TextInput from "../Components/TextInput.vue";

const form = useForm({
    email: null,
    password: null,
    remember:null
});

const submit = () => {
    console.log(form);
    form.post("/login");
};
</script>
<template>
    <div>
        <h1>Login user</h1>
    </div>

    <form @submit.prevent="submit">

        <TextInput name="Email"  type="email" v-model="form.email" :message="form.errors.email "/> 
        <TextInput name="Password"  type="password" v-model="form.password" :message="form.errors.password "/> 

        <input type="checkbox" v-model="form.remember">Remember Me

        <div>
            <button type="submit" :disabled="form.processing">Login</button>
        </div>
    </form>
</template>
