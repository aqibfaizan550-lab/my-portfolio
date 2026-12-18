
"use client";

import { useEffect, useState } from "react";
import Link from "next/link";

const demoProducts = [
  { id: 1, name: "Wireless Headphones", price: 2500, category: "Electronics", image: "🎧" },
  { id: 2, name: "Smart Watch", price: 4500, category: "Electronics", image: "⌚" },
  { id: 3, name: "Running Shoes", price: 3500, category: "Clothing", image: "👟" },
];

export default function WishlistPage() {
  const [wishlist, setWishlist] = useState([]);
  const [loaded, setLoaded] = useState(false);
  const [message, setMessage] = useState("");

  useEffect(() => {
    const savedWishlist = localStorage.getItem("astore_wishlist");

    if (savedWishlist !== null) {
      try {
        setWishlist(JSON.parse(savedWishlist));
      } catch {
        setWishlist([]);
      }
    } else {
      setWishlist(demoProducts);
    }

    setLoaded(true);
  }, []);

  useEffect(() => {
    if (loaded) {
      localStorage.setItem(
        "astore_wishlist",
        JSON.stringify(wishlist)
      );
    }
  }, [wishlist, loaded]);

  function removeProduct(id) {
    setWishlist((previousWishlist) =>
      previousWishlist.filter((product) => product.id !== id)
    );

    setMessage("Product removed from wishlist.");
  }

  function addToCart(product) {
    const savedCart = localStorage.getItem("astore_cart");
    let cart = [];

    try {
      cart = savedCart ? JSON.parse(savedCart) : [];
    } catch {
      setMessage("Cart data could not be loaded.");
      return;
    }

    if (!Array.isArray(cart)) {
      setMessage("Cart data is invalid.");
      return;
    }

    const existingProduct = cart.find(
      (item) => String(item.id) === String(product.id)
    );

    if (existingProduct) {
      cart = cart.map((item) =>
        String(item.id) === String(product.id)
          ? { ...item, quantity: Number(item.quantity || 1) + 1 }
          : item
      );
    } else {
      cart.push({
        id: product.id,
        name: product.name,
        price: product.price,
        category: product.category,
        quantity: 1,
      });
    }

    localStorage.setItem("astore_cart", JSON.stringify(cart));
    setMessage(`${product.name} added to cart.`);
  }

  if (!loaded) {
    return <p className="p-10 text-center">Loading wishlist...</p>;
  }

  return (
    <div className="min-h-screen bg-gray-50 px-4 py-10">
      <div className="mx-auto max-w-6xl">
        <h1 className="text-3xl font-bold text-gray-900">
          My Wishlist ❤️
        </h1>

        <p className="mb-6 mt-2 text-gray-500">
          {wishlist.length} products in your wishlist
        </p>

        {message && (
          <p className="mb-5 rounded-lg bg-blue-50 p-3 text-blue-700">
            {message}
          </p>
        )}

        {wishlist.length === 0 ? (
          <div className="rounded-xl bg-white p-10 text-center shadow-sm">
            <p className="text-xl font-semibold">
              Your wishlist is empty ❤️
            </p>

            <Link
              href="/"
              className="mt-5 inline-block rounded-lg bg-blue-600 px-6 py-3 text-white hover:bg-blue-700"
            >
              Continue Shopping
            </Link>
          </div>
        ) : (
          <div className="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
            {wishlist.map((product) => (
              <div
                key={product.id}
                className="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-lg"
              >
                <div className="flex h-48 items-center justify-center bg-gray-100 text-7xl">
                  {product.image || "📦"}
                </div>

                <div className="p-5">
                  <h2 className="text-xl font-semibold text-gray-800">
                    {product.name}
                  </h2>

                  <p className="mt-2 text-lg font-bold text-blue-600">
                    Rs. {Number(product.price).toLocaleString("en-PK")}
                  </p>

                  <div className="mt-5 flex gap-3">
                    <button
                      onClick={() => addToCart(product)}
                      className="flex-1 rounded-lg bg-blue-600 px-3 py-3 font-medium text-white hover:bg-blue-700"
                    >
                      Add to Cart
                    </button>

                    <button
                      onClick={() => removeProduct(product.id)}
                      className="rounded-lg border border-red-200 px-3 py-3 text-red-500 hover:bg-red-50"
                    >
                      Remove
                    </button>
                  </div>
                </div>
              </div>
            ))}
          </div>
        )}
      </div>
    </div>
  );
}
