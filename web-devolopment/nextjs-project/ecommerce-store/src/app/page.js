"use client";

import Link from "next/link";
import { useEffect, useState } from "react";

const categories = [
    { name: "Electronics", icon: "💻", color: "bg-blue-50" },
    { name: "Clothing", icon: "👕", color: "bg-pink-50" },
    { name: "Home", icon: "🏠", color: "bg-amber-50" },
    { name: "Accessories", icon: "🎒", color: "bg-purple-50" },
];

export default function HomePage() {
    const [products, setProducts] = useState([]);
    const [loading, setLoading] = useState(true);
    const [error, setError] = useState("");

    useEffect(() => {
        async function getProducts() {
            try {
                const response = await fetch("/api/product");
                const result = await response.json();

                if (!response.ok || result.success === false) {
                    throw new Error("Products load nahi ho sake.");
                }

                setProducts(result.products || []);
            } catch (error) {
                setError(error.message || "Kuch masla ho gaya.");
            } finally {
                setLoading(false);
            }
        }

        getProducts();
    }, []);

    const formatPrice = (price) =>
        new Intl.NumberFormat("en-PK", {
            style: "currency",
            currency: "PKR",
            maximumFractionDigits: 0,
        }).format(price || 0);

    return (
        <div className="min-h-screen bg-gray-50">
            <section className="overflow-hidden bg-gradient-to-r from-indigo-700 via-indigo-600 to-violet-600 text-white">
                <div className="mx-auto grid max-w-7xl items-center gap-10 px-4 py-16 sm:px-6 md:grid-cols-2 md:py-24 lg:px-8">
                    <div>
                        <span className="inline-block rounded-full bg-white/15 px-4 py-2 text-sm font-medium">
                            Welcome to A-Store
                        </span>

                        <h1 className="mt-6 text-4xl font-extrabold leading-tight sm:text-5xl lg:text-6xl">
                            Everything You Need,
                            <span className="block text-yellow-300">
                                All in One Place.
                            </span>
                        </h1>

                        <p className="mt-5 max-w-lg text-base leading-7 text-indigo-100 sm:text-lg">
                            Discover everyday essentials, explore new products,
                            and find something you love at A-Store.
                        </p>

                        <div className="mt-8 flex flex-wrap gap-4">
                            <Link
                                href="/shop"
                                className="rounded-xl bg-white px-6 py-3 font-bold text-indigo-700 shadow-lg transition hover:-translate-y-1 hover:bg-yellow-300"
                            >
                                Shop Now →
                            </Link>

                            <Link
                                href="#categories"
                                className="rounded-xl border border-white/50 px-6 py-3 font-semibold text-white transition hover:bg-white/10"
                            >
                                Explore Categories
                            </Link>
                        </div>
                    </div>

                    <div className="relative mx-auto w-full max-w-md">
                        <div className="absolute inset-0 rounded-full bg-white/10 blur-3xl" />

                        <div className="relative rounded-3xl border border-white/20 bg-white/10 p-8 shadow-2xl backdrop-blur-sm sm:p-10">
                            <div className="text-center text-8xl sm:text-9xl">
                                🛍️
                            </div>

                            <h2 className="mt-6 text-center text-2xl font-bold">
                                Your Shopping Starts Here
                            </h2>

                            <p className="mt-3 text-center text-sm leading-6 text-indigo-100">
                                Explore our collection and discover products
                                for your everyday needs.
                            </p>

                            <div className="mt-6 flex justify-center gap-3 text-3xl">
                                <span>💻</span>
                                <span>👕</span>
                                <span>🏠</span>
                                <span>🎧</span>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section className="border-b border-gray-200 bg-white">
                <div className="mx-auto grid max-w-7xl grid-cols-1 gap-6 px-4 py-6 sm:grid-cols-3 sm:px-6 lg:px-8">
                    <div className="flex items-center gap-3">
                        <span className="text-3xl">🚚</span>
                        <div>
                            <h3 className="font-bold text-gray-900">
                                Easy Shopping
                            </h3>
                            <p className="text-sm text-gray-500">
                                Browse products with ease
                            </p>
                        </div>
                    </div>

                    <div className="flex items-center gap-3">
                        <span className="text-3xl">🔒</span>
                        <div>
                            <h3 className="font-bold text-gray-900">
                                Secure Account
                            </h3>
                            <p className="text-sm text-gray-500">
                                Account-based shopping
                            </p>
                        </div>
                    </div>

                    <div className="flex items-center gap-3">
                        <span className="text-3xl">💳</span>
                        <div>
                            <h3 className="font-bold text-gray-900">
                                Convenient Payments
                            </h3>
                            <p className="text-sm text-gray-500">
                                Payment options coming soon
                            </p>
                        </div>
                    </div>
                </div>
            </section>

            <section
                id="categories"
                className="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8"
            >
                <div className="mb-8 flex items-end justify-between gap-4">
                    <div>
                        <p className="text-sm font-bold uppercase tracking-widest text-indigo-600">
                            Browse Collection
                        </p>
                        <h2 className="mt-2 text-3xl font-extrabold text-gray-900">
                            Shop by Category
                        </h2>
                        <p className="mt-2 text-gray-500">
                            Find the products you are looking for.
                        </p>
                    </div>

                    <Link
                        href="/shop"
                        className="hidden font-semibold text-indigo-600 hover:text-indigo-800 sm:block"
                    >
                        View All →
                    </Link>
                </div>

                <div className="grid grid-cols-2 gap-4 md:grid-cols-4">
                    {categories.map((category) => (
                        <Link
                            key={category.name}
                            href={`/shop?category=${encodeURIComponent(category.name)}`}
                            className={`${category.color} group rounded-2xl border border-transparent p-6 text-center transition hover:-translate-y-1 hover:border-indigo-200 hover:shadow-lg sm:p-8`}
                        >
                            <div className="text-5xl transition group-hover:scale-110">
                                {category.icon}
                            </div>
                            <h3 className="mt-4 font-bold text-gray-900">
                                {category.name}
                            </h3>
                            <p className="mt-1 text-sm text-gray-500">
                                Explore products →
                            </p>
                        </Link>
                    ))}
                </div>
            </section>

            <section className="bg-white py-16">
                <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <div className="mb-8 flex items-end justify-between gap-4">
                        <div>
                            <p className="text-sm font-bold uppercase tracking-widest text-indigo-600">
                                Handpicked for You
                            </p>
                            <h2 className="mt-2 text-3xl font-extrabold text-gray-900">
                                Featured Products
                            </h2>
                            <p className="mt-2 text-gray-500">
                                Discover products from our collection.
                            </p>
                        </div>

                        <Link
                            href="/shop"
                            className="shrink-0 font-semibold text-indigo-600 hover:text-indigo-800"
                        >
                            View All →
                        </Link>
                    </div>

                    {loading && (
                        <div className="grid grid-cols-2 gap-5 md:grid-cols-3 lg:grid-cols-4">
                            {[1, 2, 3, 4].map((item) => (
                                <div
                                    key={item}
                                    className="animate-pulse rounded-2xl border border-gray-200 p-4"
                                >
                                    <div className="h-40 rounded-xl bg-gray-200" />
                                    <div className="mt-4 h-4 rounded bg-gray-200" />
                                    <div className="mt-3 h-4 w-1/2 rounded bg-gray-200" />
                                </div>
                            ))}
                        </div>
                    )}

                    {!loading && error && (
                        <div className="rounded-2xl border border-red-200 bg-red-50 p-6 text-center">
                            <p className="font-semibold text-red-700">
                                {error}
                            </p>
                            <button
                                onClick={() => window.location.reload()}
                                className="mt-4 rounded-lg bg-red-600 px-5 py-2 font-semibold text-white hover:bg-red-700"
                            >
                                Try Again
                            </button>
                        </div>
                    )}

                    {!loading && !error && products.length === 0 && (
                        <div className="rounded-2xl border border-gray-200 bg-gray-50 px-5 py-12 text-center">
                            <p className="text-4xl">📦</p>
                            <h3 className="mt-4 text-xl font-bold text-gray-900">
                                No Products Found
                            </h3>
                            <p className="mt-2 text-gray-500">
                                Products yahan API se aayenge jab database mein
                                available hon.
                            </p>
                            <Link
                                href="/shop"
                                className="mt-5 inline-block rounded-lg bg-indigo-600 px-5 py-3 font-semibold text-white hover:bg-indigo-700"
                            >
                                Visit Shop
                            </Link>
                        </div>
                    )}

                    {!loading && !error && products.length > 0 && (
                        <div className="grid grid-cols-2 gap-5 md:grid-cols-3 lg:grid-cols-4">
                            {products.slice(0, 8).map((product) => {
                                const image =
                                    product.image ||
                                    product.imageUrl ||
                                    (Array.isArray(product.images)
                                        ? product.images[0]
                                        : "");

                                return (
                                    <article
                                        key={product._id}
                                        className="group overflow-hidden rounded-2xl border border-gray-200 bg-white transition duration-300 hover:-translate-y-1 hover:shadow-xl"
                                    >
                                        <Link href="/shop" className="block">
                                            <div className="flex h-40 items-center justify-center overflow-hidden bg-gray-100 sm:h-52">
                                                {image ? (
                                                    <img
                                                        src={image}
                                                        alt={product.name || "Product"}
                                                        className="h-full w-full object-cover transition duration-500 group-hover:scale-105"
                                                    />
                                                ) : (
                                                    <span className="text-6xl">
                                                        🛍️
                                                    </span>
                                                )}
                                            </div>

                                            <div className="p-4">
                                                <p className="text-xs font-semibold uppercase tracking-wide text-indigo-600">
                                                    {product.category || "General"}
                                                </p>

                                                <h3 className="mt-2 line-clamp-2 min-h-12 font-bold text-gray-900">
                                                    {product.name || "Product"}
                                                </h3>

                                                <p className="mt-3 text-lg font-extrabold text-indigo-700">
                                                    {formatPrice(product.price)}
                                                </p>

                                                <span className="mt-4 block rounded-lg bg-gray-100 px-4 py-2 text-center text-sm font-semibold text-gray-800 transition group-hover:bg-indigo-600 group-hover:text-white">
                                                    Explore Shop →
                                                </span>
                                            </div>
                                        </Link>
                                    </article>
                                );
                            })}
                        </div>
                    )}
                </div>
            </section>

            <section className="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
                <div className="overflow-hidden rounded-3xl bg-gradient-to-r from-gray-900 to-indigo-950 px-6 py-12 text-center text-white sm:px-12">
                    <p className="text-sm font-bold uppercase tracking-widest text-indigo-300">
                        Find Your Next Favourite
                    </p>
                    <h2 className="mt-3 text-3xl font-extrabold sm:text-4xl">
                        Ready to Start Shopping?
                    </h2>
                    <p className="mx-auto mt-4 max-w-xl text-gray-300">
                        Explore our collection and find something useful for
                        your everyday life.
                    </p>
                    <Link
                        href="/shop"
                        className="mt-7 inline-block rounded-xl bg-white px-7 py-3 font-bold text-indigo-700 transition hover:bg-yellow-300"
                    >
                        Explore All Products →
                    </Link>``
                </div>
            </section>
        </div>
    );
}