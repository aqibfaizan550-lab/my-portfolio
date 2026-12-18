'use client';
import { useState, useEffect } from 'react';
import API from '../../utils/axios';

export default function AdminOrdersClient() {
    const [orders, setOrders] = useState([]);
    const [loading, setLoading] = useState(true);
    const [error, setError] = useState('');
    const [updatingId, setUpdatingId] = useState(null);
    const [deletingId, setDeletingId] = useState(null);

    const fetchOrders = async () => {
        try {
            setLoading(true);
            const res = await API.get('/orders');
            setOrders(res.data.order || res.data.orders || res.data);
        } catch (err) {
            console.error('Fetch orders error:', err);
            setError('Orders load karne mein masla hua.');
        } finally {
            setLoading(false);
        }
    };

    useEffect(() => {
        fetchOrders();
    }, []);

    // Order Status Update karne ka function
    const handleStatusChange = async (orderId, newStatus) => {
        try {
            setUpdatingId(orderId);
            setError('');
            
            await API.put(`/orders/${orderId}/status`, { status: newStatus });
            
            // Yahan status ki jagah orderStatus update hoga
            setOrders(orders.map(order => 
                order._id === orderId ? { ...order, orderStatus: newStatus } : order
            ));
        } catch (err) {
            console.error('Update status error:', err);
            setError(err.response?.data?.message || 'Status update karne mein nakam rahe.');
        } finally {
            setUpdatingId(null);
        }
    };

    // Order Delete karne ka function
    const handleDeleteOrder = async (orderId) => {
        if (!confirm('Kya aap waqai yeh order delete karna chahte hain?')) return;
        try {
            setDeletingId(orderId);
            setError('');

            await API.delete(`/orders/${orderId}`);

            setOrders(orders.filter(order => order._id !== orderId));
        } catch (err) {
            console.error('Delete order error:', err);
            setError(err.response?.data?.message || 'Order delete karne mein nakam rahe.');
        } finally {
            setDeletingId(null);
        }
    };

    return (
        <div className="space-y-8">
            <div className="bg-white rounded-3xl shadow-sm border border-gray-200 p-6 space-y-6">
                <h2 className="text-lg font-bold text-gray-900">All Orders ({orders.length})</h2>
                
                {error && (
                    <div className="bg-red-50 text-red-600 p-3 rounded-xl text-xs font-bold border border-red-200">
                        {error}
                    </div>
                )}

                {loading ? (
                    <p className="text-gray-500 text-sm text-center py-6">Orders load ho rahe hain... ⏳</p>
                ) : orders.length === 0 ? (
                    <p className="text-gray-400 text-sm text-center py-6">Koi order nahi mila! 🔍</p>
                ) : (
                    <div className="overflow-x-auto">
                        <table className="w-full text-left text-sm">
                            <thead>
                                <tr className="border-b border-gray-100 text-gray-400 uppercase text-xs">
                                    <th className="pb-3 font-bold">Order ID</th>
                                    <th className="pb-3 font-bold">Customer</th>
                                    <th className="pb-3 font-bold">Total Items</th>
                                    <th className="pb-3 font-bold">Current Status</th>
                                    <th className="pb-3 font-bold text-right">Actions (Status & Delete)</th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-gray-100">
                                {orders.map((order) => {
                                    // Schema ke mutabiq orderStatus use kar rahe hain
                                    const currentStatus = order.orderStatus || 'Processing';
                                    return (
                                        <tr key={order._id} className="hover:bg-gray-50">
                                            <td className="py-4 font-mono text-xs text-blue-600 font-bold">
                                                #{order._id.slice(-6).toUpperCase()}
                                            </td>
                                            <td className="py-4">
                                                <p className="font-bold text-gray-800">{order.user?.name || 'Guest User'}</p>
                                                <p className="text-xs text-gray-400">{order.user?.email || 'N/A'}</p>
                                            </td>
                                            <td className="py-4 text-xs font-bold text-gray-600">
                                                {order.orderItems?.length || 0} Products
                                            </td>
                                            <td className="py-4">
                                                <span className={`text-xs font-extrabold px-3 py-1.5 rounded-xl border ${
                                                    currentStatus === 'Delivered'
                                                        ? 'bg-green-50 text-green-700 border-green-100'
                                                        : currentStatus === 'Cancelled'
                                                        ? 'bg-red-50 text-red-700 border-red-100'
                                                        : 'bg-amber-50 text-amber-700 border-amber-100'
                                                }`}>
                                                    {currentStatus}
                                                </span>
                                            </td>
                                            <td className="py-4 text-right space-x-2">
                                                {/* Status Dropdown */}
                                                <select
                                                    value={currentStatus}
                                                    disabled={updatingId === order._id}
                                                    onChange={(e) => handleStatusChange(order._id, e.target.value)}
                                                    className="bg-gray-50 border border-gray-200 text-xs font-bold p-2 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-600 text-gray-700 inline-block"
                                                >
                                                    <option value="Processing">Processing</option>
                                                    <option value="Shipped">Shipped</option>
                                                    <option value="Delivered">Delivered</option>
                                                    <option value="Cancelled">Cancelled</option>
                                                </select>

                                                {/* Delete Button */}
                                                <button
                                                    onClick={() => handleDeleteOrder(order._id)}
                                                    disabled={deletingId === order._id}
                                                    title="Delete Order"
                                                    className="bg-red-50 hover:bg-red-100 text-red-600 font-extrabold px-3 py-2 rounded-xl text-xs transition border border-red-200 inline-block disabled:opacity-50"
                                                >
                                                    {deletingId === order._id ? '...' : '✕'}
                                                </button>
                                            </td>
                                        </tr>
                                    );
                                })}
                            </tbody>
                        </table>
                    </div>
                )}
            </div>
        </div>
    );
}