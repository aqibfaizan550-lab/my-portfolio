import Link from 'next/link';

export default function Footer() {
    return (
        <footer className="bg-gray-900 text-gray-300 py-10 px-8 mt-auto">
            <div className="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-8">
                <div>
                    <h2 className="text-xl font-bold text-white mb-3">A-Store 🚀</h2>
                    <p className="text-sm text-gray-400">
                        Aapka apna professional e-commerce platform jo Node.js backend aur Next.js App Router par mabni hai.
                    </p>
                </div>
                <div>
                    <h3 className="text-lg font-semibold text-white mb-3">Quick Links</h3>
                    <ul className="space-y-2 text-sm">
                        <li><Link href="/" className="hover:text-white transition">Home</Link></li>
                        <li><Link href="/shop" className="hover:text-white transition">Shop</Link></li>
                        <li><Link href="/about" className="hover:text-white transition">About Us</Link></li>
                        <li><Link href="/contact" className="hover:text-white transition">Contact Us</Link></li>
                    </ul>
                </div>
                <div>
                    <h3 className="text-lg font-semibold text-white mb-3">Contact Info</h3>
                    <p className="text-sm text-gray-400 mb-1">Email: support@astore.com</p>
                    <p className="text-sm text-gray-400">Phone: +92 300 1234567</p>
                </div>
            </div> 
            <div className="border-t border-gray-800 mt-8 pt-6 text-center text-xs text-gray-500">
                &copy; {new Date().getFullYear()} A-store.All rights reserved.
            </div>
        </footer>
    );
}