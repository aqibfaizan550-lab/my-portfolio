
'use client';

import Link from 'next/link';
import { useState } from 'react';
import { useRouter } from 'next/navigation';
import { useAuth } from '../provider'

export default function LoginPage() {
    const { login } = useAuth();
    const router = useRouter();

    const [error, setError] = useState('');
    const [loading, setLoading] = useState(false);

    async function handleLogin(e) {
        e.preventDefault();

        setError('');
        setLoading(true);

        const formData = new FormData(e.target);
        const email = formData.get('email');
        const password = formData.get('password');

        try {
            await login(email, password);

            // router.push ki jagah window.location use karein taake session refresh ho jaye
            window.location.href = '/';

        } catch (err) {
            setError(
                err.message ||
                err.response?.data?.message ||
                'Login failed. Please check your credentials.'
            );
            setLoading(false);
        }
    }

    return (
        <div className="min-h-screen bg-gray-100 flex items-center justify-center py-12 px-4">
            <div className="bg-white p-8 rounded-3xl shadow-sm border border-gray-200 max-w-md w-full space-y-6">

                <div className="text-center space-y-2">
                    <h1 className="text-3xl font-extrabold text-gray-900">
                        Welcome Back 👋
                    </h1>
                    <p className="text-gray-500 text-sm">
                        Apne account mein login karein
                    </p>
                </div>

                {error && (
                    <div className="bg-red-50 border border-red-200 text-red-600 text-xs p-3 rounded-xl text-center font-bold">
                        {error}
                    </div>
                )}

                <form onSubmit={handleLogin} className="space-y-4">

                    <div>
                        <label className="block text-xs font-bold uppercase text-gray-700 mb-2">
                            Email Address
                        </label>

                        <input
                            type="email"
                            name="email"
                            required
                            className="w-full bg-gray-50 border border-gray-200 p-3.5 rounded-xl text-sm"
                            placeholder="ali@example.com"
                        />
                    </div>

                    <div>
                        <label className="block text-xs font-bold uppercase text-gray-700 mb-2">
                            Password
                        </label>

                        <input
                            type="password"
                            name="password"
                            required
                            className="w-full bg-gray-50 border border-gray-200 p-3.5 rounded-xl text-sm"
                            placeholder="••••••••"
                        />
                    </div>

                    <button
                        type="submit"
                        disabled={loading}
                        className="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3.5 rounded-xl text-sm transition disabled:opacity-50"
                    >
                        {loading ? 'Logging in...' : 'Login'}
                    </button>

                </form>

                <p className="text-center text-xs text-gray-500">
                    Account nahi hai?{' '}
                    <Link href="/register" className="text-blue-600 font-bold hover:underline">
                        Register karein
                    </Link>
                </p>

            </div>
        </div>
    );
}
