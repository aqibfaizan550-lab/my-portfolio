'use client';

import { use } from 'react';

export default function SingleProductPage({ params }) {
  // Client component me params unwrap karne ke liye use() ka istemal karein
  const resolvedParams = use(params);
  const pid = resolvedParams.pid;

  return (
    <div className="max-w-4xl mx-auto my-10 p-6 bg-white rounded-xl shadow-md border flex flex-col md:flex-row gap-6">
      <img
        src="https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?w=800&auto=format&fit=crop&q=60"
        alt="Modern Luxury Villa"
        className="w-full md:w-1/2 h-64 object-cover rounded-lg"
      />
      
      <div className="flex flex-col justify-between">
        <div>
          <h1 className="text-2xl font-bold text-gray-800">
            Modern Luxury Villa (ID: {pid})
          </h1>
          <p className="text-xl font-semibold text-blue-600 mt-2">
            $450,000
          </p>
          <p className="text-gray-600 mt-4">
            4 Beds • 3 Baths • 2,800 Sq Ft. Spacious modern luxury villa with private pool and garage.
          </p>
        </div>

        <button className="mt-6 bg-blue-600 text-white font-medium py-2 px-4 rounded-lg hover:bg-blue-700">
          Inquire Now
        </button>
      </div>
    </div>
  );
}