<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Inspection Reports
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6 text-gray-900">

                <form method="GET" action="{{ route('reports.index') }}" class="flex flex-wrap items-end gap-4 mb-6">
                    <div>
                        <x-input-label for="site_type" value="Site Type" />
                        <select id="site_type" name="site_type" class="mt-1 block border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">All</option>
                            @foreach (\App\Models\MuralInspection::SITE_TYPES as $siteType)
                                <option value="{{ $siteType }}" @selected(request('site_type') === $siteType)>{{ $siteType }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <x-input-label for="follow_up_priority" value="Priority" />
                        <select id="follow_up_priority" name="follow_up_priority" class="mt-1 block border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">All</option>
                            @foreach (\App\Models\MuralInspection::PRIORITIES as $priority)
                                <option value="{{ $priority }}" @selected(request('follow_up_priority') === $priority)>{{ $priority }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <x-input-label for="mural_code" value="Mural Code" />
                        <select id="mural_code" name="mural_code" class="mt-1 block border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">All</option>
                            @foreach ($codes as $code)
                                <option value="{{ $code }}" @selected(request('mural_code') === $code)>{{ $code }}</option>
                            @endforeach
                        </select>
                    </div>

                    <x-primary-button>Filter</x-primary-button>
                    <a href="{{ route('reports.index') }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-50">Reset Filters</a>
                </form>

                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold">{{ $title }}</h3>
                    <div class="flex gap-3">
                        <a href="{{ route('reports.pdf', request()->query()) }}" class="inline-flex items-center px-4 py-2 bg-red-600 rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-500">Export PDF</a>
                        <a href="{{ route('reports.csv', request()->query()) }}" class="inline-flex items-center px-4 py-2 bg-green-600 rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-500">Export CSV</a>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm text-left">
                        <thead class="border-b font-semibold">
                            <tr>
                                <th class="py-2 pr-4">Mural Code</th>
                                <th class="py-2 pr-4">Mural Name</th>
                                <th class="py-2 pr-4">Site Type</th>
                                <th class="py-2 pr-4">Inspection Date</th>
                                <th class="py-2 pr-4">Condition</th>
                                <th class="py-2 pr-4">Affected Area</th>
                                <th class="py-2">Follow-up Priority</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($inspections as $inspection)
                                <tr class="border-b">
                                    <td class="py-2 pr-4">{{ $inspection->mural_code }}</td>
                                    <td class="py-2 pr-4">{{ $inspection->mural_name }}</td>
                                    <td class="py-2 pr-4">{{ $inspection->site_type }}</td>
                                    <td class="py-2 pr-4">{{ $inspection->inspection_date->format('M d, Y') }}</td>
                                    <td class="py-2 pr-4">{{ $inspection->condition }}</td>
                                    <td class="py-2 pr-4">{{ $inspection->affected_area_percent }}%</td>
                                    <td class="py-2"><x-priority-badge :priority="$inspection->follow_up_priority" /></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="py-4 text-center text-gray-500">No inspections match the selected filters.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>