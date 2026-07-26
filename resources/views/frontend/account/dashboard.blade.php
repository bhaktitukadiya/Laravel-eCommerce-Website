<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Customer Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <!-- Sidebar Menu -->
                <div class="bg-white shadow rounded-lg p-4">
                    <div class="border-b pb-4 mb-4 text-center">
                        <div class="w-16 h-16 bg-indigo-100 text-indigo-600 rounded-full flex items-center justify-center font-bold text-2xl mx-auto mb-2">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>
                        <h3 class="font-semibold text-gray-800">{{ Auth::user()->name }}</h3>
                        <p class="text-xs text-gray-500">{{ Auth::user()->email }}</p>
                        <span class="inline-block mt-2 px-2 py-0.5 text-xs bg-indigo-50 text-indigo-700 rounded-full border border-indigo-200">Customer</span>
                    </div>

                    <nav class="space-y-1">
                        <a href="{{ route('customer.dashboard') }}" class="flex items-center px-4 py-2 text-sm font-medium rounded-md bg-indigo-50 text-indigo-700">
                            <svg class="w-5 h-5 me-3 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 00-1-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 00-1 1m-6 0h6"/></svg>
                            Dashboard
                        </a>
                        <a href="{{ route('customer.orders') }}" class="flex items-center px-4 py-2 text-sm font-medium rounded-md text-gray-600 hover:bg-gray-50 hover:text-gray-900">
                            <svg class="w-5 h-5 me-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 11h14l1 12H4L5 11z"/></svg>
                            My Orders
                        </a>
                        <a href="{{ route('profile.edit') }}" class="flex items-center px-4 py-2 text-sm font-medium rounded-md text-gray-600 hover:bg-gray-50 hover:text-gray-900">
                            <svg class="w-5 h-5 me-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            Profile Settings
                        </a>
                    </nav>
                </div>

                <!-- Dashboard Content -->
                <div class="md:col-span-3 space-y-6">
                    <div class="bg-white shadow rounded-lg p-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-2">Welcome back, {{ Auth::user()->name }}!</h3>
                        <p class="text-gray-600 text-sm">From your customer dashboard, you can view your recent orders, manage your shipping and billing addresses, and edit your password and account details.</p>
                    </div>

                    <!-- Quick Stats Cards -->
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div class="bg-white p-5 shadow rounded-lg border-l-4 border-indigo-500">
                            <div class="text-sm font-medium text-gray-500">Total Orders</div>
                            <div class="text-2xl font-bold text-gray-900 mt-1">0</div>
                        </div>
                        <div class="bg-white p-5 shadow rounded-lg border-l-4 border-yellow-500">
                            <div class="text-sm font-medium text-gray-500">Pending Orders</div>
                            <div class="text-2xl font-bold text-gray-900 mt-1">0</div>
                        </div>
                        <div class="bg-white p-5 shadow rounded-lg border-l-4 border-green-500">
                            <div class="text-sm font-medium text-gray-500">Completed Orders</div>
                            <div class="text-2xl font-bold text-gray-900 mt-1">0</div>
                        </div>
                    </div>

                    <!-- Recent Activity -->
                    <div class="bg-white shadow rounded-lg p-6">
                        <h4 class="text-md font-semibold text-gray-800 mb-4">Recent Orders</h4>
                        <div class="text-center py-8 text-gray-500">
                            <svg class="w-12 h-12 mx-auto text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/></svg>
                            <p class="text-sm">You haven't placed any orders yet.</p>
                            <a href="{{ route('home') }}" class="inline-flex items-center mt-4 px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700">Explore Shop</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
