import API from '../../utils/axios';
import Link from 'next/link';

async function getHomeData() {
    try {
        // Parallel requests se products, categories aur brands fetch karna
        const [prodRes, catRes, brandRes] = await Promise.all([
            API.get('/products').catch(() => ({ data: { products: [] } })),
            API.get('/categories').catch(() => ({ data: { categories: [] } })),
            API.get('/brands').catch(() => ({ data: { brands: [] } }))
        ]);

        return {
            products: prodRes.data.products || [],
            categories: catRes.data.categories || [],
            brands: brandRes.data.brands || []
        };
    } catch (error) {
        console.error('Home data fetch error:', error);
        return { products: [], categories: [], brands: [] };
    }
}

export default async function HomePage() {
    const { products, categories, brands } = await getHomeData();

    return (
        <div className="min-h-screen bg-gray-100 pb-16">
            {/* Hero Banner */}
            <div className="bg-gradient-to-r from-blue-700 to-indigo-800 text-white py-16 px-8 text-center shadow-md">
                <h1 className="text-4xl md:text-5xl font-extrabold mb-4">Mega Sale is Live! 🚀</h1>
                <p className="text-lg text-blue-100 max-w-2xl mx-auto mb-8">
                    Behtareen products sabse kum qeemat par. Aaj hi apna order place karein!
                </p>
                <Link href="/shop" className="bg-amber-400 hover:bg-amber-500 text-gray-900 font-bold px-8 py-3.5 rounded-xl shadow-lg transition">
                    Shop Now
                </Link>
            </div>

            <div className="max-w-7xl mx-auto px-4 md:px-8 mt-10 space-y-12">
                {/* Categories Section */}
                <div>
                    <h2 className="text-2xl font-bold text-gray-900 mb-6">Popular Categories</h2>
                    {categories.length === 0 ? (
                        <p className="text-gray-500 text-sm">Koi category available nahi hai.</p>
                    ) : (
                        <div className="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-4">
                            {categories.map((cat) => (
                                <Link href={`/shop?category=${cat._id}`} key={cat._id} className="bg-white p-6 rounded-2xl shadow-sm border border-gray-200 text-center hover:shadow-md hover:border-blue-500 transition group">
                                    <div className="text-4xl mb-3 group-hover:scale-110 transition">📦</div>
                                    <h3 className="font-semibold text-gray-800 text-sm">{cat.name}</h3>
                                </Link>
                            ))}
                        </div>
                    )}
                </div>

                {/* Featured Products */}
                <div>
                    <div className="flex justify-between items-center mb-6">
                        <h2 className="text-2xl font-bold text-gray-900">Featured Products</h2>
                        <Link href="/shop" className="text-blue-600 font-semibold hover:underline">View All &rarr;</Link>
                    </div>
                    {products.length === 0 ? (
                        <p className="text-gray-500 text-sm">Koi product available nahi hai.</p>
                    ) : (
                        <div className="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
                            {products.slice(0, 4).map((product) => (
                                <div key={product._id} className="bg-white rounded-2xl shadow-sm border border-gray-200 p-4 flex flex-col justify-between hover:shadow-md transition">
                                    <div>
                                        <div className="h-40 bg-gray-100 rounded-xl mb-4 flex items-center justify-center text-gray-400 font-medium">Product Image</div>
                                        <h3 className="font-bold text-gray-800 mb-1">{product.title}</h3>
                                        <p className="text-gray-500 text-xs line-clamp-2 mb-3">{product.description}</p>
                                    </div>
                                    <div className="flex justify-between items-center mt-2 pt-3 border-t border-gray-100">
                                        <span className="text-xl font-extrabold text-blue-600">${product.price}</span>
                                        <button className="bg-gray-900 hover:bg-blue-600 text-white text-xs font-semibold px-3.5 py-2 rounded-lg transition">Add to Cart</button>
                                    </div>
                                </div>
                            ))}
                        </div>
                    )}
                </div>

                {/* Top Brands Section */}
                <div>
                    <h2 className="text-2xl font-bold text-gray-900 mb-6">Top Official Brands</h2>
                    {brands.length === 0 ? (
                        <p className="text-gray-500 text-sm">Koi brand available nahi hai.</p>
                    ) : (
                        <div className="grid grid-cols-3 md:grid-cols-6 gap-4">
                            {brands.map((brand) => (
                                <div key={brand._id} className="bg-white py-6 px-4 rounded-2xl shadow-sm border border-gray-200 text-center font-bold text-gray-700 hover:text-blue-600 transition">
                                    {brand.name}
                                </div>
                            ))}
                        </div>
                    )}
                </div>
            </div>
        </div>
    );
}