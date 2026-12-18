'use client';
import { createContext, useContext, useState, useEffect } from 'react';
import API from '../utils/axios';

const AuthContext = createContext();

export const AuthProvider = ({ children }) => {
    const [user, setUser] = useState(null);
    const [loading, setLoading] = useState(true);

    useEffect(() => {
        // Page load hone par localStorage se user aur token check karna
        const storedUser = localStorage.getItem('user');
        if (storedUser) {
            setUser(JSON.parse(storedUser));
        }
        setLoading(false);
    }, []);

    // Login Function
    const login = async (email, password) => {
        try {
            const res = await API.post('/auth/login', { email, password });
            setUser(res.data.user);
            localStorage.setItem('token', res.data.acseestoken);
            localStorage.setItem('user', JSON.stringify(res.data.user));
            return res.data;
        } catch (error) {
            throw error.response?.data || error.message;
        }
    };

    // Register Function
    const register = async (name, email, password) => {
        try {
            const res = await API.post('/auth/register', { name, email, password });
            setUser(res.data.user);
            localStorage.setItem('token', res.data.token);
            localStorage.setItem('user', JSON.stringify(res.data.user));
            return res.data;
        } catch (error) {
            throw error.response?.data || error.message;
        }
    };

    // Logout Functiona
    const logout = () => {
        setUser(null);
        localStorage.removeItem('token');
        localStorage.removeItem('user');
        window.location.href = '/login';
    };

    return (
        <AuthContext.Provider value={{ user, login, register, logout, loading }}>
            {children}
        </AuthContext.Provider>
    );
};

export const useAuth = () => useContext(AuthContext);