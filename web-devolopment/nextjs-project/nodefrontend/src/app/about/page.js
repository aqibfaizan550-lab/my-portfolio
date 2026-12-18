import React from 'react'

function page() {
  return (
        <div className="min-h-screen bg-gray-100 py-16 px-4 md:px-8">
            <div className="max-w-4xl mx-auto space-y-10">
                
                {/* Header Section */}
                <div className="bg-white rounded-3xl shadow-sm border border-gray-200 p-8 md:p-12 text-center">
                    <span className="bg-blue-100 text-blue-700 text-xs font-bold uppercase tracking-widest py-1.5 px-4 rounded-full">
                        About A-Store
                    </span>
                    <h1 className="text-4xl font-extrabold text-gray-900 mt-4 mb-4">
                        Building The Future of E-Commerce 🚀
                    </h1>
                    <p className="text-gray-600 text-lg max-w-2xl mx-auto leading-relaxed">
                        Hum ek modern aur high-performance e-commerce platform hain jo aapko behtareen products aur sabse fast shopping experience faraham karta hai.
                    </p>
                </div>

                {/* Detailed Information Section */}
                <div className="bg-white rounded-3xl shadow-sm border border-gray-200 p-8 md:p-12 space-y-6 text-gray-700 leading-relaxed text-base">
                    <h2 className="text-2xl font-bold text-gray-900">Hamari Technology aur Architecture</h2>
                    <p>
                        A-Store ka backend poori tarah se <b>Node.js, Express, aur MongoDB</b> par mabni hai jo secure REST APIs aur robust data management provide karta hai. Iska frontend <b>Next.js (App Router)</b> par tayar kiya gaya hai taake aapko lightning-fast Server-Side Rendering (SSR) aur behtareen SEO optimization mil sake.
                    </p>
                    
                    <h2 className="text-2xl font-bold text-gray-900 pt-4">Hamein Kyun Chunein?</h2>
                    <div className="grid grid-cols-1 md:grid-cols-2 gap-6 pt-2">
                        <div className="bg-gray-50 p-6 rounded-2xl border border-gray-100">
                            <h3 className="font-bold text-gray-900 mb-2">⚡ Blazing Fast Speed</h3>
                            <p className="text-sm text-gray-600">Next.js ki modern caching aur optimization ki wajah se pages instant load hote hain.</p>
                        </div>
                        <div className="bg-gray-50 p-6 rounded-2xl border border-gray-100">
                            <h3 className="font-bold text-gray-900 mb-2">🔒 Secure & Reliable</h3>
                            <p className="text-sm text-gray-600">JWT Authentication aur secure database queries ke sath aapka data hamesha mehfooz rehta hai.</p>
                        </div>
                        <div className="bg-gray-50 p-6 rounded-2xl border border-gray-100">
                            <h3 className="font-bold text-gray-900 mb-2">📦 Verified Products</h3>
                            <p className="text-sm text-gray-600">Categories aur Brands ke zariye aap apne pasandida products easily filter kar sakte hain.</p>
                        </div>
                        <div className="bg-gray-50 p-6 rounded-2xl border border-gray-100">
                            <h3 className="font-bold text-gray-900 mb-2">🛡️ Admin Dashboard</h3>
                            <p className="text-sm text-gray-600">Products CRUD aur order management ke liye aik mukammal aur asan admin panel.</p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
  )
}

export default page
