import Link from 'next/link';
import AdminSidebar from '../../component/AdminSidebar';
import AdminComponent from '../../component/AdminProductsClient';

export default function AdminDashboardPage() {
    return (
        <div className="min-h-screen bg-gray-100 flex">
            <AdminSidebar />

            <main className="flex-1 p-6 md:p-10 space-y-8">
                <div className="bg-white p-6 rounded-3xl shadow-sm border border-gray-200 flex justify-between items-center">
                    <div>
                        <h1 className="text-2xl font-extrabold text-gray-900">Admin Dashboard 📊</h1>
                        <p className="text-gray-500 text-sm mt-1">Client-side dynamic data fetching component.</p>
                    </div>
                    <Link href="/" className="bg-gray-100 text-gray-700 hover:bg-gray-200 font-bold px-4 py-2 rounded-xl text-xs transition">
                        Website Par Jayein ➔
                    </Link>
                </div>

                <AdminComponent />
            </main>
        </div>
    );
}