import React from 'react'

export default function ProductCard({ data }) {
  // Condition check: Data maujood ho AUR usme properties bhi hon
  const hasData = data && Object.keys(data).length > 0;

  return (
    <>
      {hasData ? (
        <div className="max-w-sm bg-white rounded-xl shadow-md border border-gray-100 overflow-hidden hover:shadow-lg transition-shadow duration-300 flex flex-col justify-between">
          {/* Image Container with fixed height & cover */}
          <div className="w-full h-48 overflow-hidden bg-gray-100">
            <img 
              src={data.thumbnail || data.image || "https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1200&q=80"} 
              alt={data.title || "Art Sample"} 
              className="w-full h-full object-cover hover:scale-105 transition-transform duration-300"
            />
          </div>

          {/* Content Area */}
          <div className="p-5 flex flex-col grow justify-between">
            <div>
              <h2 className="text-xl font-bold text-gray-800 mb-2">
                {data.title || "Product 1"}
              </h2>
              <p className="text-gray-600 text-sm line-clamp-3 leading-relaxed">
                {data.description || "Lorem ipsum dolor sit amet consectetur, adipisicing elit. Eum soluta debitis incidunt consequatur assumenda eligendi vitae quod?"}
              </p>
            </div>

            {/* Action Button */}
            <div className="mt-5">
              <button className="w-full bg-brand hover:opacity-90 text-white font-medium py-2.5 px-4 rounded-lg transition-all duration-200 shadow-sm">
                Read More
              </button>
            </div>
          </div>
        </div>
      ) : (
        <div></div>
      )}
    </>
  )
}