
"use client";

import WishlistButton from "@/app/WishListButton";
import Link from "next/link";
import { useParams } from "next/navigation";
import { useEffect, useState } from "react";

export default function ProductDetailsPage() {
    const { id } = useParams();

    const [product, setProduct] = useState(null);
    const [quantity, setQuantity] = useState(1);
    const [loading, setLoading] = useState(true);
    const [error, setError] = useState("");
    const [added, setAdded] = useState(false);

    useEffect(() => {
        async function getProduct() {
            try {
                setLoading(true);
                setError("");

                const response = await fetch(`/api/product/${id}`);
                const result = await response.json();

                if (!response.ok || !result.success) {
                    throw new Error(
                        result.message || "Product nahi mila."
                    );
                }

                setProduct(result.product);
            } catch (err) {
                setError(err.message || "Product load nahi ho saka.");
            } finally {
                setLoading(false);
            }
        }

        if (id) {
            getProduct();
        }
    }, [id]);

    function formatPrice(price) {
        return new Intl.NumberFormat("en-PK", {
            style: "currency",
            currency: "PKR",
            maximumFractionDigits: 0,
        }).format(price);
    }

    function addToCart() {
        const savedCart = JSON.parse(
            localStorage.getItem("astore_cart") || "[]"
        );

        const existingProduct = savedCart.find(
            (item) => item.id === product._id
        );

        let updatedCart;

        if (existingProduct) {
            updatedCart = savedCart.map((item) =>
                item.id === product._id
                    ? { ...item, quantity: item.quantity + quantity }
                    : item
            );
        } else {
            updatedCart = [
                ...savedCart,
                {
                    id: product._id,
                    name: product.name,
                    price: product.price,
                    category: product.category,
                    quantity,
                },
            ];
        }

        localStorage.setItem(
            "astore_cart",
            JSON.stringify(updatedCart)
        );

        setAdded(true);
    }

    if (loading) {
        return (
            <div className="flex min-h-96 items-center justify-center">
                <p className="animate-pulse text-lg font-semibold text-indigo-600">
                    Loading product...
                </p>
            </div>
        );
    }

    if (error || !product) {
        return (
            <div className="flex min-h-96 flex-col items-center justify-center px-4 text-center">
                <h1 className="text-3xl font-bold text-gray-900">
                    Product Not Found
                </h1>

                <p className="mt-3 text-gray-500">
                    {error || "Product available nahi hai."}
                </p>

                <Link
                    href="/shop"
                    className="mt-6 rounded-xl bg-indigo-600 px-6 py-3 font-semibold text-white hover:bg-indigo-700"
                >
                    Back to Shop
                </Link>
            </div>
        );
    }

    return (
        <main className="min-h-screen bg-gray-50 px-4 py-10 sm:px-6 lg:px-8">
            <div className="mx-auto max-w-7xl">
                <nav className="mb-8 text-sm text-gray-500">
                    <Link href="/" className="hover:text-indigo-600">
                        Home
                    </Link>
                    {" / "}
                    <Link href="/shop" className="hover:text-indigo-600">
                        Shop
                    </Link>
                    {" / "}
                    <span className="font-medium text-gray-900">
                        {product.name}
                    </span>
                </nav>

                <div className="grid gap-10 rounded-3xl border border-gray-200 bg-white p-5 shadow-sm sm:p-8 lg:grid-cols-2 lg:gap-14">
                    <div className="flex min-h-80 items-center justify-center rounded-2xl bg-gradient-to-br from-indigo-50 to-gray-100 sm:min-h-[450px]">
                        <span className="text-9xl">🛍️</span>
                    </div>

                    <div className="flex flex-col justify-center">
                        <p className="text-sm font-bold uppercase tracking-widest text-indigo-600">
                            {product.category}
                        </p>

                        <h1 className="mt-3 break-words text-3xl font-extrabold text-gray-900 sm:text-4xl">
                            {product.name}
                        </h1>

                        <p className="mt-5 text-3xl font-extrabold text-indigo-700">
                            {formatPrice(product.price)}
                        </p>

                        <div className="my-7 border-t border-gray-200" />

                        <div className="grid grid-cols-2 gap-4">
                            <div className="rounded-xl bg-gray-50 p-4">
                                <p className="text-sm text-gray-500">
                                    Category
                                </p>
                                <p className="mt-1 font-semibold text-gray-900">
                                    {product.category}
                                </p>
                            </div>

                            <div className="rounded-xl bg-gray-50 p-4">
                                <p className="text-sm text-gray-500">
                                    Product Price
                                </p>
                                <p className="mt-1 font-semibold text-gray-900">
                                    {formatPrice(product.price)}
                                </p>

                                <WishlistButton product={product} />
                            </div>
                        </div>

                        <div className="mt-8">
                            <label
                                htmlFor="quantity"
                                className="mb-2 block text-sm font-semibold text-gray-700"
                            >
                                Quantity
                            </label>

                            <div className="flex w-fit items-center overflow-hidden rounded-xl border border-gray-300">
                                <button
                                    type="button"
                                    disabled={quantity <= 1}
                                    onClick={() =>
                                        setQuantity((q) => Math.max(1, q - 1))
                                    }
                                    className="px-5 py-3 text-lg hover:bg-gray-100 disabled:opacity-40"
                                >
                                    −
                                </button>

                                <span
                                    id="quantity"
                                    className="min-w-14 text-center font-semibold"
                                >
                                    {quantity}
                                </span>

                                <button
                                    type="button"
                                    onClick={() =>
                                        setQuantity((q) => q + 1)
                                    }
                                    className="px-5 py-3 text-lg hover:bg-gray-100"
                                >
                                    +
                                </button>
                            </div>
                        </div>

                        <button
                            type="button"
                            onClick={addToCart}
                            className="mt-7 w-full rounded-xl bg-indigo-600 px-6 py-4 font-bold text-white shadow-lg transition hover:bg-indigo-700"
                        >
                            Add to Cart
                        </button>

                        {added && (
                            <p className="mt-4 rounded-xl bg-green-50 p-3 text-center font-medium text-green-700">
                                Product cart mein add ho gaya!
                            </p>
                        )}

                        <p className="mt-4 text-center text-xs text-gray-500">
                            Secure shopping experience at A-Store
                        </p>
                    </div>
                </div>
            </div>
        </main>
    );
}
