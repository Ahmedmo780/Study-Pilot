<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SubjectController extends Controller
{
    /**
     * Display a listing of the user's subjects.
     */
    public function index()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        if ($user->isTeacher()) {
            return redirect()->route('teacher.dashboard');
        }
        $subjects = $user->subjects()->orderBy('exam_date')->get();
        return view('subjects.index', compact('subjects'));
    }

    /**
     * Show the form for creating a new subject.
     */
    public function create()
    {
        return view('subjects.create');
    }

    /**
     * Store a newly created subject in storage.
     */
    public function store(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'difficulty_level' => 'required|integer|min:1|max:5',
            'exam_date' => 'required|date|after_or_equal:today',
            'total_hours_needed' => 'required|integer|min:1',
        ]);

        $user->subjects()->create($validated);

        return redirect()->route('subjects.index')->with('success', 'Subject added successfully!');
    }

    /**
     * Show the form for editing the specified subject.
     */
    public function edit(Subject $subject)
    {
        $this->authorizeSubject($subject);
        return view('subjects.edit', compact('subject'));
    }

    /**
     * Update the specified subject in storage.
     */
    public function update(Request $request, Subject $subject)
    {
        $this->authorizeSubject($subject);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'difficulty_level' => 'required|integer|min:1|max:5',
            'exam_date' => 'required|date',
            'total_hours_needed' => 'required|integer|min:1',
        ]);

        $subject->update($validated);

        return redirect()->route('subjects.index')->with('success', 'Subject updated successfully!');
    }

    /**
     * Remove the specified subject from storage.
     */
    public function destroy(Subject $subject)
    {
        $this->authorizeSubject($subject);
        $subject->delete();

        return redirect()->route('subjects.index')->with('success', 'Subject deleted successfully!');
    }

    /**
     * Authorize that the subject belongs to the current user.
     */
    private function authorizeSubject(Subject $subject)
    {
        if ($subject->user_id !== Auth::id()) {
            abort(403);
        }
    }
}
