
"use client";

import { useEffect, useState } from "react";
import Link from "next/link";

export default function PaymentSuccessPage() {
  const [orderId, setOrderId] = useState("");

  useEffect(() => {
    const savedOrderId = sessionStorage.getItem("astore_order_id");

    if (savedOrderId) {
      setOrderId(savedOrderId);
    }
  }, []);

  return (
    <div className="flex min-h-screen items-center justify-center bg-gray-50 px-4 py-10">
      <div className="w-full max-w-lg rounded-2xl border bg-white p-8 text-center shadow-lg">
        <div className="mx-auto flex h-20 w-20 items-center justify-center rounded-full bg-green-100 text-4xl font-bold text-green-600">
          ✓
        </div>

        <h1 className="mt-6 text-3xl font-bold text-gray-900">
          Order Confirmed!
        </h1>

        <p className="mt-3 text-gray-600">
          Your test order has been saved successfully.
        </p>

        {orderId && (
          <div className="mt-6 rounded-lg bg-gray-50 p-4">
            <p className="text-sm text-gray-500">
              Your Order ID
            </p>

            <p className="mt-2 break-all font-semibold text-gray-900">
              {orderId}
            </p>
          </div>
        )}

        <p className="mt-4 text-sm text-amber-700">
          Learning simulator only. No real payment was made.
        </p>

        <Link
          href="/"
          className="mt-7 inline-block rounded-lg bg-green-600 px-6 py-3 font-semibold text-white hover:bg-green-700"
        >
          Continue Shopping
        </Link>
      </div>
    </div>
  );
}
