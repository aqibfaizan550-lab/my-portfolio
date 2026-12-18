'use client';
import { useEffect, useState } from "react";
import Link from "next/link";
import API from "../../utils/axios";

export default function AdminComponent() {
  const [stats, setStats] = useState({
    productCount: 0,
    orderCount: 0,
    userCount: 0,
  });

  const [loading, setLoading] = useState(false);
  const [error, setError] = useState('');

    useEffect(() => {
        const fetchStats = async () => {
            try {
                setLoading(true);
                const res = await API.get('/admin/stats'); // Backend stats API
                // Seedha res.data set karein kyunki backend se direct object aa raha hai
                setStats(res.data);
            } catch (err) {
                console.error('Stats fetch error:', err);
                setError('Stats load karne mein masla hua ya aap admin authorized nahi hain.');
            } finally {
                setLoading(false);
            }
        };

        fetchStats();
    }, []);

    if (loading) {
        return (
            <div className="bg-white p-8 rounded-3xl shadow-sm border border-gray-200 text-center">
                <p className="text-gray-500 font-medium text-sm">Dashboard stats load ho rahe hain... ⏳</p>
            </div>
        );
    }

    if (error) {
        return (
            <div className="bg-red-50 text-red-600 p-4 rounded-2xl text-xs font-bold border border-red-200">
                {error}
            </div>
        );
    }

    return (      
        <div className="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div className="bg-white p-6 rounded-3xl shadow-sm border border-gray-200 space-y-2">
                <span className="text-xs font-bold text-gray-400 uppercase">Total Products</span>
                <h3 className="text-3xl font-extrabold text-gray-900">{stats.productCount}</h3>
                <Link href="/admin/products" className="text-blue-600 text-xs font-bold hover:underline block pt-2">Manage Products ➔</Link>
            </div>

            <div className="bg-white p-6 rounded-3xl shadow-sm border border-gray-200 space-y-2">
                <span className="text-xs font-bold text-gray-400 uppercase">Total Users</span>
                <h3 className="text-3xl font-extrabold text-gray-900">{stats.userCount}</h3>
                <Link href="/admin/users" className="text-blue-600 text-xs font-bold hover:underline block pt-2">View Users ➔</Link>
            </div>

            <div className="bg-white p-6 rounded-3xl shadow-sm border border-gray-200 space-y-2">
                <span className="text-xs font-bold text-gray-400 uppercase">Total Orders</span>
                {/* Yahan ordersCount ki jagah orderCount kar diya hai */}
                <h3 className="text-3xl font-extrabold text-gray-900">{stats.orderCount}</h3>
                <Link href="/admin/orders" className="text-blue-600 text-xs font-bold hover:underline block pt-2">Manage Orders ➔</Link>
            </div>
        </div>
    );
}