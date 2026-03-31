<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Subject;
use Illuminate\Http\Request;

class SubjectController extends Controller
{
    public function index()
    {
        return response()->json(Subject::with('proposedBy', 'student')->get());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'         => 'required|string|max:255',
            'description'   => 'required|string',
            'type'          => 'required|in:stage,pfe',
            'academic_year' => 'required|string',
        ]);

        $subject = Subject::create([
            ...$data,
            'proposed_by' => $request->user()->id,
            'status'      => 'pending',
        ]);

        return response()->json($subject, 201);
    }

    public function show(Subject $subject)
    {
        return response()->json($subject->load('proposedBy', 'student', 'supervisions', 'livrables'));
    }

    public function update(Request $request, Subject $subject)
    {
        $data = $request->validate([
            'title'         => 'sometimes|string|max:255',
            'description'   => 'sometimes|string',
            'type'          => 'sometimes|in:stage,pfe',
            'academic_year' => 'sometimes|string',
        ]);

        $subject->update($data);
        return response()->json($subject);
    }

    public function destroy(Subject $subject)
    {
        $subject->delete();
        return response()->json(['message' => 'Sujet supprimé']);
    }

    public function approve(Subject $subject)
    {
        $subject->update(['status' => 'approved']);
        return response()->json(['message' => 'Sujet approuvé']);
    }

    public function reject(Request $request, Subject $subject)
    {
        $data = $request->validate([
            'rejection_reason' => 'required|string',
        ]);

        $subject->update([
            'status'           => 'rejected',
            'rejection_reason' => $data['rejection_reason'],
        ]);

        return response()->json(['message' => 'Sujet refusé']);
    }

    public function assignStudent(Request $request, Subject $subject)
    {
        $data = $request->validate([
            'student_id' => 'required|exists:users,id',
        ]);

        $subject->update([
            'student_id' => $data['student_id'],
            'status'     => 'in_progress',
        ]);

        return response()->json(['message' => 'Étudiant affecté']);
    }
}
