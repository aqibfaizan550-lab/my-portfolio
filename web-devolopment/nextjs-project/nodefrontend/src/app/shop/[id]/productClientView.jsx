'use client';

import { useState } from 'react';
import Link from 'next/link';
import API from '../../../../utils/axios'; // Aapka axios instance

export default function ProductClientView({ product, productId }) {
    const [quantity, setQuantity] = useState(1);
    const [adding, setAdding] = useState(false);
    const [successMsg, setSuccessMsg] = useState('');

    const decreaseQty = () => {
        if (quantity > 1) setQuantity(quantity - 1);
    };

    const increaseQty = () => {
        setQuantity(quantity + 1);
    };

const handleAddToCart = async () => {
        try {
            setAdding(true);
            setSuccessMsg('');

            const response = await API.post('/cart', {
                productId: product._id || productId,
                quantity: quantity
            });

            if (response.data.success) {
                setSuccessMsg('Product kamiyabi se cart mein add ho gaya! 🛒');
            }
        } catch (error) {
            console.error('Add to cart error:', error);
            
            // Sirf tab alert karein jab sach mein 401 (Unauthorized) ho
            if (error.response && error.response.status === 401) {
                alert('Session expire ho gaya hai, dobara login karein!');
                window.location.href = '/login';
            } else {
                // Backend se jo message aaye woh dikhayein, warna generic error
                const errorMsg = error.response?.data?.message || 'Product add karne mein masla hua!';
                setSuccessMsg(errorMsg);
            }
        } finally {
            setAdding(false);
        }
    };
    
    return (
        <div className="space-y-6">
            {/* Success Alert Banner */}
            {successMsg && (
                <div className="bg-emerald-50 border border-emerald-200 p-4 rounded-2xl text-emerald-800 font-medium text-sm flex justify-between items-center shadow-sm">
                    <span>{successMsg}</span>
                    <Link href="/cart" className="bg-emerald-600 text-white text-xs font-bold px-4 py-2 rounded-xl hover:bg-emerald-700 transition">
                        View Cart ➔
                    </Link>
                </div>
            )}

            <div className="bg-white rounded-3xl shadow-sm border border-gray-200 p-6 md:p-12 grid grid-cols-1 md:grid-cols-2 gap-10 items-start">
                
                {/* Left: Product Image Box */}
                <div className="bg-gray-50 rounded-2xl border border-gray-100 h-96 flex items-center justify-center text-gray-400 font-medium text-lg shadow-inner">
                    📦 Product Image Preview
                </div>

                {/* Right: Product Info & Actions */}
                <div className="space-y-6">
                    <div>
                        <span className="bg-blue-100 text-blue-700 text-xs font-bold uppercase tracking-widest py-1 px-3 rounded-full">
                            {product.category?.name || 'In Stock'}
                        </span>
                        <h1 className="text-3xl md:text-4xl font-extrabold text-gray-900 mt-3 mb-2">
                            {product.title}
                        </h1>
                        <div className="text-3xl font-extrabold text-blue-600">
                            ${product.price}
                        </div>
                    </div>

                    <p className="text-gray-600 text-sm leading-relaxed border-t border-b border-gray-100 py-4">
                        {product.description || 'Yeh aik behtareen product hai jo aap ki zarooriat ko poora karta hai.'}
                    </p>

                    <div className="space-y-4 pt-2">
                        {/* Quantity Selector */}
                        <div className="flex items-center gap-4">
                            <span className="text-xs font-bold uppercase text-gray-700">Quantity:</span>
                            <div className="flex items-center border border-gray-200 rounded-xl overflow-hidden bg-gray-50">
                                <button onClick={decreaseQty} className="px-4 py-2 hover:bg-gray-200 transition font-bold text-gray-600">-</button>
                                <span className="px-4 py-2 text-sm font-bold text-gray-800">{quantity}</span>
                                <button onClick={increaseQty} className="px-4 py-2 hover:bg-gray-200 transition font-bold text-gray-600">+</button>
                            </div>
                        </div>

                        {/* Dynamic Buttons */}
                        <div className="flex gap-4 pt-4">
                            <button 
                                onClick={handleAddToCart}
                                disabled={adding}
                                className="flex-1 bg-gray-900 hover:bg-blue-600 text-white font-bold py-4 rounded-xl shadow-lg transition duration-200 text-sm disabled:opacity-50"
                            >
                                {adding ? 'Adding...' : 'Add to Cart 🛒'}
                            </button>
                            <Link 
                                href="/cart"
                                className="flex-1 text-center bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 rounded-xl shadow-lg shadow-blue-500/25 transition duration-200 text-sm"
                            >
                                Buy Now ⚡
                            </Link>
                        </div>
                    </div>

                    {/* Trust Badges */}
                    <div className="grid grid-cols-2 gap-4 pt-6 border-t border-gray-100 text-xs text-gray-500">
                        <div className="flex items-center gap-2">
                            <span className="text-lg">🚚</span> Fast Delivery Available
                        </div>
                        <div className="flex items-center gap-2">
                            <span className="text-lg">🛡️</span> 100% Secure Checkout
                        </div>
                    </div>
                </div>

            </div>
        </div>
    );
}