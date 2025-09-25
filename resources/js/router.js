import { createRouter, createWebHashHistory } from "vue-router";
import Home from "./components/Home.vue";
import Login from "./components/Login.vue";
import RegisterComponent from "./components/RegisterComponent.vue";
import ChatRoom from "./components/ChatRoom.vue";
const routes = [
    {
        path:'/',
        name:'Home',
        component: Home,
        meta: {public: true}
    },
    {
        path:'/Login',
        name:'Login',
        component: Login,
        meta: {public: true}
    },
    {
        path:'/chatRoom',
        name:'chatRoom',
        component: ChatRoom,
        meta: {public: true}
    },
    {
        path:'/register',
        name: 'register',
        component: RegisterComponent,
        meta: {public: true}
    },
];

const router = createRouter({
    history: createWebHashHistory(),
    routes
});

router.beforeEach((to, from, next)=>{
    const isAuthenticated = !!localStorage.getItem('chatappToken');
    if(!to.meta.public && !isAuthenticated){
        next({name:'Login'});
    }
    else{
        next();
    }
});


export default router;
