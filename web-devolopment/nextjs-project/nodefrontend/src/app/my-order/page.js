'use client';
import API from "../../../utils/axios";
import { useEffect, useState } from "react";

function OrderPage() {
  const [orders, setOrders] = useState([]); // <-- 1. Orders store karne ke liye state
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState('');

  // 2. Fetch function
  async function getOrder() {
    try {
      setLoading(true);
      const res = await API.get('/orders/myorders'); // <-- Apne route ke mutabiq endpoint check kar lena ('/orders' ya '/orders/myorders')
      
      if (res.data.success) {
        setOrders(res.data.orders);
      }
    } catch (err) {
      setError(err.response?.data?.message || 'Orders fetch karne mein masla ho gaya!');
    } finally {
      setLoading(false);
    }
  }

  // 3. useEffect hook taake page khulte hi call ho
  useEffect(() => {
    getOrder();
  }, []);

  if (loading) {
    return <div className="text-center py-20 font-bold">Orders load ho rahe hain... 🔄</div>;
  }

  if (error) {
    return <div className="text-center py-20 text-red-500 font-bold">{error}</div>;
  }

  return (
    <div className="bg-gray-100 min-h-screen py-12 px-4 md:px-8">
      <div className="max-w-4xl mx-auto space-y-6">
        
        {/* Header */}
        <div className="bg-white p-6 rounded-3xl shadow-sm border border-gray-200 flex justify-between items-center">
          <div>
            <h1 className="text-2xl md:text-3xl font-extrabold text-gray-900">My Orders 📦</h1>
            <p className="text-gray-500 text-sm mt-1">Aapke tamam pichle orders ki history.</p>
          </div>
          <a href="/shop" className="bg-blue-50 text-blue-600 hover:bg-blue-100 font-bold px-4 py-2.5 rounded-xl text-xs transition">
            Shop More ➔
          </a>
        </div>

        {/* Dynamic Orders List */}
        <div className="space-y-4">
          {orders.length === 0 ? (
            <div className="bg-white p-8 rounded-3xl text-center text-gray-500 font-medium">
              Koi order mojood nahi hai!
            </div>
          ) : (
            orders.map((order) => {
              const isDelivered = order.orderStatus === 'Delivered';
              const badgeBg = isDelivered ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-amber-50 text-amber-700 border-amber-200';
              const badgeIcon = isDelivered ? '✅' : '⏳';

              return (
                <div key={order._id} className="bg-white rounded-3xl shadow-sm border border-gray-200 p-6 md:p-8 space-y-6">
                  
                  {/* Order Header */}
                  <div className="flex flex-col sm:flex-row justify-between items-start sm:items-center pb-4 border-b border-gray-100 gap-2">
                    <div>
                      <span className="text-xs font-bold uppercase text-gray-400">Order ID</span>
                      <h2 className="text-sm font-extrabold text-gray-800">#{order._id}</h2>
                      <span className="text-xs text-gray-500">
                        Placed on: {new Date(order.createdAt).toLocaleDateString('en-US', { month: 'short', day: '2-digit', year: 'numeric' })}
                      </span>
                    </div>
                    <span className={`${badgeBg} text-xs font-bold uppercase tracking-wider py-1.5 px-3 rounded-full border`}>
                      {badgeIcon} {order.orderStatus}
                    </span>
                  </div>

                  {/* Order Items Loop */}
                  <div className="space-y-3">
                    {order.orderItems.map((item, index) => (
                      <div key={index} className="flex justify-between items-center text-sm">
                        <div className="flex items-center gap-3">
                          <div className="w-12 h-12 bg-gray-100 rounded-xl flex items-center justify-center text-gray-400 font-bold">📦</div>
                          <div>
                            <h4 className="font-bold text-gray-900">{item.product?.name || 'Product'}</h4>
                            <p className="text-xs text-gray-500">Qty: {item.quantity}</p>
                          </div>
                        </div>
                        <span className="font-extrabold text-gray-900">${(item.price * item.quantity).toFixed(2)}</span>
                      </div>
                    ))}
                  </div>

                  {/* Shipping & Total */}
                  <div className="pt-4 border-t border-gray-100 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                    <div className="text-xs text-gray-500">
                      <span className="font-bold text-gray-700">Shipping Address:</span> {order.shippingAddress.address}, {order.shippingAddress.city}
                    </div>
                    <div className="text-right">
                      <span className="text-xs text-gray-500 block">Total Amount</span>
                      <span className="text-lg font-extrabold text-blue-600">${order.totalPrice.toFixed(2)}</span>
                    </div>
                  </div>

                </div>
              );
            })
          )}
        </div>

      </div>
    </div>
  );
}

export default OrderPage;