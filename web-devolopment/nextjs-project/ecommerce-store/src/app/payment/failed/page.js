
import Link from "next/link";

export default function PaymentFailedPage() {
  return (
    <div className="flex min-h-screen items-center justify-center bg-gray-50 px-4">
      <div className="w-full max-w-md rounded-2xl border bg-white p-8 text-center shadow-lg">
        <div className="mx-auto flex h-20 w-20 items-center justify-center rounded-full bg-red-100 text-4xl text-red-600">
          ×
        </div>

        <h1 className="mt-6 text-3xl font-bold text-gray-900">
          Test Payment Failed
        </h1>

        <p className="mt-3 text-gray-600">
          This is a simulated failed payment.
          No real transaction was made.
        </p>

        <Link
          href="/checkout"
          className="mt-7 inline-block rounded-lg bg-blue-600 px-6 py-3 font-semibold text-white hover:bg-blue-700"
        >
          Try Again
        </Link>
      </div>
    </div>
  );
}
