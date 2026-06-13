<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ $resident->full_name }}
            </h2>
            <div class="flex gap-2">
                <a href="{{ route('residents.edit', $resident) }}" class="px-4 py-2 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700 font-semibold">
                    Edit
                </a>
                <a href="{{ route('residents.index') }}" class="px-4 py-2 bg-gray-600 dark:bg-gray-700 text-white rounded-lg hover:bg-gray-700 dark:hover:bg-gray-800 font-semibold">
                    Back
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <!-- Personal Information -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Personal Information</h3>
                </div>
                <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <p class="text-sm text-gray-600 dark:text-gray-400">First Name</p>
                        <p class="text-lg font-semibold text-gray-900 dark:text-white mt-1">{{ $resident->first_name }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600 dark:text-gray-400">Last Name</p>
                        <p class="text-lg font-semibold text-gray-900 dark:text-white mt-1">{{ $resident->last_name }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600 dark:text-gray-400">Birthdate</p>
                        <p class="text-lg font-semibold text-gray-900 dark:text-white mt-1">{{ $resident->birthdate->format('F d, Y') }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600 dark:text-gray-400">Gender</p>
                        <p class="text-lg font-semibold text-gray-900 dark:text-white mt-1">{{ $resident->gender }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600 dark:text-gray-400">Civil Status</p>
                        <p class="text-lg font-semibold text-gray-900 dark:text-white mt-1">{{ $resident->civil_status ?? 'Not specified' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600 dark:text-gray-400">Contact Number</p>
                        <p class="text-lg font-semibold text-gray-900 dark:text-white mt-1">{{ $resident->contact_number ?? 'Not provided' }}</p>
                    </div>
                </div>
            </div>

            <!-- Address -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Address</h3>
                </div>
                <div class="p-6">
                    <p class="text-gray-700 dark:text-gray-300 whitespace-pre-wrap">{{ $resident->address }}</p>
                </div>
            </div>

            <!-- Household Information -->
            @if($resident->household)
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
                    <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Household Information</h3>
                    </div>
                    <div class="p-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <p class="text-sm text-gray-600 dark:text-gray-400">Household Address</p>
                                <p class="text-lg font-semibold text-gray-900 dark:text-white mt-1">
                                    <a href="{{ route('households.show', $resident->household) }}" class="text-blue-600 hover:underline">
                                        {{ $resident->household->address }}
                                    </a>
                                </p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600 dark:text-gray-400">House Number</p>
                                <p class="text-lg font-semibold text-gray-900 dark:text-white mt-1">{{ $resident->household->house_number ?? 'N/A' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Certificates -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Certificates</h3>
                    <p class="text-gray-600 dark:text-gray-400 text-sm mt-1">Total: {{ $resident->certificates->count() }}</p>
                </div>
                @if($resident->certificates->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-gray-50 dark:bg-gray-700 border-b border-gray-200 dark:border-gray-600">
                                <tr>
                                    <th class="px-6 py-3 text-left text-gray-700 dark:text-gray-300 font-medium">Type</th>
                                    <th class="px-6 py-3 text-left text-gray-700 dark:text-gray-300 font-medium">Status</th>
                                    <th class="px-6 py-3 text-left text-gray-700 dark:text-gray-300 font-medium">Issued</th>
                                    <th class="px-6 py-3 text-left text-gray-700 dark:text-gray-300 font-medium">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                @foreach($resident->certificates as $cert)
                                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                                        <td class="px-6 py-3 text-gray-900 dark:text-gray-100 font-medium">{{ ucfirst($cert->type) }}</td>
                                        <td class="px-6 py-3">
                                            @if($cert->status === 'pending')
                                                <span class="px-2 py-1 bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200 rounded text-xs font-semibold">Pending</span>
                                            @elseif($cert->status === 'approved')
                                                <span class="px-2 py-1 bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200 rounded text-xs font-semibold">Approved</span>
                                            @else
                                                <span class="px-2 py-1 bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200 rounded text-xs font-semibold">Released</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-3 text-gray-600 dark:text-gray-400">{{ $cert->issued_at ? $cert->issued_at->format('M d, Y') : '-' }}</td>
                                        <td class="px-6 py-3">
                                            <a href="{{ route('certificates.show', $cert) }}" class="text-blue-600 hover:underline">View</a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="p-6 text-center text-gray-600 dark:text-gray-400">
                        No certificates found
                    </div>
                @endif
            </div>

            <!-- Complaints Filed -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Complaints Filed</h3>
                    <p class="text-gray-600 dark:text-gray-400 text-sm mt-1">Total: {{ $resident->complaintsFiled->count() }}</p>
                </div>
                @if($resident->complaintsFiled->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-gray-50 dark:bg-gray-700 border-b border-gray-200 dark:border-gray-600">
                                <tr>
                                    <th class="px-6 py-3 text-left text-gray-700 dark:text-gray-300 font-medium">Type</th>
                                    <th class="px-6 py-3 text-left text-gray-700 dark:text-gray-300 font-medium">Against</th>
                                    <th class="px-6 py-3 text-left text-gray-700 dark:text-gray-300 font-medium">Status</th>
                                    <th class="px-6 py-3 text-left text-gray-700 dark:text-gray-300 font-medium">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                @foreach($resident->complaintsFiled as $blotter)
                                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                                        <td class="px-6 py-3 text-gray-900 dark:text-gray-100 font-medium">{{ $blotter->incident_type }}</td>
                                        <td class="px-6 py-3 text-gray-600 dark:text-gray-400">{{ $blotter->respondent ? $blotter->respondent->full_name : '-' }}</td>
                                        <td class="px-6 py-3">
                                            <span class="px-2 py-1 bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-300 rounded text-xs font-semibold">{{ ucfirst($blotter->status) }}</span>
                                        </td>
                                        <td class="px-6 py-3">
                                            <a href="{{ route('blotter.show', $blotter) }}" class="text-blue-600 hover:underline">View</a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="p-6 text-center text-gray-600 dark:text-gray-400">
                        No complaints filed
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>