'use client';
import { useState, useEffect } from 'react';
import API from '../../utils/axios';

export default function AdminUsersClient() {
    const [users, setUsers] = useState([]);
    const [loading, setLoading] = useState(true);
    const [error, setError] = useState('');

    const fetchUsers = async () => {
        try {
            setLoading(true);
            const res = await API.get('/admin/user'); // Aapka bataya hua API endpoint
            setUsers(res.data.users || res.data);
        } catch (err) {
            console.error('Fetch users error:', err);
            setError('Users load karne mein masla hua.');
        } finally {
            setLoading(false);
        }
    };

    useEffect(() => {
        fetchUsers();
    }, []);

    return (
        <div className="space-y-8">
            {/* Users Table Card */}
            <div className="bg-white rounded-3xl shadow-sm border border-gray-200 p-6 space-y-6">
                <h2 className="text-lg font-bold text-gray-900">All Registered Users ({users.length})</h2>
                
                {error && (
                    <div className="bg-red-50 text-red-600 p-3 rounded-xl text-xs font-bold border border-red-200">
                        {error}
                    </div>
                )}

                {loading ? (
                    <p className="text-gray-500 text-sm text-center py-6">Users load ho rahe hain... ⏳</p>
                ) : users.length === 0 ? (
                    <p className="text-gray-400 text-sm text-center py-6">Koi user nahi mila! 🔍</p>
                ) : (
                    <div className="overflow-x-auto">
                        <table className="w-full text-left text-sm">
                            <thead>
                                <tr className="border-b border-gray-100 text-gray-400 uppercase text-xs">
                                    <th className="pb-3 font-bold">Name</th>
                                    <th className="pb-3 font-bold">Email</th>
                                    <th className="pb-3 font-bold">Role</th>
                                    <th className="pb-3 font-bold">Joined At</th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-gray-100">
                                {users.map((u) => (
                                    <tr key={u._id} className="hover:bg-gray-50">
                                        <td className="py-4 font-bold text-gray-800">{u.name}</td>
                                        <td className="py-4 text-xs text-gray-600">{u.email}</td>
                                        <td className="py-4">
                                            <span className={`text-xs font-extrabold px-3 py-1.5 rounded-xl border ${
                                                u.role === 'admin' 
                                                    ? 'bg-purple-50 text-purple-700 border-purple-100' 
                                                    : 'bg-gray-100 text-gray-800 border-gray-200'
                                            }`}>
                                                {u.role || 'user'}
                                            </span>
                                        </td>
                                        <td className="py-4 text-xs text-gray-400">
                                            {u.createdAt ? new Date(u.createdAt).toLocaleDateString() : 'N/A'}
                                        </td>
                                    </tr>
                                ))}
                            </tbody>
                        </table>
                    </div>
                )}
            </div>
        </div>
    );
}