import Link from 'next/link';

export default function ContactPage() {
    // Server Action jo frontend se data le kar backend API ko bhejega
    async function handleFormSubmit(formData) {
        'use server';
        
        const name = formData.get('name');
        const email = formData.get('email');
        const subject = formData.get('subject');
        const message = formData.get('message');

        try {
            const response = await fetch('http://localhost:4000/api/contact', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ name, email, subject, message }),
            });

            const result = await response.json();
            if (result.success) {
                console.log('Contact saved successfully:', result.message);
            } else {
                console.error('Failed to save contact:', result.message);
            }
        } catch (error) {
            console.error('Error submitting contact form:', error);
        }
    }

    return (
        <div className="min-h-screen bg-gray-100 py-16 px-4 md:px-8">
            <div className="max-w-6xl mx-auto space-y-12">
                
                {/* Header Section */}
                <div className="text-center space-y-3">
                    <span className="bg-blue-100 text-blue-700 text-xs font-bold uppercase tracking-widest py-1.5 px-4 rounded-full">
                        24/7 Customer Support
                    </span>
                    <h1 className="text-4xl font-extrabold text-gray-900">Get In Touch With Us</h1>
                    <p className="text-gray-500 max-w-xl mx-auto text-sm">
                        Koi sawal ho, order tracking mein madad chahiye ho ya koi feedback ho, humari team hamesha aapki khidmat ke liye hazir hai.
                    </p>
                </div>

                <div className="grid grid-cols-1 md:grid-cols-2 gap-8 items-start">
                    
                    {/* Left Side: Store Info & Map */}
                    <div className="bg-white p-8 rounded-3xl shadow-sm border border-gray-200 space-y-8">
                        <div>
                            <h2 className="text-2xl font-bold text-gray-900 mb-6">Contact Information</h2>
                            <div className="space-y-6">
                                <div className="flex items-start gap-4">
                                    <div className="bg-blue-50 text-blue-600 p-3.5 rounded-2xl text-xl">📍</div>
                                    <div>
                                        <h3 className="font-bold text-gray-900 text-sm">Head Office</h3>
                                        <p className="text-gray-600 text-sm mt-0.5">Main Boulevard, Gulberg III, Lahore, Pakistan</p>
                                    </div>
                                </div>
                                <div className="flex items-start gap-4">
                                    <div className="bg-blue-50 text-blue-600 p-3.5 rounded-2xl text-xl">📞</div>
                                    <div>
                                        <h3 className="font-bold text-gray-900 text-sm">Phone / WhatsApp</h3>
                                        <p className="text-gray-600 text-sm mt-0.5">+92 300 1234567</p>
                                    </div>
                                </div>
                                <div className="flex items-start gap-4">
                                    <div className="bg-blue-50 text-blue-600 p-3.5 rounded-2xl text-xl">✉️</div>
                                    <div>
                                        <h3 className="font-bold text-gray-900 text-sm">Email Support</h3>
                                        <p className="text-gray-600 text-sm mt-0.5">support@astore.com</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {/* Interactive Google Map Frame */}
                        <div className="rounded-2xl overflow-hidden border border-gray-200 h-56 relative shadow-inner">
                            <iframe
                                title="Store Location"
                                className="w-full h-full border-0"
                                src="https://maps.google.com/maps?q=Gulberg+3+Lahore&t=&z=13&ie=UTF8&iwloc=&output=embed"
                                allowFullScreen=""
                                loading="lazy"
                            ></iframe>
                        </div>
                    </div>

                    {/* Right Side: Contact Form with Server Action */}
                    <div className="bg-white p-8 rounded-3xl shadow-sm border border-gray-200">
                        <h2 className="text-2xl font-bold text-gray-900 mb-6">Send Us a Message</h2>
                        
                        <form action={handleFormSubmit} className="space-y-5">
                            <div>
                                <label className="block text-xs font-bold uppercase tracking-wider text-gray-700 mb-2">Aapka Naam</label>
                                <input 
                                    type="text" 
                                    name="name" 
                                    required 
                                    className="w-full bg-gray-50 border border-gray-200 p-3.5 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-600 focus:bg-white transition" 
                                    placeholder="Ali Khan" 
                                />
                            </div>
                            <div>
                                <label className="block text-xs font-bold uppercase tracking-wider text-gray-700 mb-2">Email Address</label>
                                <input 
                                    type="email" 
                                    name="email" 
                                    required 
                                    className="w-full bg-gray-50 border border-gray-200 p-3.5 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-600 focus:bg-white transition" 
                                    placeholder="ali@example.com" 
                                />
                            </div>
                            <div>
                                <label className="block text-xs font-bold uppercase tracking-wider text-gray-700 mb-2">Subject</label>
                                <input 
                                    type="text" 
                                    name="subject" 
                                    required 
                                    className="w-full bg-gray-50 border border-gray-200 p-3.5 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-600 focus:bg-white transition" 
                                    placeholder="Order Query / General Question" 
                                />
                            </div>
                            <div>
                                <label className="block text-xs font-bold uppercase tracking-wider text-gray-700 mb-2">Paigham (Message)</label>
                                <textarea 
                                    rows="4" 
                                    name="message" 
                                    required 
                                    className="w-full bg-gray-50 border border-gray-200 p-3.5 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-600 focus:bg-white transition" 
                                    placeholder="Apna paigham yahan tafseel se likhein..."
                                ></textarea>
                            </div>
                            <button 
                                type="submit" 
                                className="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3.5 rounded-xl shadow-lg shadow-blue-500/25 transition duration-200 text-sm"
                            >
                                Send Message 🚀
                            </button>
                        </form>
                    </div>

                </div>

            </div>
        </div>
    );
}