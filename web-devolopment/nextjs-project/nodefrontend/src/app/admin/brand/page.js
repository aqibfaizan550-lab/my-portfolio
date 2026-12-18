import Link from 'next/link';
import AdminSidebar from '../../../component/AdminSidebar'; // Path apne folder ke mutabiq check kar lein
import AdminBrandsClient from '@/component/AdminBrandClient';

export default function AdminBrandsPage() {
    return (
        <div className="min-h-screen bg-gray-100 flex">
            <AdminSidebar />

            <main className="flex-1 p-6 md:p-10 space-y-8 max-w-6xl mx-auto">
                <div className="flex justify-between items-center bg-white p-6 rounded-3xl shadow-sm border border-gray-200">
                    <div>
                        <h1 className="text-2xl font-extrabold text-gray-900">Manage Brands 🏷️</h1>
                        <p className="text-gray-500 text-sm mt-1">Naye brands add karein aur unki list dekhein.</p>
                    </div>
                    <Link href="/admin" className="bg-gray-100 text-gray-700 hover:bg-gray-200 font-bold px-4 py-2 rounded-xl text-xs transition">
                        ← Dashboard
                    </Link>
                </div>

                <AdminBrandsClient />
            </main>
        </div>
    );
}