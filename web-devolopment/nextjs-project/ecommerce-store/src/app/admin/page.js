"use client";
import { useEffect, useState } from "react";

export default function AdminDashboard() {
  const [message, setMessage] = useState("checking admin acsees...");
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    async function checkAdmin() {
      try {
        const response = await fetch('/api/admin/dashboard');
        const data = await response.json();

        if (!response.ok) {
          setMessage(data.message || "Acsees denided");
          return;
        }

        setMessage(data.message);
      } catch (error) {
        setMessage("unable to connect server");
      } finally {
        setLoading(false); 
      }
    }

    checkAdmin(); 
  }, []); 


  return (
    <main className="min-h-screen bg-slate-100 p-4 md:p-8">
        <div className="mx-auto max-w-7xl">
        <header className="mb-8 flex flex-wrap items-center justify-between gap-4">
            <div>
            <p className="text-sm font-medium text-blue-600">
                A-STORE MANAGEMENT
            </p>
            <h1 className="mt-1 text-3xl font-bold text-slate-900">
                Admin Dashboard
            </h1>
            <p className="mt-2 text-sm text-slate-500">
                Manage your store from one place.
            </p>
            </div>

            <a
            href="/"
            className="rounded-lg border border-slate-200 bg-white px-4 py-2 font-medium text-slate-700 shadow-sm hover:bg-slate-50"
            >
            View Store
            </a>
        </header>

        <div className="grid gap-6 md:grid-cols-[220px_1fr]">
            <aside className="rounded-2xl bg-slate-900 p-5 text-white shadow-lg">
            <h2 className="mb-6 text-lg font-bold">A-Store Admin</h2>

            <nav className="space-y-2">
                <a
                href="/admin"
                className="block rounded-lg bg-blue-600 px-4 py-3 font-medium"
                >
                Dashboard
                </a>
                <a
                href="/admin/products"
                className="block rounded-lg px-4 py-3 text-slate-300 hover:bg-slate-800"
                >
                Products
                </a>
                <a
                href="/admin/orders"
                className="block rounded-lg px-4 py-3 text-slate-300 hover:bg-slate-800"
                >
                Orders
                </a>
            </nav>
            </aside>

            <section className="space-y-6">
            <div className="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <p className="text-sm text-slate-500">Admin access status</p>
                <p className="mt-2 text-xl font-bold text-slate-900">
                {loading ? "Checking access..." : message}
                </p>
            </div>

            <div className="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
                {[
                {
                    title: "Products",
                    description: "Manage your store products",
                    href: "/admin/products",
                },
                {
                    title: "Orders",
                    description: "View and manage customer orders",
                    href: "/admin/orders",
                },
                {
                    title: "Storefront",
                    description: "Visit your customer website",
                    href: "/",
                },
                ].map((item) => (
                <a
                    key={item.title}
                    href={item.href}
                    className="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md"
                >
                    <h3 className="text-lg font-bold text-slate-900">
                    {item.title}
                    </h3>
                    <p className="mt-2 text-sm text-slate-500">
                    {item.description}
                    </p>
                    <p className="mt-5 font-semibold text-blue-600">
                    Open section →
                    </p>
                </a>
                ))}
            </div>
            </section>
        </div>
        </div>
    </main>
  );
}