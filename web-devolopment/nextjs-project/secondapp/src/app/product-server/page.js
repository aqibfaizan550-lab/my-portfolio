// app/product-server/page.jsx
import Link from "next/link";
// 1. Correct import name: getProducts
import { getProducts } from "../api-service/ProductApi"; 

export const metadata = {
  title: "Product Server",
  description: "Product Server of our website",
};

export default async function ProductServerPage() {
  // 2. Call getProducts()
  const products = await getProducts();

  if (!products || products.length === 0) {
    return <h2 className="text-red-500 font-bold text-center py-10">NO DATA FOUND</h2>;
  }

  return (
    <div className="p-5">
      <h1 className="text-2xl font-bold mb-4 text-center">Product Server</h1>
      <div className="grid grid-cols-1 md:grid-cols-3 gap-4">
        {products.map((item) => (
          <div key={item.id} className="p-4 border rounded shadow">
            <img src={item.thumbnail} alt={item.title} className="w-full h-40 object-cover mb-2" />
            <h3 className="font-bold">{item.title}</h3>
            <p className="text-green-600 font-semibold">${item.price}</p>
            <Link href={`/product-server/${item.id}`} className="text-blue-500 underline mt-2 inline-block">
              Read More
            </Link>
          </div>
        ))}
      </div>
    </div>
  );
}