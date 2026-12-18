import React from 'react'

export default function loading() {
  return (
   <div className="min-h-screen flex flex-col items-center justify-center bg-white px-4">
      <div className="flex flex-col items-center gap-4">
        {/* Animated Loading Spinner */}
        <div className="relative w-16 h-16">
          <div className="w-16 h-16 rounded-full border-4 border-gray-200 border-t-blue-600 animate-spin"></div>
        </div>

        {/* Text / Status */}
        <div className="text-center">
          <h3 className="text-xl font-semibold text-gray-800">Loading...</h3>
          <p className="text-sm text-gray-500 mt-1">Please wait while we fetch the content for you.</p>
        </div>
      </div>
    </div>
   )
}

