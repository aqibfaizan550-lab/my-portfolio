
"use client";

import Link from "next/link";
import { useEffect, useState } from "react";

export default function CartPage() {
    const [cart, setCart] = useState([]);
    const [loaded, setLoaded] = useState(false);

    useEffect(() => {
        const savedCart = JSON.parse(
            localStorage.getItem("astore_cart") || "[]"
        );

        setCart(savedCart);
        setLoaded(true);
    }, []);

    useEffect(() => {
        if (loaded) {
            localStorage.setItem("astore_cart", JSON.stringify(cart));
        }
    }, [cart, loaded]);

    function updateQuantity(id, quantity) {
        if (quantity < 1) return;

        setCart((currentCart) =>
            currentCart.map((item) =>
                item.id === id ? { ...item, quantity } : item
            )
        );
    }

    function removeProduct(id) {
        setCart((currentCart) =>
            currentCart.filter((item) => item.id !== id)
        );
    }

    function formatPrice(price) {
        return new Intl.NumberFormat("en-PK", {
            style: "currency",
            currency: "PKR",
            maximumFractionDigits: 0,
        }).format(Number(price) || 0);
    }

    const subtotal = cart.reduce(
        (total, item) =>
            total + Number(item.price) * Number(item.quantity),
        0
    );

    if (!loaded) {
        return (
            <div className="flex min-h-96 items-center justify-center">
                <p className="animate-pulse font-semibold text-indigo-600">
                    Loading cart...
                </p>
            </div>
        );
    }

    return (
        <main className="min-h-screen bg-gray-50 px-4 py-10 sm:px-6 lg:px-8">
            <div className="mx-auto max-w-7xl">
                <div className="mb-8">
                    <p className="text-sm font-bold uppercase tracking-widest text-indigo-600">
                        A-Store Shopping
                    </p>

                    <h1 className="mt-2 text-3xl font-extrabold text-gray-900 sm:text-4xl">
                        Your Shopping Cart
                    </h1>

                    <p className="mt-2 text-gray-500">
                        Review your products before checkout.
                    </p>
                </div>

                {cart.length === 0 ? (
                    <div className="rounded-3xl border border-gray-200 bg-white px-6 py-16 text-center shadow-sm">
                        <div className="text-7xl">🛒</div>

                        <h2 className="mt-5 text-2xl font-bold text-gray-900">
                            Your cart is empty
                        </h2>

                        <p className="mt-3 text-gray-500">
                            Shop se apne pasand ke products add karo.
                        </p>

                        <Link
                            href="/shop"
                            className="mt-7 inline-block rounded-xl bg-indigo-600 px-7 py-3 font-semibold text-white transition hover:bg-indigo-700"
                        >
                            Continue Shopping
                        </Link>
                    </div>
                ) : (
                    <div className="grid items-start gap-8 lg:grid-cols-3">
                        <section className="space-y-4 lg:col-span-2">
                            {cart.map((item) => (
                                <article
                                    key={item.id}
                                    className="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm sm:p-6"
                                >
                                    <div className="flex flex-col gap-5 sm:flex-row sm:items-center">
                                        <div className="flex h-28 w-full shrink-0 items-center justify-center rounded-xl bg-indigo-50 text-5xl sm:w-28">
                                            🛍️
                                        </div>

                                        <div className="min-w-0 flex-1">
                                            <p className="text-sm font-semibold text-indigo-600">
                                                {item.category}
                                            </p>

                                            <h2 className="mt-1 break-words text-lg font-bold text-gray-900">
                                                {item.name}
                                            </h2>

                                            <p className="mt-2 font-semibold text-gray-700">
                                                {formatPrice(item.price)}
                                            </p>

                                            <button
                                                type="button"
                                                onClick={() =>
                                                    removeProduct(item.id)
                                                }
                                                className="mt-3 text-sm font-semibold text-red-600 hover:text-red-700"
                                            >
                                                Remove
                                            </button>
                                        </div>

                                        <div className="flex items-center justify-between gap-4 sm:flex-col sm:items-end">
                                            <div className="flex items-center overflow-hidden rounded-xl border border-gray-300">
                                                <button
                                                    type="button"
                                                    onClick={() =>
                                                        updateQuantity(
                                                            item.id,
                                                            item.quantity - 1
                                                        )
                                                    }
                                                    disabled={item.quantity <= 1}
                                                    className="px-3 py-2 hover:bg-gray-100 disabled:opacity-40"
                                                >
                                                    −
                                                </button>

                                                <span className="min-w-10 text-center font-semibold">
                                                    {item.quantity}
                                                </span>

                                                <button
                                                    type="button"
                                                    onClick={() =>
                                                        updateQuantity(
                                                            item.id,
                                                            item.quantity + 1
                                                        )
                                                    }
                                                    className="px-3 py-2 hover:bg-gray-100"
                                                >
                                                    +
                                                </button>
                                            </div>

                                            <p className="font-bold text-gray-900">
                                                {formatPrice(
                                                    Number(item.price) *
                                                        Number(item.quantity)
                                                )}
                                            </p>
                                        </div>
                                    </div>
                                </article>
                            ))}
                        </section>

                        <aside className="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm lg:sticky lg:top-6">
                            <h2 className="text-xl font-bold text-gray-900">
                                Order Summary
                            </h2>

                            <div className="mt-6 flex justify-between gap-4 text-gray-600">
                                <span>Subtotal</span>
                                <span className="font-semibold text-gray-900">
                                    {formatPrice(subtotal)}
                                </span>
                            </div>

                            <div className="mt-4 flex justify-between gap-4 text-gray-600">
                                <span>Shipping</span>
                                <span className="font-semibold text-green-600">
                                    Calculated at checkout
                                </span>
                            </div>

                            <div className="my-6 border-t border-gray-200" />

                            <div className="flex justify-between gap-4 text-lg font-extrabold text-gray-900">
                                <span>Total</span>
                                <span>{formatPrice(subtotal)}</span>
                            </div>

                            <Link
                                href="/shop"
                                className="mt-6 block w-full rounded-xl border border-gray-300 px-5 py-3 text-center font-semibold text-gray-700 transition hover:bg-gray-50"
                            >
                                Continue Shopping
                            </Link>

                            <a
                                href="/checkout"
                                className="mt-3 items-center w-full rounded-xl bg-indigo-600 px-5 py-3 font-bold text-white shadow-md transition hover:bg-indigo-700"
                            >
                                Proceed to Checkout
                            </a>

                            <p className="mt-4 text-center text-xs text-gray-500">
                                Secure shopping at A-Store
                            </p>
                        </aside>
                    </div>
                )}
            </div>
        </main>
    );
}
