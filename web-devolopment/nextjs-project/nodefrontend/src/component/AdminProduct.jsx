'use client';
import { useState, useEffect } from 'react';
import API from '../../utils/axios';

export default function AdminProductsClient() {
    const [products, setProducts] = useState([]);
    const [categories, setCategories] = useState([]);
    const [brands, setBrands] = useState([]);
    const [searchQuery, setSearchQuery] = useState('');
    const [loading, setLoading] = useState(true);
    const [submitting, setSubmitting] = useState(false);
    
    // Pagination states
    const [currentPage, setCurrentPage] = useState(1);
    const [totalPages, setTotalPages] = useState(1);
    const [totalProducts, setTotalProducts] = useState(0);
    const limit = 10; // Aik page par kitne products show honge

    const [form, setForm] = useState({ 
        title: '', 
        price: '', 
        description: '', 
        category: '', 
        brand: '' 
    });
    
    const [editingId, setEditingId] = useState(null);
    const [error, setError] = useState('');

    // Fetch Products with Pagination & Search Query
    const fetchData = async () => {
        try {
            setLoading(true);
            const [prodRes, catRes, brandRes] = await Promise.all([
                API.get(`/products?page=${currentPage}&limit=${limit}${searchQuery ? `&keyword=${searchQuery}` : ''}`),
                API.get('/categories'),
                API.get('/brands')
            ]);
            
            setProducts(prodRes.data.products || prodRes.data);
            setTotalPages(prodRes.data.totalPages || 1);
            setTotalProducts(prodRes.data.total || prodRes.data.length);
            setCategories(catRes.data.categories || catRes.data);
            setBrands(brandRes.data.brands || brandRes.data);
        } catch (err) {
            console.error('Data fetch error:', err);
            setError('Data load karne mein masla hua.');
        } finally {
            setLoading(false);
        }
    };

    // Jab bhi page ya search query change ho, data dobara fetch ho
    useEffect(() => {
        fetchData();
    }, [currentPage, searchQuery]);

    const handleSubmit = async (e) => {
        e.preventDefault();
        try {
            setSubmitting(true);
            setError('');

            if (editingId) {
                await API.put(`/admin/products/${editingId}`, form);
            } else {
                await API.post('/admin/products', form);
            }

            setForm({ title: '', price: '', description: '', category: '', brand: '' });
            setEditingId(null);
            fetchData();
        } catch (err) {
            console.error('Product save error:', err);
            setError(err.response?.data?.message || 'Operation nakam ho gayi.');
        } finally {
            setSubmitting(false);
        }
    };

    const handleEditClick = (prod) => {
        setEditingId(prod._id);
        setForm({
            title: prod.title || '',
            price: prod.price || '',
            description: prod.description || '',
            category: prod.category?._id || prod.category || '',
            brand: prod.brand?._id || prod.brand || ''
        });
    };

    const handleCancelEdit = () => {
        setEditingId(null);
        setForm({ title: '', price: '', description: '', category: '', brand: '' });
    };

    const handleDelete = async (id) => {
        if (!confirm('Kya aap waqai yeh product delete karna chahte hain?')) return;
        try {
            await API.delete(`/admin/products/${id}`);
            fetchData();
        } catch (err) {
            console.error('Delete product error:', err);
        }
    };

    return (
        <div className="space-y-8">
            {/* Form Card */}
            <div className="bg-white p-6 rounded-3xl shadow-sm border border-gray-200 space-y-4">
                <div className="flex justify-between items-center">
                    <h2 className="text-lg font-bold text-gray-900">
                        {editingId ? 'Edit Product ✏️' : 'Add New Product ⚡'}
                    </h2>
                    {editingId && (
                        <button 
                            onClick={handleCancelEdit}
                            className="text-xs font-bold text-gray-500 hover:text-gray-700 bg-gray-100 px-3 py-1.5 rounded-xl transition"
                        >
                            Cancel Edit ✖
                        </button>
                    )}
                </div>
                
                {error && (
                    <div className="bg-red-50 text-red-600 p-3 rounded-xl text-xs font-bold border border-red-200">
                        {error}
                    </div>
                )}

                <form onSubmit={handleSubmit} className="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <input 
                        type="text" 
                        placeholder="Product Title" 
                        required 
                        value={form.title}
                        onChange={(e) => setForm({...form, title: e.target.value})}
                        className="bg-gray-50 border border-gray-200 p-3.5 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-600"
                    />
                    <input 
                        type="number" 
                        placeholder="Price ($)" 
                        required 
                        value={form.price}
                        onChange={(e) => setForm({...form, price: e.target.value})}
                        className="bg-gray-50 border border-gray-200 p-3.5 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-600"
                    />
                    
                    <select 
                        required 
                        value={form.category}
                        onChange={(e) => setForm({...form, category: e.target.value})}
                        className="bg-gray-50 border border-gray-200 p-3.5 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-600 text-gray-700"
                    >
                        <option value="">Select Category</option>
                        {categories.map((cat) => (
                            <option key={cat._id} value={cat._id}>{cat.name}</option>
                        ))}
                    </select>

                    <select 
                        required 
                        value={form.brand}
                        onChange={(e) => setForm({...form, brand: e.target.value})}
                        className="bg-gray-50 border border-gray-200 p-3.5 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-600 text-gray-700"
                    >
                        <option value="">Select Brand</option>
                        {brands.map((brand) => (
                            <option key={brand._id} value={brand._id}>{brand.name}</option>
                        ))}
                    </select>

                    <textarea 
                        placeholder="Product Description" 
                        required 
                        rows="2"
                        value={form.description}
                        onChange={(e) => setForm({...form, description: e.target.value})}
                        className="md:col-span-2 bg-gray-50 border border-gray-200 p-3.5 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-600"
                    />
                    <div className="md:col-span-2">
                        <button 
                            type="submit" 
                            disabled={submitting}
                            className="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3.5 rounded-xl text-sm transition shadow-lg shadow-blue-500/25 disabled:opacity-50"
                        >
                            {submitting ? 'Saving...' : editingId ? 'Update Product 🔄' : 'Add Product 🚀'}
                        </button>
                    </div>
                </form>
            </div>

            {/* Products Table Card */}
            <div className="bg-white rounded-3xl shadow-sm border border-gray-200 p-6 space-y-6">
                <div className="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                    <h2 className="text-lg font-bold text-gray-900">All Products ({totalProducts})</h2>
                    <div className="w-full sm:w-72">
                        <input 
                            type="text"
                            placeholder="Search by title..."
                            value={searchQuery}
                            onChange={(e) => {
                                setSearchQuery(e.target.value);
                                setCurrentPage(1); // Search karte waqt first page par le aaye
                            }}
                            className="w-full bg-gray-50 border border-gray-200 px-4 py-2.5 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-blue-600"
                        />
                    </div>
                </div>
                
                {loading ? (
                    <p className="text-gray-500 text-sm text-center py-6">Products load ho rahe hain... ⏳</p>
                ) : products.length === 0 ? (
                    <p className="text-gray-400 text-sm text-center py-6">Koi product nahi mila! 🔍</p>
                ) : (
                    <>
                        <div className="overflow-x-auto">
                            <table className="w-full text-left text-sm">
                                <thead>
                                    <tr className="border-b border-gray-100 text-gray-400 uppercase text-xs">
                                        <th className="pb-3 font-bold">Product Title</th>
                                        <th className="pb-3 font-bold">Category</th>
                                        <th className="pb-3 font-bold">Brand</th>
                                        <th className="pb-3 font-bold">Price</th>
                                        <th className="pb-3 font-bold text-right">Actions</th>
                                    </tr>
                                </thead>
                                <tbody className="divide-y divide-gray-100">
                                    {products.map((prod) => (
                                        <tr key={prod._id} className="hover:bg-gray-50">
                                            <td className="py-4">
                                                <p className="font-bold text-gray-800">{prod.title}</p>
                                                <p className="text-xs text-gray-400 truncate max-w-xs">{prod.description}</p>
                                            </td>
                                            <td className="py-4">
                                                <span className="bg-gray-100 text-gray-800 text-xs font-extrabold px-3 py-1.5 rounded-xl border border-gray-200">
                                                    {prod.category?.name || 'N/A'}
                                                </span>
                                            </td>
                                            <td className="py-4">
                                                <span className="bg-blue-50 text-blue-700 text-xs font-extrabold px-3 py-1.5 rounded-xl border border-blue-100">
                                                    {prod.brand?.name || 'N/A'}
                                                </span>
                                            </td>
                                            <td className="py-4 font-extrabold text-blue-600">${prod.price}</td>
                                            <td className="py-4 text-right space-x-2">
                                                <button 
                                                    onClick={() => handleEditClick(prod)}
                                                    className="bg-amber-50 text-amber-600 font-bold px-3 py-1.5 rounded-xl text-xs hover:bg-amber-100 transition"
                                                >
                                                    Edit ✏️
                                                </button>
                                                <button 
                                                    onClick={() => handleDelete(prod._id)}
                                                    className="bg-red-50 text-red-600 font-bold px-3 py-1.5 rounded-xl text-xs hover:bg-red-100 transition"
                                                >
                                                    Delete 🗑️
                                                </button>
                                            </td>
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        </div>

                        {/* Pagination Controls */}
                        <div className="flex justify-between items-center pt-4 border-t border-gray-100">
                            <button
                                onClick={() => setCurrentPage(prev => Math.max(prev - 1, 1))}
                                disabled={currentPage === 1}
                                className="px-4 py-2 bg-gray-100 text-gray-700 font-bold text-xs rounded-xl disabled:opacity-40 hover:bg-gray-200 transition"
                            >
                                ← Previous
                            </button>
                            
                            <span className="text-xs font-bold text-gray-500">
                                Page {currentPage} of {totalPages}
                            </span>

                            <button
                                onClick={() => setCurrentPage(prev => Math.min(prev + 1, totalPages))}
                                disabled={currentPage === totalPages}
                                className="px-4 py-2 bg-blue-600 text-white font-bold text-xs rounded-xl disabled:opacity-40 hover:bg-blue-700 transition shadow-md shadow-blue-500/20"
                            >
                                Next →
                            </button>
                        </div>
                    </>
                )}
            </div>
        </div>
    );
}