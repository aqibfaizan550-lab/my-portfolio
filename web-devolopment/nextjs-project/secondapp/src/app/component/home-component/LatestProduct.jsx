import React from 'react'
import ProductCard from '../common/ProductCard'

export default function LatestProduct() {
  return (
    <section className="bg-lime-50 py-10">
      <h2 className="text-2xl text-black font-bold text-center">Latest Product</h2>
      <div className="mx-auto max-w grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 p-10 gap-6">
        <ProductCard />
        <ProductCard />
        <ProductCard />
        <ProductCard />
      </div>
    </section>
  )
}
