import axios from "axios";

const instance = axios.create({
    baseURL:'http://127.0.0.1:8000/api',
    withCredentials:true,
    headers: {
        Authorization: `Bearer ${localStorage.getItem('chatappToken')}`
    }
});
axios.defaults.headers.common['Authorization'] = `Bearer ${localStorage.getItem('chatappToken')}`;


export default instance;
