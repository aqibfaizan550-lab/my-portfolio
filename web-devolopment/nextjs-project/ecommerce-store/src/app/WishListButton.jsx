
"use client";

import { useEffect, useState } from "react";

export default function WishlistButton({ product }) {
  const [isWishlisted, setIsWishlisted] = useState(false);

  useEffect(() => {
    const saved = JSON.parse(
      localStorage.getItem("astore_wishlist") || "[]"
    );

    setIsWishlisted(
      saved.some((item) => String(item.id) === String(product.id))
    );
  }, [product.id]);

  function toggleWishlist() {
    const saved = JSON.parse(
      localStorage.getItem("astore_wishlist") || "[]"
    );

    const exists = saved.some(
      (item) => String(item.id) === String(product.id)
    );

    let updated;

    if (exists) {
      updated = saved.filter(
        (item) => String(item.id) !== String(product.id)
      );
    } else {
      updated = [...saved, product];
    }

    localStorage.setItem("astore_wishlist", JSON.stringify(updated));
    setIsWishlisted(!exists);
  }

  return (
    <button
      onClick={toggleWishlist}
      className="rounded-full border bg-white px-3 py-2 text-xl shadow-sm hover:bg-red-50"
      aria-label={isWishlisted ? "Remove from wishlist" : "Add to wishlist"}
    >
      {isWishlisted ? "❤️" : "🤍"}
    </button>
  );
}
