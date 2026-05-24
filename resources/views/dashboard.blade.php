<x-layouts::app :title="__('Dashboard')">
    <div class="flex h-full w-full flex-1 flex-col gap-6 p-6">
        <!-- Header -->
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-neutral-900 dark:text-white">Dashboard</h1>
                <p class="text-sm text-neutral-500 dark:text-neutral-400 mt-1">Browse registered farmers and their produce</p>
            </div>
            <div class="flex items-center gap-2 text-sm text-neutral-500">
                <span class="inline-block w-2 h-2 rounded-full bg-green-500"></span>
                {{ \App\Models\Farmer::count() }} farmers registered
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="bg-white dark:bg-neutral-800 rounded-xl border border-neutral-200 dark:border-neutral-700 p-4">
                <p class="text-sm text-neutral-500 dark:text-neutral-400">Total Farmers</p>
                <p class="text-2xl font-bold text-neutral-900 dark:text-white mt-1">{{ \App\Models\Farmer::count() }}</p>
            </div>
            <div class="bg-white dark:bg-neutral-800 rounded-xl border border-neutral-200 dark:border-neutral-700 p-4">
                <p class="text-sm text-neutral-500 dark:text-neutral-400">This Week</p>
                <p class="text-2xl font-bold text-neutral-900 dark:text-white mt-1">{{ \App\Models\Farmer::where('created_at', '>=', now()->subDays(7))->count() }}</p>
            </div>
            <div class="bg-white dark:bg-neutral-800 rounded-xl border border-neutral-200 dark:border-neutral-700 p-4">
                <p class="text-sm text-neutral-500 dark:text-neutral-400">Unique Villages</p>
                <p class="text-2xl font-bold text-neutral-900 dark:text-white mt-1">{{ \App\Models\Farmer::distinct('village')->count('village') }}</p>
            </div>
        </div>

        <!-- Farmer Listings -->
        <div class="bg-white dark:bg-neutral-800 rounded-xl border border-neutral-200 dark:border-neutral-700 overflow-hidden">
            <div class="p-4 border-b border-neutral-200 dark:border-neutral-700 flex items-center justify-between">
                <h2 class="font-semibold text-neutral-900 dark:text-white">Registered Farmers</h2>
                <a href="{{ route('browse') }}" class="text-sm text-green-600 hover:text-green-700 font-medium">View public page →</a>
            </div>

            @php
                $recentFarmers = \App\Models\Farmer::latest()->take(10)->get();
            @endphp

            @if($recentFarmers->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-neutral-50 dark:bg-neutral-900 text-neutral-500 dark:text-neutral-400">
                            <tr>
                                <th class="px-4 py-3 text-left font-medium">Name</th>
                                <th class="px-4 py-3 text-left font-medium">Village</th>
                                <th class="px-4 py-3 text-left font-medium">Crops</th>
                                <th class="px-4 py-3 text-left font-medium">Phone</th>
                                <th class="px-4 py-3 text-left font-medium">Registered</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-neutral-100 dark:divide-neutral-700">
                            @foreach($recentFarmers as $farmer)
                            <tr class="hover:bg-neutral-50 dark:hover:bg-neutral-800/50 transition-colors">
                                <td class="px-4 py-3 font-medium text-neutral-900 dark:text-white">{{ $farmer->name }}</td>
                                <td class="px-4 py-3 text-neutral-600 dark:text-neutral-300">{{ $farmer->village }}</td>
                                <td class="px-4 py-3">
                                    <div class="flex flex-wrap gap-1">
                                        @foreach(array_slice(explode(',', $farmer->crops), 0, 3) as $crop)
                                            <span class="px-2 py-0.5 rounded-full text-xs bg-green-50 dark:bg-green-900/30 text-green-700 dark:text-green-400 border border-green-100 dark:border-green-800">{{ trim($crop) }}</span>
                                        @endforeach
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-neutral-600 dark:text-neutral-300 font-mono text-xs">{{ $farmer->phone }}</td>
                                <td class="px-4 py-3 text-neutral-500 dark:text-neutral-400 text-xs">{{ $farmer->created_at->diffForHumans() }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="p-8 text-center">
                    <div class="text-4xl mb-3">🌱</div>
                    <h3 class="font-semibold text-neutral-900 dark:text-white mb-1">No farmers registered yet</h3>
                    <p class="text-sm text-neutral-500 dark:text-neutral-400">Farmers will appear here once they register via SMS.</p>
                </div>
            @endif
        </div>
    </div>
</x-layouts::app>

