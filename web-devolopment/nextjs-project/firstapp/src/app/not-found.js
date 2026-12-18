import React from 'react'

export default function NotFound() {
  return (
    <div className="min-h-[calc(100vh-160px)] flex flex-col items-center justify-center px-4 py-16 bg-white">
      <div className="text-center max-w-lg">
        {/* Large 404 Text */}
        <h1 className="text-8xl sm:text-9xl font-extrabold text-blue-600 tracking-tight">
          404
        </h1>

        {/* Heading */}
        <h2 className="mt-4 text-2xl sm:text-3xl font-bold text-gray-900 tracking-tight">
          Page Not Found
        </h2>

        {/* Subtitle / Description */}
        <p className="mt-3 text-base text-gray-600">
        Oops! soemthing went wrong likely this page is not create
        </p>

        {/* Action Buttons */}
        <div className="mt-8 flex flex-col sm:flex-row items-center justify-center gap-4">
          <a
            href="/"
            className="w-full sm:w-auto inline-flex items-center justify-center px-6 py-3 border border-transparent text-base font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 transition duration-150 shadow-sm"
          >
            Back to Home
          </a>
          <a
            href="/contact"
            className="w-full sm:w-auto inline-flex items-center justify-center px-6 py-3 border border-gray-300 text-base font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 transition duration-150"
          >
            Contact Support
          </a>
        </div>
      </div>
    </div>
  )
}
