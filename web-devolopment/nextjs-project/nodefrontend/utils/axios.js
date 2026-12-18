import axios from "axios";

const API = axios.create({
    baseURL: process.env.NEXT_PUBLIC_API_URL || 'http://localhost:4000/api',
});

API.interceptors.request.use((config) => {
    if (typeof window !== 'undefined') {
        // Agar aapne token 'token' ke ilawa kisi aur naam (jaise 'authToken') se save kiya hai, toh yahan change kar lein
        const token = localStorage.getItem('token'); 
        
        if (token) {
            config.headers.Authorization = `Bearer ${token}`;
        } else {
            console.warn("⚠️ Token nahi mila localStorage mein!");
        }
    }
    return config;
}, (error) => {
    return Promise.reject(error);
});

export default API;