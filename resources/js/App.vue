<template>
    <!-- Navbar -->
    <navbar-component></navbar-component>


     <div id="app">
        <router-view/>
     </div>

     <!-- Footer -->
     <footer-component></footer-component>
</template>

<script>
import NavbarComponent from './components/NavbarComponent.vue';
import FooterComponent from './components/FooterComponent.vue';
import {mapActions} from 'vuex';
import axios from '@/axios';

export default
{
    data(){
        return {
            user:null
        }
    },
    components:{
        NavbarComponent,
        FooterComponent
    },
    name: 'App',
    methods:{
        // ...mapActions(['fetchAuthUser'])
        async getAllUsers(){
            const res = await axios.get('/get-all-users');

        }
    },
    // mounted(){
    //     axios.get('/getUser',{
    //         headers:{
    //             Authorization: `Bearer ${localStorage.getItem('chatappToken')}`
    //         }
    //     }).then(response => {
    //         this.fetchAuthUser(response.data);
    //     }).catch(error=>{
    //         console.error('Error fetching user ', error);
    //         // this.$router.push('/Login');
    //     })

    // }
}

</script>


<style scoped>
    #app{
        min-height: 100vh;
    }
</style>
