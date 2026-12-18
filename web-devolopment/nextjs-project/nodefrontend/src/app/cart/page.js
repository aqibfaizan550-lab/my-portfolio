'use client';
import { useState, useEffect } from 'react';
import Link from 'next/link';
import API from '../../../utils/axios';

export default function CartPage() {
    const [cart, setCart] = useState(null);
    const [loading, setLoading] = useState(true);
    const [updatingId, setUpdatingId] = useState(null);

    // Fetch Cart Data from Backend API
    const fetchCart = async () => {
        try {
            setLoading(true);
            const res = await API.get('/cart');
            setCart(res.data.data || res.data.cart || res.data);
        } catch (error) {
            console.error('Cart fetch error:', error);
        } finally {
            setLoading(false);
        }
    };

    useEffect(() => {
        fetchCart();
    }, []);

    // Increase Quantity Handler
    const increaseQty = async (itemId, currentQty) => {
        try {
            setUpdatingId(itemId);
            const res = await API.put('/cart', { productId: itemId, quantity: currentQty + 1 });
            const updatedCart = res.data?.data || res.data?.cart || res.data;
            if (updatedCart) {
                setCart(updatedCart);
            } else {
                await fetchCart();
            }
        } catch (error) {
            console.error('Increase quantity error:', error);
        } finally {
            setUpdatingId(null);
        }
    };

    // Decrease Quantity Handler
    const decreaseQty = async (itemId, currentQty) => {
        if (currentQty <= 1) return;
        try {
            setUpdatingId(itemId);
            const res = await API.put('/cart', { productId: itemId, quantity: currentQty - 1 });
            const updatedCart = res.data?.data || res.data?.cart || res.data;
            if (updatedCart) {
                setCart(updatedCart);
            } else {
                await fetchCart();
            }
        } catch (error) {
            console.error('Decrease quantity error:', error);
        } finally {
            setUpdatingId(null);
        }
    };

    // Remove Item Handler 
    const handleRemoveItem = async (cartItemId, productId) => {
        try {
            // Yahan item._id ya productId bhej rahe hain taake jo backend expect kare match ho jaye
            const targetId = cartItemId || productId;
            setUpdatingId(targetId);
            
            await API.delete(`/cart/${targetId}`);
            await fetchCart();
        } catch (error) {
            console.error('Remove item error:', error);
        } finally {
            setUpdatingId(null);
        }
    };

    if (loading) {
        return (
            <div className="min-h-screen bg-gray-100 flex items-center justify-center">
                <p className="text-gray-500 text-lg font-medium">Cart load ho raha hai...</p>
            </div>
        );
    }

    const items = cart?.items || [];
    const subtotal = items.reduce((acc, item) => acc + (item.product?.price || item.price || 0) * item.quantity, 0);
    const shipping = items.length > 0 ? 5.00 : 0;
    const total = subtotal + shipping;

    if (items.length === 0) {
        return (
            <div className="min-h-screen bg-gray-100 flex items-center justify-center px-4">
                <div className="bg-white p-10 rounded-3xl shadow-sm border border-gray-200 text-center space-y-4 max-w-md">
                    <h2 className="text-2xl font-bold text-gray-900">Aapka Cart Khaali Hai 🛒</h2>
                    <p className="text-gray-500 text-sm">Abhi tak aapne koi product cart mein add nahi kiya.</p>
                    <Link href="/shop" className="inline-block bg-blue-600 text-white text-xs font-bold px-6 py-3 rounded-xl hover:bg-blue-700 transition">
                        Shop Par Jayein ➔
                    </Link>
                </div>
            </div>
        );
    }

    return (
        <div className="min-h-screen bg-gray-100 py-12 px-4 md:px-8">
            <div className="max-w-6xl mx-auto space-y-8">
                
                {/* Header */}
                <div className="flex justify-between items-center bg-white p-6 rounded-3xl shadow-sm border border-gray-200">
                    <div>
                        <h1 className="text-3xl font-extrabold text-gray-900">Shopping Cart 🛒</h1>
                        <p className="text-gray-500 text-sm mt-1">Aapke selected items aur total summary.</p>
                    </div>
                    <Link href="/shop" className="bg-blue-50 text-blue-600 hover:bg-blue-100 font-bold px-5 py-2.5 rounded-xl text-xs transition">
                        Continue Shopping ➔
                    </Link>
                </div>

                {/* Cart Grid Layout */}
                <div className="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
                    
                    {/* Left: Cart Items List */}
                    <div className="lg:col-span-2 space-y-4">
                        {items.map((item) => {
                            const prod = typeof item.product === 'object' && item.product !== null ? item.product : {};
                            const realProductId = prod._id || item.product;
                            const uniqueKey = item._id || realProductId;
                            
                            const isUpdating = updatingId === realProductId || updatingId === item._id;

                            return (
                                <div key={uniqueKey} className={`bg-white p-6 rounded-3xl shadow-sm border border-gray-200 flex flex-col sm:flex-row justify-between items-center gap-6 transition ${isUpdating ? 'opacity-50 pointer-events-none' : ''}`}>
                                    <div className="flex items-center gap-4 w-full sm:w-auto">
                                        <div className="w-20 h-20 bg-gray-100 rounded-2xl flex items-center justify-center text-gray-400 font-bold shrink-0">
                                            📦
                                        </div>
                                        <div>
                                            <h3 className="font-bold text-gray-900 text-base">{prod.title || 'Product Title'}</h3>
                                            <p className="text-blue-600 font-extrabold text-sm mt-1">${prod.price || item.price || 0}</p>
                                        </div>
                                    </div>

                                    <div className="flex items-center justify-between w-full sm:w-auto gap-6">
                                        {/* Quantity Controls */}
                                        <div className="flex items-center border border-gray-200 rounded-xl overflow-hidden bg-gray-50">
                                            <button 
                                                onClick={() => decreaseQty(realProductId, item.quantity)}
                                                disabled={item.quantity <= 1 || isUpdating}
                                                className="px-3 py-1.5 hover:bg-gray-200 transition font-bold text-gray-600 disabled:opacity-40"
                                            >-</button>
                                            <span className="px-4 py-1.5 text-sm font-bold text-gray-800">{item.quantity}</span>
                                            <button 
                                                onClick={() => increaseQty(realProductId, item.quantity)}
                                                disabled={isUpdating}
                                                className="px-3 py-1.5 hover:bg-gray-200 transition font-bold text-gray-600 disabled:opacity-40"
                                            >+</button>
                                        </div>

                                        {/* Delete Button */}
                                        <button 
                                            onClick={() => handleRemoveItem(item._id, realProductId)}
                                            disabled={isUpdating}
                                            className="text-red-500 hover:text-red-700 font-bold text-sm bg-red-50 hover:bg-red-100 p-2.5 rounded-xl transition"
                                        >
                                            🗑️
                                        </button>
                                    </div>
                                </div>
                            );
                        })}
                    </div>

                    {/* Right: Order Summary Sidebar */}
                    <div className="bg-white p-6 rounded-3xl shadow-sm border border-gray-200 space-y-6">
                        <h2 className="text-xl font-bold text-gray-900 border-b pb-4">Order Summary</h2>
                        
                        <div className="space-y-3 text-sm">
                            <div className="flex justify-between text-gray-600">
                                <span>Subtotal</span>
                                <span className="font-bold text-gray-900">${subtotal.toFixed(2)}</span>
                            </div>
                            <div className="flex justify-between text-gray-600">
                                <span>Estimated Shipping</span>
                                <span className="font-bold text-gray-900">${shipping.toFixed(2)}</span>
                            </div>
                            <div className="flex justify-between text-base font-extrabold text-gray-900 border-t pt-3">
                                <span>Total Amount</span>
                                <span className="text-blue-600">${total.toFixed(2)}</span>
                            </div>
                        </div>

                        <Link 
                            href="/checkout" 
                            className="block text-center bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 rounded-xl shadow-lg shadow-blue-500/25 transition duration-200 text-sm"
                        >
                            Proceed to Checkout ⚡
                        </Link>
                    </div>

                </div>

            </div>
        </div>
    );
}