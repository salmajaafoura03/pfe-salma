<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Livrable;
use Illuminate\Http\Request;

class LivrableController extends Controller
{
    public function index()
    {
        return response()->json(Livrable::with('subject', 'uploadedBy')->get());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'subject_id' => 'required|exists:subjects,id',
            'name'       => 'required|string|max:255',
            'file'       => 'required|file|mimes:pdf,zip,pptx,docx|max:20480',
            'comment'    => 'nullable|string',
        ]);

        $file     = $request->file('file');
        $filePath = $file->store('livrables', 'public');
        $fileType = $file->getClientOriginalExtension();

        $lastVersion = Livrable::where('subject_id', $data['subject_id'])
            ->where('name', $data['name'])
            ->max('version') ?? 0;

        $livrable = Livrable::create([
            'subject_id'  => $data['subject_id'],
            'uploaded_by' => $request->user()->id,
            'name'        => $data['name'],
            'file_path'   => $filePath,
            'file_type'   => $fileType,
            'version'     => $lastVersion + 1,
            'comment'     => $data['comment'] ?? null,
            'status'      => 'pending',
        ]);

        return response()->json($livrable, 201);
    }

    public function show(Livrable $livrable)
    {
        return response()->json($livrable->load('subject', 'uploadedBy'));
    }

    public function destroy(Livrable $livrable)
    {
        $livrable->delete();
        return response()->json(['message' => 'Livrable supprimé']);
    }

    public function validate(Livrable $livrable)
    {
        $livrable->update(['status' => 'validated']);
        return response()->json(['message' => 'Livrable validé']);
    }
}
