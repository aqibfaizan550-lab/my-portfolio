
"use client";

import { useEffect, useState } from "react";
import Link from "next/link";

export default function CheckoutPage() {
  const [cart, setCart] = useState([]);
  const [loaded, setLoaded] = useState(false);
  const [message, setMessage] = useState("");
  const [processing, setProcessing] = useState(false);


  useEffect(() => {
    try {
      const savedCart = localStorage.getItem("astore_cart");
      const parsedCart = savedCart ? JSON.parse(savedCart) : [];

      setCart(Array.isArray(parsedCart) ? parsedCart : []);
    } catch {
      setCart([]);
    }

    setLoaded(true);
  }, []);

  const total = cart.reduce(
    (sum, item) =>
      sum + Number(item.price) * Number(item.quantity || 1),
    0
  );



async function testPayment(event, paymentStatus) {
  event.preventDefault();

  if (processing) return;

  const form = event.currentTarget.form;

  if (!form || !form.reportValidity()) return;

  if (cart.length === 0) {
    setMessage("Your cart is empty.");
    return;
  }

  try {
    setProcessing(true);
    setMessage("Testing payment...");

    const formData = new FormData(form);

    const paymentResponse = await fetch("/api/payment", {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
      },
      body: JSON.stringify({
        items: cart.map((item) => ({
          id: item.id || item._id,
          quantity: Number(item.quantity || 1),
        })),
        paymentStatus,
      }),
    });

    const paymentData = await paymentResponse.json();

    if (!paymentResponse.ok || !paymentData.success) {
      window.location.href = "/payment/failed";
      return;
    }

    const orderResponse = await fetch("/api/order", {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
      },
      body: JSON.stringify({
        customerName: formData.get("name"),
        phone: formData.get("phone"),
        email: formData.get("email"),
        address: formData.get("address"),
        city: formData.get("city"),
        postalCode: formData.get("postalCode"),
        items: cart.map((item) => ({
          productId: item._id || item.productId || item.id,
          quantity: Number(item.quantity || 1),
        })),
      }),
    });

    const orderData = await orderResponse.json();

    if (!orderResponse.ok || !orderData.success) {
      setMessage(
        orderData.message || "Payment test passed, but order could not be saved."
      );
      return;
    }

const savedOrderId =
  orderData.order?._id || orderData.orderId || orderData._id;

if (savedOrderId) {
  sessionStorage.setItem("astore_order_id", savedOrderId);
}

localStorage.removeItem("astore_cart");
setCart([]);

window.location.href = "/payment/success";
  } catch {
    setMessage("Something went wrong. Please try again.");
  } finally {
    setProcessing(false);
  }
}

  if (!loaded) {
    return <p className="p-10 text-center">Loading checkout...</p>;
  }

  if (cart.length === 0) {
    return (
      <div className="min-h-screen bg-gray-50 px-4 py-16 text-center">
        <h1 className="text-3xl font-bold">Your Cart Is Empty</h1>

        <p className="mt-3 text-gray-500">
          Add some products before checkout.
        </p>

        <Link
          href="/"
          className="mt-6 inline-block rounded-lg bg-blue-600 px-6 py-3 text-white hover:bg-blue-700"
        >
          Continue Shopping
        </Link>
      </div>
    );
  }

  return (
    <div className="min-h-screen bg-gray-50 px-4 py-10">
      <div className="mx-auto max-w-6xl">
        <h1 className="mb-8 text-3xl font-bold text-gray-900">
          Checkout
        </h1>

        <div className="grid grid-cols-1 gap-8 lg:grid-cols-3">
          <form
            id="checkout-form"
            onSubmit={(event) => event.preventDefault()}
            className="space-y-5 rounded-2xl border bg-white p-6 shadow-sm lg:col-span-2"
          >
            <h2 className="text-xl font-semibold">
              Delivery Information
            </h2>

            <div>
              <label className="mb-2 block text-sm font-medium">
                Full Name
              </label>
              <input
                name="name"
                type="text"
                required
                minLength={3}
                autoComplete="name"
                placeholder="Enter your full name"
                className="w-full rounded-lg border p-3 outline-none focus:border-blue-500"
              />
            </div>

            <div>
              <label className="mb-2 block text-sm font-medium">
                Phone Number
              </label>
              <input
                name="phone"
                type="tel"
                required
                minLength={10}
                autoComplete="tel"
                placeholder="Enter your phone number"
                className="w-full rounded-lg border p-3 outline-none focus:border-blue-500"
              />
            </div>

            <div>
              <label className="mb-2 block text-sm font-medium">
                Email Address
              </label>
              <input
                name="email"
                type="email"
                required
                autoComplete="email"
                placeholder="Enter your email"
                className="w-full rounded-lg border p-3 outline-none focus:border-blue-500"
              />
            </div>

            <div>
              <label className="mb-2 block text-sm font-medium">
                Complete Address
              </label>
              <textarea
                name="address"
                required
                minLength={10}
                rows={3}
                autoComplete="street-address"
                placeholder="House number, street, area"
                className="w-full rounded-lg border p-3 outline-none focus:border-blue-500"
              />
            </div>

            <div className="grid grid-cols-1 gap-5 sm:grid-cols-2">
              <div>
                <label className="mb-2 block text-sm font-medium">
                  City
                </label>
                <input
                  name="city"
                  type="text"
                  required
                  autoComplete="address-level2"
                  placeholder="Enter city"
                  className="w-full rounded-lg border p-3 outline-none focus:border-blue-500"
                />
              </div>

              <div>
                <label className="mb-2 block text-sm font-medium">
                  Postal Code
                </label>
                <input
                  name="postalCode"
                  type="text"
                  required
                  autoComplete="postal-code"
                  placeholder="Postal code"
                  className="w-full rounded-lg border p-3 outline-none focus:border-blue-500"
                />
              </div>
            </div>

            <div className="border-t pt-5">
              <h2 className="mb-3 text-xl font-semibold">
                Test Payment
              </h2>

              <p className="mb-4 text-sm text-gray-500">
                Learning mode only. No real money will be charged.
              </p>

              <div className="grid grid-cols-1 gap-3 sm:grid-cols-2">
                <button
                  type="button"
                  disabled={processing}
                  onClick={(event) =>
                    testPayment(event, "success")
                  }
                  className="rounded-lg bg-green-600 px-5 py-3 font-semibold text-white hover:bg-green-700 disabled:opacity-60"
                >
                  {processing
                    ? "Please wait..."
                    : "Test Payment Success"}
                </button>

                <button
                  type="button"
                  disabled={processing}
                  onClick={(event) =>
                    testPayment(event, "failed")
                  }
                  className="rounded-lg bg-red-600 px-5 py-3 font-semibold text-white hover:bg-red-700 disabled:opacity-60"
                >
                  Test Payment Failure
                </button>
              </div>
            </div>

            {message && (
              <p
                role="status"
                className="rounded-lg bg-blue-50 p-3 text-blue-700"
              >
                {message}
              </p>
            )}
          </form>

          <div className="h-fit rounded-2xl border bg-white p-6 shadow-sm">
            <h2 className="mb-5 text-xl font-semibold">
              Order Summary
            </h2>

            <div className="space-y-4">
              {cart.map((item, index) => (
                <div
                  key={item.id ?? item._id ?? index}
                  className="flex justify-between gap-4 border-b pb-4"
                >
                  <div>
                    <p className="font-medium text-gray-800">
                      {item.name}
                    </p>
                    <p className="mt-1 text-sm text-gray-500">
                      Quantity: {Number(item.quantity || 1)}
                    </p>
                  </div>

                  <p className="font-semibold">
                    Rs.{" "}
                    {(
                      Number(item.price) *
                      Number(item.quantity || 1)
                    ).toLocaleString("en-PK")}
                  </p>
                </div>
              ))}
            </div>

            <div className="mt-5 flex justify-between text-lg font-bold">
              <span>Total</span>
              <span className="text-blue-600">
                Rs. {total.toLocaleString("en-PK")}
              </span>
            </div>

            <p className="mt-4 text-sm text-gray-500">
              This is a simulated payment. Customer details and
              orders are not saved to the database yet.
            </p>

            <Link
              href="/cart"
              className="mt-5 block text-center text-blue-600 hover:underline"
            >
              Back to Cart
            </Link>
          </div>
        </div>
      </div>
    </div>
  );
}
