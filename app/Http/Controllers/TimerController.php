<?php

namespace App\Http\Controllers;

use App\Models\StudySession;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class TimerController extends Controller
{
    /**
     * Display the Pomodoro timer.
     */
    public function index()
    {
        // teachers shouldn't use student timer
        /** @var \App\Models\User $user */
        $user = Auth::user();
        if ($user->isTeacher()) {
            return redirect()->route('teacher.dashboard');
        }

        $subjects = $user->subjects()->get();
        $recentSessions = $user->studySessions()
            ->whereDate('start_time', Carbon::today())
            ->orderBy('start_time', 'desc')
            ->limit(10)
            ->get();

        return view('timer', compact('subjects', 'recentSessions'));
    }

    /**
     * Start a new study session.
     */
    public function start(Request $request)
    {
        $validated = $request->validate([
            'subject_id' => 'required|exists:subjects,id',
            'type' => 'required|in:study,break',
        ]);

        $session = StudySession::create([
            'user_id' => Auth::id(),
            'subject_id' => $validated['subject_id'],
            'start_time' => now(),
            'type' => $validated['type'],
            'duration' => 0,
            'completed' => false,
        ]);

        return response()->json([
            'success' => true,
            'session_id' => $session->id,
            'message' => ($validated['type'] === 'study' ? 'Study' : 'Break') . ' session started!'
        ]);
    }

    /**
     * End a study session.
     */
    public function end(Request $request)
    {
        $session = StudySession::findOrFail($request->session_id);
        
        if ($session->user_id !== Auth::id()) {
            abort(403);
        }

        $session->update([
            'end_time' => now(),
            'completed' => true,
        ]);

        // Calculate duration
        $duration = $session->start_time->diffInMinutes($session->end_time);
        $session->update(['duration' => $duration]);

        // Update subject hours if study session
        if ($session->type === 'study' && $session->subject) {
            $subject = $session->subject;
            $subject->update([
                'hours_completed' => $subject->hours_completed + ($duration / 60)
            ]);
        }

        return response()->json([
            'success' => true,
            'duration' => $duration,
            'message' => 'Session completed!'
        ]);
    }

    /**
     * Get active session status.
     */
    public function status(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $activeSession = $user->studySessions()
            ->whereNull('end_time')
            ->orderBy('start_time', 'desc')
            ->first();

        if (!$activeSession) {
            return response()->json(['active' => false]);
        }

        return response()->json([
            'active' => true,
            'session_id' => $activeSession->id,
            'type' => $activeSession->type,
            'subject_id' => $activeSession->subject_id,
            'subject_name' => $activeSession->subject->name ?? 'Unknown',
            'start_time' => $activeSession->start_time->toIso8601String(),
            'elapsed' => $activeSession->start_time->diffInSeconds(now()),
        ]);
    }
}
