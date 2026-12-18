import Navbar from '@/component/Navbar';
import { AuthProvider } from './provider';
import Footer from '@/component/Footer';
import '@/app/globals.css';

export const metadata = {
    title: 'A-Store - Professional E-Commerce',
    description: 'Built with Node.js backend and Next.js App Router frontend',
};

export default function RootLayout({ children }) {
    return (
        <html lang="en">
            <body className="flex flex-col min-h-screen bg-gray-50">
                    <AuthProvider >
                    <Navbar />
                    <main className="grow">{children}</main>
                    <Footer />
                    </AuthProvider>
            </body>
        </html>
    );
}