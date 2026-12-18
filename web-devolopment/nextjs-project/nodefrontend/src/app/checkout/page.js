'use client';
import { useState } from "react";
import { useRouter } from "next/navigation";
import API from "../../../utils/axios";

export default function CheckoutPage() {
  const router = useRouter();
  
  // State mein postal ki jagah postalCode kar diya taake match ho jaye
  const [address, setAddress] = useState({
    address: '',
    city: '',
    postalCode: '',
    country: ''
  });
  
  const [error, setError] = useState('');
  const [loading, setLoading] = useState(false);

  async function handlecheckoutsublit(e){
    e.preventDefault();
    try{
      setLoading(true);
      setError('');
      const res = await API.post('/orders', {
        shippingAddress: address
      });

      if(res.data.success){
        router.push('/order-success');
      }
    }catch(err){
      setError(err.response?.data?.message || 'Checkout failed');
    }finally{
      setLoading(false);
    }
  }

  return (
    <div className="min-h-screen bg-gray-100 py-12 px-4 md:px-8">
      <div className="max-w-xl mx-auto bg-white p-8 rounded-3xl shadow-sm border border-gray-200 space-y-6">
        <div>
          <h1 className="text-2xl font-extrabold text-gray-900">Checkout Details ⚡</h1>
          <p className="text-gray-500 text-sm mt-1">Apna delivery address enter karein.</p>
        </div>

        {error && <div className="bg-red-50 text-red-600 p-3 rounded-xl text-xs font-bold">{error}</div>}

        <form onSubmit={handlecheckoutsublit} className="space-y-4">
          <div>
            <label className="block text-xs font-bold uppercase text-gray-700 mb-2">Street Address</label>
            <input 
              type="text" 
              required 
              className="w-full bg-gray-50 border border-gray-200 p-3.5 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-600" 
              placeholder="House # 123, Street # 4"
              value={address.address}
              onChange={(e) => setAddress({...address, address: e.target.value})} 
            />
          </div>
          <div className="grid grid-cols-2 gap-4">
            <div>
              <label className="block text-xs font-bold uppercase text-gray-700 mb-2">City</label>
              <input 
                type="text" 
                required 
                className="w-full bg-gray-50 border border-gray-200 p-3.5 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-600" 
                placeholder="Karachi"
                value={address.city}
                onChange={(e) => setAddress({...address, city: e.target.value})} 
              />
            </div>
            <div>
              <label className="block text-xs font-bold uppercase text-gray-700 mb-2">Postal Code</label>
              <input 
                type="text" 
                required 
                className="w-full bg-gray-50 border border-gray-200 p-3.5 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-600" 
                placeholder="74000"
                value={address.postalCode}
                onChange={(e) => setAddress({...address, postalCode: e.target.value})} 
              />
            </div>
          </div>
          <div>
            <label className="block text-xs font-bold uppercase text-gray-700 mb-2">Country</label>
            <input 
              type="text" 
              required 
              className="w-full bg-gray-50 border border-gray-200 p-3.5 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-600" 
              placeholder="Pakistan"
              value={address.country}
              onChange={(e) => setAddress({...address, country: e.target.value})} 
            />
          </div>

          <button 
            type="submit" 
            disabled={loading}
            className="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 rounded-xl text-sm transition shadow-lg shadow-blue-500/25 disabled:opacity-50"
          >
            {loading ? 'Processing Order...' : 'Place Order Now 🚀'}
          </button>
        </form>
      </div>
    </div>
  );
}