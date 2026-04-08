<?php

namespace App\Http\Controllers;

use App\Models\AnnouncedPuResult;
use App\Models\Lga;
use App\Models\Party;
use App\Models\PollingUnit;
use App\Models\State;
use App\Models\Ward;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ElectionController extends Controller
{
    public function pollingUnits()
    {
        $pollingUnits = PollingUnit::orderBy('uniqueid', 'desc')->limit(50)->get();

        return view('election.polling-units', compact('pollingUnits'));
    }

    public function pollingUnitResults($id)
    {
        $pollingUnit = PollingUnit::findOrFail($id);
        $results = AnnouncedPuResult::where('polling_unit_uniqueid', $id)->get();

        return view('election.polling-unit-results', compact('pollingUnit', 'results'));
    }

    public function lgaResults(Request $request)
    {
        $lgas = Lga::orderBy('lga_name')->get();
        $selectedLga = null;
        $results = null;

        if ($request->has('lga_id') && $request->lga_id) {
            $selectedLga = Lga::where('lga_id', $request->lga_id)->first();

            if ($selectedLga) {
                $results = DB::table('announced_pu_results')
                    ->join('polling_unit', 'announced_pu_results.polling_unit_uniqueid', '=', 'polling_unit.uniqueid')
                    ->where('polling_unit.lga_id', $request->lga_id)
                    ->select('announced_pu_results.party_abbreviation', DB::raw('SUM(announced_pu_results.party_score) as total_score'))
                    ->groupBy('announced_pu_results.party_abbreviation')
                    ->orderByDesc('total_score')
                    ->get();
            }
        }

        return view('election.lga-results', compact('lgas', 'selectedLga', 'results'));
    }

    public function addResult()
    {
        $states = State::orderBy('state_name')->get();
        $parties = Party::all();

        return view('election.add-result', compact('states', 'parties'));
    }

    public function getLgasByState($stateId)
    {
        $lgas = Lga::where('state_id', $stateId)->orderBy('lga_name')->get(['uniqueid', 'lga_id', 'lga_name']);

        return response()->json($lgas);
    }

    public function getWardsByLga($lgaId)
    {
        $wards = Ward::where('lga_id', $lgaId)->orderBy('ward_name')->get(['uniqueid', 'ward_id', 'ward_name']);

        return response()->json($wards);
    }

    public function getPollingUnitsByWard($wardId)
    {
        $pollingUnits = PollingUnit::where('ward_id', $wardId)->orderBy('polling_unit_name')->get(['uniqueid', 'polling_unit_id', 'polling_unit_name', 'polling_unit_number']);

        return response()->json($pollingUnits);
    }

    public function storeResult(Request $request)
    {
        $request->validate([
            'polling_unit_id' => 'required|integer',
            'scores' => 'required|array',
            'scores.*' => 'required|integer|min:0',
        ]);

        $pollingUnit = PollingUnit::findOrFail($request->polling_unit_id);
        $parties = Party::all();
        $user = auth()->user() ? auth()->user()->name : 'admin';
        $ip = $request->ip();
        $now = now();

        foreach ($parties as $party) {
            $score = $request->input('scores.'.$party->partyid, 0);

            if ($score > 0) {
                AnnouncedPuResult::create([
                    'polling_unit_uniqueid' => $pollingUnit->uniqueid,
                    'party_abbreviation' => $party->partyid,
                    'party_score' => $score,
                    'entered_by_user' => $user,
                    'date_entered' => $now,
                    'user_ip_address' => $ip,
                ]);
            }
        }

        return redirect()->route('polling-units')->with('success', 'Results saved successfully!');
    }
}
