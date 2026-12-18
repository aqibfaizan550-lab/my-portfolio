import { getProduct, getSingleProduct } from '@/app/api-services/ProductApi';
import { use } from 'react';

export default async function SingleServerProductPage({ params }) {
    const {id} = await params;
    const product = await getSingleProduct(id);
  return (
    <div className="max-w-4xl mx-auto my-10 p-6 bg-white rounded-xl shadow-md border flex flex-col md:flex-row gap-6">
      <img
        src={product.thumbnail}
        alt="Modern Luxury Villa"
        className="w-full md:w-1/2 h-64 object-cover rounded-lg"
      />
      
      <div className="flex flex-col justify-between">
        <div>
          <h1 className="text-2xl font-bold text-gray-800">
            {product.title}
          </h1>
          <p className="text-xl font-semibold text-blue-600 mt-2">
            {product.price}
          </p>
          <p className="text-gray-600 mt-4">
            {product.description}
          </p>
        </div>

        <button className="mt-6 bg-blue-600 text-white font-medium py-2 px-4 rounded-lg hover:bg-blue-700">
          Inquire Now
        </button>
      </div>
    </div>
  );
}