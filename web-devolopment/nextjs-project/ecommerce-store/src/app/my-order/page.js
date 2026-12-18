
"use client";

import { useEffect, useState } from "react";

export default function MyOrdersPage() {
  const [orders, setOrders] = useState([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState("");

  useEffect(() => {
    async function getOrders() {
      try {
        const response = await fetch("/api/my-order");
        const data = await response.json();

        if (!response.ok) {
          setError(data.message || "Orders load nahi ho sake");
          return;
        }

        setOrders(data.orders || []);
      } catch {
        setError("Server se connection nahi ho saka");
      } finally {
        setLoading(false);
      }
    }

    getOrders();
  }, []);

  if (loading) {
    return <div className="p-10 text-center">Orders load ho rahe hain...</div>;
  }

  if (error) {
    return <div className="p-10 text-center text-red-600">{error}</div>;
  }

  return (
    <main className="mx-auto min-h-screen max-w-5xl px-4 py-10">
      <h1 className="mb-8 text-3xl font-bold">My Orders</h1>

      {orders.length === 0 ? (
        <div className="rounded-xl border p-8 text-center">
          <h2 className="text-xl font-semibold">Abhi koi order nahi hai</h2>
          <p className="mt-2 text-gray-500">
            Aapke orders yahan show honge.
          </p>
        </div>
      ) : (
        <div className="space-y-5">
          {orders.map((order) => (
            <div key={order._id} className="rounded-xl border p-5 shadow-sm">
              <div className="flex flex-wrap justify-between gap-3">
                <div>
                  <p className="text-sm text-gray-500">Order ID</p>
                  <p className="font-semibold">{order._id}</p>
                </div>

                <div>
                  <p className="text-sm text-gray-500">Order Status</p>
                  <p className="font-semibold">{order.orderStatus}</p>
                </div>
              </div>

              <div className="mt-4 space-y-2">
                {order.items.map((item, index) => (
                  <div
                    key={`${order._id}-${index}`}
                    className="flex justify-between gap-3 text-sm"
                  >
                    <span>{item.name} × {item.quantity}</span>
                    <span>Rs. {item.price * item.quantity}</span>
                  </div>
                ))}
              </div>

              <div className="mt-4 flex flex-wrap justify-between gap-3 border-t pt-4">
                <span className="text-sm text-gray-500">
                  Payment: {order.paymentMethod} — {order.paymentStatus}
                </span>
                <span className="font-bold">
                  Total: Rs. {order.totalAmount}
                </span>
              </div>

              <p className="mt-3 text-xs text-gray-500">
                Date: {new Date(order.createdAt).toLocaleDateString()}
              </p>
            </div>
          ))}
        </div>
      )}
    </main>
  );
}
