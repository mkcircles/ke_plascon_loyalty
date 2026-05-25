<template>
    <TheHeader/>


    <div class="min-h-screen container mx-auto mt-6">

            <router-view></router-view>

    </div>

    <TheFooter/>

</template>
<script setup>
import {ref} from "vue";
    import TheHeader from '../UI/TheHeader.vue';
    import TheFooter from '../UI/TheFooter.vue';
    import SalesHeader from "../UI/SalesHeader.vue";

    //get the current user role
    const userRole = ref
        (localStorage.getItem('role'));

</script>
