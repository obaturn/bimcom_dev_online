@extends('layouts.app')

@section('title', 'Polling Units')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Polling Units</h1>
    <p class="text-gray-600">Select a polling unit to view results</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
    @forelse($pollingUnits as $unit)
        <a href="{{ route('polling-unit-results', $unit->uniqueid) }}" class="block bg-white rounded-lg shadow hover:shadow-lg transition p-5 border-l-4 border-orange-500">
            <h3 class="font-semibold text-lg text-gray-800 mb-1">{{ $unit->polling_unit_name ?? 'Unit ' . $unit->polling_unit_number }}</h3>
            <p class="text-sm text-gray-500">ID: {{ $unit->polling_unit_id }}</p>
            <p class="text-sm text-gray-500">LGA ID: {{ $unit->lga_id }}</p>
            <p class="text-sm text-gray-500">Ward ID: {{ $unit->ward_id }}</p>
        </a>
    @empty
        <div class="col-span-full text-center py-12">
            <p class="text-gray-500">No polling units found.</p>
        </div>
    @endforelse
</div>
@endsection
