'use client';
import { useState, useEffect } from 'react';
import API from '../../utils/axios';

export default function AdminCategoriesClient() {
    const [categories, setCategories] = useState([]);
    const [loading, setLoading] = useState(true);
    const [submitting, setSubmitting] = useState(false);
    
    // Form state mein ab slug bhi shamil hai
    const [form, setForm] = useState({ 
        name: '', 
        slug: '',
        description: '' 
    });
    
    const [error, setError] = useState('');

    const fetchCategories = async () => {
        try {
            setLoading(true);
            const res = await API.get('/categories');
            setCategories(res.data.categories || res.data);
        } catch (err) {
            console.error('Fetch categories error:', err);
            setError('Categories load karne mein masla hua.');
        } finally {
            setLoading(false);
        }
    };

    useEffect(() => {
        fetchCategories();
    }, []);

    // Name change hone par automatically slug generate karne ka function
    const handleNameChange = (e) => {
        const value = e.target.value;
        const generatedSlug = value
            .toLowerCase()
            .trim()
            .replace(/[^\w\s-]/g, '')    // Special characters remove karega
            .replace(/[\s_-]+/g, '-')     // Spaces ko hyphens (-) mein convert karega
            .replace(/^-+|-+$/g, '');     // Start/End ke hyphens remove karega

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

            await API.post('/categories', form); // Ab name aur slug dono sath jayenge

            setForm({ name: '', slug: '', description: '' });
            fetchCategories();
        } catch (err) {
            console.error('Category save error:', err);
            setError(err.response?.data?.message || 'Operation nakam ho gayi.');
        } finally {
            setSubmitting(false);
        }
    };

    return (
        <div className="space-y-8">
            <div className="bg-white p-6 rounded-3xl shadow-sm border border-gray-200 space-y-4">
                <h2 className="text-lg font-bold text-gray-900">Add New Category ⚡</h2>
                
                {error && (
                    <div className="bg-red-50 text-red-600 p-3 rounded-xl text-xs font-bold border border-red-200">
                        {error}
                    </div>
                )}

                <form onSubmit={handleSubmit} className="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <input 
                        type="text" 
                        placeholder="Category Name (e.g. Electronics)" 
                        required 
                        value={form.name}
                        onChange={handleNameChange}
                        className="bg-gray-50 border border-gray-200 p-3.5 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-600"
                    />
                    
                    {/* Auto-generated Slug Input (Readonly ya editable rakh sakte hain) */}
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
                        placeholder="Description (Optional)" 
                        value={form.description}
                        onChange={(e) => setForm({...form, description: e.target.value})}
                        className="bg-gray-50 border border-gray-200 p-3.5 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-600"
                    />
                    <div className="md:col-span-3">
                        <button 
                            type="submit" 
                            disabled={submitting}
                            className="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3.5 rounded-xl text-sm transition shadow-lg shadow-blue-500/25 disabled:opacity-50"
                        >
                            {submitting ? 'Saving...' : 'Add Category 🚀'}
                        </button>
                    </div>
                </form>
            </div>

            {/* Table */}
            <div className="bg-white rounded-3xl shadow-sm border border-gray-200 p-6 space-y-6">
                <h2 className="text-lg font-bold text-gray-900">All Categories ({categories.length})</h2>
                
                {loading ? (
                    <p className="text-gray-500 text-sm text-center py-6">Categories load ho rahi hain... ⏳</p>
                ) : categories.length === 0 ? (
                    <p className="text-gray-400 text-sm text-center py-6">Koi category nahi mili! 🔍</p>
                ) : (
                    <div className="overflow-x-auto">
                        <table className="w-full text-left text-sm">
                            <thead>
                                <tr className="border-b border-gray-100 text-gray-400 uppercase text-xs">
                                    <th className="pb-3 font-bold">Category Name</th>
                                    <th className="pb-3 font-bold">Slug</th>
                                    <th className="pb-3 font-bold">Description</th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-gray-100">
                                {categories.map((cat) => (
                                    <tr key={cat._id} className="hover:bg-gray-50">
                                        <td className="py-4 font-bold text-gray-800">{cat.name}</td>
                                        <td className="py-4 text-xs text-blue-600 font-mono">{cat.slug}</td>
                                        <td className="py-4 text-xs text-gray-400">{cat.description || 'N/A'}</td>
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