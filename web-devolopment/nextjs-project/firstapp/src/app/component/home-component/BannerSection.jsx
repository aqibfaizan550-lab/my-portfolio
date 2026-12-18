"use client"
import React from 'react'
import { useState } from 'react';

export default function BannerSection() {
  const [isModelOpen, setIsModelOpen] = useState(false);
  const openenquirenowmodel = () => {
    setIsModelOpen(true);
  }
  const closeModel = () => {
    setIsModelOpen(false);
  }
  return (
    
    <section className='bg-[url(https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1200&q=80)] bg-cover bg-center h-screen w-full'>
        <div className="max-w-322.5 mx-auto h-screen flex flex-col items-center justify-center gap-6">
            <h1 className="text-4xl text-white text-center">Live it above - The planned by <br/> Aqib Estate</h1>
            <p className='text-white text-center'>Lorem ipsum dolor sit amet consectetur adipisicing elit. Exercitationem quidem dolorum necessitatibus deserunt. Quisquam cumque voluptatum exercitationem.</p>
            <button className="bg-white p-3" onClick={openenquirenowmodel}>Enquire Now</button>
        </div>
        {isModelOpen && (
                  <div className="fixed inset-0 bg-black/60 backdrop-blur-sm flex items-center justify-center z-50 p-4">
            <div className="bg-white p-6 rounded-lg shadow-xl w-full max-w-md relative animate-in fade-in zoom-in duration-200">
              {/* Close Button */}
              <button 
                onClick={closeModel} 
                className="absolute top-3 right-4 text-gray-500 hover:text-black text-xl font-bold"
              >
                ✕
              </button>
  
              <h2 className="text-2xl font-bold mb-4 text-gray-800">Enquire Now</h2>
  
              <form className="flex flex-col gap-4">
                <div>
                  <label className="block text-sm font-medium text-gray-700 mb-1">Name</label>
                  <input type="text" placeholder="Your Name" className="w-full border border-gray-300 p-2 rounded focus:outline-none focus:ring-2 focus:ring-black" />
                </div>
  
                <div>
                  <label className="block text-sm font-medium text-gray-700 mb-1">Email</label>
                  <input type="email" placeholder="Your Email" className="w-full border border-gray-300 p-2 rounded focus:outline-none focus:ring-2 focus:ring-black" />
                </div>
  
                <div>
                  <label className="block text-sm font-medium text-gray-700 mb-1">Message</label>
                  <textarea placeholder="Your Message" rows="3" className="w-full border border-gray-300 p-2 rounded focus:outline-none focus:ring-2 focus:ring-black"></textarea>
                </div>
  
                <div className="flex justify-end gap-2 mt-2">
                  <button type="button" onClick={closeModel} className="px-4 py-2 border rounded text-gray-600 hover:bg-gray-100">
                    Cancel
                  </button>
                  <button type="button" onClick={closeModel} className="px-4 py-2 bg-black text-white rounded hover:bg-gray-800">
                    Submit
                  </button>
                </div>
              </form>
            </div>
          </div>
        )}
    </section>
  )
}
