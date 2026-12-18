import Link from 'next/link';
import ProductClientView from './productClientView'; // Neeche wala client component import karein

// Server-side data fetching function
async function getProduct(id) {
    try {
        // Agar aapka backend Express/Node par alag port par chal raha hai (jaise http://localhost:5000)
        // toh poora URL dein, warna absolute URL use karein
        const res = await fetch(`http://localhost:4000/api/products/${id}`, {
            cache: 'no-store' // Har request par fresh data laane ke liye
        });
        
        if (!res.ok) return null;
        const data = await res.json();
        return data.product || data;
    } catch (error) {
        console.error('Server fetch error:', error);
        return null;
    }
}

export default async function ProductDetailPage({ params }) {
    // Next.js App Router mein params ko await karna zaroori hai
    const resolvedParams = await params;
    const productId = resolvedParams?.id;

    const product = await getProduct(productId);

    if (!product) {
        return (
            <div className="min-h-screen bg-gray-100 flex items-center justify-center px-4">
                <div className="bg-white p-10 rounded-3xl shadow-sm border border-gray-200 text-center space-y-4 max-w-md">
                    <h2 className="text-2xl font-bold text-gray-900">Product Nahi Mila 😕</h2>
                    <p className="text-gray-500 text-sm">Yeh product shayad delete ho chuka hai ya URL galat hai.</p>
                    <Link href="/shop" className="inline-block bg-blue-600 text-white text-xs font-bold px-6 py-3 rounded-xl hover:bg-blue-700 transition">
                        Wapas Shop Par Jayein
                    </Link>
                </div>
            </div>
        );
    }

    return (
        <div className="min-h-screen bg-gray-100 py-12 px-4 md:px-8">
            <div className="max-w-6xl mx-auto space-y-8">
                
                {/* Breadcrumb Navigation */}
                <div className="text-sm text-gray-500 flex items-center gap-2">
                    <Link href="/" className="hover:text-blue-600">Home</Link>
                    <span>/</span>
                    <Link href="/shop" className="hover:text-blue-600">Shop</Link>
                    <span>/</span>
                    <span className="text-gray-900 font-semibold truncate max-w-xs">{product.title}</span>
                </div>

                {/* Product Detail Card (Client Interactive Part) */}
                <ProductClientView product={product} productId={productId} />

            </div>
        </div>
    );
}