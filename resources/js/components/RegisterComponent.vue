<template>
    <!-- From Uiverse.io by aboalsim114 -->
    <form class="form w-50 m-auto" @submit.prevent="register">
        <input placeholder="Enter your name" class="input" type="text" v-model="name">
        <p v-if="errors.name" class="text-danger">{{errors.name}}</p>
        <input placeholder="Enter your email" class="input" type="text" v-model="email">
        <p v-if="errors.email" class="text-danger">{{errors.email}}</p>
        <input placeholder="*********" class="input" type="password" v-model="password">
        <p v-if="errors.password" class="text-danger">{{errors.password}}</p>
        <div class="form-group">
            <input type="radio"  value="man" id="man" class="m-2" v-model="gender">
            <label for="man">Man</label><br>
            <input type="radio"  value="woman" id="woman" class="m-2" v-model="gender">
            <label for="woman">Woman</label>
        </div>
        <p v-if="errors.gender" class="text-danger">{{errors.gender}}</p>

        <div class="form-group">
            <label for="avatar">Your Picture:</label><br>
            <input type="file" id="avatar" @change="setAvatar">
        </div>
        <p v-if="errors.avatar" class="text-danger">{{errors.avatar}}</p>

        <button type="submit">Register</button>
    </form>
</template>

<script>
import axios from '@/axios';
export default{
    data(){
        return{
            name:null,
            email:null,
            password:null,
            gender:null,
            avatar:null,
            errors:{}
        }
    },

    methods:{
        setAvatar(e){
            this.avatar = e.target.files[0];
        },
        validateInput(){
            //// من اجل تصفية المصفوفة من الاخطاء السابقة
            const errors = {};
            if(!this.name)errors.name = "The Title is requered";
            if(!this.email)errors.email = "The email requered";
            if(!this.password)errors.password = "The pasword is requered";
            if(!this.gender)errors.gender = "The gender is requered";
            if(!this.avatar)errors.avatar = "The avatar is requered";

            return errors;
        },
async register() {
    const errors = this.validateInput();
    if (Object.keys(errors).length > 0) {
        this.errors = errors;
        return;
    }

    try {
        const formData = new FormData();
        formData.append('name', this.name);
        formData.append('email', this.email);
        formData.append('password', this.password);
        formData.append('gender', this.gender);
        formData.append('avatar', this.avatar);

        const response = await axios.post('/register', formData, {
            headers: {
                'Content-Type': 'multipart/form-data',
            },
        });

        if (response.data.token) {
            localStorage.setItem('chatappToken', response.data.token);
            this.$store.commit('LOGIN', response.data.user);
        }
    } catch (e) {
        console.error("Error while register. ", e);
    }
}

    }
}
</script>

<style scoped>
    /* From Uiverse.io by aboalsim114 */
.form {
  position: relative;
  display: flex;
  flex-direction: column;
  gap: 10px;
  padding: 20px;
  background: linear-gradient(to bottom, #0077be, #3b8df2);
  border-radius: 10px;
  overflow: hidden;
  perspective: 1000px;
  transform-style: preserve-3d;
  transform: rotateX(-10deg);
  transition: all 0.3s ease-in-out;
  box-shadow: rgba(0, 0, 0, 0.4) 0px 2px 4px, rgba(0, 0, 0, 0.3) 0px 7px 13px -3px, rgba(0, 0, 0, 0.2) 0px -3px 0px inset;
  animation: form-animation 0.5s ease-in-out;
}

@keyframes form-animation {
  from {
    border: 3px solid black;
  }

  to {
    border: 5px solid black;
  }
}

.input {
  padding: 10px;
  border-radius: 5px;
  background-color: transparent;
  transition: border-color 0.3s ease-in-out, background-color 0.3s ease-in-out, transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
  transform-style: preserve-3d;
  color: rgb(255, 255, 255);
  border: 2px solid #3b8df2;
  box-shadow: rgba(0, 0, 0, 0.4) 0px 2px 4px, rgba(0, 0, 0, 0.3) 0px 7px 13px -3px, rgba(0, 0, 0, 0.2) 0px -3px 0px inset;
}

.input::placeholder {
  color: #fff;
}

.input:hover,
.input:focus {
  border-color: #3b8df2;
  background-color: rgba(255, 255, 255, 0.2);
  box-shadow: 0px 2px 4px rgba(0, 0, 0, 0.3);
  outline: none;
}

button {
  padding: 10px 20px;
  border: none;
  border-radius: 5px;
  background-color: #3b8df2;
  color: #fff;
  font-size: 16px;
  cursor: pointer;
  transform-style: preserve-3d;
  backface-visibility: hidden;
  transform: rotateX(-10deg);
  transition: all 0.3s ease-in-out;
  box-shadow: rgba(0, 0, 0, 0.4) 0px 2px 4px, rgba(0, 0, 0, 0.3) 0px 7px 13px -3px, rgba(0, 0, 0, 0.2) 0px -3px 0px inset;
}

button:hover {
  background-color: #0077be;
  font-size: 17px;
  box-shadow: rgba(0, 0, 0, 0.4) 0px 2px 4px, rgba(0, 0, 0, 0.3) 0px 7px 13px -3px, rgba(0, 0, 0, 0.2) 0px -3px 0px inset;
}

</style>
