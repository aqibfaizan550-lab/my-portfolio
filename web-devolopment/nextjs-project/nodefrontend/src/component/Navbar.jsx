
'use client';

import Link from 'next/link';
import { useAuth } from '../app/provider';

export default function Navbar() {
    const { user, logout, loading } = useAuth();

    return (
        <nav className="bg-white shadow-md sticky top-0 z-50">
            <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

                <div className="flex justify-between h-16 items-center">

                    {/* Logo */}
                    <Link
                        href="/"
                        className="text-xl font-bold text-blue-600"
                    >
                        A-Store 🚀
                    </Link>

                    {/* Navigation Links */}
                    <div className="hidden md:flex space-x-6 items-center">

                        <Link href="/" className="text-gray-700 hover:text-blue-600">
                            Home
                        </Link>

                        <Link href="/shop" className="text-gray-700 hover:text-blue-600">
                            Shop
                        </Link>

                        <Link href="/about" className="text-gray-700 hover:text-blue-600">
                            About
                        </Link>

                        <Link href="/contact" className="text-gray-700 hover:text-blue-600">
                            Contact
                        </Link>

                        <Link href="/cart" className="text-gray-700 hover:text-blue-600">
                            Cart
                        </Link>

                    </div>

                    {/* Authentication */}
                    <div className="flex items-center space-x-4">

                        {loading ? (
                            <span className="text-gray-500 text-sm">
                                Loading...
                            </span>
                        ) : user ? (

                            <div className="flex items-center space-x-3">

                                <span className="text-sm font-medium text-gray-700">
                                    Hi, {user.name || 'User'}
                                </span>

                                <button
                                    onClick={logout}
                                    className="bg-red-500 text-white px-4 py-2 rounded text-sm hover:bg-red-600 transition"
                                >
                                    Logout
                                </button>

                            </div>

                        ) : (

                            <Link
                                href="/login"
                                className="bg-blue-600 text-white px-4 py-2 rounded text-sm hover:bg-blue-700 transition"
                            >
                                Login
                            </Link>

                        )}

                    </div>

                </div>

            </div>
        </nav>
    );
}
