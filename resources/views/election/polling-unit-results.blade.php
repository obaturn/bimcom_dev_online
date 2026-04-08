@extends('layouts.app')

@section('title', 'Polling Unit Results')

@section('content')
<div class="mb-6">
    <a href="{{ route('polling-units') }}" class="text-orange-600 hover:text-orange-700 font-medium inline-flex items-center mb-4">
        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
        </svg>
        Back to Polling Units
    </a>
    <h1 class="text-2xl font-bold text-gray-800">Polling Unit Results</h1>
    <p class="text-gray-600">{{ $pollingUnit->polling_unit_name ?? 'Unit ' . $pollingUnit->polling_unit_number }}</p>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <div class="p-4 bg-orange-50 border-b border-orange-100">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
            <div>
                <span class="text-gray-500">Polling Unit ID:</span>
                <p class="font-medium text-gray-800">{{ $pollingUnit->polling_unit_id }}</p>
            </div>
            <div>
                <span class="text-gray-500">Ward ID:</span>
                <p class="font-medium text-gray-800">{{ $pollingUnit->ward_id }}</p>
            </div>
            <div>
                <span class="text-gray-500">LGA ID:</span>
                <p class="font-medium text-gray-800">{{ $pollingUnit->lga_id }}</p>
            </div>
            <div>
                <span class="text-gray-500">Total Score:</span>
                <p class="font-medium text-gray-800">{{ $results->sum('party_score') }}</p>
            </div>
        </div>
    </div>

    @if($results->isNotEmpty())
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Party</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Score</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            @foreach($results as $result)
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-800">{{ $result->party_abbreviation }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600 text-right font-semibold">{{ number_format($result->party_score) }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot class="bg-gray-50">
            <tr>
                <td class="px-6 py-4 text-sm font-bold text-gray-800">Total</td>
                <td class="px-6 py-4 text-sm font-bold text-gray-800 text-right">{{ number_format($results->sum('party_score')) }}</td>
            </tr>
        </tfoot>
    </table>
    @else
    <div class="text-center py-12">
        <p class="text-gray-500">No results found for this polling unit.</p>
    </div>
    @endif
</div>
@endsection
