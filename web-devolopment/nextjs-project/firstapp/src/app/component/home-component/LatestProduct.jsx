import React from 'react'
import ProductCard from '../common/ProductCard'

export default function LatestProduct() {
  return (
    <section className='bg-lime-50 py-10'>
        <h2 className="text-black text-2xl font-bold text-center">Latest Product</h2>
      <div className="max-w mx-auto grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 p-10 gap-6 mt-10">
        <ProductCard/>
        <ProductCard/>
        <ProductCard/>
        <ProductCard/>
      </div>
    </section>
  )
}
