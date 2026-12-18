'use client';
import { useState, useEffect } from 'react';
import API from '../../utils/axios';

export default function AdminBrandsClient() {
    const [brands, setBrands] = useState([]);
    const [loading, setLoading] = useState(true);
    const [submitting, setSubmitting] = useState(false);
    
    // Form state mein slug shamil kar diya hai
    const [form, setForm] = useState({ 
        name: '', 
        slug: '',
        logo: '' 
    });
    
    const [error, setError] = useState('');

    const fetchBrands = async () => {
        try {
            setLoading(true);
            const res = await API.get('/brands');
            setBrands(res.data.brands || res.data);
        } catch (err) {
            console.error('Fetch brands error:', err);
            setError('Brands load karne mein masla hua.');
        } finally {
            setLoading(false);
        }
    };

    useEffect(() => {
        fetchBrands();
    }, []);

    // Name change hone par automatic slug generate karne ka function
    const handleNameChange = (e) => {
        const value = e.target.value;
        const generatedSlug = value
            .toLowerCase()
            .trim()
            .replace(/[^\w\s-]/g, '')
            .replace(/[\s_-]+/g, '-')
            .replace(/^-+|-+$/g, '');

        setForm({
            ...form,
            name: value,
            slug: generatedSlug
        });
    };

    const handleSubmit = async (e) => {
        e.preventDefault();
        try {
            setSubmitting(true);
            setError('');

            await API.post('/brands', form);

            setForm({ name: '', slug: '', logo: '' });
            fetchBrands();
        } catch (err) {
            console.error('Brand save error:', err);
            setError(err.response?.data?.message || 'Operation nakam ho gayi.');
        } finally {
            setSubmitting(false);
        }
    };

    return (
        <div className="space-y-8">
            <div className="bg-white p-6 rounded-3xl shadow-sm border border-gray-200 space-y-4">
                <h2 className="text-lg font-bold text-gray-900">Add New Brand ⚡</h2>
                
                {error && (
                    <div className="bg-red-50 text-red-600 p-3 rounded-xl text-xs font-bold border border-red-200">
                        {error}
                    </div>
                )}

                <form onSubmit={handleSubmit} className="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <input 
                        type="text" 
                        placeholder="Brand Name (e.g. Apple)" 
                        required 
                        value={form.name}
                        onChange={handleNameChange}
                        className="bg-gray-50 border border-gray-200 p-3.5 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-600"
                    />

                    {/* Auto-generated Slug Input */}
                    <input 
                        type="text" 
                        placeholder="Slug (Auto-generated)" 
                        required 
                        value={form.slug}
                        onChange={(e) => setForm({...form, slug: e.target.value})}
                        className="bg-gray-100 border border-gray-200 p-3.5 rounded-xl text-sm text-gray-500 focus:outline-none"
                    />

                    <input 
                        type="text" 
                        placeholder="Logo URL (Optional)" 
                        value={form.logo}
                        onChange={(e) => setForm({...form, logo: e.target.value})}
                        className="bg-gray-50 border border-gray-200 p-3.5 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-600"
                    />
                    <div className="md:col-span-3">
                        <button 
                            type="submit" 
                            disabled={submitting}
                            className="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3.5 rounded-xl text-sm transition shadow-lg shadow-blue-500/25 disabled:opacity-50"
                        >
                            {submitting ? 'Saving...' : 'Add Brand 🚀'}
                        </button>
                    </div>
                </form>
            </div>

            <div className="bg-white rounded-3xl shadow-sm border border-gray-200 p-6 space-y-6">
                <h2 className="text-lg font-bold text-gray-900">All Brands ({brands.length})</h2>
                
                {loading ? (
                    <p className="text-gray-500 text-sm text-center py-6">Brands load ho rahe hain... ⏳</p>
                ) : brands.length === 0 ? (
                    <p className="text-gray-400 text-sm text-center py-6">Koi brand nahi mila! 🔍</p>
                ) : (
                    <div className="overflow-x-auto">
                        <table className="w-full text-left text-sm">
                            <thead>
                                <tr className="border-b border-gray-100 text-gray-400 uppercase text-xs">
                                    <th className="pb-3 font-bold">Brand Name</th>
                                    <th className="pb-3 font-bold">Slug</th>
                                    <th className="pb-3 font-bold">Logo</th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-gray-100">
                                {brands.map((b) => (
                                    <tr key={b._id} className="hover:bg-gray-50">
                                        <td className="py-4 font-bold text-gray-800">{b.name}</td>
                                        <td className="py-4 text-xs text-blue-600 font-mono">{b.slug}</td>
                                        <td className="py-4 text-xs text-gray-400">
                                            {b.logo && b.logo.startsWith('data:image') ? (
                                                // Agar base64 image hai toh choti image dikhaye ga
                                                <img src={b.logo} alt={b.name} className="w-8 h-8 object-cover rounded-lg border" />
                                            ) : b.logo ? (
                                                // Agar normal URL ya text hai
                                                <span className="truncate max-w-xs block">{b.logo}</span>
                                            ) : (
                                                'N/A'
                                            )}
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