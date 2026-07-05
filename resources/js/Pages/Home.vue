<script setup>
import { Link, router } from "@inertiajs/vue3";
import { throttle } from "lodash";
import { watch, ref } from "vue";

const props = defineProps({
    users:Object,
    searchTerm:String
})

const search  = ref(props.searchTerm);


watch(search,throttle((q)=>router.get('/',{search:q},{preserveState:true}),1000));

// import Demo from "../Layouts/Demo.vue";

// defineOptions({ layout: Demo });
</script>
<template>
    <Head :title="`| ${$page.component}`" />
    <div>

        <p style="color: green;">{{ $page.props.flash.success }}</p>
        {{ $page.component }}
        <h1>Hello</h1>
        <h1>{{ $page.props.auth.user }}</h1>

        <!-- <Link href="/"  :style="{ margin-top: '300px'}" preserve-scroll>Refresh</Link> -->
        <!-- <Link href="/" :style="{ marginTop: '300px' }" preserve-scroll>Refresh</Link> -->
        <Link :href="route('register')"> Register </Link>


        <div>
            <input type="search" placeholder="search" v-model="search">
            <table>
                <thead>
                    <th>id</th>
                    <th>Name</th>
                    <th>Email</th>
                </thead>
                <tr  v-for="user in users.data" key="user.email">
                    <td>{{ user.id }}</td>
                    <td>{{ user.name }}</td>
                    <td>{{ user.email }}</td>
                </tr>
            </table>
        </div>

        <div >
           <!-- <Link  v-for="link in users.links" key="link.label"  v-html="link.label" :href="link.url"></Link> -->
           <Link  v-for="link in users.links" key="link.label"  v-html="link.label" ></Link>


        </div>
        <p> showing users {{ users.from }} to {{ users.to }} {{ users.total }}</p>
    </div>
</template>
