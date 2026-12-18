
'use client';

import { createContext, useContext, useState, useEffect } from 'react';
import API from '../../utils/axios';

const AuthContext = createContext();

export const AuthProvider = ({ children }) => {
    const [user, setUser] = useState(null);
    const [loading, setLoading] = useState(true);

    useEffect(() => {
        const storedUser = localStorage.getItem('user');
        const token = localStorage.getItem('token');

        if (storedUser && token) {
            try {
                setUser(JSON.parse(storedUser));
            } catch (error) {
                localStorage.removeItem('user');
                localStorage.removeItem('token');
                setUser(null);
            }
        }

        setLoading(false);
    }, []);



    const login = async (email, password) => {
        try {
            const res = await API.post('/auth/login', {
                email,
                password
            });

            console.log('LOGIN RESPONSE:', res.data);

            const userData = res.data.data;
            const token = res.data.accessToken;

            if (!userData || !token) {
                throw new Error('User or access token missing');
            }

            // Save login data
            localStorage.setItem('token', token);
            localStorage.setItem('user', JSON.stringify(userData));

            // Update Navbar immediately
            setUser(userData);

            return res.data;

        } catch (error) {
            console.error('Login Error:', error);

            throw new Error(
                error.response?.data?.message ||
                error.message ||
                'Login failed'
            );
        }
    };




    const register = async (name, email, password) => {
        try {
            const res = await API.post('/auth/register', {
                name,
                email,
                password
            });

            return res.data;

        } catch (error) {
            throw new Error(
                error.response?.data?.message ||
                error.message ||
                'Registration failed'
            );
        }
    };

    const logout = () => {
        localStorage.removeItem('token');
        localStorage.removeItem('user');

        setUser(null);

        window.location.href = '/';
    };

    return (
        <AuthContext.Provider
            value={{ user, login, register, logout, loading }}
        >
            {children}
        </AuthContext.Provider>
    );
};

export const useAuth = () => useContext(AuthContext);
