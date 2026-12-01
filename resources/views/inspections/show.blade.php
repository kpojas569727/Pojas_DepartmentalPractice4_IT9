<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Inspection Details
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6 text-gray-900">
                <dl class="space-y-3">
                    <div><dt class="font-semibold">Mural Code</dt><dd>{{ $inspection->mural_code }}</dd></div>
                    <div><dt class="font-semibold">Mural Name</dt><dd>{{ $inspection->mural_name }}</dd></div>
                    <div><dt class="font-semibold">Site Type</dt><dd>{{ $inspection->site_type }}</dd></div>
                    <div><dt class="font-semibold">Inspection Date</dt><dd>{{ $inspection->inspection_date->format('F d, Y') }}</dd></div>
                    <div><dt class="font-semibold">Condition</dt><dd>{{ $inspection->condition }}</dd></div>
                    <div><dt class="font-semibold">Affected Area</dt><dd>{{ $inspection->affected_area_percent }}%</dd></div>
                    <div><dt class="font-semibold">Inspection Notes</dt><dd>{{ $inspection->inspection_notes }}</dd></div>
                    <div><dt class="font-semibold">Follow-up Priority</dt><dd><x-priority-badge :priority="$inspection->follow_up_priority" /></dd></div>
                    <div><dt class="font-semibold">Recorded By</dt><dd>{{ $inspection->user->name }}</dd></div>
                </dl>

                <div class="flex items-center gap-3 mt-6">
                    <a href="{{ route('inspections.edit', $inspection) }}" class="inline-flex items-center px-4 py-2 bg-gray-800 rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">Edit</a>
                    <a href="{{ route('inspections.index') }}" class="text-gray-600 hover:underline">Back</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>