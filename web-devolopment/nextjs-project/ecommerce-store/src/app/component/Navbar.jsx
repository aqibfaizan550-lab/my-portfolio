"use client";

import Link from "next/link";
import { useState } from "react";
import LogoutButton from "./LogoutButton";

export default function Navbar() {
  const [menuOpen, setMenuOpen] = useState(false);
  const [search, setSearch] = useState("");

  return (
    <header className="sticky top-0 z-50 border-b border-gray-200 bg-white shadow-sm">
      <nav className="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-4 sm:px-6 lg:px-8">
        <Link
          href="/"
          className="shrink-0 text-2xl font-extrabold text-indigo-600"
        >
          A-Store
        </Link>

        <div className="hidden flex-1 md:block md:max-w-md">
          <form action="/shop" method="GET" className="flex">
            <input
              type="search"
              name="search"
              onChange={(e) => setSearch(e.target.value)}
              placeholder="Search products..."
              className="w-full rounded-l-lg border border-gray-300 px-4 py-2 text-sm outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500"
            />
            <button
              type="submit"
              className="rounded-r-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-indigo-700"
            >
              Search
            </button>
          </form>
        </div>

        <div className="hidden items-center gap-5 md:flex">
          <Link
            href="/shop"
            className="text-sm font-medium text-gray-700 transition hover:text-indigo-600"
          >
            Shop
          </Link>
          <Link
            href="/cart"
            className="text-sm font-medium text-gray-700 transition hover:text-indigo-600"
          >
            Cart
          </Link>
          <Link
            href="/login"
            className="text-sm font-medium text-gray-700 transition hover:text-indigo-600"
          >
            Login
          </Link>
          <Link
            href="/register"
            className="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-indigo-700"
          >
            Register
          </Link>
        </div>

        <button
          type="button"
          onClick={() => setMenuOpen(!menuOpen)}
          aria-label="Toggle navigation menu"
          aria-expanded={menuOpen}
          className="rounded-lg border border-gray-300 p-2 text-gray-700 hover:bg-gray-100 md:hidden"
        >
          {menuOpen ? (
            <svg
              className="h-6 w-6"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
            >
              <path
                strokeLinecap="round"
                strokeLinejoin="round"
                strokeWidth={2}
                d="M6 18 18 6M6 6l12 12"
              />
            </svg>
          ) : (
            <svg
              className="h-6 w-6"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
            >
              <path
                strokeLinecap="round"
                strokeLinejoin="round"
                strokeWidth={2}
                d="M4 6h16M4 12h16M4 18h16"
              />
            </svg>
          )}
        </button>

        <LogoutButton />
      </nav>

      {menuOpen && (
        <div className="border-t border-gray-200 bg-white px-4 py-4 md:hidden">
          <form action="/shop" className="mb-4 flex">
            <input
              type="search"
              name="search"
              placeholder="Search products..."
              className="w-full min-w-0 rounded-l-lg border border-gray-300 px-3 py-2 text-sm outline-none focus:border-indigo-500"
            />
            <button
              type="submit"
              className="rounded-r-lg bg-indigo-600 px-3 py-2 text-sm font-semibold text-white"
            >
              Search
            </button>
          </form>

          <div className="flex flex-col gap-1">
            {[
              { href: "/", label: "Home" },
              { href: "/shop", label: "Shop" },
              { href: "/cart", label: "Cart" },
              { href: "/login", label: "Login" },
              { href: "/register", label: "Register" },
            ].map((item) => (
              <Link
                key={item.href}
                href={item.href}
                onClick={() => setMenuOpen(false)}
                className="rounded-lg px-3 py-3 text-sm font-medium text-gray-700 transition hover:bg-indigo-50 hover:text-indigo-600"
              >
                {item.label}
              </Link>
            ))}
          </div>
        </div>
      )}
    </header>
  );
}
