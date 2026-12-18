
"use client";
import Link from "next/link";
import { useSearchParams } from "next/navigation";
import { useEffect, useMemo, useState } from "react";

const categories = [
    "All",
    "Electronics",
    "Clothing",
    "Home",
    "Accessories",
];

export default function ShopPage() {
    const searchParams = useSearchParams();
    const urlQuery = searchParams.get("search") || ""; 

    const [search, setSearch] = useState(urlQuery);

    useEffect(() => {
        setSearch(urlQuery);
    }, [urlQuery]);
    const [products, setProducts] = useState([]);
    const [category, setCategory] = useState("All");
    const [minPrice, setMinPrice] = useState("");
    const [maxPrice, setMaxPrice] = useState("");
    const [sort, setSort] = useState("newest");
    const [loading, setLoading] = useState(true);
    const [error, setError] = useState("");

    useEffect(() => {
        async function loadProducts() {
            try {
                const allProducts = [];
                let page = 1;
                let totalPages = 1;

                do {
                    const response = await fetch(
                        `/api/product?page=${page}&limit=10`
                    );

                    const result = await response.json();

                    if (!response.ok || result.success === false) {
                        throw new Error("Products load nahi ho sake.");
                    }

                    allProducts.push(...(result.products || []));

                    totalPages = Number(result.totalPages) || 1;
                    page++;
                } while (page <= totalPages && page <= 100);

                setProducts(allProducts);
            } catch (err) {
                setError(err.message || "Kuch masla ho gaya.");
            } finally {
                setLoading(false);
            }
        }

        loadProducts();
    }, []);

    const filteredProducts = useMemo(() => {
        let result = [...products];

        if (search.trim()) {
            result = result.filter((product) =>
                (product.name || "")
                    .toLowerCase()
                    .includes(search.trim().toLowerCase())
            );
        }

        if (category !== "All") {
            result = result.filter(
                (product) =>
                    (product.category || "").toLowerCase() ===
                    category.toLowerCase()
            );
        }

        if (minPrice !== "") {
            result = result.filter(
                (product) => Number(product.price) >= Number(minPrice)
            );
        }

        if (maxPrice !== "") {
            result = result.filter(
                (product) => Number(product.price) <= Number(maxPrice)
            );
        }

        if (sort === "low-high") {
            result.sort((a, b) => Number(a.price) - Number(b.price));
        } else if (sort === "high-low") {
            result.sort((a, b) => Number(b.price) - Number(a.price));
        } else if (sort === "newest") {
            result.sort(
                (a, b) =>
                    new Date(b.createdAt || 0) -
                    new Date(a.createdAt || 0)
            );
        }

        return result;
    }, [products, search, category, minPrice, maxPrice, sort]);

    function resetFilters() {
        setSearch("");
        setCategory("All");
        setMinPrice("");
        setMaxPrice("");
        setSort("newest");
    }

    function formatPrice(price) {
        return new Intl.NumberFormat("en-PK", {
            style: "currency",
            currency: "PKR",
            maximumFractionDigits: 0,
        }).format(Number(price) || 0);
    }

    return (
        <main className="min-h-screen bg-gray-50">
            <section className="bg-gradient-to-r from-indigo-700 to-violet-700 px-4 py-12 text-white sm:px-6 lg:px-8">
                <div className="mx-auto max-w-7xl">
                    <p className="text-sm font-semibold uppercase tracking-widest text-indigo-200">
                        Discover Your Favorites
                    </p>
                    <h1 className="mt-3 text-4xl font-extrabold sm:text-5xl">
                        Shop All Products
                    </h1>
                    <p className="mt-4 max-w-2xl text-indigo-100">
                        Search, filter and explore our product collection.
                        Find what you need at A-Store.
                    </p>
                </div>
            </section>

            <section className="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
                <div className="grid items-start gap-8 lg:grid-cols-[260px_1fr]">
                    <aside className="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
                        <div className="flex items-center justify-between">
                            <h2 className="text-xl font-bold text-gray-900">
                                Filters
                            </h2>
                            <button
                                onClick={resetFilters}
                                className="text-sm font-semibold text-indigo-600 hover:text-indigo-800"
                            >
                                Reset
                            </button>
                        </div>

                        <div className="mt-6">
                            <label
                                htmlFor="product-search"
                                className="mb-2 block text-sm font-semibold text-gray-700"
                            >
                                Search Products
                            </label>
                            <input
                                id="product-search"
                                type="search"
                                value={search}
                                onChange={(e) => setSearch(e.target.value)}
                                placeholder="Product name..."
                                className="w-full rounded-xl border border-gray-300 px-3 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
                            />
                        </div>

                        <div className="mt-6">
                            <h3 className="mb-3 text-sm font-semibold text-gray-700">
                                Categories
                            </h3>
                            <div className="space-y-2">
                                {categories.map((item) => (
                                    <button
                                        key={item}
                                        onClick={() => setCategory(item)}
                                        className={`block w-full rounded-lg px-3 py-2.5 text-left text-sm transition ${
                                            category === item
                                                ? "bg-indigo-600 font-semibold text-white"
                                                : "text-gray-600 hover:bg-indigo-50 hover:text-indigo-700"
                                        }`}
                                    >
                                        {item}
                                    </button>
                                ))}
                            </div>
                        </div>

                        <div className="mt-6">
                            <h3 className="mb-3 text-sm font-semibold text-gray-700">
                                Price Range (PKR)
                            </h3>
                            <div className="grid grid-cols-2 gap-3">
                                <div>
                                    <label
                                        htmlFor="min-price"
                                        className="mb-1 block text-xs text-gray-500"
                                    >
                                        Minimum
                                    </label>
                                    <input
                                        id="min-price"
                                        type="number"
                                        min="0"
                                        value={minPrice}
                                        onChange={(e) =>
                                            setMinPrice(e.target.value)
                                        }
                                        placeholder="0"
                                        className="w-full min-w-0 rounded-lg border border-gray-300 px-3 py-2.5 text-sm outline-none focus:border-indigo-500"
                                    />
                                </div>

                                <div>
                                    <label
                                        htmlFor="max-price"
                                        className="mb-1 block text-xs text-gray-500"
                                    >
                                        Maximum
                                    </label>
                                    <input
                                        id="max-price"
                                        type="number"
                                        min="0"
                                        value={maxPrice}
                                        onChange={(e) =>
                                            setMaxPrice(e.target.value)
                                        }
                                        placeholder="Any"
                                        className="w-full min-w-0 rounded-lg border border-gray-300 px-3 py-2.5 text-sm outline-none focus:border-indigo-500"
                                    />
                                </div>
                            </div>
                        </div>
                    </aside>

                    <div>
                        <div className="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                            <div>
                                <h2 className="text-2xl font-extrabold text-gray-900">
                                    Our Products
                                </h2>
                                <p className="mt-1 text-sm text-gray-500">
                                    {loading
                                        ? "Loading products..."
                                        : `${filteredProducts.length} products found`}
                                </p>
                            </div>

                            <div className="flex items-center gap-3">
                                <label
                                    htmlFor="sort-products"
                                    className="shrink-0 text-sm text-gray-600"
                                >
                                    Sort by
                                </label>
                                <select
                                    id="sort-products"
                                    value={sort}
                                    onChange={(e) => setSort(e.target.value)}
                                    className="w-full rounded-xl border border-gray-300 bg-white px-3 py-2.5 text-sm outline-none focus:border-indigo-500 sm:w-auto"
                                >
                                    <option value="newest">Newest</option>
                                    <option value="low-high">
                                        Price: Low to High
                                    </option>
                                    <option value="high-low">
                                        Price: High to Low
                                    </option>
                                </select>
                            </div>
                        </div>

                        {loading && (
                            <div className="grid grid-cols-2 gap-5 md:grid-cols-3">
                                {[1, 2, 3, 4, 5, 6].map((item) => (
                                    <div
                                        key={item}
                                        className="animate-pulse rounded-2xl border border-gray-200 bg-white p-4"
                                    >
                                        <div className="h-36 rounded-xl bg-gray-200 sm:h-48" />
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

                        {!loading &&
                            !error &&
                            filteredProducts.length === 0 && (
                                <div className="rounded-2xl border border-gray-200 bg-white px-5 py-16 text-center">
                                    <p className="text-5xl">🔎</p>
                                    <h3 className="mt-4 text-xl font-bold text-gray-900">
                                        No Products Found
                                    </h3>
                                    <p className="mt-2 text-gray-500">
                                        Search ya filters change karke dekho.
                                    </p>
                                    <button
                                        onClick={resetFilters}
                                        className="mt-5 rounded-xl bg-indigo-600 px-5 py-3 font-semibold text-white hover:bg-indigo-700"
                                    >
                                        Clear Filters
                                    </button>
                                </div>
                            )}

                        {!loading &&
                            !error &&
                            filteredProducts.length > 0 && (
                                <div className="grid grid-cols-2 gap-4 md:grid-cols-3 md:gap-5">
                                    {filteredProducts.map((product) => {
                                        const image =
                                            product.image ||
                                            product.imageUrl ||
                                            (Array.isArray(product.images)
                                                ? product.images[0]
                                                : "");

                                        return (
                                            <article
                                                key={product._id || product.id}
                                                className="group overflow-hidden rounded-2xl border border-gray-200 bg-white transition duration-300 hover:-translate-y-1 hover:shadow-xl"
                                            >
                                                <Link href={`/product/${product._id || product.id}`}>
                                                    <div className="flex h-36 items-center justify-center overflow-hidden bg-gray-100 sm:h-48">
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

                                                    <div className="p-3 sm:p-4">
                                                        <p className="text-xs font-semibold text-indigo-600">
                                                            {product.category || "General"}
                                                        </p>
                                                        <h3 className="mt-2 min-h-10 line-clamp-2 text-sm font-bold text-gray-900 sm:text-base">
                                                            {product.name || "Product"}
                                                        </h3>
                                                        <p className="mt-3 text-base font-extrabold text-gray-900 sm:text-lg">
                                                            {formatPrice(product.price)}
                                                        </p>
                                                        <span className="mt-4 block rounded-lg bg-indigo-600 px-3 py-2.5 text-center text-sm font-semibold text-white transition hover:bg-indigo-700">
                                                            View Product
                                                        </span>
                                                    </div>
                                                </Link>
                                            </article>
                                        );
                                    })}
                                </div>
                            )}
                    </div>
                </div>
            </section>
        </main>
    );
}
