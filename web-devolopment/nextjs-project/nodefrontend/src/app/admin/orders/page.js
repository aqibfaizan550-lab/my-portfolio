import Link from 'next/link';
import AdminSidebar from '../../../component/AdminSidebar';
import AdminOrdersClient from '@/component/AdminOrderClient';

export default function AdminOrdersPage() {
    return (
        <div className="min-h-screen bg-gray-100 flex">
            {/* Sidebar */}
            <AdminSidebar />

            {/* Main Content */}
            <main className="flex-1 p-6 md:p-10 space-y-8 max-w-6xl mx-auto">
                <div className="flex justify-between items-center bg-white p-6 rounded-3xl shadow-sm border border-gray-200">
                    <div>
                        <h1 className="text-2xl font-extrabold text-gray-900">Order Management 📦</h1>
                        <p className="text-gray-500 text-sm mt-1">Tamam customer orders ko track aur update karein.</p>
                    </div>
                    <Link href="/admin" className="bg-gray-100 text-gray-700 hover:bg-gray-200 font-bold px-4 py-2 rounded-xl text-xs transition">
                        ← Dashboard
                    </Link>
                </div>

                {/* Orders Client Component */}
                <AdminOrdersClient />
            </main>
        </div>
    );
}