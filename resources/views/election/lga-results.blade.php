@extends('layouts.app')

@section('title', 'LGA Results')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">LGA Results</h1>
    <p class="text-gray-600">View aggregated results by Local Government Area</p>
</div>

<div class="bg-white rounded-lg shadow p-6 mb-6">
    <form method="GET" action="{{ route('lga-results') }}" class="flex flex-col md:flex-row gap-4 items-end">
        <div class="flex-1 w-full">
            <label for="lga_id" class="block text-sm font-medium text-gray-700 mb-2">Select LGA</label>
            <select name="lga_id" id="lga_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500">
                <option value="">-- Select an LGA --</option>
                @foreach($lgas as $lga)
                    <option value="{{ $lga->lga_id }}" {{ $selectedLga && $selectedLga->lga_id == $lga->lga_id ? 'selected' : '' }}>
                        {{ $lga->lga_name }}
                    </option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="px-6 py-2 bg-orange-600 text-white font-medium rounded-lg hover:bg-orange-700 focus:ring-4 focus:ring-orange-200 transition">
            View Results
        </button>
    </form>
</div>

@if($selectedLga)
<div class="bg-white rounded-lg shadow overflow-hidden">
    <div class="p-4 bg-orange-50 border-b border-orange-100">
        <h2 class="text-lg font-semibold text-gray-800">Results for: {{ $selectedLga->lga_name }}</h2>
        <p class="text-sm text-gray-500">Calculated from polling unit results</p>
    </div>

    @if($results && $results->isNotEmpty())
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Party</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Total Score</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Percentage</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            @php $totalVotes = $results->sum('total_score'); @endphp
            @foreach($results as $result)
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-800">{{ $result->party_abbreviation }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600 text-right font-semibold">{{ number_format($result->total_score) }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600 text-right">{{ $totalVotes > 0 ? round(($result->total_score / $totalVotes) * 100, 1) : 0 }}%</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot class="bg-gray-50">
            <tr>
                <td class="px-6 py-4 text-sm font-bold text-gray-800">Total</td>
                <td class="px-6 py-4 text-sm font-bold text-gray-800 text-right">{{ number_format($totalVotes) }}</td>
                <td class="px-6 py-4 text-sm font-bold text-gray-800 text-right">100%</td>
            </tr>
        </tfoot>
    </table>
    @else
    <div class="text-center py-12">
        <p class="text-gray-500">No results found for this LGA.</p>
    </div>
    @endif
</div>
@endif
@endsection
