'use client';
import Link from 'next/link';
import { usePathname } from 'next/navigation';

export default function AdminSidebar() {
    const pathname = usePathname();

    const navLinks = [
        { name: 'Dashboard', href: '/admin' },
        { name: 'Manage Products', href: '/admin/products' },
        { name: 'Manage Brands', href: '/admin/brand' },
        { name: 'Manage Categories', href: '/admin/categories' },
        { name: 'User List', href: '/admin/users' },
        { name: 'Order Management', href: '/admin/orders' },
    ];

    return (
        <aside className="w-64 bg-white border-r border-gray-200 hidden md:flex flex-col p-6 space-y-6">
            <div className="text-2xl font-extrabold text-blue-600">AdminPanel ⚡</div>
            <nav className="space-y-2 text-sm font-bold">
                {navLinks.map((link) => {
                    const isActive = pathname === link.href;
                    return (
                        <Link 
                            key={link.href} 
                            href={link.href} 
                            className={`block px-4 py-3 rounded-xl transition ${
                                isActive 
                                    ? 'bg-blue-50 text-blue-600 shadow-sm' 
                                    : 'text-gray-600 hover:bg-gray-50'
                            }`}
                        >
                            {link.name}
                        </Link>
                    );
                })}
            </nav>
        </aside>
    );
}