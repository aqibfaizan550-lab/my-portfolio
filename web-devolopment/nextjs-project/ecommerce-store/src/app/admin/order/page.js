
"use client";

import { useEffect, useState } from "react";

const statuses = [
    "Pending",
    "Processing",
    "Shipped",
    "Delivered",
    "Cancelled",
];

export default function AdminOrdersPage() {
    const [orders, setOrders] = useState([]);
    const [loading, setLoading] = useState(true);
    const [message, setMessage] = useState("");
    const [savingId, setSavingId] = useState(null);
    const [statusChanges, setStatusChanges] = useState({});

    async function loadOrders() {
        try {
            setLoading(true);

            const response = await fetch("/api/order");
            const result = await response.json();

            if (!response.ok || !result.success) {
                throw new Error(result.message || "Orders load nahi hue");
            }

            setOrders(result.orders || []);
            setStatusChanges(
                Object.fromEntries(
                    (result.orders || []).map((order) => [
                        order._id,
                        order.orderStatus || "Pending",
                    ])
                )
            );
        } catch (error) {
            setMessage(error.message);
        } finally {
            setLoading(false);
        }
    }

    useEffect(() => {
        loadOrders();
    }, []);

    async function updateStatus(orderId) {
        try {
            setSavingId(orderId);
            setMessage("");

            const response = await fetch(`/api/order/${orderId}`, {
                method: "PATCH",
                headers: {
                    "Content-Type": "application/json",
                },
                body: JSON.stringify({
                    orderStatus: statusChanges[orderId],
                }),
            });

            const result = await response.json();

            if (!response.ok || !result.success) {
                throw new Error(result.message || "Status update nahi hua");
            }

            setOrders((currentOrders) =>
                currentOrders.map((order) =>
                    order._id === orderId
                        ? result.order
                        : order
                )
            );

            setMessage("Order status successfully update ho gaya.");
        } catch (error) {
            setMessage(error.message);
        } finally {
            setSavingId(null);
        }
    }

    function formatDate(date) {
        return new Date(date).toLocaleString();
    }

    return (
        <main className="min-h-screen bg-slate-100 p-4 sm:p-8">
            <div className="mx-auto max-w-7xl">
                <div className="mb-8 flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <p className="text-sm font-semibold uppercase tracking-wider text-indigo-600">
                            A-Store Admin
                        </p>
                        <h1 className="mt-2 text-3xl font-bold text-slate-900">
                            Order Management
                        </h1>
                        <p className="mt-2 text-slate-600">
                            Customer orders dekho aur unka status update karo.
                        </p>
                    </div>

                    <button
                        onClick={loadOrders}
                        className="rounded-xl border border-slate-300 bg-white px-5 py-3 font-semibold text-slate-700 hover:bg-slate-50"
                    >
                        Refresh Orders
                    </button>
                </div>

                {message && (
                    <div className="mb-6 rounded-xl border border-slate-200 bg-white p-4 text-slate-700">
                        {message}
                    </div>
                )}

                <div className="mb-6 grid gap-4 sm:grid-cols-2">
                    <div className="rounded-2xl bg-white p-5 shadow-sm">
                        <p className="text-sm text-slate-500">Total Orders</p>
                        <p className="mt-2 text-3xl font-bold text-slate-900">
                            {orders.length}
                        </p>
                    </div>

                    <div className="rounded-2xl bg-white p-5 shadow-sm">
                        <p className="text-sm text-slate-500">Pending Orders</p>
                        <p className="mt-2 text-3xl font-bold text-amber-600">
                            {orders.filter(
                                (order) => order.orderStatus === "Pending"
                            ).length}
                        </p>
                    </div>
                </div>

                {loading ? (
                    <div className="rounded-2xl bg-white p-10 text-center text-slate-500">
                        Orders load ho rahe hain...
                    </div>
                ) : orders.length === 0 ? (
                    <div className="rounded-2xl bg-white p-10 text-center text-slate-500">
                        Abhi koi order nahi mila.
                    </div>
                ) : (
                    <div className="space-y-5">
                        {orders.map((order) => (
                            <section
                                key={order._id}
                                className="overflow-hidden rounded-2xl bg-white shadow-sm"
                            >
                                <div className="flex flex-wrap items-start justify-between gap-4 border-b border-slate-200 p-5">
                                    <div>
                                        <p className="text-sm text-slate-500">
                                            Order ID
                                        </p>
                                        <p className="break-all font-semibold text-slate-900">
                                            {order._id}
                                        </p>
                                        <p className="mt-2 text-sm text-slate-500">
                                            {formatDate(order.createdAt)}
                                        </p>
                                    </div>

                                    <div className="text-left sm:text-right">
                                        <p className="text-sm text-slate-500">
                                            Total Amount
                                        </p>
                                        <p className="text-2xl font-bold text-indigo-700">
                                            Rs. {order.totalAmount}
                                        </p>
                                        <p className="mt-1 text-sm text-slate-600">
                                            Payment: {order.paymentMethod} · {order.paymentStatus}
                                        </p>
                                    </div>
                                </div>

                                <div className="grid gap-6 p-5 md:grid-cols-2">
                                    <div>
                                        <h2 className="mb-3 font-bold text-slate-900">
                                            Customer Details
                                        </h2>
                                        <div className="space-y-2 text-sm text-slate-600">
                                            <p>
                                                <span className="font-semibold text-slate-800">
                                                    Name:
                                                </span>{" "}
                                                {order.customerName}
                                            </p>
                                            <p>
                                                <span className="font-semibold text-slate-800">
                                                    Phone:
                                                </span>{" "}
                                                {order.phone}
                                            </p>
                                            <p>
                                                <span className="font-semibold text-slate-800">
                                                    Address:
                                                </span>{" "}
                                                {order.address}, {order.city}
                                            </p>
                                        </div>
                                    </div>

                                    <div>
                                        <h2 className="mb-3 font-bold text-slate-900">
                                            Ordered Products
                                        </h2>
                                        <div className="space-y-3">
                                            {(order.items || []).map((item, index) => (
                                                <div
                                                    key={`${item.productId || item.name}-${index}`}
                                                    className="flex items-start justify-between gap-3 rounded-xl bg-slate-50 p-3"
                                                >
                                                    <div>
                                                        <p className="font-medium text-slate-800">
                                                            {item.name}
                                                        </p>
                                                        <p className="text-sm text-slate-500">
                                                            Rs. {item.price} × {item.quantity}
                                                        </p>
                                                    </div>
                                                    <p className="whitespace-nowrap font-semibold text-slate-900">
                                                        Rs. {item.price * item.quantity}
                                                    </p>
                                                </div>
                                            ))}
                                        </div>
                                    </div>
                                </div>

                                <div className="flex flex-col gap-3 border-t border-slate-200 bg-slate-50 p-5 sm:flex-row sm:items-end">
                                    <div className="flex-1">
                                        <label className="mb-2 block text-sm font-semibold text-slate-700">
                                            Update Order Status
                                        </label>
                                        <select
                                            value={
                                                statusChanges[order._id] ||
                                                order.orderStatus ||
                                                "Pending"
                                            }
                                            onChange={(event) =>
                                                setStatusChanges((current) => ({
                                                    ...current,
                                                    [order._id]: event.target.value,
                                                }))
                                            }
                                            className="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 outline-none focus:border-indigo-500"
                                        >
                                            {statuses.map((status) => (
                                                <option key={status} value={status}>
                                                    {status}
                                                </option>
                                            ))}
                                        </select>
                                    </div>

                                    <button
                                        onClick={() => updateStatus(order._id)}
                                        disabled={savingId === order._id}
                                        className="rounded-xl bg-indigo-600 px-6 py-3 font-semibold text-white hover:bg-indigo-700 disabled:opacity-60"
                                    >
                                        {savingId === order._id
                                            ? "Updating..."
                                            : "Save Status"}
                                    </button>
                                </div>
                            </section>
                        ))}
                    </div>
                )}
            </div>
        </main>
    );
}
