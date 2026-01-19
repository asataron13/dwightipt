<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Announcements - {{ config('app.name', 'Laravel') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .main-card{ background: linear-gradient(180deg, rgba(255,255,255,0.98) 0%, rgba(250,250,252,1) 100%); box-shadow: 0 12px 40px rgba(16,24,40,0.06); border-radius: 12px; border: 1px solid rgba(27,27,24,0.04); }
        .cta-btn{ background: linear-gradient(90deg,#3b82f6,#06b6d4); color:#fff !important; padding:.6rem 1rem; border-radius:10px; box-shadow:0 10px 30px rgba(6,182,212,0.08); transition:transform .16s ease; }
        .cta-btn:hover{ transform: translateY(-3px); }
    </style>
</head>
<body class="bg-gray-50">
    <div class="min-h-screen">
        <!-- Navigation -->
        <nav class="bg-white shadow-sm">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex items-center">
                        <a href="{{ route('products.index') }}" class="text-xl font-bold text-gray-900">MyShop</a>
                    </div>
                    <div class="flex items-center gap-4">
                        <a href="{{ url('/announcements') }}" class="inline-flex items-center px-4 py-2 text-gray-700 hover:text-gray-900">Announcement</a>
                        <a href="{{ route('products.index') }}" class="text-gray-600 hover:text-gray-900">Back to Products</a>
                    </div>
                </div>
            </div>
        </nav>

        <main class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            @if ($message = Session::get('success'))
                <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-700 rounded-lg">{{ $message }}</div>
            @endif

            <div class="bg-white shadow-md rounded-lg p-8 main-card">
                <h2 class="text-2xl font-bold text-gray-900 mb-4">Send Announcement</h2>
                <p class="text-sm text-gray-600 mb-6">Use this form to send an announcement email to all customers. Title will be used as the email subject; message as the body.</p>

                <form action="{{ url('/announcements/send') }}" method="POST">
                    @csrf
                    <div class="space-y-4">
                        <div>
                            <label for="title" class="block text-sm font-medium text-gray-900 mb-1">Title</label>
                            <input id="title" name="title" required type="text" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" />
                        </div>

                        <div>
                            <label for="message" class="block text-sm font-medium text-gray-900 mb-1">Message</label>
                            <textarea id="message" name="message" rows="8" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                        </div>

                        <div class="flex justify-end gap-4 pt-4 border-t border-gray-200">
                            <a href="{{ route('products.index') }}" class="px-6 py-2 border border-gray-300 text-gray-900 rounded-lg hover:bg-gray-50 transition">Cancel</a>
                            <button type="submit" class="cta-btn">Send to Everyone</button>
                        </div>
                    </div>
                </form>
            </div>
        </main>
    </div>
</body>
</html>
