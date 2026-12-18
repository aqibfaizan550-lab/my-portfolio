
"use client";

import { useEffect, useState } from "react";

export default function AdminProductsPage() {
    const [products, setProducts] = useState([]);
    const [loading, setLoading] = useState(true);
    const [saving, setSaving] = useState(false);
    const [message, setMessage] = useState("");
    const [editingId, setEditingId] = useState(null);
    const [form, setForm] = useState({
        name: "",
        price: "",
        category: "",
    });

    async function loadProducts() {
        try {
            setLoading(true);

            const response = await fetch("/api/product?limit=50");
            const result = await response.json();

            if (!response.ok || result.success === false) {
                throw new Error(result.message || "Products load nahi hue");
            }

            // Backend direct 'products' array bhej raha hai
            const list = result.products || result.data?.products || [];
            setProducts(list);
        } catch (error) {
            setMessage(error.message);
        } finally {
            setLoading(false);
        }
    }

    useEffect(() => {
        loadProducts();
    }, []);

    function handleChange(e) {
        setForm({
            ...form,
            [e.target.name]: e.target.value,
        });
    }

    function resetForm() {
        setForm({ name: "", price: "", category: "" });
        setEditingId(null);
    }

    function editProduct(product) {
        setEditingId(product._id);
        setForm({
            name: product.name,
            price: String(product.price),
            category: product.category,
        });
        setMessage("");
        window.scrollTo({ top: 0, behavior: "smooth" });
    }

    async function handleSubmit(e) {
        e.preventDefault();
        setSaving(true);
        setMessage("");

        try {
            const url = editingId
                ? `/api/product/${editingId}`
                : "/api/product";

            const response = await fetch(url, {
                method: editingId ? "PATCH" : "POST",
                headers: {
                    "Content-Type": "application/json",
                },
                body: JSON.stringify({
                    name: form.name.trim(),
                    price: Number(form.price),
                    category: form.category.trim(),
                }),
            });

            const result = await response.json();

            if (!response.ok || result.success === false) {
                throw new Error(result.message || "Product save nahi hua");
            }

            setMessage(
                editingId
                    ? "Product successfully update ho gaya."
                    : "Product successfully add ho gaya."
            );

            resetForm();
            await loadProducts();
        } catch (error) {
            setMessage(error.message);
        } finally {
            setSaving(false);
        }
    }

    async function deleteProduct(id) {
        if (!window.confirm("Kya tum ye product delete karna chahte ho?")) {
            return;
        }

        setMessage("");

        try {
            const response = await fetch(`/api/product/${id}`, {
                method: "DELETE",
            });

            const result = await response.json();

            if (!response.ok || result.success === false) {
                throw new Error(result.message || "Product delete nahi hua");
            }

            setMessage("Product delete ho gaya.");
            await loadProducts();
        } catch (error) {
            setMessage(error.message);
        }
    }

    return (
        <main className="min-h-screen bg-slate-100 p-4 sm:p-8">
            <div className="mx-auto max-w-7xl">
                <div className="mb-8">
                    <p className="text-sm font-semibold uppercase tracking-wider text-indigo-600">
                        A-Store Admin
                    </p>
                    <h1 className="mt-2 text-3xl font-bold text-slate-900">
                        Product Management
                    </h1>
                    <p className="mt-2 text-slate-600">
                        Products add, edit aur delete karo.
                    </p>
                </div>

                {message && (
                    <div className="mb-6 rounded-xl border border-slate-200 bg-white p-4 text-sm text-slate-700">
                        {message}
                    </div>
                )}

                <section className="mb-8 rounded-2xl bg-white p-5 shadow-sm sm:p-7">
                    <h2 className="mb-5 text-xl font-bold text-slate-900">
                        {editingId ? "Edit Product" : "Add New Product"}
                    </h2>

                    <form onSubmit={handleSubmit} className="grid gap-5 md:grid-cols-3">
                        <div>
                            <label className="mb-2 block text-sm font-medium text-slate-700">
                                Product Name
                            </label>
                            <input
                                name="name"
                                value={form.name}
                                onChange={handleChange}
                                required
                                className="w-full rounded-xl border border-slate-300 px-4 py-3 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
                                placeholder="Enter product name"
                            />
                        </div>

                        <div>
                            <label className="mb-2 block text-sm font-medium text-slate-700">
                                Price
                            </label>
                            <input
                                name="price"
                                type="number"
                                min="0.01"
                                step="0.01"
                                value={form.price}
                                onChange={handleChange}
                                required
                                className="w-full rounded-xl border border-slate-300 px-4 py-3 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
                                placeholder="Enter price"
                            />
                        </div>

                        <div>
                            <label className="mb-2 block text-sm font-medium text-slate-700">
                                Category
                            </label>
                            <input
                                name="category"
                                value={form.category}
                                onChange={handleChange}
                                required
                                className="w-full rounded-xl border border-slate-300 px-4 py-3 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
                                placeholder="Enter category"
                            />
                        </div>

                        <div className="flex flex-wrap gap-3 md:col-span-3">
                            <button
                                type="submit"
                                disabled={saving}
                                className="rounded-xl bg-indigo-600 px-6 py-3 font-semibold text-white transition hover:bg-indigo-700 disabled:opacity-60"
                            >
                                {saving
                                    ? "Saving..."
                                    : editingId
                                    ? "Update Product"
                                    : "Add Product"}
                            </button>

                            {editingId && (
                                <button
                                    type="button"
                                    onClick={resetForm}
                                    className="rounded-xl border border-slate-300 px-6 py-3 font-semibold text-slate-700 hover:bg-slate-50"
                                >
                                    Cancel
                                </button>
                            )}
                        </div>
                    </form>
                </section>

                <section className="overflow-hidden rounded-2xl bg-white shadow-sm">
                    <div className="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 p-5 sm:p-6">
                        <h2 className="text-xl font-bold text-slate-900">
                            All Products
                        </h2>
                        <span className="rounded-full bg-indigo-50 px-3 py-1 text-sm font-semibold text-indigo-700">
                            {products.length} loaded
                        </span>
                    </div>

                    {loading ? (
                        <p className="p-8 text-center text-slate-500">
                            Products load ho rahe hain...
                        </p>
                    ) : products.length === 0 ? (
                        <p className="p-8 text-center text-slate-500">
                            Koi product nahi mila.
                        </p>
                    ) : (
                        <div className="overflow-x-auto">
                            <table className="w-full min-w-[650px] text-left">
                                <thead className="bg-slate-50 text-sm text-slate-600">
                                    <tr>
                                        <th className="px-6 py-4">Product Name</th>
                                        <th className="px-6 py-4">Category</th>
                                        <th className="px-6 py-4">Price</th>
                                        <th className="px-6 py-4">Actions</th>
                                    </tr>
                                </thead>
                                <tbody className="divide-y divide-slate-100">
                                    {products.map((product) => (
                                        <tr key={product._id} className="hover:bg-slate-50">
                                            <td className="px-6 py-4 font-medium text-slate-900">
                                                {product.name}
                                            </td>
                                            <td className="px-6 py-4 text-slate-600">
                                                {product.category}
                                            </td>
                                            <td className="px-6 py-4 font-semibold text-slate-900">
                                                Rs. {product.price}
                                            </td>
                                            <td className="px-6 py-4">
                                                <div className="flex gap-2">
                                                    <button
                                                        onClick={() => editProduct(product)}
                                                        className="rounded-lg bg-amber-100 px-3 py-2 text-sm font-semibold text-amber-800 hover:bg-amber-200"
                                                    >
                                                        Edit
                                                    </button>
                                                    <button
                                                        onClick={() => deleteProduct(product._id)}
                                                        className="rounded-lg bg-red-100 px-3 py-2 text-sm font-semibold text-red-700 hover:bg-red-200"
                                                    >
                                                        Delete
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        </div>
                    )}
                </section>
            </div>
        </main>
    );
}
