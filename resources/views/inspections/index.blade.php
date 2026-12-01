<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Mural Inspections
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6 text-gray-900">

                @if (session('success'))
                    <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="flex gap-3 mb-4">
                    <a href="{{ route('inspections.create') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">Add Inspection</a>
                    <a href="{{ route('reports.index') }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-50">Reports</a>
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
                                <th class="py-2 pr-4">Priority</th>
                                <th class="py-2">Actions</th>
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
                                    <td class="py-2 pr-4"><x-priority-badge :priority="$inspection->follow_up_priority" /></td>
                                    <td class="py-2">
                                        <a href="{{ route('inspections.show', $inspection) }}" class="text-blue-600 hover:underline">View</a>
                                        <a href="{{ route('inspections.edit', $inspection) }}" class="text-indigo-600 hover:underline ml-2">Edit</a>
                                        <form method="POST" action="{{ route('inspections.destroy', $inspection) }}" class="inline" onsubmit="return confirm('Delete this inspection? Other inspections of this mural will not be affected.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:underline ml-2">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="py-4 text-center text-gray-500">No inspections found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>