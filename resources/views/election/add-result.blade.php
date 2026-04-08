@extends('layouts.app')

@section('title', 'Add New Result')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Add New Result</h1>
    <p class="text-gray-600">Submit new polling unit results</p>
</div>

<div class="bg-white rounded-lg shadow p-6">
    <form method="POST" action="{{ route('store-result') }}" id="resultForm">
        @csrf
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
            <div>
                <label for="state_id" class="block text-sm font-medium text-gray-700 mb-2">State</label>
                <select name="state_id" id="state_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500">
                    <option value="">-- Select State --</option>
                    @foreach($states as $state)
                        <option value="{{ $state->state_id }}">{{ $state->state_name }}</option>
                    @endforeach
                </select>
            </div>
            
            <div>
                <label for="lga_id" class="block text-sm font-medium text-gray-700 mb-2">LGA</label>
                <select name="lga_id" id="lga_select" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500" disabled>
                    <option value="">-- Select LGA --</option>
                </select>
            </div>
            
            <div>
                <label for="ward_id" class="block text-sm font-medium text-gray-700 mb-2">Ward</label>
                <select name="ward_id" id="ward_select" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500" disabled>
                    <option value="">-- Select Ward --</option>
                </select>
            </div>
            
            <div>
                <label for="polling_unit_id" class="block text-sm font-medium text-gray-700 mb-2">Polling Unit</label>
                <select name="polling_unit_id" id="polling_unit_select" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500" disabled required>
                    <option value="">-- Select Polling Unit --</option>
                </select>
            </div>
        </div>

        <div class="mb-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Party Scores</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                @foreach($parties as $party)
                <div>
                    <label for="score_{{ $party->partyid }}" class="block text-sm font-medium text-gray-700 mb-1">{{ $party->partyname }} ({{ $party->partyid }})</label>
                    <input type="number" name="scores[{{ $party->partyid }}]" id="score_{{ $party->partyid }}" min="0" value="0" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500">
                </div>
                @endforeach
            </div>
        </div>

        <button type="submit" class="px-6 py-3 bg-orange-600 text-white font-medium rounded-lg hover:bg-orange-700 focus:ring-4 focus:ring-orange-200 transition">
            Save Results
        </button>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const stateSelect = document.getElementById('state_id');
    const lgaSelect = document.getElementById('lga_select');
    const wardSelect = document.getElementById('ward_select');
    const pollingUnitSelect = document.getElementById('polling_unit_select');

    stateSelect.addEventListener('change', function() {
        const stateId = this.value;
        lgaSelect.innerHTML = '<option value="">-- Select LGA --</option>';
        wardSelect.innerHTML = '<option value="">-- Select Ward --</option>';
        pollingUnitSelect.innerHTML = '<option value="">-- Select Polling Unit --</option>';
        
        if (stateId) {
            lgaSelect.disabled = false;
            fetch(`/get-lgas/${stateId}`)
                .then(response => response.json())
                .then(data => {
                    data.forEach(lga => {
                        const option = document.createElement('option');
                        option.value = lga.uniqueid;
                        option.textContent = lga.lga_name;
                        lgaSelect.appendChild(option);
                    });
                });
        } else {
            lgaSelect.disabled = true;
        }
        wardSelect.disabled = true;
        pollingUnitSelect.disabled = true;
    });

    lgaSelect.addEventListener('change', function() {
        const lgaId = this.value;
        wardSelect.innerHTML = '<option value="">-- Select Ward --</option>';
        pollingUnitSelect.innerHTML = '<option value="">-- Select Polling Unit --</option>';
        
        if (lgaId) {
            wardSelect.disabled = false;
            fetch(`/get-wards/${lgaId}`)
                .then(response => response.json())
                .then(data => {
                    data.forEach(ward => {
                        const option = document.createElement('option');
                        option.value = ward.uniqueid;
                        option.textContent = ward.ward_name;
                        wardSelect.appendChild(option);
                    });
                });
        } else {
            wardSelect.disabled = true;
        }
        pollingUnitSelect.disabled = true;
    });

    wardSelect.addEventListener('change', function() {
        const wardId = this.value;
        pollingUnitSelect.innerHTML = '<option value="">-- Select Polling Unit --</option>';
        
        if (wardId) {
            pollingUnitSelect.disabled = false;
            fetch(`/get-polling-units/${wardId}`)
                .then(response => response.json())
                .then(data => {
                    data.forEach(pu => {
                        const option = document.createElement('option');
                        option.value = pu.uniqueid;
                        option.textContent = pu.polling_unit_name || 'Unit ' + pu.polling_unit_number;
                        pollingUnitSelect.appendChild(option);
                    });
                });
        } else {
            pollingUnitSelect.disabled = true;
        }
    });
});
</script>
@endsection
