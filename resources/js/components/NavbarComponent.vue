<template>
    <nav>
        <div class="nav-container pb-3">
          <div class="logo">
            <router-link to="/home" class="navbar-brand">
              <i class="text-white navbar-brand "><b>live chat</b></i>
            </router-link>
          </div>

          <button class="menu-btn" @click="isMenuOpen = !isMenuOpen">
            ☰
          </button>
          <div class="nav-links" :class="{ 'show': isMenuOpen }">
            <!-- <router-link to="/images" class="m-2 text-white">Users</router-link> -->
            <!-- <router-link to="/books" class="m-2 text-white">Books</router-link> -->
            <div  v-if="authUser && authUser.role === 'admin'">
                <router-link to="/categories" class="m-2 text-white" id="adminLinks">Users</router-link>
                <router-link to="/informed-product" class="m-2 text-white" id="adminLinks">Informs</router-link>

            </div>

            <router-link to="/login" v-if="!isLoggedIn" class="btn btn-primary mr-2">Login</router-link>
            <router-link to="/register" v-if="!isLoggedIn" class="btn btn-primary">Register</router-link>

            <router-link v-if="isLoggedIn" class="mr-2 text-white">
                <img v-if="authUser && authUser.avatar" :src="avatarUrl(authUser.avatar)" alt="Avatar">
            </router-link>
            <!-- <router-link to="/myCart" v-if="isLoggedIn && authUser && authUser.role === 'user' && created" class="mr-2 text-white">
              <i class="fa-solid fa-cart-shopping"></i> My Profile
            </router-link> -->
            <a href="#" @click="logout" v-if="isLoggedIn" class="btn btn-danger">Logout</a>
          </div>
        </div>
      </nav>
</template>
<script>
import { mapGetters, mapState } from 'vuex';
export default {
    data(){
        return{

        }
    },
    computed:{
        ...mapGetters(['authUser']),
        ...mapState(['isLoggedIn'])
    },
    methods:{
        avatarUrl(path) {
            if (!path) return ''; // أو رابط صورة افتراضية
            // غير هذا الرابط حسب النطاق الخاص بك
            return `http://localhost/storage/${path}`;
        }
    }
}

</script>



<style scoped>
a{
    color: white;
    text-decoration: none;
    font-weight: bold;
}
.navbar-brand{
    font-size: larger;
}
nav{
    color: white;
    background-color: #0a0a0a;
    height: 60px;
    padding: 10px 15px ;

}
#adminLinks{
    line-height: 40px;
}

.router-link-exact-active{
    color: rgb(128, 47, 0);
}


.logo{
    width:20%;
    float: left;
}

/* ترتيب العناصر باستخدام flexbox */
.nav-container {
    display: flex;
    justify-content: space-between;
    align-items: center;
    height: 60px;
    position: relative;
    padding: 0 15px;
  }

.menu-btn {
    display: none;
    font-size: 24px;
    background: none;
    border: none;
    color: white;
    cursor: pointer;
  }

  .nav-links {
    display: flex;
    gap: 30px;
    position: absolute;
    right: 20px;
  }

  @media (max-width: 768px) {
    .menu-btn {
      display: block;
    }

    .nav-links {
      display: none;
      flex-direction: column;
      position: absolute;
      background-color: #0a0a0a;
      width: 100%;
      left: 0;
      top: 60px;
      padding: 10px;
    }

    .nav-links.show {
      display: flex;
      z-index: 9999;
    }
  }
</style>
