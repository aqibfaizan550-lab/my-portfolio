import Link from "next/link";

export default function Footer() {
    return (
        <footer className="bg-gray-950 text-gray-300">
            <div className="mx-auto grid max-w-7xl gap-10 px-4 py-12 sm:px-6 md:grid-cols-3 lg:px-8">
                <div>
                    <Link href="/" className="text-2xl font-extrabold text-white">
                        A-Store
                    </Link>
                    <p className="mt-4 max-w-sm text-sm leading-6 text-gray-400">
                        Your one-stop shop for everyday products. Discover quality
                        products at prices you will love.
                    </p>
                </div>

                <div>
                    <h3 className="text-base font-bold text-white">Quick Links</h3>
                    <ul className="mt-4 space-y-3 text-sm">
                        <li>
                            <Link href="/" className="transition hover:text-white">Home</Link>
                        </li>
                        <li>
                            <Link href="/shop" className="transition hover:text-white">Shop Products</Link>
                        </li>
                        <li>
                            <Link href="/cart" className="transition hover:text-white">Shopping Cart</Link>
                        </li>
                        <li>
                            <Link href="/login" className="transition hover:text-white">Login</Link>
                        </li>
                    </ul>
                </div>

                <div>
                    <h3 className="text-base font-bold text-white">Customer Account</h3>
                    <ul className="mt-4 space-y-3 text-sm">
                        <li>
                            <Link href="/register" className="transition hover:text-white">Create Account</Link>
                        </li>
                        <li>
                            <Link href="/dashboard" className="transition hover:text-white">My Dashboard</Link>
                        </li>
                        <li>
                            <Link href="/orders" className="transition hover:text-white">My Orders</Link>
                        </li>
                    </ul>
                </div>
            </div>

            <div className="border-t border-gray-800">
                <div className="mx-auto flex max-w-7xl flex-col items-center justify-between gap-3 px-4 py-5 text-center text-xs text-gray-500 sm:px-6 md:flex-row lg:px-8">
                    <p>© {new Date().getFullYear()} A-Store. All rights reserved.</p>
                    <p>Designed with care for our customers.</p>
                </div>
            </div>
        </footer>
    );
}