<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\StudySession;

class TeacherController extends Controller
{
    /**
     * Simple dashboard for teacher.
     */
    public function dashboard()
    {
        $teacher = Auth::user();

        // overview metrics
        $totalStudents = User::where('role', 'student')->count();
        $totalSubjects = \App\Models\Subject::count();
        // count of distinct subject names as "active classes"
        $activeClasses = \App\Models\Subject::distinct('name')->count('name');

        // average completion percentage across all progress records for students
        $avgCompletion = \App\Models\Progress::whereHas('user', function ($q) {
            $q->where('role', 'student');
        })->avg('completion_percentage');

        return view('teacher.dashboard', compact('teacher', 'totalStudents', 'totalSubjects', 'activeClasses', 'avgCompletion'));
    }

    /**
     * Show a list of all student users.
     */
    public function students(Request $request)
    {
        $query = User::where('role', 'student');

        $allSubjects = [];
        if ($request->filled('subject')) {
            $filter = $request->input('subject');
            $query->whereHas('subjects', function ($q) use ($filter) {
                $q->where('name', $filter);
            });
        }

        // gather distinct subject names for filter dropdown
        $allSubjects = \App\Models\Subject::distinct('name')->pluck('name');

        $students = $query->get();

        return view('teacher.students.index', compact('students', 'allSubjects'));
    }

    /**
     * Display a particular student's progress summary.
     */
    public function showStudent(User $user)
    {
        // only allow if the selected user is a student
        if ($user->role !== 'student') {
            abort(404);
        }

        // eager load relations that might be useful
        $user->load(['subjects', 'progress']);

        return view('teacher.students.show', compact('user'));
    }

    /**
     * Placeholder for lesson preparation page.
     */
    public function lessons()
    {
        $teacher = Auth::user();
        return view('teacher.lessons', compact('teacher'));
    }

    /**
     * Show all study sessions (useful for teacher to review student activity).
     */
    public function sessions()
    {
        $sessions = StudySession::with(['user', 'subject'])->orderBy('start_time', 'desc')->get();
        return view('teacher.sessions', compact('sessions'));
    }
}
