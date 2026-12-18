import Link from 'next/link';

export default function OrderSuccessPage() {
    return (
        <div className="min-h-screen bg-gray-100 flex items-center justify-center px-4">
            <div className="bg-white p-10 rounded-3xl shadow-sm border border-gray-200 text-center space-y-6 max-w-md w-full">
                {/* Success Icon / Emoji */}
                <div className="w-20 h-20 bg-emerald-50 text-emerald-600 rounded-3xl mx-auto flex items-center justify-center text-3xl shadow-inner">
                    🎉
                </div>

                <div className="space-y-2">
                    <h1 className="text-2xl font-extrabold text-gray-900">Order Successful!</h1>
                    <p className="text-gray-500 text-sm leading-relaxed">
                        Aapka order kamiyabi se place ho gaya hai. Hum jald hi aapko delivery ke hawale se update karenge.
                    </p>
                </div>

                <div className="pt-4 flex flex-col gap-3">
                    <Link 
                        href="/shop" 
                        className="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3.5 rounded-xl shadow-lg shadow-blue-500/25 transition text-sm"
                    >
                        Mazeed Shopping Karein 🛍️
                    </Link>
                    <Link 
                        href="/" 
                        className="w-full bg-gray-50 hover:bg-gray-100 text-gray-700 font-bold py-3.5 rounded-xl transition text-sm border border-gray-200"
                    >
                        Home Page Par Jayein 🏠
                    </Link>
                </div>
            </div>
        </div>
    );
}