'use client';

import { ChatWidget } from '@/components/widget/ChatWidget';

export default function HomePage() {
  return (
    <div className="min-h-screen bg-gray-50 dark:bg-gray-900">
      {/* Welcome landing page */}
      <div className="max-w-4xl mx-auto px-4 py-16">
        <h1 className="text-4xl font-bold text-gray-900 dark:text-white mb-4">
          Hotel Guest Request System
        </h1>
        <p className="text-lg text-gray-600 dark:text-gray-400 mb-8">
          Welcome to your hotel's concierge service. Get instant assistance with your requests,
          connect with our staff, and experience exceptional service during your stay.
        </p>

        <div className="grid md:grid-cols-2 gap-8 mb-12">
          <div className="bg-white dark:bg-gray-800 rounded-xl p-6 shadow-lg">
            <h2 className="text-xl font-semibold text-gray-900 dark:text-white mb-2">
              Instant AI Assistance
            </h2>
            <p className="text-gray-600 dark:text-gray-400">
              Get quick answers to common questions from our intelligent virtual assistant,
              available 24/7 to help with your inquiries.
            </p>
          </div>
          <div className="bg-white dark:bg-gray-800 rounded-xl p-6 shadow-lg">
            <h2 className="text-xl font-semibold text-gray-900 dark:text-white mb-2">
              Direct Staff Connection
            </h2>
            <p className="text-gray-600 dark:text-gray-400">
              Make service requests and connect directly with our hotel staff for personalized
              assistance with housekeeping, maintenance, dining, and more.
            </p>
          </div>
        </div>

        <div className="bg-blue-50 dark:bg-blue-900/20 rounded-xl p-6 border border-blue-200 dark:border-blue-800">
          <h3 className="font-semibold text-blue-900 dark:text-blue-100 mb-2">
            Ready to assist you
          </h3>
          <p className="text-blue-700 dark:text-blue-300 text-sm">
            Click the chat button in the bottom-right corner to start a conversation with our
            virtual assistant or connect with our staff instantly.
          </p>
        </div>
      </div>

      {/* Embedded chat widget */}
      <ChatWidget
        roomQrCode="demo-room-qr"
        hotelName="Hotel Guest Request System"
        primaryColor="#1e40af"
        position="bottom-right"
      />
    </div>
  );
}
