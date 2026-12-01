<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Inspection
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6 text-gray-900">
                <form method="POST" action="{{ route('inspections.update', $inspection) }}">
                    @csrf
                    @method('PUT')

                    @include('inspections._form', ['inspection' => $inspection])

                    <div class="flex items-center gap-3 mt-6">
                        <x-primary-button>Update</x-primary-button>
                        <a href="{{ route('inspections.index') }}" class="text-gray-600 hover:underline">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>