<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Soutenance;
use App\Models\JuryMember;
use Illuminate\Http\Request;

class SoutenanceController extends Controller
{
    public function index()
    {
        return response()->json(Soutenance::with('subject', 'juryMembers')->get());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'subject_id'      => 'required|exists:subjects,id',
            'soutenance_date' => 'required|date',
            'room'            => 'required|string|max:255',
        ]);

        $soutenance = Soutenance::create($data);
        return response()->json($soutenance, 201);
    }

    public function show(Soutenance $soutenance)
    {
        return response()->json($soutenance->load('subject', 'juryMembers.user'));
    }

    public function update(Request $request, Soutenance $soutenance)
    {
        $data = $request->validate([
            'soutenance_date' => 'sometimes|date',
            'room'            => 'sometimes|string|max:255',
            'note_final'      => 'sometimes|numeric|min:0|max:20',
            'remarks'         => 'sometimes|string',
        ]);

        $soutenance->update($data);
        return response()->json($soutenance);
    }

    public function destroy(Soutenance $soutenance)
    {
        $soutenance->delete();
        return response()->json(['message' => 'Soutenance supprimée']);
    }

    public function addJury(Request $request, Soutenance $soutenance)
    {
        $data = $request->validate([
            'user_id' => 'required|exists:users,id',
            'role'    => 'required|in:president,rapporteur,member',
        ]);

        $jury = JuryMember::create([
            'soutenance_id' => $soutenance->id,
            'user_id'       => $data['user_id'],
            'role'          => $data['role'],
        ]);

        return response()->json($jury, 201);
    }

    public function submitNotes(Request $request, Soutenance $soutenance)
    {
        $data = $request->validate([
            'note_final' => 'required|numeric|min:0|max:20',
            'remarks'    => 'nullable|string',
        ]);

        $soutenance->update($data);
        return response()->json(['message' => 'Notes enregistrées']);
    }
}
