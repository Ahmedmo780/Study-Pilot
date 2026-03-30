<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use App\Models\StudyPlan;
use App\Models\StudySession;
use App\Models\Progress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Display the dashboard with today's schedule and progress.
     */
    public function index()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // redirect teachers to their own dashboard
        if ($user->isTeacher()) {
            return redirect()->route('teacher.dashboard');
        }

        $today = Carbon::today();

        // Get today's study plans
        $todayPlans = $user->studyPlans()
            ->with('subject')
            ->where('planned_date', $today)
            ->orderBy('created_at')
            ->get();

        // Get today's study sessions
        $todaySessions = $user->studySessions()
            ->whereDate('start_time', $today)
            ->where('type', 'study')
            ->get();

        // Calculate today's progress
        $totalPlanned = $todayPlans->sum('planned_hours');
        $totalCompleted = $todayPlans->sum('completed_hours');
        $completionPercentage = $totalPlanned > 0 
            ? round(($totalCompleted / $totalPlanned) * 100) 
            : 0;

        // Get recent progress (last 7 days)
        $recentProgress = $user->progress()
            ->where('date', '>=', $today->subDays(6))
            ->orderBy('date')
            ->get();

        // Get subjects for quick access
        $subjects = $user->subjects()->get();

        // Get upcoming exams (next 7 days)
        $upcomingExams = $user->subjects()
            ->where('exam_date', '>=', $today)
            ->where('exam_date', '<=', $today->addDays(7))
            ->orderBy('exam_date')
            ->get();

        return view('dashboard', compact(
            'todayPlans',
            'todaySessions',
            'totalPlanned',
            'totalCompleted',
            'completionPercentage',
            'recentProgress',
            'subjects',
            'upcomingExams'
        ));
    }

    /**
     * Generate smart study schedule for today.
     */
    public function generateSchedule(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $today = Carbon::today();
        $availableHours = $request->input('available_hours', 4);

        // Get all subjects with their priority scores
        $subjects = $user->subjects()
            ->where('exam_date', '>=', $today)
            ->get()
            ->sortByDesc('priority_score');

        if ($subjects->isEmpty()) {
            return redirect()->route('dashboard')->with('error', 'Please add subjects first!');
        }

        // Clear existing plans for today
        $user->studyPlans()->where('planned_date', $today)->delete();

        // Distribute hours based on priority
        $totalHours = 0;
        $hoursRemaining = $availableHours;

        foreach ($subjects as $subject) {
            if ($hoursRemaining <= 0) break;

            $remainingHours = $subject->total_hours_needed - $subject->hours_completed;
            if ($remainingHours <= 0) continue;

            // Calculate hours to allocate (more priority = more hours)
            $priorityWeight = $subject->priority_score;
            $allocatedHours = min(
                $remainingHours,
                round(($priorityWeight / 100) * $hoursRemaining, 2)
            );
            $allocatedHours = max(0.5, $allocatedHours); // Minimum 0.5 hours

            if ($totalHours + $allocatedHours > $availableHours) {
                $allocatedHours = $availableHours - $totalHours;
            }

            if ($allocatedHours < 0.5) break;

            StudyPlan::create([
                'user_id' => $user->id,
                'subject_id' => $subject->id,
                'planned_date' => $today,
                'planned_hours' => $allocatedHours,
                'completed_hours' => 0,
                'status' => 'pending',
            ]);

            $totalHours += $allocatedHours;
            $hoursRemaining -= $allocatedHours;
        }

        // Update or create today's progress
        Progress::updateOrCreate(
            [
                'user_id' => $user->id,
                'date' => $today,
            ],
            [
                'total_planned' => $totalHours,
                'total_completed' => 0,
                'completion_percentage' => 0,
            ]
        );

        return redirect()->route('dashboard')->with('success', 'Smart schedule generated!');
    }
}
