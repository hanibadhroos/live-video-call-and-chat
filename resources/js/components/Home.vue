<template>
  <div class="parent min-h-screen flex flex-col justify-center items-center bg-gradient-to-br from-indigo-900 to-black text-white px-4 animate-fadeIn">
    <h1 class="text-5xl font-extrabold mb-6 animate-slideDown">🌐 Random Video Chat</h1>
    <p class="text-lg text-gray-300 mb-8 text-center max-w-xl animate-fadeUp">
      Meet and talk with strangers around the world instantly in a safe and fun environment.
    </p>
    <b class="text-success">Online users {{online_users}}</b> <br>
    <hr>
    <button @click="startChat"
      class="bg-green-500 hover:bg-green-600 px-8 py-3 rounded-full text-lg font-semibold shadow-lg transition-all duration-300 transform hover:scale-105 animate-pop">
      Start Chat
    </button>
  </div>
</template>

<script>
import axios from 'axios';

export default {
    data(){
        return{
            online_users:[]
        }
    },
    methods:{
        async getOnlineUsers(){
            const response = await axios.get('/api/online-users');
            this.online_users = response.data;
            console.log(response.data);
        },
        startChat() {
          this.$router.push('/chatRoom')
        }
    },
    created(){
        this.getOnlineUsers();
    }
}
// import { useRouter } from 'vue-router'
// const router = useRouter()
// function startChat() {
//   router.push('/chatRoom')
// }

</script>

<style scoped>
    .parent{
        text-align: center;
        background: black;
        min-height: 100vh;
    }

    @keyframes fadeIn {
    from { opacity: 0 }
    to { opacity: 1 }
    }
    @keyframes slideDown {
    from { transform: translateY(-50px); opacity: 0 }
    to { transform: translateY(0); opacity: 1 }
    }
    @keyframes fadeUp {
    from { transform: translateY(50px); opacity: 0 }
    to { transform: translateY(0); opacity: 1 }
    }
    @keyframes pop {
    0% { transform: scale(0.8); opacity: 0 }
    100% { transform: scale(1); opacity: 1 }
    }
    .animate-fadeIn {
    animation: fadeIn 1s ease-in-out;
    }
    .animate-slideDown {
    animation: slideDown 1s ease-out;
    }
    .animate-fadeUp {
    animation: fadeUp 1.2s ease-out;
    }
    .animate-pop {
    animation: pop 0.8s ease-out;
    }
</style>
