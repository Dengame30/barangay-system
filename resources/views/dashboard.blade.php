<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Summary Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                
                <!-- Total Residents Card -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-1">
                                <p class="text-gray-600 dark:text-gray-400 text-sm font-medium">Total Residents</p>
                                <p class="text-3xl font-bold text-gray-900 dark:text-white mt-2">
                                    {{ $stats['total_residents'] }}
                                </p>
                            </div>
                            <div class="w-12 h-12 bg-blue-100 dark:bg-blue-900 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 12H9m6 0a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Total Households Card -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-1">
                                <p class="text-gray-600 dark:text-gray-400 text-sm font-medium">Total Households</p>
                                <p class="text-3xl font-bold text-gray-900 dark:text-white mt-2">
                                    {{ $stats['total_households'] }}
                                </p>
                            </div>
                            <div class="w-12 h-12 bg-green-100 dark:bg-green-900 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-3m0 0l7-4 7 4M5 9v10a1 1 0 001 1h12a1 1 0 001-1V9m-9 11l4-2m-9-10l4 2m9-2l4 2"></path>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Pending Certificates Card -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-1">
                                <p class="text-gray-600 dark:text-gray-400 text-sm font-medium">Pending Certificates</p>
                                <p class="text-3xl font-bold text-gray-900 dark:text-white mt-2">
                                    {{ $stats['pending_certificates'] }}
                                </p>
                            </div>
                            <div class="w-12 h-12 bg-yellow-100 dark:bg-yellow-900 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-yellow-600 dark:text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Open Blotter Cases Card -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-1">
                                <p class="text-gray-600 dark:text-gray-400 text-sm font-medium">Open Blotter Cases</p>
                                <p class="text-3xl font-bold text-gray-900 dark:text-white mt-2">
                                    {{ $stats['open_blotter'] }}
                                </p>
                            </div>
                            <div class="w-12 h-12 bg-red-100 dark:bg-red-900 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4v.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Activities Section -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                
                <!-- Recent Certificate Requests -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Recent Certificate Requests</h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-gray-50 dark:bg-gray-700">
                                <tr>
                                    <th class="px-6 py-3 text-left text-gray-700 dark:text-gray-300">Resident</th>
                                    <th class="px-6 py-3 text-left text-gray-700 dark:text-gray-300">Type</th>
                                    <th class="px-6 py-3 text-left text-gray-700 dark:text-gray-300">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                @forelse($recent_certificates as $cert)
                                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                                        <td class="px-6 py-3 text-gray-900 dark:text-gray-100">
                                            <a href="{{ route('certificates.show', $cert) }}" class="text-blue-600 hover:underline">
                                                {{ $cert->resident->full_name }}
                                            </a>
                                        </td>
                                        <td class="px-6 py-3 text-gray-600 dark:text-gray-400">
                                            <span class="capitalize">{{ $cert->type }}</span>
                                        </td>
                                        <td class="px-6 py-3">
                                            @if($cert->status === 'pending')
                                                <span class="px-3 py-1 bg-yellow-100 text-yellow-800 rounded-full text-xs font-semibold dark:bg-yellow-900 dark:text-yellow-200">
                                                    Pending
                                                </span>
                                            @elseif($cert->status === 'approved')
                                                <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-xs font-semibold dark:bg-blue-900 dark:text-blue-200">
                                                    Approved
                                                </span>
                                            @else
                                                <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-xs font-semibold dark:bg-green-900 dark:text-green-200">
                                                    Released
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="px-6 py-3 text-center text-gray-500 dark:text-gray-400">
                                            No certificate requests yet
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="px-6 py-3 border-t border-gray-200 dark:border-gray-700">
                        <a href="{{ route('certificates.index') }}" class="text-blue-600 hover:underline text-sm">
                            View all certificates →
                        </a>
                    </div>
                </div>

                <!-- Recent Blotter Records -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Recent Blotter Records</h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-gray-50 dark:bg-gray-700">
                                <tr>
                                    <th class="px-6 py-3 text-left text-gray-700 dark:text-gray-300">Complainant</th>
                                    <th class="px-6 py-3 text-left text-gray-700 dark:text-gray-300">Type</th>
                                    <th class="px-6 py-3 text-left text-gray-700 dark:text-gray-300">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                @forelse($recent_blotter as $blotter)
                                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                                        <td class="px-6 py-3 text-gray-900 dark:text-gray-100">
                                            <a href="{{ route('blotter.show', $blotter) }}" class="text-blue-600 hover:underline">
                                                {{ $blotter->complainant->full_name }}
                                            </a>
                                        </td>
                                        <td class="px-6 py-3 text-gray-600 dark:text-gray-400">
                                            <span class="capitalize">{{ $blotter->incident_type }}</span>
                                        </td>
                                        <td class="px-6 py-3">
                                            @if($blotter->status === 'open')
                                                <span class="px-3 py-1 bg-red-100 text-red-800 rounded-full text-xs font-semibold dark:bg-red-900 dark:text-red-200">
                                                    Open
                                                </span>
                                            @elseif($blotter->status === 'ongoing')
                                                <span class="px-3 py-1 bg-yellow-100 text-yellow-800 rounded-full text-xs font-semibold dark:bg-yellow-900 dark:text-yellow-200">
                                                    Ongoing
                                                </span>
                                            @elseif($blotter->status === 'resolved')
                                                <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-xs font-semibold dark:bg-blue-900 dark:text-blue-200">
                                                    Resolved
                                                </span>
                                            @else
                                                <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-xs font-semibold dark:bg-green-900 dark:text-green-200">
                                                    Closed
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="px-6 py-3 text-center text-gray-500 dark:text-gray-400">
                                            No blotter records yet
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="px-6 py-3 border-t border-gray-200 dark:border-gray-700">
                        <a href="{{ route('blotter.index') }}" class="text-blue-600 hover:underline text-sm">
                            View all blotter →
                        </a>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Quick Actions</h3>
                </div>
                <div class="p-6 grid grid-cols-1 md:grid-cols-4 gap-4">
                    <a href="{{ route('residents.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 text-center font-semibold">
                        + Add Resident
                    </a>
                    <a href="{{ route('households.create') }}" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 text-center font-semibold">
                        + Add Household
                    </a>
                    <a href="{{ route('certificates.create') }}" class="px-4 py-2 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700 text-center font-semibold">
                        + Request Certificate
                    </a>
                    <a href="{{ route('blotter.create') }}" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 text-center font-semibold">
                        + File Blotter
                    </a>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>