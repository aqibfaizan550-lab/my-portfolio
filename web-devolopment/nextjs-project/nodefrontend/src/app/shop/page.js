import API from '../../../utils/axios';
import Link from 'next/link';

async function getShopData() {
    try {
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
        console.error('Shop data fetch error:', error);
        return { products: [], categories: [], brands: [] };
    }
}

export default async function ShopPage({ searchParams }) {
    // Next.js App Router mein searchParams ko await karna lazmi hai agar asynchronous ho
    const resolvedParams = await searchParams;
    const selectedCategory = resolvedParams?.category;
    const selectedBrand = resolvedParams?.brand;

    const { products, categories, brands } = await getShopData();

    // Server-side filtering logic
    let filteredProducts = products;
    if (selectedCategory) {
        filteredProducts = filteredProducts.filter(
            (p) => p.category === selectedCategory || p.category?._id === selectedCategory
        );
    }
    if (selectedBrand) {
        filteredProducts = filteredProducts.filter(
            (p) => p.brand === selectedBrand || p.brand?._id === selectedBrand
        );
    }

    return (
        <div className="min-h-screen bg-gray-100 py-10 px-4 md:px-8">
            <div className="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-4 gap-8">
                
                {/* --- 1. SIDEBAR FILTERS --- */}
                <div className="bg-white p-6 rounded-3xl shadow-sm border border-gray-200 h-fit space-y-6">
                    <div className="flex justify-between items-center border-b pb-3">
                        <h2 className="text-xl font-extrabold text-gray-900">Filters 🔍</h2>
                        {(selectedCategory || selectedBrand) && (
                            <Link href="/shop" className="text-xs text-blue-600 font-bold hover:underline">
                                Clear All
                            </Link>
                        )}
                    </div>
                    
                    {/* Categories Filter */}
                    <div>
                        <h3 className="font-bold text-sm text-gray-800 mb-3">Categories</h3>
                        <div className="space-y-2 text-sm text-gray-600 max-h-48 overflow-y-auto">
                            <Link 
                                href="/shop" 
                                className={`block px-2 py-1 rounded-lg transition ${!selectedCategory ? 'bg-blue-50 text-blue-600 font-bold' : 'hover:bg-gray-50'}`}
                            >
                                All Categories
                            </Link>
                            {categories.map((cat) => (
                                <Link
                                    key={cat._id}
                                    href={`/shop?category=${cat._id}`}
                                    className={`block px-2 py-1 rounded-lg transition ${selectedCategory === cat._id ? 'bg-blue-50 text-blue-600 font-bold' : 'hover:bg-gray-50'}`}
                                >
                                    {cat.name}
                                </Link>
                            ))}
                        </div>
                    </div>

                    {/* Brands Filter */}
                    <div>
                        <h3 className="font-bold text-sm text-gray-800 mb-3">Brands</h3>
                        <div className="space-y-2 text-sm text-gray-600 max-h-48 overflow-y-auto">
                            <Link 
                                href="/shop" 
                                className={`block px-2 py-1 rounded-lg transition ${!selectedBrand ? 'bg-blue-50 text-blue-600 font-bold' : 'hover:bg-gray-50'}`}
                            >
                                All Brands
                            </Link>
                            {brands.map((brand) => (
                                <Link
                                    key={brand._id}
                                    href={`/shop?brand=${brand._id}`}
                                    className={`block px-2 py-1 rounded-lg transition ${selectedBrand === brand._id ? 'bg-blue-50 text-blue-600 font-bold' : 'hover:bg-gray-50'}`}
                                >
                                    {brand.name}
                                </Link>
                            ))}
                        </div>
                    </div>
                </div>

                {/* --- 2. MAIN PRODUCT DISPLAY AREA --- */}
                <div className="md:col-span-3 space-y-6">
                    <div className="bg-white p-4 rounded-2xl shadow-sm border border-gray-200 flex justify-between items-center">
                        <span className="font-semibold text-sm text-gray-700">
                            Showing <span className="text-blue-600 font-bold">{filteredProducts.length}</span> products
                        </span>
                        <select className="border border-gray-200 bg-gray-50 rounded-xl px-4 py-2 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-blue-600">
                            <option>Sort by: Latest</option>
                            <option>Price: Low to High</option>
                            <option>Price: High to Low</option>
                        </select>
                    </div>

                    {filteredProducts.length === 0 ? (
                        <div className="bg-white p-12 rounded-3xl shadow-sm border border-gray-200 text-center">
                            <p className="text-gray-500 text-lg">Is filter ke mutabiq koi product available nahi hai.</p>
                        </div>
                    ) : (
                        <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                            {filteredProducts.map((product) => (
                                <div key={product._id} className="bg-white rounded-2xl shadow-sm border border-gray-200 p-4 flex flex-col justify-between hover:shadow-xl transition-all duration-300 group">
                                    <div>
                                        <div className="h-44 bg-gray-100 rounded-xl mb-4 flex items-center justify-center text-gray-400 font-medium group-hover:bg-blue-50 transition">
                                            📦 Product Image
                                        </div>
                                        <h3 className="font-bold text-gray-900 mb-1 text-base">{product.title}</h3>
                                        <p className="text-gray-500 text-xs line-clamp-2 mb-4 leading-relaxed">{product.description}</p>
                                    </div>
                                    <div className="flex justify-between items-center pt-3 border-t border-gray-100">
                                        <span className="text-xl font-extrabold text-blue-600">${product.price}</span>
                                        <Link href={`/shop/${product._id}/`} className="bg-gray-900 hover:bg-blue-600 text-white text-xs font-semibold px-4 py-2.5 rounded-xl transition shadow-md">
                                            Add to Cart
                                        </Link>
                                    </div>
                                </div>
                            ))}
                        </div>
                    )}
                </div>

            </div>
        </div>
    );
}